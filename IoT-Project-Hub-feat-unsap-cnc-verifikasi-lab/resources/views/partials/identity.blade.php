<div class="sw-upload-card" role="group" aria-labelledby="swVerifyTitle">
    <div class="sw-upload-card-head">
        <span class="sw-upload-card-ico" aria-hidden="true">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                <rect x="3" y="4" width="18" height="16" rx="3"/>
                <circle cx="9" cy="10" r="2.2"/>
                <path d="M14 9h4M14 13h4M6.5 16a3.5 3.5 0 0 1 5 0"/>
            </svg>
        </span>
        <div class="sw-upload-card-title">
            <strong id="swVerifyTitle">Verifikasi Peminjam</strong>
            <small>Lampirkan identitas agar pengajuan dapat diproses admin</small>
        </div>
    </div>

    <div class="sw-upload-field">
        <div class="sw-upload-label">
            <span>{{ auth()->user()->role === 'dosen' ? 'Kartu dosen atau pegawai' : (auth()->user()->role === 'mahasiswa' ? 'Foto KTM' : 'KTM atau kartu pegawai peminjam') }}</span>
            <span class="sw-upload-badge">Wajib</span>
        </div>
        <div class="sw-upload-zone" data-sw-upload>
            <input class="sw-upload-native" type="file" name="identity_file" accept="image/jpeg,image/png" required>
            <div class="sw-upload-empty">
                <span class="sw-upload-icon" aria-hidden="true">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
                        <polyline points="17 8 12 3 7 8"/>
                        <line x1="12" y1="3" x2="12" y2="15"/>
                    </svg>
                </span>
                <div class="sw-upload-copy">
                    <span class="sw-upload-title"><strong>Pilih file</strong> atau seret foto ke sini</span>
                    <span class="sw-upload-hint">JPG / PNG · Maks. 2 MB · Pastikan nama &amp; nomor terbaca jelas</span>
                </div>
            </div>
            <div class="sw-upload-meta">
                <img class="sw-upload-thumb" data-sw-thumb alt="Pratinjau dokumen identitas">
                <span class="sw-upload-fileicon" data-sw-fileicon aria-hidden="true">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
                </span>
                <div class="sw-upload-fileinfo">
                    <span class="sw-upload-filename" data-sw-filename></span>
                    <span class="sw-upload-filesize" data-sw-filesize></span>
                </div>
                <button type="button" class="sw-upload-clear" data-sw-clear>Ganti</button>
            </div>
        </div>
    </div>

    <div class="sw-upload-field">
        <div class="sw-upload-label">
            <span>Surat pengantar atau persetujuan</span>
            <span class="sw-upload-badge is-optional">Opsional</span>
        </div>
        <div class="sw-upload-zone" data-sw-upload>
            <input class="sw-upload-native" type="file" name="letter" accept="image/jpeg,image/png,application/pdf">
            <div class="sw-upload-empty">
                <span class="sw-upload-icon" aria-hidden="true">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                        <polyline points="14 2 14 8 20 8"/>
                        <line x1="12" y1="18" x2="12" y2="12"/>
                        <polyline points="9 15 12 12 15 15"/>
                    </svg>
                </span>
                <div class="sw-upload-copy">
                    <span class="sw-upload-title"><strong>Pilih dokumen</strong> atau seret file ke sini</span>
                    <span class="sw-upload-hint">JPG, PNG, atau PDF · Maks. 3 MB</span>
                </div>
            </div>
            <div class="sw-upload-meta">
                <img class="sw-upload-thumb" data-sw-thumb alt="Pratinjau surat pengantar">
                <span class="sw-upload-fileicon" data-sw-fileicon aria-hidden="true">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
                </span>
                <div class="sw-upload-fileinfo">
                    <span class="sw-upload-filename" data-sw-filename></span>
                    <span class="sw-upload-filesize" data-sw-filesize></span>
                </div>
                <button type="button" class="sw-upload-clear" data-sw-clear>Hapus</button>
            </div>
        </div>
    </div>

    <div class="sw-privacy-note">
        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
        </svg>
        <span>Dokumen dipakai admin untuk verifikasi dan otomatis dihapus saat pengajuan disetujui atau ditolak.</span>
    </div>
</div>
