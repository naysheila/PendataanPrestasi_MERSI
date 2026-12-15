<?php
// Daftar pilihan tetap (tidak disimpan di tabel induk).
// Formulir mengambil daftar ini sebagai JSON, PHP memakainya untuk validasi.
const SUBKATEGORI = [
    'akademik' => [
        'Kompetisi pemrograman',
        'Karya tulis ilmiah',
        'Olimpiade',
        'Desain UI/UX',
        'Penghargaan makalah terbaik',
        'Inovasi',
    ],
    'nonakademik' => [
        'Olahraga',
        'Seni dan budaya',
        'Kewirausahaan',
        'Kepemimpinan',
        'Minat dan bakat',
    ],
];

const KATEGORI = ['akademik' => 'Akademik', 'nonakademik' => 'Non-akademik'];

const TINGKAT = [
    'institusi'      => 'Institusi',
    'kabupaten_kota' => 'Kabupaten/Kota',
    'provinsi'       => 'Provinsi',
    'nasional'       => 'Nasional',
    'internasional'  => 'Internasional',
];

const MEDIA = [
    'instagram' => 'Instagram',
    'situs_web' => 'Situs Web',
    'facebook'  => 'Facebook',
    'lainnya'   => 'Lainnya',
];

const STATUS = ['terkirim' => 'Terkirim', 'tolak' => 'Tolak', 'terbit' => 'Terbit'];
