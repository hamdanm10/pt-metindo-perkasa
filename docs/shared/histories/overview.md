# Riwayat (D5)

Catatan kronologis tentang satu customer atau distributor: kunjungan, kekurangan produk, dan hal lain yang perlu diingat. Tiap catatan punya judul, deskripsi, tanggal, daftar pertanyaan dan jawaban, serta berkas (gambar, PDF, Word, Excel, video). **Admin dan staf** menulisnya di dashboard `/app`, dan **customer atau distributor hanya membaca dan mengunduh berkas catatan miliknya sendiri** di areanya. Di antarmuka namanya "History" (Indonesia: "Riwayat"); di kode `histories`. Status fase di [`../implementation-plan.md`](../implementation-plan.md). Polanya sama dengan [Catatan Pembelian](../purchases/overview.md) dan [Tanya Jawab](../inquiries/overview.md): bedanya catatan ini sebuah jurnal kejadian, bukan arsip pertanyaan masuk atau pembelian.

## Keputusan

| # | Keputusan | Alasan |
| --- | --- | --- |
| 1 | Nama: `History` (tabel `histories`), label "History" / "Riwayat" | Kata "historical" dari client. "Log" dihindari karena terkesan catatan otomatis sistem, padahal ini ditulis manual |
| 2 | **Halaman customer dan distributor dipisah**, seperti Tanya Jawab dan Pembelian. Pemilik catatan (`customer_id`) adalah akun berperan `customer` atau `distributor`. Dikelola di `/app/customer-histories` dan `/app/distributor-histories`, masing-masing dengan menu, judul, daftar, dan pilihan pemilik sendiri. Membuka catatan lewat halaman kind lain memberi 404, dan pemilik di formulir harus berperan sesuai halaman | Keputusan client |
| 3 | **Customer dan distributor hanya baca.** Di `/customer/histories` dan `/distributor/histories` mereka hanya melihat catatan dengan `customer_id` miliknya dan mengunduh berkasnya. Catatan orang lain dijawab **404** (bukan 403). Nama penulis dan tombol ubah atau hapus tidak tampil | Keputusan client |
| 4 | Admin dan staf **melihat semua** catatan. **Admin mengubah dan menghapus semua. Staf hanya yang ia buat sendiri** (`created_by`); catatan staf lain, atau yang `created_by`-nya kosong (penulisnya dihapus), tidak bisa diubah staf | Keputusan client: staf melihat semuanya, tetapi hanya sebagian yang bisa diubah |
| 5 | **Jenis catatan** adalah **data master di database** (tabel `history_types`, model `HistoryType`), diisi awal lewat seeder `HistoryTypeSeeder` dan **dikelola admin di dashboard** (keputusan 10): `visit` (Kunjungan), `product_shortcoming` (Kekurangan produk), `other` (Lainnya). Wajib dipilih lewat **dropdown pencarian** (komponen `Lookup`, sumber `history_type`: mencari di nama Inggris dan Indonesia tanpa membedakan huruf, urutan mengikuti urutan admin, nama tampil dalam bahasa dashboard), dan daftar bisa disaring per jenis dengan dropdown yang sama (pilihan "All types" menghapus saringan). Dropdown jenis boleh dipakai semua peran yang masuk, karena jenis bukan data sensitif. Nama tiap jenis disimpan per bahasa dashboard (`names`: `en`, `id`; cadangan `en`, lalu `key`). Jenis yang sudah dipakai catatan tidak bisa dihapus (kunci asing tanpa hapus berantai) | Keputusan client: master di database lewat seed, lalu bisa diubah di admin |
| 10 | **Admin mengelola jenis** di `/app/history-types` (hanya admin; staf, customer, dan distributor mendapat 403): tambah, ubah nama, urutan (tombol Naik dan Turun), dan hapus. Nama Inggris wajib (maks 100), nama Indonesia opsional (tanpa itu nama Inggris tampil). `key` dibuat sekali dari nama Inggris saat jenis ditambahkan (huruf kecil dengan garis bawah; bentrok diberi akhiran `_2`; nama tanpa huruf Latin menjadi `type`) dan **tidak berubah saat nama diganti**. **Jenis yang masih dipakai catatan tidak bisa dihapus**: muncul pesan dan jenisnya tetap. Daftar menampilkan jumlah catatan per jenis | Keputusan client: jenis bisa diubah di admin. Mengubah nama tidak memutus catatan lama karena catatan menunjuk ke id |
| 6 | Isi: `title` (wajib, maks 255), `description` (opsional, teks biasa maks 5000), `occurred_at` (tanggal kejadian, wajib, tidak boleh di masa depan), dan tautan **opsional** ke produk (`product_id`) dan layanan (`service_id`). Bila produk atau layanan dihapus, tautan jadi kosong dan catatan tetap ada | Judul dan deskripsi dari client. Tautan memudahkan melacak "kekurangan produk" |
| 7 | **Pertanyaan dan jawaban**: nol sampai 20 pasang per catatan (`history_questions`), pertanyaan maks 2000 dan jawaban maks 5000 karakter, teks biasa. Pasangan yang ditambahkan wajib terisi keduanya. Saat disimpan, pasangan lama diganti seluruhnya | Seperti Tanya Jawab, tetapi bisa banyak pasang dalam satu catatan |
| 8 | Berkas: maksimal **10 per catatan**. Tipe: gambar (JPG, PNG, WebP), PDF, Word (DOC, DOCX), Excel (XLS, XLSX), dan video (MP4, WebM, MOV). **Video maks 50 MB, berkas lain maks 10 MB**. Disimpan di disk **privat** (`local`, `storage/app/private/histories`) dengan nama acak. Nama asli (dibersihkan) hanya untuk tampilan dan nama unduhan. Dilayani lewat route yang memeriksa login dan Policy, **sebagai unduhan** | Permintaan client: gambar, PDF, Word, Excel, dan video. Isinya bisa sensitif, jadi tidak boleh lewat URL publik |
| 9 | Teks bahasa Inggris dan Indonesia saja (`lang/{en,id}/histories.php`), isi catatan satu bahasa | Dashboard dua bahasa, isi catatan arsip internal |

## Data

- `history_types`: `key` (unik, nilai tetap seperti `visit`), `names` (JSON `{en, id}`), `position` (urutan di dropdown dan saringan), cap waktu. Index: `key` (unik) dan `position`.
- `histories`: `customer_id` (wajib, relasi ke `users`, tanpa hapus berantai), `history_type_id` (wajib, relasi ke `history_types`, tanpa hapus berantai), `title`, `description` (text, nullable), `occurred_at` (date), `product_id` dan `service_id` (nullable, `nullOnDelete`), `created_by` (`nullOnDelete`), cap waktu. Index: gabungan `customer_id, occurred_at`, gabungan `history_type_id, occurred_at`, `occurred_at`, `title`, `product_id`, `service_id`, `created_by`.
- `history_questions`: `history_id` (`cascadeOnDelete`, index), `question`, `answer`. Urutan mengikuti id.
- `history_files`: `history_id` (`cascadeOnDelete`, index), `path`, `name` (nama asli), `mime_type`, `size` (byte), cap waktu. Urutan mengikuti id.

## Menjalankan seeder

Seeder hanya mengisi jenis catatan dan aman dijalankan berulang (jenis yang sudah ada, menurut `key`, tidak ditimpa, jadi nama yang diubah di database tetap). Jalankan satu kali setelah `php artisan migrate`, di lokal maupun di server (sesudah itu jenis dikelola dari dashboard):

```
php artisan db:seed --class=HistoryTypeSeeder
```

Sengaja tidak lewat `php artisan db:seed` biasa, karena `DatabaseSeeder` bawaan juga membuat akun contoh. Tanpa seeder, dropdown jenis di formulir kosong dan catatan tidak bisa dibuat.

## Halaman

| Halaman | Alamat | Isi |
| --- | --- | --- |
| Daftar | `/app/customer-histories`, `/app/distributor-histories` | Judul, pemilik, jenis (lencana), tanggal, jumlah pertanyaan dan berkas, ditambah oleh. Pencarian di judul, deskripsi, dan nama pemilik (tanpa membedakan huruf), saringan jenis dan pemilik, terbaru dulu, 15 per halaman. Tombol Edit dan Delete muncul sesuai Policy |
| Baca | `/app/customer-histories/{id}`, `/app/distributor-histories/{id}` | Jenis, pemilik, produk dan layanan terkait, deskripsi, daftar pertanyaan dan jawaban, daftar berkas dengan tombol unduh, penulisnya |
| Tambah | `/app/customer-histories/create`, `/app/distributor-histories/create` | Customer atau Distributor\*, jenis\* (dropdown pencarian), tanggal\* (awalnya hari ini), judul\*, deskripsi, produk dan layanan terkait, pertanyaan dan jawaban (tambah dan hapus pasangan), unggah banyak berkas |
| Ubah | `/app/customer-histories/{id}/edit`, `/app/distributor-histories/{id}/edit` | Sama dengan Tambah. Berkas tersimpan bisa ditandai untuk dihapus (bisa dibatalkan sebelum simpan), berkas baru bisa ditarik sebelum simpan |
| Daftar dan baca (akun) | `/customer/histories`, `/customer/histories/{id}`, `/distributor/histories`, `/distributor/histories/{id}` | Seperti daftar dan baca staf, tanpa kolom pemilik, saringan pemilik, penulis, dan tombol ubah atau hapus. Catatan orang lain: 404 |
| Jenis (admin) | `/app/history-types`, `/app/history-types/create`, `/app/history-types/{id}/edit` | Daftar (nama Inggris dan Indonesia, jumlah catatan, Ubah, Naik, Turun, Hapus dengan dialog konfirmasi) dan formulir dua nama. Tanpa paginasi karena jumlahnya sedikit |
| Berkas | `/app/history-files/{id}`, `/customer/history-files/{id}`, `/distributor/history-files/{id}` | Mengirim berkas sebagai unduhan. Guest diarahkan ke login, peran yang salah mendapat 403, berkas milik orang lain 404 |

- Hapus lewat dialog konfirmasi situs. Menghapus catatan ikut menghapus berkasnya dari disk.
- Menu: grup "Support" / "Bantuan", dropdown "History" / "Riwayat" (ikon `clock`) berisi "Customer history" dan "Distributor history" untuk admin dan staf, ditambah "History types" / "Jenis riwayat" untuk admin saja. Customer dan distributor mendapat satu item "History" / "Riwayat" di grup yang sama.
- Teks di `lang/{en,id}/histories.php`, `lang/{en,id}/history_types.php` (halaman jenis), `dashboard.nav.history_types`, (judul dan label per kind di `kinds`, nama jenis di `types`), `dashboard.nav.histories`, `dashboard.nav.customer_histories`, `dashboard.nav.distributor_histories`, dan `dashboard.nav.parents.histories`.

## Struktur kode

- Model `History`, `HistoryQuestion`, `HistoryFile`, `HistoryType` (master jenis), `HistoryPolicy`, `HistoryTypePolicy` (admin saja). Seeder `database/seeders/HistoryTypeSeeder.php`.
- Action di `app/Actions/Histories/`: `ListHistories`, `HistoryTypes/SaveHistoryType`, `MoveHistoryType`, `DeleteHistoryType`, `SaveHistory` (menyimpan catatan, mengganti pasangan pertanyaan, dan menambah dan menghapus berkas dalam satu transaksi; berkas baru dibersihkan bila gagal, berkas lama dihapus setelah berhasil), `DeleteHistory`. Service `HistoryFileStore` (tipe dan batas ukuran berkas).
- Livewire di `app/Livewire/Histories/` (`Index`, `Show`, `Editor`; trait `ScopesHistoryKind` mengambil `kind` dari route) dan form `app/Livewire/Forms/HistoryForm.php`. `Index` dan `Show` dipakai kedua area, `Editor` hanya area staf. `HistoryFileController` melayani unduhan untuk ketiga area. Route staf di `routes/app/histories.php` (`role:admin,staff`; satu set komponen didaftarkan dua kali dengan default `kind`) dan route akun di `routes/client/histories.php` (dimuat untuk area `customer` dan `distributor`).
- Pemilih pemilik, jenis, produk, dan layanan memakai dropdown pencarian `Lookup`.
- Daftar memuat relasi (`customer`, `creator`) dan `withCount('questions', 'files')` di Action, jadi jumlah query tidak naik bersama jumlah baris.

## Aturan keamanan dan kasus tepi

- Pembatasan per pemilik ada di tiga tempat yang sama-sama memakai `HistoryPolicy::view`: kueri daftar (`ListHistories` menambahkan `customer_id` untuk akun dan mengabaikan saringan pemilik yang dikirimnya), halaman baca, dan route berkas.
- Setiap aksi Livewire memanggil `authorize`. Id catatan di komponen dikunci (`#[Locked]`). Id berkas yang dikirim untuk dihapus hanya berlaku bila milik catatan itu.
- `customer_id` harus akun berperan sesuai halaman. Admin dan staf pemilik boleh memindahkan catatan ke akun lain saat mengubah.
- Batas 10 berkas dihitung dari berkas tersimpan yang tidak ditandai hapus ditambah berkas baru, baik saat memilih berkas maupun saat menyimpan.
- Berkas tidak pernah ada di disk publik, dan nama asli tidak dipakai sebagai jalur penyimpanan. Unduhan memakai `X-Content-Type-Options: nosniff`.
- **Server:** unggahan video 50 MB memerlukan `upload_max_filesize` dan `post_max_size` PHP sebesar itu atau lebih, dan batas `client_max_body_size` bila memakai Nginx. Livewire sudah mengizinkan 50 MB (`config/livewire.php`, sama dengan video proses).

## Ditunda

- Pratinjau di halaman (gambar dan video diputar langsung): sekarang semua berkas diunduh.
- Isian jawaban berformat (rich text), urutan pasangan yang bisa diatur, keterangan per berkas, pencarian di isi pertanyaan, dan ringkasan di beranda dashboard.

## Test

`tests/Feature/Histories/HistoryTypeTest.php` (akses hanya admin, tambah dengan key dari nama, akhiran bentrok, validasi, ubah tanpa mengganti key, urutan, hapus yang dipakai ditolak, jumlah query tetap, menu, dan teks dua bahasa) dan `tests/Feature/Histories/HistoryTest.php`: akses per peran, seeder dan master jenis (idempoten, nama per bahasa dengan cadangan, jenis baru tampil berurutan, jenis terpakai tidak bisa dihapus), matriks Policy (staf hanya miliknya, admin semua, akun membaca miliknya), membuat dan mengubah (jenis, tautan produk dan layanan, penggantian pasangan pertanyaan), validasi (jenis, tanggal, panjang, pasangan wajib lengkap, batas 20), pemisahan halaman customer dan distributor, berkas (semua tipe tersimpan privat dengan nama acak, tipe dan batas ukuran 10 MB dan 50 MB untuk video, batas 10, menghapus dan membatalkan), unduhan per peran, pencarian dan saringan jenis, `nullOnDelete` produk dan layanan, halaman akun (hanya miliknya, 404 untuk orang lain, tanpa data staf), jumlah query tetap, menu, dan teks dua bahasa.

Tata letak form fitur ini mengikuti pola form dashboard: [`../dashboard/overview.md`](../dashboard/overview.md), bagian "Form".
