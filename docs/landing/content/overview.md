# Konten landing yang dinamis (L9)

Permintaan client (Des 2026): **semua konten landing bisa diubah admin lewat panel**, tanpa developer. Dokumen ini adalah rancangan untuk semua tahap. Proses, kategori, produk, layanan, artikel, chat, dan nomor WhatsApp sudah dinamis (L4, L7, L8) dan tidak dibahas ulang di sini. Status tahap di [`../implementation-plan.md`](../implementation-plan.md).

## Keputusan

| # | Keputusan | Alasan |
| --- | --- | --- |
| 1 | **Cakupan: seluruh halaman landing**: beranda, About, Contact, daftar Processes, Services, dan Articles, footer, kartu ajakan, dan judul serta deskripsi meta. **Teks antarmuka tetap di `lang/`**: menu navigasi, label tombol ("Read", "Back to top"), pesan galat, dan teks widget. Animasi dan layar intro tetap bagian desain: hanya teks dan gambarnya yang bisa diubah | Teks antarmuka adalah bagian sistem, bukan isi. Menjadikannya dinamis menambah pekerjaan tanpa manfaat |
| 2 | **Hanya admin** yang mengubah (Policy), di grup Content, satu menu "Landing content" / "Konten Landing" berisi dropdown per halaman | Aturan konten landing di `CLAUDE.md` |
| 3 | **Admin mengisi sendiri kelima bahasa** (`en`, `id`, `zh`, `ar`, `ja`) lewat tab bahasa seperti form produk dan artikel. Tidak ada terjemahan otomatis | Keputusan client |
| 4 | **Bahasa kosong memakai teks bawaan.** Tiap teks yang bisa diubah sudah punya isi di `lang/<locale>/...` (teks sekarang). Isian admin menggantikannya; mengosongkan isian mengembalikan teks bawaan bahasa itu. Urutan pembacaan **teks halaman** (kunci di `lang/<locale>`, `lang: true` di `config/landing_content.php`): isian admin bahasa halaman, teks bawaan bahasa halaman, isian admin `en`, teks bawaan `en`. Teks bawaan bahasa halaman didahulukan dari isian admin `en`, supaya admin yang hanya mengubah teks Inggris tidak mengganti terjemahan Jepang, Arab, dan lainnya yang sudah ada. **Data perusahaan** (nilai `config`, `default`): isian admin bahasa halaman, isian admin `en`, lalu nilai `config`. Form memperlihatkan teks bawaan tiap bahasa sebagai placeholder abu-abu di dalam isian | Landing tidak pernah kosong, tampilan tidak berubah saat fitur dirilis, dan tidak ada seeder. Ini juga mengubah aturan "cadangan `en`" dari konten database menjadi rantai yang berakhir di teks bawaan |
| 5 | **Tiga jenis penyimpanan.** (a) **Nilai tunggal** (judul, paragraf, email, alamat, jam kerja, gambar bagian): tabel `landing_contents`. (b) **Daftar** (anak perusahaan, toko online, klien, mitra, testimoni): satu tabel per daftar, dengan `position` dan `is_active` seperti `whatsapp_agents`. (c) **Gambar**: berkas di disk `public` dengan nama acak, diubah ke WebP dan diperkecil seperti foto produk | Daftar butuh urutan dan sakelar aktif, nilai tunggal tidak. Satu tabel kunci-nilai cukup untuk ratusan teks |
| 6 | **`landing_contents`**: `key` (misalnya `home.hero.title`), `locale` (kode bahasa, atau `*` untuk nilai yang sama di semua bahasa seperti email), `value` (teks, boleh kosong), cap waktu. Unik pada `key` dan `locale`. **Kunci sama dengan kunci terjemahan di `lang/`** (`home.hero.title`), jadi teks bawaannya langsung ditemukan | Satu nama untuk satu teks, tanpa tabel pemetaan |
| 7 | **Daftar kunci yang boleh diubah ada di `config/landing_content.php`**: per halaman, urutan tampil di form, tipe (`text`, `textarea`, `email`, `url`, `image`), batas panjang, dan apakah per bahasa. Kunci di luar daftar ditolak. Form admin dibangun dari daftar ini, jadi menambah teks yang bisa diubah cukup menambah satu baris | Satu sumber kebenaran, tanpa form khusus per teks, dan kunci liar tidak bisa disimpan |
| 8 | **Pembacaan lewat satu service** `App\Services\Landing\LandingTexts` dan pembantu Blade `landing_text('home.hero.title')`, yang dipakai di view sebagai ganti `__()` untuk teks yang bisa diubah. Teks yang bukan bagian daftar tetap `__()`. Seluruh isian disimpan di satu cache (`landing.contents`) dan **dibersihkan saat admin menyimpan** | Sesuai aturan cache konten landing. Satu query dingin untuk seluruh isian, jadi jumlah query halaman tetap |
| 9 | **Teks biasa saja**, tanpa HTML. Selalu di-escape di view. Baris baru dipertahankan pada tipe `textarea`. Tiap isian punya batas panjang (judul besar landing berukuran sangat besar dan huruf kapital, jadi batasnya ketat) | Aman dari XSS dan tata letak tidak pecah. Teks kaya (artikel) sudah punya editor sendiri |
| 10 | **Gambar** bagian (foto galeri, foto layanan, gambar hero, bila ada) diunggah di form halamannya: JPG, PNG, atau WebP maks 2 MB, diubah ke WebP. Gambar lama dihapus dari disk saat diganti. Tanpa gambar, landing memakai berkas bawaan di `public/images/landing` | Pola yang sama dengan `ProductImageStore`. Berkas bawaan membuat landing tetap utuh tanpa data |
| 11 | **Teks alternatif gambar** (`alt`) adalah isian per bahasa di samping gambarnya | Aksesibilitas dan SEO |
| 12 | **Judul dan deskripsi meta per halaman** ada di daftar kunci (`seo.<halaman>.title`, `seo.<halaman>.description`), per bahasa, dengan batas 70 dan 160 karakter | `CLAUDE.md`: judul halaman dan deskripsi meta disimpan per bahasa di database |

## Tahap

Tiap tahap satu branch dari `development`, dengan test dan pembaruan dokumen ini.

| Tahap | Isi | Catatan |
| --- | --- | --- |
| C1a | **Data perusahaan, bagian teks.** Mekanisme `landing_contents`, `LandingTexts`, dan halaman admin pertama ("Company data", `/app/landing-content/company`): email (semua bahasa), alamat dan jam kerja (per bahasa), ID video pengantar YouTube (semua bahasa). Dibaca oleh footer, halaman Contact, kartu ajakan, dan bagian video | **Dikerjakan.** Nilai di `config/landing.php` dan `.env` (`LANDING_CONTACT_*`, `LANDING_INTRO_VIDEO_ID`) **tetap sebagai nilai bawaan**: isian admin menggantikannya, dan mengosongkan isian mengembalikannya. Server yang sudah memakai `.env` tidak kehilangan datanya |
| C1b | **Data perusahaan, bagian daftar.** Daftar **anak perusahaan** (nama, kota, deskripsi per bahasa, koordinat, zona waktu) dan daftar **toko online** (nama, tautan `https`, warna), dengan urutan dan sakelar aktif | **Dikerjakan.** Halaman `/app/landing-offices` (kantor: kota, nama perusahaan, garis di bawah nama per bahasa, lintang, bujur di dalam peta Indonesia, zona waktu WIB, WITA, atau WIT) dan `/app/landing-marketplaces` (toko: nama, tautan `https`, warna `#rrggbb`), masing-masing dengan Naik, Turun, sakelar aktif, dan Hapus. Tabel `landing_offices` dan `landing_marketplaces`. Dibaca oleh `LandingOffices` dan `LandingMarketplaces` (cache, dibersihkan lewat event model). Aksi urutan dibagi lewat `MoveListItem`, dan satu kelas dasar `ListIndex` dipakai halaman daftar; tahap C2 memakai ulang keduanya. Nilai awalnya di `config/landing.php`. Aturan daftar: **bila tabel belum punya baris, landing memakai daftar di `config`** (bawaan); bila sudah punya baris, hanya baris aktif yang tampil, dan menyembunyikan seluruh daftar dilakukan dengan mematikan semua barisnya |
| C2 | **Klien, mitra, dan testimoni.** Halaman `/app/landing-clients` dan `/app/landing-partners` (nama dan logo unggahan: JPG, PNG, atau WebP maks 2 MB, diubah ke WebP transparan dan diperkecil sampai 480 px di `public/landing/logos/`, dengan Naik, Turun, sakelar aktif, dan Hapus yang ikut menghapus berkas logonya) dan `/app/landing-testimonials` (jenis klien atau mitra, nama orang, kutipan dan jabatan per bahasa; kutipan Inggris wajib) | **Dikerjakan.** Tabel `landing_clients` (satu tabel dengan kolom `kind`) dan `landing_testimonials`. Aturan sama dengan daftar C1b: **bila belum ada baris satu jenis, landing memakai logo di folder `public/images/landing/clients` dan `partners` (dan teks contoh untuk testimoni)**; bila sudah ada, hanya baris aktif yang tampil. Satu testimoni tampil per kelompok (yang aktif pertama dan punya kutipan), diulang di tiap slide kelompoknya. Tanpa testimoni aktif, kotak testimoni hilang dan logo memakai seluruh lebar. Urutan Naik dan Turun hanya di dalam jenisnya |
| C3a | **Beranda, bagian teks.** Halaman `/app/landing-content/home` berisi 30 teks per bahasa, dikelompokkan per bagian: hero (judul, paragraf, tiga gelembung ucapan profesor), jendela E-commerce, video pengantar, proses, layanan, klien dan mitra, foto tim (label dan keterangan), artikel, About (tiga baris judul besar dan paragraf), dan kartu ajakan (juga tampil di halaman lain) | **Dikerjakan.** Kunci sama dengan `lang/<locale>/home.php` dan `landing.php`. Tombol, label sistem, dan teks bantu tetap di `lang/`. Tiap isian punya batas panjang, dan semua teks bawaan diuji muat dalam batasnya di lima bahasa |
| C3b | **Foto.** Halaman `/app/landing-content/photos`: tiga foto galeri tim (juga dipakai deck foto di About), sampul video pengantar, dan dua foto halaman About (perusahaan dan fasilitas). JPG, PNG, atau WebP maks 4 MB, diubah ke WebP dan diperkecil sampai 1920 px di `public/landing/photos/` | **Dikerjakan.** Kunci `photo.<nama>` (jenis `image`, satu nilai untuk semua bahasa di `landing_contents`). `x-landing.photo` memakai foto unggahan bila ada, dan berkas bawaan di `public/images/landing/photos` bila tidak. Kotak "Pakai lagi foto bawaan website" menghapus unggahan. Teks alternatif foto memakai keterangan galeri (halaman Beranda); foto About bersifat dekoratif sehingga tanpa alt. Foto layanan dan produk sudah punya unggahan sendiri di halaman layanan dan produk |
| C4 | **Halaman dalam.** Halaman `/app/landing-content/pages` berisi 62 teks per bahasa dalam 15 bagian: About (atas halaman, pendekatan, visi, misi, fasilitas, tiga prinsip kerja, judul peta kantor), Processes (judul, cara katalog disusun dengan empat langkah), Services (judul, cara kami bekerja dengan empat langkah), Articles, dan Contact (judul, pilih kontak, tiga langkah, formulir pesan, lokasi) | **Dikerjakan.** Kunci sama dengan `lang/<locale>/pages.php`. Label dan nama tombol, teks filter dan pencarian artikel, teks halaman detail proses dan layanan, serta teks yang berisi `:nama` (penghitung dan sisipan) tetap di `lang/`. Judul bagian Contact dan About yang dipakai bersama (peta kantor) satu isian. Label isian dibuat dari jenisnya (Judul, Paragraf, Pengantar) dan nama itemnya |
| C5 | **Footer dan SEO**: teks footer, judul dan deskripsi meta semua halaman | Bergantung pada L6 untuk `hreflang` dan sitemap |

## Halaman admin

Menu "Landing content" / "Konten Landing" (grup Content, dropdown) berisi satu item per halaman yang sudah dikerjakan: Company data, Home, About, Contact, dan seterusnya. Satu halaman admin = satu form berisi semua teks halaman itu, dengan **tab bahasa** (penanda bahasa yang terisi) dan satu tombol simpan. Daftar (anak perusahaan, toko online, klien, mitra, testimoni) punya halaman daftar dan form sendiri seperti Nomor WhatsApp. Satu halaman teks = satu entri `pages` di `config/landing_content.php`, dengan satu route (`app.landing-content.<halaman>`) dan satu item menu yang dibuat dari entri itu. Hanya admin; staf, customer, dan distributor mendapat 403.

## Struktur kode (ringkas)

- Model `LandingText` (satu baris `landing_contents`) dan model per daftar. Action `SaveLandingTexts` (menyimpan, menghapus baris yang dikosongkan, mengganti gambar, dan membersihkan cache dalam satu transaksi) dan Action per daftar. Service `LandingTexts` (pembacaan dengan rantai keputusan 4) dan penyimpan gambar bersama.
- Livewire `LandingContent\Editor` satu komponen generik untuk semua halaman (halaman diambil dari route) dan `Form` dari daftar kunci. Policy `LandingContentPolicy`.
- Label dashboard di `lang/{en,id}`. Teks bawaan landing tetap di `lang/<locale>`.

## Aturan keamanan dan kasus tepi

- Kunci dan bahasa diperiksa terhadap `config/landing_content.php` dan `config/locales.php` sebelum disimpan. Gambar diperiksa jenis dan ukurannya, dan nama berkas asli tidak dipakai.
- Teks selalu di-escape. Tautan (`url`) harus `https`. Email divalidasi.
- Mengosongkan isian tidak merusak halaman: teks bawaan tampil lagi.
- Bahasa Arab tetap RTL dari locale halaman, bukan dari isinya.
- Judul besar dengan teks panjang dibatasi oleh batas karakter, dan tata letak diuji dengan teks terpanjang yang diizinkan.
- Tiap daftar tanpa baris aktif menyembunyikan bagiannya, seperti klien dan nomor WhatsApp sekarang.

## Test

Akses per peran dan tamu, kunci di luar daftar ditolak, batas panjang dan tipe, rantai bahasa (isian bahasa, isian `en`, teks bawaan), mengosongkan isian, cache dibersihkan saat menyimpan, gambar (jenis, ukuran, penggantian menghapus berkas lama), landing memakai isian admin di lima bahasa, dan jumlah query halaman tetap saat isian bertambah.

## Ditunda

- Teks kaya (tebal, tautan) pada teks landing.
- Terjemahan otomatis.
- Riwayat perubahan dan pratinjau sebelum simpan.
- Mengubah animasi, layar intro, dan susunan bagian.
