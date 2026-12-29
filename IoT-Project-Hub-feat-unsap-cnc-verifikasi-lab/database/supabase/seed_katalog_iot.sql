-- Jalankan seluruh blok di Supabase SQL Editor untuk database aplikasi.
-- Data demo untuk halaman Eksplorasi Proyek dan Kit & Komponen.
DO $seed$
DECLARE
    ids jsonb := '{}'::jsonb;
    foto_sensor jsonb := '{}'::jsonb;
    c record;
    k record;
    komponen_id bigint;
    proyek_id bigint;
    paket_id bigint;
    cdn constant text := 'https://cdn-shop.adafruit.com/970x728/';
BEGIN
    -- Nama tidak UNIQUE pada skema aplikasi. Serialkan dua eksekusi seed ini.
    PERFORM pg_advisory_xact_lock(721934813);
    FOR c IN
        SELECT * FROM (VALUES
            ('esp', 'ESP32 Feather HUZZAH32', 'Papan mikrokontroler ESP32 dengan Wi-Fi dan Bluetooth.', 285000, 18, 3, '3405-08'),
            ('board', 'Breadboard 400 Titik', 'Papan prototipe tanpa solder dengan rel daya.', 18000, 35, 6, '64-06'),
            ('jumper', 'Kabel Jumper Male–Male 40 Pin', 'Satu set 40 kabel jumper 15 cm.', 15000, 32, 5, '758-04'),
            ('dht', 'Sensor Suhu dan Kelembapan DHT22', 'Sensor digital untuk pembacaan suhu dan kelembapan udara.', 45000, 20, 4, '385-00'),
            ('pir', 'Sensor Gerak PIR', 'Modul pendeteksi gerakan dengan keluaran digital.', 22000, 24, 4, '189-04'),
            ('ldr', 'Fotoresistor LDR CdS', 'Sensor resistif untuk membandingkan intensitas cahaya.', 3500, 60, 10, '161-00'),
            ('r10k', 'Resistor 10 kΩ ¼ W', 'Resistor 10 kΩ toleransi 5%, dijual per buah.', 500, 150, 20, '2784-00'),
            ('piezo', 'Buzzer Piezo Breadboard', 'Transduser piezo untuk indikator suara.', 9000, 28, 5, '160-01'),
            ('tilt', 'Sakelar Kemiringan Bola', 'Sakelar mekanis pendeteksi perubahan kemiringan.', 7000, 20, 4, '173-02'),
            ('led', 'LED Merah 5 mm', 'LED indikator merah, dijual per buah.', 1000, 90, 12, '297-00')
        ) AS data(kode, nama, spesifikasi, harga, stok, batas_stok, foto)
    LOOP
        SELECT min(id) INTO komponen_id FROM public.components
        WHERE lower(trim(name)) = lower(c.nama);
        IF komponen_id IS NULL THEN
            INSERT INTO public.components (name, spec, price, stock, low_stock_limit, image_url)
            VALUES (c.nama, c.spesifikasi, c.harga, c.stok, c.batas_stok, cdn || c.foto || '.jpg')
            RETURNING id INTO komponen_id;
        END IF;
        ids := ids || jsonb_build_object(c.kode, komponen_id);
        foto_sensor := foto_sensor || jsonb_build_object(c.kode, cdn || c.foto || '.jpg');
    END LOOP;

    FOR k IN
        SELECT * FROM (VALUES
            ('Pantau Iklim Ruangan', 'ESP32 membaca suhu dan kelembapan dari DHT22 untuk memantau kondisi ruang kelas.', 'Kit Pantau Iklim Ruangan', 349000, 5, 'dht',
             '{"esp":1, "board":1, "jumper":1, "dht":1, "r10k":1}'),
            ('Alarm Gerak dan Kemiringan', 'Sensor PIR dan sakelar kemiringan memicu indikator suara saat ada gerakan atau perubahan posisi.', 'Kit Alarm Gerak dan Kemiringan', 339000, 4, 'pir',
             '{"esp":1, "board":1, "jumper":1, "pir":1, "tilt":1, "piezo":1}'),
            ('Pemantau Cahaya Kampus', 'ESP32 membaca perubahan intensitas cahaya dari LDR untuk memantau pencahayaan kampus.', 'Kit Pemantau Cahaya Kampus', 319000, 6, 'ldr',
             '{"esp":1, "board":1, "jumper":1, "ldr":1, "r10k":1}')
        ) AS data(judul, deskripsi, nama, harga, stok, sensor_utama, isi)
    LOOP
        SELECT min(id) INTO proyek_id FROM public.projects
        WHERE title = k.judul AND status = 'published';
        IF proyek_id IS NULL THEN
            INSERT INTO public.projects (title, description, status, image_url)
            VALUES (k.judul, k.deskripsi, 'published', foto_sensor ->> k.sensor_utama)
            RETURNING id INTO proyek_id;
        END IF;

        INSERT INTO public.project_components (project_id, component_id, qty)
        SELECT proyek_id, (ids ->> item.key)::bigint, item.value::integer
        FROM jsonb_each_text(k.isi::jsonb) AS item
        ON CONFLICT (project_id, component_id) DO NOTHING;

        SELECT min(id) INTO paket_id FROM public.kits
        WHERE project_id = proyek_id AND lower(trim(name)) = lower(k.nama);
        IF paket_id IS NULL THEN
            -- Pakai kembali kit demo dari seed lama agar ID dan stoknya tetap sama.
            SELECT CASE WHEN count(*) = 1 THEN min(id) END INTO paket_id FROM public.kits
            WHERE name = k.nama AND image_url = (foto_sensor ->> k.sensor_utama)
              AND price = k.harga;
            IF paket_id IS NOT NULL THEN
                UPDATE public.kits SET project_id = proyek_id WHERE id = paket_id;
            END IF;
        END IF;
        IF paket_id IS NULL THEN
            INSERT INTO public.kits (project_id, name, price, stock, image_url)
            VALUES (proyek_id, k.nama, k.harga, k.stok, foto_sensor ->> k.sensor_utama)
            RETURNING id INTO paket_id;
        END IF;

        INSERT INTO public.kit_items (kit_id, component_id, qty)
        SELECT paket_id, (ids ->> item.key)::bigint, item.value::integer
        FROM jsonb_each_text(k.isi::jsonb) AS item
        ON CONFLICT (kit_id, component_id) DO NOTHING;
    END LOOP;
END;
$seed$;
