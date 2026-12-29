<?php

namespace App\Http\Controllers;

use App\Models\AiConversation;
use App\Models\AiMessage;
use App\Services\AiAssistantService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;
use Throwable;

/**
 * Asisten AI kontekstual.
 *
 * Halaman & endpoint kirim pesan dapat dipakai guest (tanpa penyimpanan) maupun pengguna login
 * (riwayat tersimpan di database kedua `pgsql_ai`). Autentikasi memakai guard web biasa yang
 * didukung SupabaseUserProvider, sehingga ID pengguna = profiles.id (uuid) dari Supabase.
 */
class AiChatController extends Controller
{
    public function __construct(private readonly AiAssistantService $ai)
    {
    }

    /** Halaman chat penuh dengan sidebar riwayat. */
    public function index(): View
    {
        return view('ai.index', [
            'aiStatus' => $this->ai->status(),
            'isLoggedIn' => $this->userId() !== null,
        ]);
    }

    /** Daftar riwayat percakapan milik pengguna (guest mendapat daftar kosong). */
    public function conversations(): JsonResponse
    {
        $userId = $this->userId();
        if ($userId === null) {
            return response()->json(['data' => [], 'guest' => true]);
        }

        try {
            $rows = AiConversation::query()
                ->where('user_id', $userId)
                ->orderByDesc('is_pinned')
                ->orderByDesc('updated_at')
                ->limit(100)
                ->get(['id', 'title', 'is_pinned', 'updated_at']);
        } catch (Throwable $e) {
            return $this->storageError($e);
        }

        return response()->json([
            'data' => $rows->map(fn (AiConversation $c) => $this->conversationPayload($c))->values(),
        ]);
    }

    /** Isi pesan sebuah percakapan. Kartu rekomendasi dibangun ulang dengan harga/stok terbaru. */
    public function messages(string $conversation): JsonResponse
    {
        try {
            $model = $this->ownedConversation($conversation);
            $messages = $model->messages()->orderBy('id')->get();
        } catch (Throwable $e) {
            return $this->storageError($e);
        }

        return response()->json([
            'conversation' => $this->conversationPayload($model),
            'messages' => $messages->map(fn (AiMessage $m) => $this->messagePayload($m))->values(),
        ]);
    }

    /** Kirim pesan baru ke AI. */
    public function send(Request $request): JsonResponse
    {
        $data = $request->validate([
            'message' => ['required', 'string', 'max:4000'],
            'conversation_id' => ['nullable', 'uuid'],
            // Hanya dipakai guest; pengguna login memakai riwayat dari database.
            'history' => ['nullable', 'array', 'max:30'],
            'history.*.role' => ['required_with:history', 'in:user,model'],
            'history.*.content' => ['required_with:history', 'string', 'max:8000'],
        ]);

        // Jawaban AI bisa memakan waktu (rotasi key + fallback).
        @set_time_limit(150);

        $message = trim($data['message']);
        $userId = $this->userId();
        $conversation = null;
        $persist = false;
        $history = [];

        if ($userId !== null) {
            try {
                if (! empty($data['conversation_id'])) {
                    $conversation = $this->ownedConversation($data['conversation_id']);
                    $history = $conversation->messages()
                        ->whereIn('role', ['user', 'model'])
                        ->orderByDesc('id')->limit(20)->get()
                        ->reverse()
                        ->map(fn (AiMessage $m) => ['role' => $m->role, 'content' => $m->content])
                        ->values()->all();
                }
                $persist = true;
            } catch (Throwable $e) {
                if ($e instanceof \Symfony\Component\HttpKernel\Exception\HttpExceptionInterface) {
                    throw $e;
                }
                // Database AI bermasalah: chat tetap berjalan tanpa penyimpanan.
                report($e);
                $conversation = null;
                $persist = false;
                $history = $data['history'] ?? [];
            }
        } else {
            $history = $data['history'] ?? [];
        }

        try {
            $result = $this->ai->reply($history, $message);
        } catch (Throwable $e) {
            return response()->json(['error' => $e->getMessage()], 503);
        }

        $parsed = $this->ai->parseReply($result['content']);
        $items = $this->ai->hydrateItems($parsed['items']);
        $text = $parsed['text'] !== '' ? $parsed['text'] : 'Maaf, saya belum bisa menjawab itu. Coba tulis ulang pertanyaanmu.';

        $saved = false;
        $conversationPayload = null;

        if ($persist && $userId !== null) {
            try {
                $conversation = DB::connection('pgsql_ai')->transaction(function () use ($conversation, $userId, $message, $result) {
                    if (! $conversation) {
                        $conversation = AiConversation::create([
                            'user_id' => $userId,
                            'title' => $this->ai->makeTitle($message),
                            'is_pinned' => false,
                        ]);
                    }

                    AiMessage::create([
                        'conversation_id' => $conversation->id,
                        'role' => 'user',
                        'content' => $message,
                    ]);
                    // Teks mentah (termasuk blok rekomendasi) disimpan agar kartu bisa dibangun ulang saat riwayat dibuka.
                    AiMessage::create([
                        'conversation_id' => $conversation->id,
                        'role' => 'model',
                        'content' => $result['content'],
                        'model_used' => $result['model_used'],
                        'tokens_used' => $result['tokens_used'],
                    ]);

                    $conversation->touch();

                    return $conversation;
                });
                $saved = true;
                $conversationPayload = $this->conversationPayload($conversation);
            } catch (Throwable $e) {
                report($e);
            }
        }

        return response()->json([
            'saved' => $saved,
            'conversation' => $conversationPayload,
            'message' => [
                'role' => 'model',
                'content' => $text,
                'recommended_items' => $items,
                'model_used' => $result['model_used'],
                'tokens_used' => $result['tokens_used'],
            ],
        ]);
    }

    /** Sematkan / lepas sematan percakapan. */
    public function rename(Request $request, string $conversation): JsonResponse
    {
        $data = $request->validate(['title' => 'required|string|max:80']);
        $model = $this->ownedConversation($conversation);
        $model->timestamps = false;
        $model->title = trim($data['title']);
        $model->save();
        return response()->json(['conversation' => $this->conversationPayload($model)]);
    }

    public function pin(Request $request, string $conversation): JsonResponse
    {
        abort_if($this->userId() === null, 401, 'Masuk untuk mengelola riwayat percakapan.');

        try {
            $model = $this->ownedConversation($conversation);
            $model->is_pinned = ! $model->is_pinned;
            $model->timestamps = false; // menyematkan tidak boleh mengubah urutan "terakhir aktif"
            $model->save();
        } catch (Throwable $e) {
            return $this->storageError($e);
        }

        return response()->json(['conversation' => $this->conversationPayload($model)]);
    }

    /** Hapus percakapan beserta pesannya. */
    public function destroy(string $conversation): JsonResponse
    {
        abort_if($this->userId() === null, 401, 'Masuk untuk mengelola riwayat percakapan.');

        try {
            $model = $this->ownedConversation($conversation);
            DB::connection('pgsql_ai')->transaction(function () use ($model) {
                AiMessage::query()->where('conversation_id', $model->id)->delete();
                $model->delete();
            });
        } catch (Throwable $e) {
            return $this->storageError($e);
        }

        return response()->json(['deleted' => true]);
    }

    /* ------------------------------------------------------------------ */

    /** ID profil Supabase (uuid) milik pengguna login, atau null untuk guest. */
    private function userId(): ?string
    {
        if (! auth()->check()) {
            return null;
        }

        $id = auth()->user()?->getAuthIdentifier() ?: session('supabase_user_id');

        return $id ? (string) $id : null;
    }

    /** Memuat percakapan milik pengguna saat ini, 404 bila bukan miliknya. */
    private function ownedConversation(string $id): AiConversation
    {
        $userId = $this->userId();
        abort_if($userId === null, 401, 'Masuk untuk membuka riwayat percakapan.');

        $conversation = AiConversation::query()->where('id', $id)->where('user_id', $userId)->first();
        abort_unless($conversation, 404, 'Percakapan tidak ditemukan.');

        return $conversation;
    }

    private function conversationPayload(AiConversation $c): array
    {
        return [
            'id' => $c->id,
            'title' => $c->title ?: 'Obrolan baru',
            'is_pinned' => (bool) $c->is_pinned,
            'updated_at' => optional($c->updated_at)->toIso8601String(),
        ];
    }

    private function messagePayload(AiMessage $m): array
    {
        if ($m->role !== 'model') {
            return ['id' => $m->id, 'role' => $m->role, 'content' => $m->content];
        }

        $parsed = $this->ai->parseReply((string) $m->content);

        return [
            'id' => $m->id,
            'role' => 'model',
            'content' => $parsed['text'],
            'recommended_items' => $this->ai->hydrateItems($parsed['items']),
            'model_used' => $m->model_used,
            'tokens_used' => $m->tokens_used,
        ];
    }

    private function storageError(Throwable $e): JsonResponse
    {
        if ($e instanceof \Symfony\Component\HttpKernel\Exception\HttpExceptionInterface) {
            throw $e;
        }

        Log::warning('AI chat: database pgsql_ai bermasalah', ['error' => $e->getMessage()]);

        return response()->json(['error' => 'Riwayat percakapan tidak dapat diakses saat ini.'], 503);
    }
}
