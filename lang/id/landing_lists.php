<?php

declare(strict_types=1);

return [
    'status' => 'Status',
    'on' => 'Aktif',
    'off' => 'Mati',
    'actions' => 'Aksi',
    'edit' => 'Ubah',
    'activate' => 'Nyalakan',
    'deactivate' => 'Matikan',
    'move_up' => 'Naik',
    'move_down' => 'Turun',
    'delete' => 'Hapus',
    'offices' => [
        'title' => 'Kantor',
        'description' => 'Kantor-kantor grup yang tampil di peta halaman About dan Contact serta di footer. Hanya kantor aktif yang tampil, sesuai urutan ini. Sebelum Anda menambah satu, website menampilkan daftar aslinya. Untuk menyembunyikan daftar, matikan semua kantor.',
        'create' => 'Tambah kantor',
        'create_title' => 'Tambah kantor',
        'edit_title' => 'Ubah kantor',
        'form_description' => 'Kota adalah label pada penanda peta. Koordinat menempatkan penanda di peta Indonesia.',
        'confirm_delete' => 'Hapus kantor ini? Kantor hilang dari website. Untuk menyembunyikannya sementara, matikan saja.',
        'empty' => 'Belum ada kantor. Website menampilkan daftar aslinya sampai Anda menambah satu.',
        'fields' => [
            'city' => 'Kota',
            'name' => 'Nama perusahaan',
            'latitude' => 'Lintang',
            'longitude' => 'Bujur',
            'timezone' => 'Zona waktu',
            'description' => 'Baris di bawah nama',
        ],
        'hints' => [
            'city' => 'Tampil di penanda peta dan footer, contoh Medan.',
            'name' => 'Nama perusahaan atau cabang, contoh PT Metindo Surface Medan.',
            'latitude' => 'Contoh 3.5952. Di selatan khatulistiwa bernilai negatif.',
            'longitude' => 'Contoh 98.6722.',
            'coordinates' => 'Untuk mencarinya, buka tempatnya di Google Maps, klik kanan pada titiknya, lalu klik angka di bagian atas menu.',
            'description' => 'Baris pendek di bawah nama perusahaan, contoh kota dan kegiatan kantor itu. Boleh kosong. Bahasa yang dikosongkan menampilkan teks bahasa Inggris.',
        ],
        'timezones' => [
            'Asia/Jakarta' => 'Waktu Indonesia Barat (WIB)',
            'Asia/Makassar' => 'Waktu Indonesia Tengah (WITA)',
            'Asia/Jayapura' => 'Waktu Indonesia Timur (WIT)',
        ],
        'messages' => [
            'created' => 'Kantor ditambahkan.',
            'updated' => 'Perubahan disimpan.',
            'deleted' => 'Kantor dihapus.',
        ],
    ],
    'marketplaces' => [
        'title' => 'Toko online',
        'description' => 'Toko yang tampil di jendela E-commerce di beranda. Hanya toko aktif yang tampil, sesuai urutan ini. Sebelum Anda menambah satu, website menampilkan daftar aslinya. Untuk menyembunyikan tombolnya, matikan semua toko.',
        'create' => 'Tambah toko',
        'create_title' => 'Tambah toko',
        'edit_title' => 'Ubah toko',
        'form_description' => 'Nama dan tautan toko, serta warna ikonnya.',
        'confirm_delete' => 'Hapus toko ini? Toko hilang dari website. Untuk menyembunyikannya sementara, matikan saja.',
        'empty' => 'Belum ada toko. Website menampilkan daftar aslinya sampai Anda menambah satu.',
        'fields' => [
            'name' => 'Nama toko',
            'url' => 'Tautan',
            'color' => 'Warna ikon',
        ],
        'hints' => [
            'name' => 'Contoh Tokopedia.',
            'url' => 'Alamat toko Anda. Harus diawali https://.',
            'color' => 'Kode warna seperti #03ac0e, hanya dipakai untuk ikon toko.',
        ],
        'messages' => [
            'created' => 'Toko ditambahkan.',
            'updated' => 'Perubahan disimpan.',
            'deleted' => 'Toko dihapus.',
        ],
    ],
];
