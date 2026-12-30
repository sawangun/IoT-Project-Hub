{{-- Antrean tetap dapat dibatalkan saat unit kembali tersedia. --}}
@php
    $me = \App\Support\Waitlist::profileId();
    $entry = $me ? \Illuminate\Support\Facades\DB::table('waitlists')->where('user_id', $me)
        ->where('project_id', $projectId)->where('status', 'waiting')->first() : null;
    $holding = ! $isReady && $me && \App\Support\Waitlist::holding($me, $projectId);
@endphp
@if(!$isReady || $entry || session('waitlist_message') || $errors->any())
<div class="sw-inline-panel">
    @if(session('waitlist_message'))
        <div role="status" class="hub-alert is-success" style="margin-bottom:0">
            <div><strong>{{ session('waitlist_message') }}</strong></div>
        </div>
    @endif
    @if($errors->any())
        <div role="alert" class="hub-alert is-error" style="margin-bottom:0">
            <div>{{ $errors->first() }}</div>
        </div>
    @endif

    @if($entry)
        <div class="sw-privacy-note">
            <span>{{ $entry->mode === 'queue' ? 'Kamu ada di antrean proyek ini.' : 'Kamu akan diberi tahu saat proyek dikembalikan.' }}</span>
        </div>
        <div class="sw-inline-actions">
            <form method="POST" action="{{ route('waitlist.cancel', $projectId) }}">
                @csrf @method('DELETE')
                <button type="submit" class="pdt-btn-secondary">{{ $entry->mode === 'queue' ? 'Keluar dari antrean' : 'Batalkan notifikasi' }}</button>
            </form>
        </div>
    @endif

    <div class="sw-inline-actions">
        @if(! $isReady && ! $entry)
            <form method="POST" action="{{ route('waitlist.join', $projectId) }}">
                @csrf
                <input type="hidden" name="mode" value="notify">
                <button type="submit" class="pdt-btn-secondary">Beri tahu saya saja</button>
            </form>
        @endif

        @if($holding && (!$entry || $entry->mode !== 'queue'))
            <p>Kamu masih meminjam proyek ini. Notifikasi bisa diaktifkan sekarang. Masuk antrean setelah pinjaman selesai.</p>
        @elseif(! $isReady && (! $entry || $entry->mode === 'notify'))
            <details class="sw-details-card" style="width:100%" @if($errors->any()) open @endif>
                <summary>
                    <span>Beri tahu saya dan masuk antrean</span>
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><polyline points="6 9 12 15 18 9"/></svg>
                </summary>
                <form method="POST" action="{{ route('waitlist.join', $projectId) }}" class="sw-details-form">
                    @csrf
                    <input type="hidden" name="mode" value="queue">
                    <label>Jenis kegiatan
                        <select name="activity_type" required>
                            @foreach(['tugas_akhir' => 'Tugas akhir', 'praktikum' => 'Praktikum', 'riset' => 'Riset', 'eksplorasi' => 'Eksplorasi'] as $value => $label)
                                <option value="{{ $value }}" @selected(old('activity_type') === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </label>
                    <label>Keperluan
                        <textarea name="purpose" rows="3" minlength="10" maxlength="1000" required placeholder="Jelaskan keperluan peminjaman minimal 10 karakter...">{{ old('purpose') }}</textarea>
                    </label>
                    <label>Lama pinjam (hari)
                        <input type="number" name="duration_days" min="1" max="30" value="{{ old('duration_days', 7) }}" required>
                    </label>
                    <button type="submit" class="pdt-btn-primary">Masuk antrean</button>
                </form>
            </details>
        @endif
    </div>
</div>

@endif
