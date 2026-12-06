<?php

declare(strict_types=1);

return [
    'title' => 'Jenis riwayat',
    'description' => 'Jenis yang bisa dipilih untuk catatan riwayat, misalnya Kunjungan atau Kekurangan produk. Jenis tampil, sesuai urutan ini, di formulir dan saringan halaman riwayat.',
    'create' => 'Tambah jenis',
    'create_title' => 'Tambah jenis riwayat',
    'create_description' => 'Tambahkan jenis untuk mengelompokkan catatan riwayat.',
    'edit_title' => 'Ubah jenis riwayat',
    'edit_description' => 'Ubah nama jenis. Catatan yang sudah memakainya tetap memakainya.',
    'edit' => 'Ubah',
    'move_up' => 'Naik',
    'move_down' => 'Turun',
    'delete' => 'Hapus',
    'confirm_delete' => 'Hapus jenis ini? Tindakan ini tidak bisa dibatalkan.',
    'actions' => 'Aksi',
    'empty' => 'Belum ada jenis. Catatan riwayat belum bisa dibuat sebelum ada minimal satu jenis.',
    'save' => 'Simpan',
    'cancel' => 'Batal',
    'fields' => [
        'name_en' => 'Nama (Inggris)',
        'name_id' => 'Nama (Indonesia)',
        'records' => 'Catatan',
    ],
    'hints' => [
        'name_id' => 'Opsional. Tampil saat dashboard berbahasa Indonesia; tanpa ini nama Inggris yang tampil.',
    ],
    'messages' => [
        'created' => 'Jenis ditambahkan.',
        'updated' => 'Perubahan disimpan.',
        'deleted' => 'Jenis dihapus.',
        'in_use' => 'Jenis ini dipakai catatan riwayat, jadi tidak bisa dihapus. Ubah catatan itu lebih dulu.',
    ],
];
