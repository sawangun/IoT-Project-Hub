{{-- Muncul saat proyek punya unit tetapi semuanya sedang tidak tersedia. --}}
@php
    $me = \App\Support\Waitlist::profileId();
    $entry = $me ? \Illuminate\Support\Facades\DB::table('waitlists')->where('user_id', $me)
        ->where('project_id', $projectId)->where('status', 'waiting')->first() : null;
    $field = 'width:100%;padding:9px 10px;border:1px solid #CBD5E1;border-radius:8px;font:inherit;margin-bottom:8px;box-sizing:border-box';
@endphp
@if(session('waitlist_message'))<p role="status"><strong>{{ session('waitlist_message') }}</strong></p>@endif
@if($errors->any())<p role="alert" style="color:#B91C1C">{{ $errors->first() }}</p>@endif

@if($entry)
    <p>{{ $entry->mode === 'queue' ? 'Kamu ada di antrean proyek ini.' : 'Kamu akan diberi tahu saat proyek dikembalikan.' }}</p>
    <form method="POST" action="{{ route('waitlist.cancel', $projectId) }}">@csrf @method('DELETE')
        <button type="submit" class="pdt-btn-secondary">{{ $entry->mode === 'queue' ? 'Keluar dari antrean' : 'Batalkan notifikasi' }}</button>
    </form>
@endif

@if(! $entry)
    <form method="POST" action="{{ route('waitlist.join', $projectId) }}">@csrf
        <input type="hidden" name="mode" value="notify">
        <button type="submit" class="pdt-btn-secondary">Beri tahu saya saja</button>
    </form>
@endif

@if(! $entry || $entry->mode === 'notify')
    <details @if($errors->any()) open @endif>
        <summary class="pdt-btn-primary" style="cursor:pointer">Beri tahu saya dan antre</summary>
        <form method="POST" action="{{ route('waitlist.join', $projectId) }}" style="margin-top:10px">@csrf
            <input type="hidden" name="mode" value="queue">
            <label>Jenis kegiatan
                <select name="activity_type" required style="{{ $field }}">
                    @foreach(['tugas_akhir' => 'Tugas akhir', 'praktikum' => 'Praktikum', 'riset' => 'Riset', 'eksplorasi' => 'Eksplorasi'] as $value => $label)
                        <option value="{{ $value }}" @selected(old('activity_type') === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </label>
            <label>Keperluan
                <textarea name="purpose" rows="3" minlength="10" maxlength="1000" required style="{{ $field }}">{{ old('purpose') }}</textarea>
            </label>
            <label>Lama pinjam (hari)
                <input type="number" name="duration_days" min="1" max="30" value="{{ old('duration_days', 7) }}" required style="{{ $field }}">
            </label>
            <button type="submit" class="pdt-btn-primary">Masuk antrean</button>
        </form>
    </details>
@endif
