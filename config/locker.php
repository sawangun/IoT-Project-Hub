<?php

return [
    // Kunci rahasia yang dikirim ESP32 di header X-Device-Key.
    'device_key' => env('LOCKER_DEVICE_KEY'),
    // Lama solenoid boleh diberi daya per perintah buka (detik). Jangan lama-lama: solenoid bisa panas.
    'unlock_seconds' => (int) env('LOCKER_UNLOCK_SECONDS', 8),
    // Pintu yang dibiarkan "open" lebih lama dari ini dikunci otomatis oleh server. 0 = hanya manual.
    'auto_lock_seconds' => (int) env('LOCKER_AUTO_LOCK_SECONDS', 30),
    // Perangkat dianggap offline bila tidak polling selama ini (detik).
    'offline_after_seconds' => (int) env('LOCKER_OFFLINE_AFTER_SECONDS', 60),
];
