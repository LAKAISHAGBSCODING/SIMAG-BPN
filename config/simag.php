<?php

return [
    // Menampilkan tombol "Contoh" di Status Seleksi (untuk demo).
    'contoh' => (bool) env('SIMAG_CONTOH', true),

    'kantor' => 'Kanwil ATR/BPN Provinsi Lampung',

    'jenis_magang' => [
        'Kerja Praktik (KP)',
        'Magang Mahasiswa',
        'PKL SMK Sederajat',
    ],

    // Berkas disimpan di database, jadi ukurannya dibatasi (KB).
    'maks_berkas_kb' => 1200,

    'berkas' => [
        'surat' => 'Surat pengantar / permohonan magang',
        'cv' => 'CV',
        'kartu' => 'KTM / Kartu pelajar',
    ],
];
