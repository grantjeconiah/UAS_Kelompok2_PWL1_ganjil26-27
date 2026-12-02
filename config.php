<?php
// Pengaturan aplikasi SiBakSa. Sesuaikan 'pass' jika MySQL kamu memakai password.
return [
    'db' => [
        'host' => 'localhost',
        'user' => 'root',
        'pass' => '',
        'name' => 'db_sibaksa',   // harus sama dengan nama database di database/sibaksa_db.sql
    ],
    'app' => [
        'nama'   => 'SiBakSa',
        'lokasi' => 'Bank Sampah RT 03 / RW 05',
        'debug'  => true,          // true = tampilkan pesan error asli (matikan saat final)
    ],
];
