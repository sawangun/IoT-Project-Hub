<?php

namespace App\Http\Controllers;

use App\Support\HubStats;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class ProjectController extends Controller
{
    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));
        $difficulty = (string) $request->query('difficulty', '');
        $projects = collect();
        if (Schema::hasTable('projects')) {
            $query = DB::table('projects')->where('status', 'published')->select('projects.*');
            if (Schema::hasTable('hardware_units')) {
                $query->selectSub(
                    DB::table('hardware_units')->selectRaw('COUNT(*)')
                        ->whereColumn('project_id', 'projects.id')->where('status', 'available'),
                    'available_count'
                );
            } else {
                $query->selectRaw('0 as available_count');
            }
            if (Schema::hasTable('hardware_units') && Schema::hasTable('borrowings')) {
                $query->selectSub(
                    DB::table('borrowings as br')->join('hardware_units as u', 'u.id', '=', 'br.unit_id')
                        ->selectRaw('COUNT(*)')->whereColumn('u.project_id', 'projects.id'),
                    'borrow_count'
                );
            }
            // Jumlah disimpan (dari saved_projects) dan dilihat ikut dihitung per proyek.
            HubStats::withProjectStats($query);
            // The catalogue filters and paginates this collection after applying all selections.
            $projects = $query->orderByDesc('created_at')->get();
        }
        $savedIds = collect();
        if (auth()->check() && Schema::hasTable('saved_projects')) {
            $savedIds = DB::table('saved_projects')->where('user_id', auth()->id())->pluck('project_id')->all();
        }
        return view('projects.index', compact('projects', 'q', 'difficulty', 'savedIds'));
    }

    public function show(int $project): View
    {
        abort_unless(Schema::hasTable('projects'), 404);
        $query = DB::table('projects as p')->where('p.id', $project)->where('p.status', 'published');
        if (Schema::hasTable('profiles')) {
            $query->leftJoin('profiles as creator', 'creator.id', '=', 'p.creator_id')
                ->addSelect('creator.name as profile_creator_name');
        }
        $project = $query->addSelect('p.*')->first();
        abort_if(! $project, 404);

        // Hitung "dilihat" satu kali per sesi, supaya refresh halaman tidak menggelembungkan angka.
        $project->views_count = (int) ($project->views_count ?? 0);
        if (Schema::hasColumn('projects', 'views_count') && ! session()->has('viewed_projects.' . $project->id)) {
            DB::table('projects')->where('id', $project->id)->increment('views_count');
            session()->put('viewed_projects.' . $project->id, now()->timestamp);
            $project->views_count++;
        }

        // Pembanding untuk batang popularitas: proyek paling banyak dilihat.
        $maxViews = Schema::hasColumn('projects', 'views_count')
            ? (int) DB::table('projects')->where('status', 'published')->max('views_count')
            : 0;

        $components = collect();
        $kits = collect();
        $units = collect();
        if (Schema::hasTable('project_components') && Schema::hasTable('components')) {
            $components = DB::table('project_components as pc')->join('components as c', 'c.id', '=', 'pc.component_id')
                ->where('pc.project_id', $project->id)->select('c.name', 'c.spec', 'c.price', 'c.stock', 'pc.qty')->orderBy('c.name')->get();
        }
        if (Schema::hasTable('kits')) $kits = DB::table('kits')->where('project_id', $project->id)->orderBy('name')->get();
        if (Schema::hasTable('hardware_units')) $units = DB::table('hardware_units')->where('project_id', $project->id)->select('status')->get();
        $isSaved = auth()->check() && Schema::hasTable('saved_projects')
            ? DB::table('saved_projects')->where('user_id', auth()->id())->where('project_id', $project->id)->exists()
            : false;
        $likeCount = HubStats::projectSaveCount($project->id);
        $makerName = trim((string) ($project->maker_name ?? '')) ?: ($project->profile_creator_name ?? 'Tim IoT Project Hub');
        $wiringConnections = collect(preg_split('/\r\n|\r|\n/', (string) ($project->wiring_guide ?? '')))
            ->map(fn ($line) => trim($line))->filter()->values();
        return view('projects.show', compact('project', 'components', 'kits', 'units', 'isSaved', 'likeCount', 'maxViews', 'makerName', 'wiringConnections'));
    }

    public function saved(): View
    {
        abort_unless(Schema::hasTable('saved_projects'), 503, 'Fitur proyek disukai belum tersedia. Jalankan skema database terlebih dahulu.');
        $query = DB::table('projects as p')
            ->join('saved_projects as sp', 'sp.project_id', '=', 'p.id')
            ->where('sp.user_id', auth()->id())
            ->where('p.status', 'published')
            ->select('p.*', 'sp.saved_at');
        HubStats::withProjectStats($query, 'p');
        $projects = $query->orderByDesc('sp.saved_at')->paginate(9);
        $savedIds = $projects->getCollection()->pluck('id')->all();
        return view('projects.saved', compact('projects', 'savedIds'));
    }

    public function toggleSaved(Request $request, int $project): RedirectResponse|JsonResponse
    {
        abort_unless(Schema::hasTable('saved_projects'), 503, 'Fitur proyek disukai belum tersedia. Jalankan skema database terlebih dahulu.');
        abort_unless(Schema::hasTable('projects') && DB::table('projects')->where('id', $project)->where('status', 'published')->exists(), 404);
        $existing = DB::table('saved_projects')->where('user_id', auth()->id())->where('project_id', $project)->exists();
        if ($existing) {
            DB::table('saved_projects')->where('user_id', auth()->id())->where('project_id', $project)->delete();
            $message = 'Proyek dihapus dari daftar simpanan.';
        } else {
            DB::table('saved_projects')->insertOrIgnore(['user_id' => auth()->id(), 'project_id' => $project, 'saved_at' => now()]);
            $message = 'Proyek disimpan.';
        }

        // Permintaan AJAX mendapat angka terbaru langsung, tanpa memuat ulang halaman.
        if ($request->expectsJson()) {
            return response()->json([
                'saved' => ! $existing,
                'count' => HubStats::projectSaveCount($project),
                'total' => HubStats::savedCountFor(auth()->id()),
                'message' => $message,
            ]);
        }

        return back()->with('success', $message);
    }
}
