<?php

declare(strict_types=1);

return [
    'pages' => [
        'company' => [
            'title' => 'Data perusahaan',
            'description' => 'Email, alamat, jam kerja, dan video pengantar yang tampil di seluruh website. Isian yang dikosongkan menampilkan teks yang sudah ada di website.',
        ],
        'home' => [
            'title' => 'Halaman beranda',
            'description' => 'Judul dan teks halaman beranda serta ajakan di bagian bawah sebagian besar halaman. Isian yang dikosongkan menampilkan teks yang sudah ada di website, yang terlihat abu-abu di dalam isian.',
        ],
    ],
    'labels' => [
        'heading' => 'Judul',
        'small_heading' => 'Judul kecil',
        'paragraph' => 'Paragraf',
        'bubble1' => 'Gelembung ucapan 1',
        'bubble2' => 'Gelembung ucapan 2',
        'bubble3' => 'Gelembung ucapan 3',
        'line1' => 'Judul besar, baris 1',
        'line2' => 'Judul besar, baris 2',
        'line3' => 'Judul besar, baris 3',
        'photo_label_celebration' => 'Foto 1, label',
        'photo_caption_celebration' => 'Foto 1, keterangan',
        'photo_label_teamwork' => 'Foto 2, label',
        'photo_caption_teamwork' => 'Foto 2, keterangan',
        'photo_label_togetherness' => 'Foto 3, label',
        'photo_caption_togetherness' => 'Foto 3, keterangan',
    ],
    'sections' => [
        'hero' => 'Bagian atas halaman (hero)',
        'ecommerce' => 'Jendela E-commerce',
        'video' => 'Video pengantar',
        'catalog' => 'Proses',
        'services' => 'Layanan',
        'clients' => 'Klien dan mitra',
        'gallery' => 'Foto tim',
        'articles' => 'Artikel',
        'about' => 'About',
        'cta' => 'Ajakan (di bawah sebagian besar halaman)',
    ],
    'per_language' => 'Teks per bahasa',
    'fields' => [
        'contact_email' => 'Email',
        'contact_address' => 'Alamat',
        'contact_hours' => 'Jam kerja',
        'intro_video_id' => 'Video pengantar (ID YouTube)',
    ],
    'hints' => [
        'per_language' => 'Tulis tiap bahasa sendiri. Bahasa yang dikosongkan menampilkan teks bahasa Inggris.',
        'contact_email' => 'Tampil di footer, halaman Contact, dan kartu ajakan. Kosongkan untuk menyembunyikannya.',
        'contact_address' => 'Tampil di footer dan halaman Contact.',
        'contact_hours' => 'Contoh: Senin sampai Jumat, 08.00 sampai 17.00.',
        'intro_video_id' => 'Kode di alamat YouTube, contoh dQw4w9WgXcQ. Kosongkan untuk menyembunyikan bagian video pengantar.',
    ],
    'messages' => [
        'saved' => 'Perubahan disimpan.',
    ],
];
