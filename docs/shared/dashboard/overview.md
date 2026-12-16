# Kerangka Dashboard (D2)

Tata letak dashboard untuk admin, staf, customer, dan distributor: sidebar dan bilah atas, menu per peran, pemilih bahasa (`en` dan `id`), halaman beranda, dan desain dasar. Belum ada fitur khusus peran. Fitur ditambahkan satu per satu dan menunya ikut muncul saat fiturnya jadi. Fase dan statusnya di [`../implementation-plan.md`](../implementation-plan.md). Akun dan login: [`../auth/overview.md`](../auth/overview.md). Fondasi visual: [`../design-system/overview.md`](../design-system/overview.md).

## Keputusan

| # | Keputusan | Alasan |
| --- | --- | --- |
| 1 | Satu tata letak dipakai kedua area (`/app`, `/customer`, dan `/distributor`). Isi menu berbeda per peran | Satu desain, satu perawatan |
| 2 | **Livewire tidak dipasang di D2.** Kerangka memakai Blade biasa dan dibuat sebagai komponen tata letak yang bisa dipakai halaman Livewire. Livewire dipasang saat fitur interaktif pertama (A1, kelola akun) | D2 tidak punya interaksi yang membutuhkannya. Tidak memasang dependensi yang belum dipakai |
| 3 | Pemilih bahasa memakai formulir `POST` biasa ke `/{area}/locale`, bukan komponen Livewire. Di dashboard tampil sebagai **dropdown bahasa**, di halaman login sebagai tombol berdampingan | Berfungsi juga di halaman login (tamu), tanpa JavaScript, dan mudah diuji |
| 4 | Pilihan bahasa disimpan di `users.locale` bila sudah masuk, dan di sesi bila tamu. Bahasa yang dipilih di halaman login (sesi) menjadi bahasa akun saat pengguna masuk | Mengikuti aturan locale di `CLAUDE.md`. Pilihan terbaru yang eksplisit tidak boleh dikalahkan oleh nilai tersimpan |
| 5 | Menu awal hanya "Dashboard" (di bahasa Indonesia "Dasbor"). Tombol keluar ada di dropdown pengguna pada navbar | Tidak ada tautan ke halaman yang belum ada |
| 6 | Beranda berisi sapaan, nama, dan peran, kartu angka yang menautkan ke daftarnya, dan dua daftar "terbaru" (pertanyaan dan pembelian, lima baris, tiap baris menaut ke detailnya). Admin melihat jumlah customer dan distributor, staf tidak; admin dan staf melihat angka seluruh sistem (Tanya Jawab dan pembelian per jenis, artikel). Customer dan distributor hanya melihat angka dan baris milik sendiri. Daftar kosong menampilkan "Belum ada yang ditampilkan". Datanya dihitung `App\Actions\Dashboard\BuildHomeSummary` dengan jumlah query tetap berapa pun jumlah barisnya | Beranda berguna sebagai ringkasan dan jalan pintas, tanpa angka karangan |
| 7 | Dial desain dashboard: ENERGY 1 / RHYTHM 1 / MOTION 1. Tenang, padat, dan jelas. Karakter merek hanya lewat warna aksen dan penanda miring pada menu aktif | Dashboard dipakai kerja, bukan dipamerkan |
| 8 | Di bawah lebar `lg`, sidebar menjadi **laci** yang meluncur masuk dari kiri ke kanan (transisi CSS 0,3 detik) saat tombol tiga garis di **sisi kiri** bilah atas ditekan, dengan tampilan yang sama seperti sidebar desktop dan latar gelap di belakangnya. Ditutup dengan tombol tutup, klik latar, atau Escape | Tampilan menu di ponsel sama dengan desktop, dan gerak sederhana tanpa pustaka |
| 9 | Isi halaman berada dalam **kontainer** berlebar maksimal `max-w-6xl` dan di tengah, supaya tetap terbaca di layar lebar | Isi tidak melebar tanpa batas di monitor besar |
| 10 | Bilah atas memakai dua dropdown: **bahasa** (nama bahasa aktif, atau kodenya di ponsel) dan **pengguna** (inisial, nama, peran, lalu email, peran, dan Keluar di panelnya). Tombol Keluar tidak lagi berdiri sendiri | Bilah atas lebih ringkas dan memberi tempat untuk menu akun kelak |
| 11 | Komponen yang dibuat hanya yang dipakai: tata letak, kepala halaman, kartu, pemilih bahasa untuk halaman login, dropdown bahasa, dan dropdown pengguna. Komponen formulir dan tabel dibuat bersama fitur pertama yang membutuhkannya | Tidak membangun yang belum dipakai |

## Tampilan

- **Desktop:** **sidebar `ink` setinggi layar** (lebar 18 rem, tetap saat gulir) di kiri, berisi logo dengan nama "Metindo Perkasa" dua baris di atas, lalu menu **dikelompokkan per label** (label grup tetap tampil sebagai judul; di bawahnya item sejenis digabung menjadi **tombol dropdown** `<details>`, berbentuk sama seperti item menu lain dengan ikon di kiri dan panah di kanan, berwarna `white/70` (judul grup putih penuh); isinya sub-item yang menjorok sehingga teksnya sejajar dengan teks tombol induknya (tanpa ikon); membuka dan menutup dengan animasi geser 0,3 detik (klik pada `summary` diambil alih di `resources/js/dashboard.js` dan dianimasikan dengan Web Animations API; `prefers-reduced-motion` mematikannya); dropdown yang memuat halaman aktif terbuka, yang lain tertutup; dropdown dengan satu item tampil sebagai item biasa: Content memuat Articles, Services, dropdown Processes (Process categories, Processes, Products; urut sesuai alur data), dan dropdown Contact tools (Chat assistant, WhatsApp numbers); User Management memuat Staff dan dropdown Clients (Customers, Distributors); Support memuat dropdown Q&A (Customer Q&A, Distributor Q&A); Sales memuat dropdown Purchases (Customer purchases, Distributor purchases; admin dan staf) serta Purchases (customer dan distributor, masing-masing di areanya); "Menu": Dashboard; "Content": Articles (admin dan staf), Services, Process categories, Processes, Products, Chat assistant, dan WhatsApp numbers (admin); "User Management": Staff, Customers, dan Distributors; label huruf kapital putih berukuran 11 px), tiap item dengan **ikon** garis 20 px di kirinya. Item aktif berupa blok krimson penuh, dan garis krimson ada di dasar sidebar. Di sebelah kanannya **navbar putih** setinggi 4 rem (tetap saat gulir, garis tipis di bawahnya) memuat dropdown bahasa dan dropdown pengguna di kanan (chip lavender berbingkai tipis berteks `ink`, panel putih berbingkai tipis). Area konten berlatar `lavender` dengan kartu putih di dalam kontainer.
- **Ponsel:** navbar berisi tombol tiga garis merah di kiri (diikuti monogram logo), serta dropdown bahasa (kode `EN` atau `ID`) dan avatar pengguna di kanan. Tombol tiga garis membuka sidebar setinggi layar sebagai laci (tombol tutup di barisnya sendiri di atas logo): latar gelap di belakangnya meredup, gulir halaman dikunci, fokus pindah ke laci dan terkurung di dalamnya, dan Escape atau klik latar menutupnya lalu mengembalikan fokus ke tombol. Laci yang tertutup tidak bisa difokuskan. Dengan `prefers-reduced-motion`, laci muncul tanpa animasi. Bila layar melebar ke `lg`, laci otomatis menutup dan sidebar menjadi tetap.
- **Font Figtree** untuk semua teks (landing memakai IBM Plex Sans) (Bricolage Grotesque dihapus). **Judul halaman** (`x-dashboard.page-header`) huruf kapital, bobot 900, rapat (`tracking-tight`), berukuran sedang (24 sampai 32 px) supaya tidak menyaingi isi, tanpa hiasan. **Setiap halaman punya deskripsi singkat** satu kalimat di bawah judul (props `description`, teks di `lang/{en,id}` dengan kunci `description`, `create_description`, dan `edit_description`); halaman baru wajib mengisinya. Token warna sama dengan landing.
- **Perombakan gaya landing**: item menu aktif berupa blok krimson penuh bersudut 0,5 rem (tanpa penanda `::before`) dan item lain `white/70` yang menyala saat disorot. Dropdown bahasa dan pengguna membuka panel putih dengan animasi singkat (mati bila reduced motion). Kartu berbingkai tipis `ink/10`, sudut 0,5 rem, tanpa bayangan.
- **Daftar tidak membungkus teks**: judul kolom dan isi sel satu baris (`white-space: nowrap` pada `.data-table th` dan `td`). Teks panjang dipotong dengan elipsis lewat kelas `.cell-truncate` (lebar maksimal 26 rem, teks lengkap di atribut `title`), dan daftar chip tidak turun ke baris baru. Bila kolom tetap tidak muat, tabel di dalam kartu bisa digulir ke kanan (`x-dashboard.table` membungkusnya dengan `overflow-x-auto`). Kolom teks panjang baru wajib memakai `.cell-truncate`.
- **Dropdown pencarian untuk data yang bisa banyak** (pelanggan, layanan, kategori proses, jenis riwayat): komponen Livewire `Lookup` (`<livewire:lookup source="customer|distributor|service|process_category|product|history_type" wire:model="..." input-id="..." />`, dibungkus `x-dashboard.lookup-field` untuk label dan galat). Pilihan **tidak dimuat bersama halaman**: hanya label yang terpilih, dan 20 hasil pertama dimuat saat dropdown dibuka. Kotak pencarian di dalamnya meminta ke server dengan jeda 300 ms (`wire:model.live.debounce.300ms`). Selama permintaan berjalan hanya teks "Searching…" yang tampil, tepat di bawah kotak pencarian dan di atas daftar (daftar lama, petunjuk, dan pesan kosong disembunyikan sementara), mencari tanpa membedakan huruf (pelanggan juga lewat email), dan menampilkan petunjuk "lanjutkan mengetik" bila hasil lebih dari 20. Bisa dipakai dengan keyboard (panah naik/turun dari kotak pencarian, Escape menutup). Opsi `empty-label` menambah pilihan pertama untuk mengosongkan pilihan. Pencarian pelanggan hanya untuk admin dan staf; layanan dan produk untuk semua yang login. Logika pencarian di `App\Services\Lookup\LookupSearch`. Pilihan yang isinya tetap (jenis, status) tetap memakai `<select>` biasa.
- **Notifikasi berupa toast di kanan atas**, bukan kotak peringatan di dalam halaman (`x-dashboard.flash`, gaya di `dashboard.css`, JS di `dashboard.js`): kartu `ink` dengan ikon, pesan, dan tombol tutup, di bawah navbar sisi kanan (`fixed end-4 top-20`). Toast masuk dari kanan, menutup sendiri setelah 5 detik (galat: 8 detik, `role="alert"`), berhenti menghitung saat kursor atau fokus ada di atasnya, dan batang tipis di dasarnya menunjukkan sisa waktu. Tanpa animasi bila reduced motion. Pesan dikirim lewat `session('status')` (pindah halaman: `flash`; tanpa pindah halaman: `session()->now`), dan galat kunci `active` tampil sebagai toast galat. Toast yang ditambahkan Livewire setelah pembaruan juga diatur otomatis (MutationObserver).
- **Konfirmasi tindakan berbahaya memakai dialog situs**, bukan `confirm()` bawaan browser: tombol diberi `data-confirm` (pesan) dan `data-confirm-label` (teks tombol konfirmasi). `dashboard.js` mencegat klik, membuka `<dialog id="confirm-dialog">` di layout (Batal / konfirmasi), lalu mengulang klik setelah disetujui sehingga `wire:click` Livewire berjalan seperti biasa. Dipakai di nonaktifkan akun dan hapus artikel.
- **Komponen isi** (`resources/views/components/dashboard/`, gaya di `resources/css/dashboard.css`): isian dan pilihan memakai gaya formulir landing (`.field-input`, `.field-label`: label huruf kapital kecil, garis bawah yang memerah saat fokus, panah kustom pada pilihan); tabel (`.data-table`) berkepala huruf kapital kecil dengan garis `ink` tebal di bawahnya, baris lega yang menyala lembut saat disorot; aksi baris (`.row-action`) berupa tombol kecil berbingkai; badge huruf kapital (peran `ink`, aktif krimson, nonaktif abu-abu); pesan status berlatar `ink` dengan ikon centang; tombol sekunder berbingkai 2 px. Halaman Livewire (akun, artikel, produk, layanan) memakai komponen ini tanpa kelas gaya sendiri. **Kolom wajib** ditandai bintang merah (`*`, `brand-600`, disembunyikan dari pembaca layar) di labelnya: beri atribut `required` pada `x-dashboard.field` atau `x-dashboard.select`, atau tambahkan bintangnya sendiri pada label buatan sendiri (login, formulir Contact). Kolom yang wajibnya bersyarat (judul dan slug artikel hanya wajib untuk bahasa yang diisi, deskripsi meta dan isi hanya bila terbit) tidak diberi bintang. **Kolom kata sandi** (`x-dashboard.field type="password"`, dipakai kata sandi awal dan atur ulang di halaman akun, serta halaman login) punya tombol mata untuk melihat atau menyembunyikan kata sandi (`x-dashboard.password-toggle`, JS delegasi di `dashboard.js` yang menerapkan ulang keadaannya setelah Livewire merender ulang kolom).
- Kontras tiap pasangan baru dicek. Teks merah di atas latar `ink` tidak dipakai (label grup memakai putih). Item aktif di sidebar memakai putih di atas krimson.

## Alur

1. Pengguna masuk dan tiba di beranda dashboard areanya.
2. Pemilih bahasa (dropdown di dashboard) mengirim `POST /{area}/locale` dengan `locale` (`en` atau `id`). Nilai lain ditolak. Pengguna yang sudah masuk disimpan ke `users.locale`, dan semua pengunjung disimpan ke sesi.
3. Pengguna dikembalikan ke halaman sebelumnya, dan seluruh halaman kini berbahasa pilihan.

## Aturan keamanan dan kasus tepi

- Formulir bahasa dilindungi CSRF, dibatasi 60 per menit, dan hanya menerima locale dari `config('locales.dashboard')`.
- Pengalihan kembali hanya ke alamat dalam situs yang sama. Bila tidak ada halaman sebelumnya, ke beranda area (atau login area bila tamu).
- Menu dibangun dari daftar item yang tiap itemnya menyebut route dan peran yang boleh melihat. Item untuk route yang belum ada tidak dimasukkan. Menyembunyikan menu bukan pengamanan: akses tetap dijaga middleware dan Policy. Tiap item punya `group` (`menu`, `content`, `users`, atau `support` untuk Tanya Jawab dan Riwayat; "Master" tidak dipakai karena artikel, produk, dan layanan adalah konten landing, label di `dashboard.groups.*`) dan `parent` (opsional: `catalog`, `contact`, `clients`, `qa`, `histories`, tombol dropdown yang menghimpun item sejenis, labelnya di `dashboard.nav.parents.*`) dan `icon` (nama untuk `x-dashboard.icon`, daftar jalurnya di komponen itu). `DashboardMenu::groupsForUser()` mengelompokkan item dan membuang grup kosong. Ikon baru: tambahkan jalurnya di `components/dashboard/icon.blade.php`.
- Semua teks lewat `lang/{en,id}/dashboard.php` dan `__()`. Kunci kedua bahasa harus sama.
- Halaman dashboard `noindex`, dan nama pengguna ditampilkan dengan escape bawaan Blade.

## Struktur kode

- `resources/views/components/dashboard/`: `layout.blade.php` (sidebar yang menjadi laci di ponsel, bilah atas, kontainer isi, tautan lewati-ke-konten), `page-header.blade.php`, `card.blade.php`, `language-dropdown.blade.php`, `user-menu.blade.php`, dan `locale-switcher.blade.php` (tombol berdampingan, dipakai di halaman login).
- `app/Services/Dashboard/DashboardMenu.php`: daftar item menu dan penyaringan per peran, satu-satunya tempat yang bertambah saat fitur baru jadi.
- `app/Http/Controllers/Dashboard/LocaleController.php` (invokable), `app/Http/Requests/Dashboard/UpdateLocaleRequest.php`, dan Action `app/Actions/Users/UpdateLocale.php`.
- Route `routes/app/locale.php`, `routes/portal/locale.php` (halaman login), dan `routes/client/locale.php` (dapat diakses tamu).
- `resources/views/dashboard/home.blade.php` menggantikan `auth/home.blade.php`. `HomeController` kedua area tetap, hanya mengganti view dan menyerahkan area.
- `resources/js/dashboard.js` (menutup dropdown dengan Escape dan klik di luar, serta membuka dan menutup laci sidebar dengan pengurungan fokus) didaftarkan di `vite.config.js`, dan `resources/css/dashboard.css` diperluas.
- `lang/{en,id}/dashboard.php`.

## Langkah dan test

Langkah: teks dan daftar menu, komponen tata letak, pemilih bahasa dan route, halaman beranda, penyesuaian halaman login, test.

Test (feature) yang harus ada:

- Beranda tiap peran menampilkan sapaan dengan nama, peran dalam bahasa aktif, dan daftar kosong. Admin melihat angka akun, staf tidak, customer dan distributor hanya data sendiri dengan tautan ke areanya, teks mengikuti locale, dan jumlah query tidak bertambah saat baris bertambah (`HomeSummaryTest`).
- Bilah atas memuat dropdown pengguna (inisial, email, peran, dan formulir Keluar), dropdown bahasa dengan kedua bahasa dan penanda aktif, dan isi berada dalam kontainer.
- Menu admin, staf, customer, dan distributor memuat hanya item yang diizinkan dan route yang ada. Item aktif bertanda `aria-current="page"`.
- Pemilih bahasa: mengganti ke `id` menyimpan `users.locale` dan sesi untuk pengguna masuk, hanya sesi untuk tamu, menolak `zh` dan nilai tak dikenal, dan mengarahkan kembali.
- Halaman dashboard memakai `<html lang>` sesuai locale, dan teks berganti setelah bahasa diubah.
- Halaman login menampilkan pemilih bahasa dan teksnya ikut berubah untuk tamu. Bahasa yang dipilih sebelum masuk disimpan ke akun, dan masuk tanpa pilihan mempertahankan bahasa tersimpan.
- Kunci `lang/{en,id}/dashboard.php` identik.
- Unit: `DashboardMenu` (penyaringan per peran, item tanpa route diabaikan).

Pemeriksaan manual di browser: sidebar dan bilah atas di desktop, laci sidebar di ponsel (animasi, tutup lewat klik latar dan Escape, fokus), ganti bahasa, keluar, dan keyboard (Tab, Escape).

## Halaman galat

Galat di `/app/*`, `/portal/*`, `/customer/*`, dan `/distributor/*` memakai halaman galat bersama dalam `en` atau `id`. Rancangannya di bagian "Halaman galat" pada [`../../landing/ui/design.md`](../../landing/ui/design.md).

## Ditunda

- Livewire (A1) dan komponen formulir dan tabel.
- Mode gelap, notifikasi, jejak halaman (breadcrumb), pencarian, profil pengguna, dan ganti kata sandi sendiri.
- Grafik dan angka periodik di beranda (misalnya pembelian per bulan).

## Form

Semua form di panel memakai satu pola supaya mudah dipakai pengguna non-IT. Pola ini berlaku untuk semua peran; rincian tata letak form di dokumen fitur mengikuti bagian ini.

| Form | Susunan |
| --- | --- |
| Proses | Info dasar, Langkah proses, Deskripsi, Video, Periksa & simpan |
| Produk | Info dasar, Deskripsi, Dokumen & video, Tautan toko online, Periksa & simpan |
| Riwayat | Info catatan, Cerita & tanya jawab, Berkas, Periksa & simpan |
| Tanya Jawab | Pertanyaan, Jawaban, Gambar, Periksa & simpan |
| Pembelian | Pembeli & tanggal, Produk, Berkas, Periksa & simpan |
| Artikel | Jenis & gambar, Isi tulisan, Mesin pencari & terbit, Periksa & simpan |
| Layanan | Info dasar, Teks layanan, Periksa & simpan |
| Kategori proses, Asisten chat, Jenis riwayat, WhatsApp, Akun | Satu halaman |

- **Form berlangkah:** trait `App\Livewire\Concerns\HasFormSections`. Semua bagian tetap ada di halaman sehingga isian tidak hilang. "Lanjut" hanya memeriksa bagian yang ditinggalkan. Saat menambah, Simpan ada di bagian terakhir; saat mengubah, ada di setiap bagian (di ponsel hanya Batal dan Simpan, pindah bagian lewat nomor di atas). Simpan yang ditolak membuka kesalahan pertama.
- **Komponen** (`resources/views/components/dashboard/form/`): `stepper`, `section`, `errors`, `actions`, `languages`, `textarea`, `choice`, `switch`, `dropzone`, `review`.
- **Tampilan** (kelas `.form-friendly`): kolom berkotak, label biasa, tanda **Wajib** atau **Opsional**, tombol selalu terlihat. Saringan di halaman daftar memakai gaya kolom yang sama.
- **Pengaman:** peringatan sebelum meninggalkan perubahan yang belum disimpan (`data-guard`). Pesan kesalahan hilang begitu isian diperbaiki (`ClearsCorrectedErrors`).
- Teks bersama di `lang/<locale>/forms.php`.
- Customer dan distributor tidak punya form isian data; yang berubah untuk mereka hanya saringan dan tampilan daftar. Halaman login tidak diubah.

