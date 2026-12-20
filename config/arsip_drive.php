<?php

return [
    'script_url' => env('GOOGLE_DRIVE_SCRIPT_URL', env('GOOGLE_SCRIPT_URL')),
    'guru_pin'   => env('GURU_PORTAL_PIN'),
    'max_bytes'  => (int) env('GOOGLE_DRIVE_MAX_BYTES', 25 * 1024 * 1024),
    'folders'    => [
        'foto' => [
            'kode'  => '01',
            'label' => 'Drive Dokumentasi Foto',
            'url'   => 'https://drive.google.com/drive/folders/1mQ6Xr8CcQ9FnbsdmnZpJ50TB9HGjLtcr?usp=sharing',
        ],
        'video' => [
            'kode'  => '02',
            'label' => 'Drive Dokumentasi Video',
            'url'   => 'https://drive.google.com/drive/folders/1WrEVunW5-MwhFraqZkgtbXtyuLHkKmUC?usp=sharing',
        ],
        'file' => [
            'kode'  => '03',
            'label' => 'Drive Arsip File',
            'url'   => 'https://drive.google.com/drive/folders/1ZbnvyZI-TjbJCAP1ddW7HMDemdQ-VEyN?usp=sharing',
        ],
        'sarana' => [
            'kode'  => '04',
            'label' => 'Drive Sarana Pembelajaran',
            'url'   => 'https://drive.google.com/drive/folders/1ZlErzDpwAUvuQLms2EcvOejMnZ6sEVet?usp=sharing',
        ],
        'dokumentasi' => [
            'kode'  => '01',
            'label' => 'Drive Dokumentasi Foto',
            'url'   => 'https://drive.google.com/drive/folders/1mQ6Xr8CcQ9FnbsdmnZpJ50TB9HGjLtcr?usp=sharing',
        ],
    ],
];