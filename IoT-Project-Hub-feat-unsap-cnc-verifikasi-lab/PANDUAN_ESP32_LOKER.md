# Panduan Smart Locker ESP32

Dokumen ini menjelaskan cara ESP32 terhubung ke aplikasi. Server sudah siap. Sketsa Arduino di bawah **belum diuji pada perangkat keras**, jadi anggap sebagai titik awal.

## 1. Cara kerja

```
Admin klik Buka (atau scan QR)  →  server: lockers.door_status = 'open'
                                        ↓ (ESP32 polling tiap 2 detik)
ESP32 melihat "open" baru        →  solenoid diberi daya selama unlock_seconds (default 8 detik), lalu kembali terkunci
Pintu ditutup (reed switch)      →  ESP32 POST status "closed"  →  server: door_status = 'closed'
```

Tiga lapis pengaman supaya pintu tidak "terbuka selamanya":

1. **ESP32 mengunci sendiri** setelah `unlock_seconds`. Solenoid tidak boleh diberi daya lama (bisa panas).
2. **ESP32 melapor** saat pintu tertutup, sehingga status server ikut `closed`.
3. **Server mengunci otomatis** pintu yang tetap `open` lebih dari `LOCKER_AUTO_LOCK_SECONDS` (default 30 detik), walau alat tidak sempat melapor. Isi `0` bila ingin murni manual (hanya tombol Tutup).

Tombol **Tutup** di panel admin tetap berfungsi sebagai perintah kunci langsung. Peminjam **tidak** bisa membuka loker sendiri, termasuk saat mengembalikan perangkat; petugas yang membukanya dari panel admin.

Bila ESP32 mati atau Wi-Fi putus, solenoid tidak diberi daya sehingga loker tetap **terkunci** (fail-secure). Panel admin menampilkan "perangkat offline" bila alat tidak polling selama 60 detik, dan pesan setelah klik Buka/Tutup akan memperingatkan bahwa pintu fisik baru bergerak saat alat online.

## 2. Pasang di server

1. Jalankan `database/supabase/11_esp32_loker.sql` di Supabase SQL Editor (menambah kolom `lockers.last_seen_at`). Tanpa ini polling tetap jalan, hanya status online/offline yang tidak tampil.
2. Buat kunci rahasia dan isi di `.env` (atau Environment di hosting):
   ```
   php -r "echo bin2hex(random_bytes(24));"
   ```
   ```
   LOCKER_DEVICE_KEY=<hasil di atas>
   LOCKER_UNLOCK_SECONDS=8
   LOCKER_AUTO_LOCK_SECONDS=30
   LOCKER_OFFLINE_AFTER_SECONDS=60
   ```
3. Deploy ulang. Kolom `lockers.code` (mis. `A-01`) harus sama dengan `LOCKER_CODE` di sketsa.

## 3. Protokol

Semua permintaan memakai header `X-Device-Key: <LOCKER_DEVICE_KEY>` dan `Accept: application/json`. Tidak perlu cookie atau token CSRF. Batas 120 permintaan per menit per alat.

**GET `/perangkat/loker/{code}`** — "pintu seharusnya buka atau tutup?"

```json
{"door": "open", "unlock_seconds": 8, "server_time": "2026-12-18T07:35:28+00:00"}
```
Sekaligus menjadi detak jantung (alat dianggap online). `door` = `open` atau `closed`.

**POST `/perangkat/loker/{code}/status`** — laporan kondisi fisik pintu (kirim saat berubah saja, jangan tiap detik)

```json
{"door": "closed", "sensor": "online"}
```
- `door`: `closed` = tertutup & terkunci, `open` = terbuka (wajib).
- `sensor`: `online` atau `error` (opsional; isi `error` bila reed switch rusak).
- Laporan `closed` menyamakan status server dengan kenyataan. Laporan yang tiba dalam 3 detik setelah perintah buka diabaikan agar tidak membatalkan perintah yang baru dikirim.
- Laporan `open` tanpa perintah dari server dicatat di log aktivitas ("terbuka tanpa perintah").

Kode balasan: `200` sukses, `401` kunci salah/tidak ada, `404` kode loker tidak dikenal, `422` isi laporan tidak valid.

## 4. Perkabelan

- ESP32 GPIO26 → gate MOSFET (modul MOSFET/relay) → solenoid 12 V. Pasang **dioda 1N4007** paralel solenoid (garis/katoda ke +12 V).
- Catu daya 12 V terpisah untuk solenoid; **GND ESP32 dan GND 12 V disatukan**.
- Reed switch antara GPIO27 dan GND, magnet di pintu. Pin memakai `INPUT_PULLUP`: `LOW` = pintu tertutup.
- Gunakan solenoid/electric bolt yang **terkunci saat tidak diberi daya**. Bila modul relay Anda aktif-LOW, balik `HIGH`/`LOW` pada `lockNow()` dan `unlockFor()`.

## 5. Sketsa Arduino (ESP32)

Butuh library **ArduinoJson** v7. Domain harus `https`.

```cpp
#include <WiFi.h>
#include <WiFiClientSecure.h>
#include <HTTPClient.h>
#include <ArduinoJson.h>

// ====== ISI INI ======
const char* WIFI_SSID   = "NAMA_WIFI";
const char* WIFI_PASS   = "PASSWORD_WIFI";
const char* BASE_URL    = "https://domain-aplikasi-kamu";  // tanpa "/" di akhir
const char* LOCKER_CODE = "A-01";                           // = kolom lockers.code
const char* DEVICE_KEY  = "ISI_SAMA_DENGAN_LOCKER_DEVICE_KEY";

const int PIN_SOLENOID = 26;
const int PIN_REED     = 27;                 // LOW = pintu tertutup
const unsigned long POLL_MS = 2000;

String serverDoor = "closed";
unsigned long unlockUntil = 0, lastPoll = 0;
bool reedClosed = true;

void lockNow()                  { digitalWrite(PIN_SOLENOID, LOW);  unlockUntil = 0; }
void unlockFor(unsigned long ms){ digitalWrite(PIN_SOLENOID, HIGH); unlockUntil = millis() + ms; }

bool request(bool post, const String& path, const String& body, JsonDocument& out) {
  WiFiClientSecure client;
  client.setInsecure();                      // produksi: ganti dengan client.setCACert(...)
  HTTPClient http;
  http.setTimeout(5000);
  if (!http.begin(client, String(BASE_URL) + path)) return false;
  http.addHeader("X-Device-Key", DEVICE_KEY);
  http.addHeader("Accept", "application/json");
  int code;
  if (post) { http.addHeader("Content-Type", "application/json"); code = http.POST(body); }
  else      { code = http.GET(); }
  bool ok = (code == 200) && !deserializeJson(out, http.getString());
  http.end();
  return ok;
}

void reportDoor(const char* door) {
  JsonDocument res;
  request(true, String("/perangkat/loker/") + LOCKER_CODE + "/status",
          String("{\"door\":\"") + door + "\"}", res);
}

void pollServer() {
  JsonDocument res;
  if (!request(false, String("/perangkat/loker/") + LOCKER_CODE, "", res)) return;  // gagal: biarkan terkunci
  String door = res["door"] | "closed";
  unsigned long ms = (res["unlock_seconds"] | 8) * 1000UL;
  if (door == "open" && serverDoor != "open") unlockFor(ms);   // hanya saat perintah buka BARU
  if (door == "closed") lockNow();
  serverDoor = door;
}

void setup() {
  pinMode(PIN_SOLENOID, OUTPUT);
  pinMode(PIN_REED, INPUT_PULLUP);
  lockNow();
  WiFi.begin(WIFI_SSID, WIFI_PASS);
}

void loop() {
  if (WiFi.status() != WL_CONNECTED) { lockNow(); WiFi.reconnect(); delay(1000); return; }
  unsigned long now = millis();
  if (now - lastPoll >= POLL_MS) { lastPoll = now; pollServer(); }

  if (unlockUntil && (long)(now - unlockUntil) >= 0) {         // waktu buka habis: kunci lagi
    lockNow();
    if (digitalRead(PIN_REED) == LOW) { reedClosed = true; reportDoor("closed"); }
  }

  bool closedNow = digitalRead(PIN_REED) == LOW;
  if (closedNow != reedClosed) {
    delay(50);                                                 // debounce
    closedNow = digitalRead(PIN_REED) == LOW;
    if (closedNow != reedClosed) { reedClosed = closedNow; reportDoor(closedNow ? "closed" : "open"); }
  }
}
```

## 6. Uji tanpa perangkat keras

Ganti `DOMAIN` dan `KUNCI`:

```
curl -H "X-Device-Key: KUNCI" -H "Accept: application/json" https://DOMAIN/perangkat/loker/A-01
curl -X POST -H "X-Device-Key: KUNCI" -H "Accept: application/json" -H "Content-Type: application/json" \
     -d '{"door":"closed"}' https://DOMAIN/perangkat/loker/A-01/status
```
Urutan uji: setujui satu peminjaman, klik **Buka** di panel Kontrol pintu, lalu jalankan perintah pertama dan pastikan `door` bernilai `open`. Kirim laporan `closed` setelah beberapa detik; panel admin berubah menjadi "pintu tertutup". Setelah polling, label **perangkat online** muncul.

## 7. Masalah umum

| Gejala | Penyebab |
|---|---|
| `401` | `LOCKER_DEVICE_KEY` kosong di server, atau header berbeda dengan sketsa. |
| `404` | `LOCKER_CODE` tidak sama dengan kolom `lockers.code`. |
| Panel selalu "perangkat offline" | Alat tidak polling (Wi-Fi/domain), atau SQL `11_esp32_loker.sql` belum dijalankan (label tidak tampil sama sekali). |
| Pintu terkunci lagi sebelum sempat dibuka | `LOCKER_UNLOCK_SECONDS` terlalu kecil. |
| Panel menampilkan "tertutup" padahal pintu fisik terbuka | Pintu otomatis dikunci server setelah `LOCKER_AUTO_LOCK_SECONDS`; ini status kunci, bukan posisi pintu. Naikkan nilainya atau set `0`. |
