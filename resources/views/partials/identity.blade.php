<fieldset style="border:1px solid #dbe5f2;border-radius:14px;padding:18px;min-width:0;display:grid;gap:12px">
    <legend>Verifikasi peminjam</legend>
    <label>{{ auth()->user()->role === 'dosen' ? 'Kartu dosen atau pegawai' : (auth()->user()->role === 'mahasiswa' ? 'Foto KTM' : 'KTM atau kartu pegawai peminjam') }}
        <input style="display:block;max-width:100%" type="file" name="identity_file" accept="image/jpeg,image/png" required>
        <small>JPG atau PNG, maksimal 2 MB. Pastikan nama dan nomor terbaca.</small>
    </label>
    <label>Surat pengantar atau persetujuan (opsional)
        <input style="display:block;max-width:100%" type="file" name="letter" accept="image/jpeg,image/png,application/pdf">
        <small>JPG, PNG atau PDF, maksimal 3 MB. Lampirkan jika diwajibkan oleh lab.</small>
    </label>
    <small>Dokumen dipakai admin untuk verifikasi dan dihapus saat pengajuan disetujui atau ditolak.</small>
</fieldset>
