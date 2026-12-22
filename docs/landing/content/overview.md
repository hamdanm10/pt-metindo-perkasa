# Konten landing yang dinamis (L9)

Permintaan client (Des 2026): **semua konten landing bisa diubah admin lewat panel**, tanpa developer. Proses, kategori, produk, layanan, artikel, chat, dan nomor WhatsApp sudah dinamis sebelumnya (L4, L7, L8) dan tidak dibahas di sini. Status di [`../implementation-plan.md`](../implementation-plan.md).

## Keputusan

| # | Keputusan | Alasan |
| --- | --- | --- |
| 1 | **Cakupan: seluruh halaman landing**: beranda, About, Contact, daftar Processes, Services, dan Articles, footer, kartu ajakan, dan judul serta deskripsi meta. **Teks antarmuka tetap di `lang/`**: menu navigasi, label tombol ("Read", "Back to top"), pesan galat, teks widget, dan teks yang berisi `:nama`. Animasi dan layar intro tetap bagian desain | Teks antarmuka adalah bagian sistem, bukan isi |
| 2 | **Hanya admin** (`LandingTextPolicy`), di grup Content, satu menu "Konten Landing" | Aturan konten landing di `CLAUDE.md` |
| 3 | **Landing menampilkan persis isi database, tanpa cadangan.** Tidak ada teks bawaan dari `lang/`, nilai `config`, berkas di `public/`, atau bahasa Inggris sebagai pengganti. Isian yang kosong menghasilkan bagian yang kosong atau tersembunyi di landing | Keputusan client: yang tampil adalah yang admin simpan. Menggantikan rancangan awal "isian kosong memakai teks bawaan" |
| 4 | **Semua isian wajib diisi di panel**, dan semua teks wajib di **kelima bahasa** (`en`, `id`, `zh`, `ar`, `ja`), seperti judul, paragraf, email, alamat, jam kerja, ID video, judul dan deskripsi SEO. Foto wajib ada (yang sudah tersimpan atau yang baru diunggah), dan tidak bisa dihapus tanpa menggantinya. Daftar (kantor, toko, logo, testimoni) tidak wajib punya baris: daftar tanpa baris aktif menyembunyikan bagiannya | Tanpa cadangan, bahasa yang kosong membuat landing kosong, jadi admin dipaksa mengisi semuanya. Admin mengisi sendiri kelima bahasa (tanpa terjemahan otomatis) |
| 5 | **Data awal dimasukkan sekali oleh `database/seeders/LandingContentSeeder.php`**: seluruh teks dari `lang/<locale>` (dan data perusahaan dari `config/landing.php`), foto bawaan dan logo dari `public/images/landing` (disalin ke penyimpanan lewat penyimpan gambar sehingga bisa diganti admin), kantor, dan toko online. Dijalankan manual: `php artisan db:seed --class=LandingContentSeeder` (bukan `db:seed` biasa). **Hanya menambah yang belum ada dan tidak pernah mengubah yang sudah admin simpan**, jadi aman dijalankan ulang. **Testimoni tidak diisi**: bagian itu tersembunyi sampai admin menambah yang asli. `lang/` dan `config/landing.php` kini hanya sumber data awal ini | Landing tampil lengkap sejak data awal masuk. Di cPanel data ikut terbawa lewat dump `database.sql` |
| 6 | **Tiga jenis penyimpanan.** (a) **Nilai tunggal** (teks, email, ID video, foto bagian): tabel `landing_contents` (`key`, `locale`, `value`; unik pada `key` dan `locale`; locale `*` untuk nilai semua bahasa; kunci sama dengan kunci terjemahan di `lang/`). (b) **Daftar** (anak perusahaan, toko online, logo klien dan mitra, testimoni): satu tabel per daftar dengan `position` dan `is_active` seperti `whatsapp_agents`. (c) **Gambar**: berkas di disk `public` bernama acak, diubah ke WebP dan diperkecil (foto 1920 px, logo 480 px), berkas lama dihapus saat diganti | Daftar butuh urutan dan sakelar aktif, nilai tunggal tidak |
| 7 | **Daftar kunci yang boleh diubah ada di `config/landing_content.php`**, dikelompokkan **per halaman landing** (`home`, `about`, `contact`, `listings`, `footer`): urutan di form, tipe (`text`, `textarea`, `email`, `image`), batas panjang, bagian (`section`), dan label. Kunci di luar daftar ditolak. Form dibangun dari daftar ini, jadi menambah teks cukup menambah satu baris | Satu sumber kebenaran, tanpa form khusus per teks |
| 8 | **Pembacaan lewat `LandingTexts`** (`$texts->text('home.hero.title')` di view landing, disediakan view composer di `AppServiceProvider`). Seluruh isian disimpan di satu cache (`landing.contents`) dan **dibersihkan saat admin menyimpan**: satu query dingin, jadi jumlah query halaman tetap | Sesuai aturan cache konten landing |
| 9 | **Teks biasa saja**, tanpa HTML, selalu di-escape. Tiap isian punya batas panjang (judul besar landing berukuran sangat besar dan huruf kapital, jadi batasnya ketat). Email divalidasi, ID video YouTube hanya huruf, angka, `_`, dan `-` | Aman dari XSS dan tata letak tidak pecah |
| 10 | **Judul dan deskripsi meta** per halaman utama dan per bahasa (`seo.<halaman>.title` maks 70, `seo.<halaman>.description` maks 160). Judul admin menggantikan seluruh `<title>` halaman itu (kecuali pencarian artikel), dan deskripsi menjadi `<meta name="description">` dan `og:description`. Halaman detail (proses, layanan, artikel, kontak) tetap memakai judul dari datanya | `CLAUDE.md`: judul dan deskripsi meta disimpan per bahasa di database |

## Halaman admin

Menu "Konten Landing" (grup Content, dropdown) berisi **satu item per halaman landing**, masing-masing satu form dengan tab lima bahasa, bagian bertajuk, dan satu tombol simpan:

| Halaman admin | Alamat | Isi |
| --- | --- | --- |
| Halaman beranda | `/app/landing-content/home` | Hero, gelembung ucapan profesor, jendela E-commerce, video pengantar (teks, ID YouTube, sampul), proses, layanan, klien dan mitra, foto tim (3 foto, label, dan keterangan), artikel, ringkasan About. Tautan ke daftar logo klien, logo mitra, testimoni, dan toko online |
| Halaman About | `/app/landing-content/about` | Teks About (pendekatan, visi, misi, fasilitas, tiga prinsip kerja, judul peta kantor), foto perusahaan dan fasilitas. Tautan ke daftar kantor |
| Halaman Contact | `/app/landing-content/contact` | Email, alamat, jam kerja, dan teks halaman Contact (termasuk judul dan petunjuk bagian media sosial). Tautan ke daftar kantor, nomor WhatsApp, dan media sosial |
| Processes, Services, Articles | `/app/landing-content/listings` | Judul dan teks tiga halaman daftar, termasuk cara katalog disusun dan cara kami bekerja |
| Footer dan mesin pencari | `/app/landing-content/footer` | Deskripsi dan slogan footer, kartu ajakan (juga tampil di halaman lain), judul dan deskripsi SEO enam halaman |

Daftar punya halaman sendiri (Naik, Turun, sakelar aktif, Hapus) dan **tidak ada di menu**: dibuka lewat tautan di halaman landing yang memakainya, lalu alamatnya `/app/landing-offices`, `/app/landing-marketplaces`, `/app/landing-clients`, `/app/landing-partners`, `/app/landing-testimonials`, `/app/landing-bubbles`, dan `/app/landing-social-links`. Kantor: kota, nama perusahaan, garis di bawah nama per bahasa, lintang dan bujur di dalam peta Indonesia, zona waktu. Toko: nama, tautan `https`, warna `#rrggbb`. Logo: nama dan gambar (JPG, PNG, atau WebP maks 2 MB; Hapus ikut menghapus berkasnya). Testimoni: jenis (klien atau mitra), nama, kutipan dan jabatan per bahasa (kutipan Inggris wajib). Di landing, satu testimoni tampil per kelompok (yang aktif pertama dan punya kutipan di bahasa halaman), diulang di tiap slide kelompoknya; tanpa testimoni aktif, kotaknya hilang dan logo memakai seluruh lebar. Logo tampil sembilan per slide. Urutan Naik dan Turun hanya di dalam jenisnya. **Gelembung ucapan profesor** di hero beranda (`/app/landing-bubbles`): jumlahnya bebas (1 sampai 10, tombol tambah hilang di batas), teks per bahasa maks 90 karakter (Inggris wajib, bahasa yang kosong memakai teks Inggris), dan satu gambar kecil opsional di kiri teks (JPG, PNG, WebP, atau SVG maks 300 KB; raster dikecilkan ke 128 px dan disimpan WebP, SVG dibersihkan dari skrip, atribut `on*`, tautan luar, `<style>`, dan `<image>` oleh `SvgSanitizer`, dan ditolak bila bukan SVG polos). Ada sakelar "Hapus gambar" saat ubah. Gelembung bergiliran di landing sesuai urutan, hanya yang aktif. Tanpa gelembung aktif, balonnya tidak tampil. **Media sosial** (`/app/landing-social-links`, tampil di halaman Contact): platform (Instagram, Facebook, LinkedIn, YouTube, TikTok, atau X; tiap platform punya ikon sendiri di `x-landing.social-icon`) dan tautan `https`, tanpa teks per bahasa karena nama platform adalah nama merek. Daftar berurutan dengan Naik, Turun, sakelar aktif, dan Hapus; kartu menampilkan nama platform dan nama akun yang diambil dari tautan. Tanpa akun aktif, bagiannya tidak tampil. Tidak ada seeder untuk daftar ini karena tautan aslinya belum ada. Tiga kolom tetap lama (`home.hero.bubble.0` sampai `2`) sudah dihapus dari halaman konten; migration memindahkannya jadi tiga gelembung pertama lengkap dengan gambar lamanya.

## Struktur kode (ringkas)

- Model `LandingText`, `LandingOffice`, `LandingMarketplace`, `LandingClient`, `LandingTestimonial`, `LandingBubble`, `LandingSocialLink` (tiap perubahan membersihkan cache pembacanya). Service pembaca `LandingTexts`, `LandingSeo`, `LandingOffices`, `LandingMarketplaces`, `LandingClients`, `LandingTestimonials`, `LandingProfessorMessages` (gelembung ucapan), `LandingSocialLinks`, `LandingGallery`, dan penyimpan gambar `LandingPhotoStore`, `LandingLogoStore`, dan `LandingBubbleImageStore` (dengan `SvgSanitizer`).
- Action `SaveLandingTexts` (menyimpan teks dan foto satu halaman dalam satu transaksi), `SaveLandingOffice`, `SaveLandingMarketplace`, `SaveLandingClient`, `SaveLandingTestimonial`, `SaveLandingBubble`, `SaveLandingSocialLink`, dan `MoveListItem`.
- Livewire `LandingContent\Editor` (satu komponen untuk lima halaman, diambil dari route; form `LandingContentForm`), kelas dasar `LandingContent\ListIndex`, dan komponen daftar per jenis. Route halaman dibuat dari entri `pages` di `config/landing_content.php`.
- Label dashboard di `lang/{en,id}/landing_content.php`, `landing_lists.php`, dan `dashboard.php`.

## Aturan keamanan dan kasus tepi

- Kunci dan bahasa diperiksa terhadap `config/landing_content.php` dan `config/locales.php` sebelum disimpan. Gambar diperiksa jenis (JPG, PNG, WebP) dan ukurannya (foto 4 MB, logo 2 MB), dan nama berkas asli tidak dipakai.
- Teks selalu di-escape. Tautan toko harus `https`. Koordinat harus di dalam peta Indonesia.
- Foto hanya diganti, tidak dihapus. Menghapus logo atau baris daftar menghapus berkasnya.
- Bahasa Arab tetap RTL dari locale halaman, bukan dari isinya.
- Seeder tidak menyentuh isian yang sudah ada, dan tidak dijalankan otomatis oleh `db:seed`.

## Test

Akses per peran dan tamu, semua isian ada di kelima bahasa dan muat batasnya setelah seeder, seeder hanya menambah, isian wajib dan batas panjang, simpan per halaman dan tampil di landing, teks yang tidak tersimpan tidak tampil (tanpa cadangan), foto (jenis, ukuran, wajib, penggantian menghapus berkas lama, galeri melewati foto yang tidak ada), SEO (judul, deskripsi, escape), daftar (akses, validasi, urutan, aktif, hapus, cache), logo dan testimoni (bahasa halaman tanpa cadangan Inggris), dan jumlah query halaman tetap. Test landing memakai `Tests\Concerns\SeedsLandingContent`, yang mengisi data awal tanpa membaca berkas gambar.

## Ditunda

- Teks kaya (tebal, tautan) pada teks landing, terjemahan otomatis, riwayat perubahan, dan pratinjau sebelum simpan.
- Mengubah animasi, layar intro, dan susunan bagian.
- Foto layanan dan produk: sudah punya unggahan sendiri di halaman layanan dan produk.
