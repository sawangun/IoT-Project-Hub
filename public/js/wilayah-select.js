/* Dropdown wilayah bertingkat. Tiap tingkat terkunci sampai tingkat di atasnya dipilih. */
window.createWilayahSelect = function ({ baseUrl, selects, onError }) {
    const levels = ['provinces', 'regencies', 'districts', 'villages'];
    const labels = ['provinsi', 'kota / kabupaten', 'kecamatan', 'desa / kelurahan'];
    const tokens = [0, 0, 0, 0];
    const cache = new Map();
    let enabled = true;

    const option = (value, text, code) => {
        const el = new Option(text, value);
        if (code) el.dataset.code = code;
        return el;
    };

    function clear(index) {
        tokens[index]++;
        const text = index === 0 ? 'Pilih provinsi' : 'Pilih ' + labels[index - 1] + ' dulu';
        selects[index].replaceChildren(option('', text));
        selects[index].disabled = true;
    }

    async function load(index, code, preselect) {
        const token = ++tokens[index];
        const select = selects[index];
        select.replaceChildren(option('', 'Memuat…'));
        select.disabled = true;
        const url = baseUrl + '/' + levels[index] + (code ? '/' + code : '');
        try {
            let rows = cache.get(url);
            if (!rows) {
                const response = await fetch(url, { headers: { Accept: 'application/json' }, credentials: 'same-origin' });
                if (!response.ok) throw new Error();
                rows = await response.json();
                cache.set(url, rows);
            }
            if (token !== tokens[index]) return; // pilihan di atasnya sudah berubah
            select.replaceChildren(option('', 'Pilih ' + labels[index]), ...rows.map((r) => option(r.name, r.name, r.code)));
            select.disabled = !enabled;
            const match = preselect && rows.find((r) => r.name.toLowerCase() === preselect.trim().toLowerCase());
            if (match) select.value = match.name;
        } catch {
            if (token !== tokens[index]) return;
            select.replaceChildren(option('', 'Gagal memuat'));
            onError?.('Data ' + labels[index] + ' gagal dimuat.', () => load(index, code, preselect));
        }
    }

    const codeOf = (index) => selects[index].selectedOptions[0]?.dataset.code;

    selects.forEach((select, index) => {
        select.addEventListener('change', () => {
            for (let i = index + 1; i < levels.length; i++) clear(i);
            if (index + 1 < levels.length && codeOf(index)) load(index + 1, codeOf(index));
        });
    });

    return {
        /** Isi ulang dari nama tersimpan (dipakai saat mengedit alamat). */
        async set(names = []) {
            for (let i = 1; i < levels.length; i++) clear(i);
            await load(0, null, names[0]);
            for (let i = 1; i < levels.length; i++) {
                if (!codeOf(i - 1)) return;
                await load(i, codeOf(i - 1), names[i]);
            }
        },
        setEnabled(value) {
            enabled = value;
            selects.forEach((select) => { select.disabled = !value || !select.querySelector('option[data-code]'); });
        },
    };
};
