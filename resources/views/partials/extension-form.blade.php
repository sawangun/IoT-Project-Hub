@php
    $last = \Illuminate\Support\Facades\DB::table('borrowing_extensions')->where('borrowing_id', $loan->id)->orderByDesc('id')->first();
    $due = \Illuminate\Support\Carbon::parse($loan->due_date);
    $field = 'width:100%;padding:9px 10px;border:1px solid #CBD5E1;border-radius:8px;font:inherit;margin:4px 0 10px;box-sizing:border-box';
@endphp
<div style="margin-top:20px">
    @if(session('extension_message'))<p role="status"><strong>{{ session('extension_message') }}</strong></p>@endif
    @if($errors->any())<p role="alert" style="color:#B91C1C">{{ $errors->first() }}</p>@endif

    @if($last && $last->status === 'pending')
        <p>Perpanjangan sampai <strong>{{ \Illuminate\Support\Carbon::parse($last->new_due_date)->format('d M Y') }}</strong> menunggu persetujuan admin.</p>
    @elseif($loan->status === 'active' && $due->copy()->startOfDay()->gte(today()))
        @if($last)<p>Permintaan terakhir {{ $last->status === 'approved' ? 'disetujui' : 'ditolak' }}.</p>@endif
        <details @if($errors->any()) open @endif>
            <summary style="cursor:pointer;font-weight:700;color:#2563EB">Perpanjang peminjaman</summary>
            <form method="POST" action="{{ route('borrow.extend', $loan->id) }}" style="margin-top:10px">@csrf
                <label>Tanggal kembali baru
                    <input type="date" name="new_due_date" required value="{{ old('new_due_date') }}" min="{{ $due->copy()->addDay()->toDateString() }}" max="{{ $due->copy()->addDays(30)->toDateString() }}" style="{{ $field }}">
                </label>
                <label>Alasan
                    <textarea name="reason" rows="3" minlength="10" maxlength="1000" required style="{{ $field }}">{{ old('reason') }}</textarea>
                </label>
                <button type="submit" class="lst-btn-primary">Kirim permintaan</button>
            </form>
        </details>
    @endif
</div>
