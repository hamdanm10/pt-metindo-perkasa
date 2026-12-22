<?php

declare(strict_types=1);

return [
    'title' => 'Deskripsi animasi',
    'description' => 'Animasi langkah proses sudah tetap, tetapi kalimat penjelasnya bisa Anda tulis sendiri. Teks ini tampil di bawah animasi pada halaman proses di website bila langkah tidak punya deskripsi sendiri, dan di samping animasi saat Anda memilihnya di form proses.',
    'edit' => 'Ubah',
    'edit_title' => 'Ubah deskripsi animasi',
    'form_description' => 'Jelaskan dalam satu kalimat pendek apa yang ditunjukkan animasi ini, di tiap bahasa.',
    'actions' => 'Aksi',
    'language_filled' => 'sudah ada teks',
    'language_empty' => 'belum ada teks',
    'fields' => [
        'title' => 'Judul',
        'animation' => 'Animasi',
        'description' => 'Deskripsi',
        'languages' => 'Bahasa',
    ],
    'hints' => [
        'title' => 'Nama animasi ini di daftar dan di dropdown form proses. Hanya tampil di dashboard, jadi hanya dua bahasa dashboard. Judul bahasa Inggris wajib, bahasa Indonesia memakainya bila kosong.',
        'description' => 'Tulis tiap bahasa sendiri, maksimal 200 karakter. Teks bahasa Inggris wajib. Bahasa yang dikosongkan menampilkan teks bahasa Inggris.',
    ],
    'messages' => [
        'updated' => 'Deskripsi disimpan.',
    ],
];
