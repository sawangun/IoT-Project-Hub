@php
    $last = \Illuminate\Support\Facades\DB::table('borrowing_extensions')->where('borrowing_id', $loan->id)->orderByDesc('id')->first();
    $due = \Illuminate\Support\Carbon::parse($loan->due_date);
@endphp
<div class="sw-inline-panel">
    @if(session('extension_message'))
        <div role="status" class="hub-alert is-success" style="margin-bottom:0">
            <div><strong>{{ session('extension_message') }}</strong></div>
        </div>
    @endif
    @if($errors->any())
        <div role="alert" class="hub-alert is-error" style="margin-bottom:0">
            <div>{{ $errors->first() }}</div>
        </div>
    @endif

    @if($last && $last->status === 'pending')
        <div class="sw-privacy-note">
            <span>Perpanjangan sampai <strong>{{ \Illuminate\Support\Carbon::parse($last->new_due_date)->format('d M Y') }}</strong> menunggu persetujuan admin.</span>
        </div>
    @elseif($loan->status === 'active' && empty($loan->return_photo_path) && $due->copy()->startOfDay()->gte(today()))
        @if($last)
            <div class="sw-privacy-note">
                <span>Permintaan perpanjangan terakhir <strong>{{ $last->status === 'approved' ? 'disetujui' : 'ditolak' }}</strong>.</span>
            </div>
        @endif
        <details class="sw-details-card" @if($errors->any()) open @endif>
            <summary>
                <span>Perpanjang peminjaman</span>
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><polyline points="6 9 12 15 18 9"/></svg>
            </summary>
            <form method="POST" action="{{ route('borrow.extend', $loan->id) }}" class="sw-details-form">
                @csrf
                <label>Tanggal kembali baru
                    <input type="date" name="new_due_date" required value="{{ old('new_due_date') }}" min="{{ $due->copy()->addDay()->toDateString() }}" max="{{ $due->copy()->addDays(30)->toDateString() }}">
                </label>
                <label>Alasan
                    <textarea name="reason" rows="3" minlength="10" maxlength="1000" required placeholder="Jelaskan alasan perpanjangan minimal 10 karakter...">{{ old('reason') }}</textarea>
                </label>
                <button type="submit" class="lst-btn-primary">Kirim permintaan</button>
            </form>
        </details>
    @endif
</div>
