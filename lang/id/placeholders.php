<?php

return [
    'projects' => [
        [
            'title' => 'Dashboard operasional',
            'summary' => 'Contoh: satu layar untuk stok, produksi, dan pengiriman harian.',
            'tags' => ['Dashboard', 'Operasional'],
            'icon' => 'data',
        ],
        [
            'title' => 'Monitoring sensor',
            'summary' => 'Contoh: suhu, kelembapan, dan status alat dalam satu peta.',
            'tags' => ['IoT', 'Sensor'],
            'icon' => 'iot',
        ],
        [
            'title' => 'Pencarian arsip',
            'summary' => 'Contoh: cari dokumen lama dengan kalimat biasa.',
            'tags' => ['AI', 'Pencarian'],
            'icon' => 'ai',
        ],
    ],

    'articles' => [
        [
            'topic' => 'Software',
            'title' => 'Dashboard yang berhenti dibuka',
            'excerpt' => 'Contoh: kenapa dashboard pertama jarang dipakai setelah peluncuran.',
            'icon' => 'software',
        ],
        [
            'topic' => 'Data',
            'title' => 'Data sensor yang tidak rapi',
            'excerpt' => 'Contoh: tiga hal yang biasanya salah sebelum dashboard dibuat.',
            'icon' => 'data',
        ],
        [
            'topic' => 'IoT',
            'title' => 'Sensor yang bertahan di lapangan',
            'excerpt' => 'Contoh: memilih alat berdasarkan tempat, bukan katalog.',
            'icon' => 'iot',
        ],
    ],

    'case_study' => [
        'stages' => [
            ['label' => 'Masalah', 'body' => 'Contoh: data produksi masih dipindahkan manual dari tiga sumber.'],
            ['label' => 'Solusi', 'body' => 'Contoh: satu alur data dan dashboard untuk tim operasional.'],
            ['label' => 'Sistem berjalan', 'body' => 'Contoh: sistem dipakai harian dan dirawat oleh tim internal.'],
        ],
    ],
];
