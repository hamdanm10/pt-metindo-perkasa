# Tanya Jawab (D3)

Arsip pertanyaan yang pernah diajukan customer beserta jawabannya. **Admin dan staf** mencatatnya untuk **satu customer tertentu** (`customer_id`), dan **customer hanya membaca catatan miliknya sendiri** di dashboardnya, supaya tidak menanyakan hal yang sama berulang kali ke PT Metindo Perkasa. Di antarmuka namanya "Questions & Answers" (Indonesia: "Tanya Jawab"); di kode `inquiries`. Status fase di [`../implementation-plan.md`](../implementation-plan.md). Peran dan kebijakan akses umum: [`../auth/overview.md`](../auth/overview.md).

## Keputusan

| # | Keputusan | Alasan |
| --- | --- | --- |
| 1 | Nama: `Inquiry` (tabel `inquiries`), label "Questions & Answers" / "Tanya Jawab" | Bisa dipahami customer, admin, dan staf. "Problem record" kurang pas karena yang dicatat adalah pertanyaan dan jawabannya |
| 2 | Admin dan staf boleh menambah. **Admin mengubah dan menghapus semua catatan. Staf hanya yang ia buat sendiri** (`created_by`). Catatan milik staf lain atau yang `created_by`-nya kosong (penulisnya dihapus) tidak bisa diubah staf | Keputusan client |
| 3 | **Data dipisah per customer.** Tiap catatan wajib punya `customer_id` (akun berperan `customer` atau `distributor`). Customer dan distributor hanya melihat catatan dengan `customer_id` miliknya, di `/customer/inquiries` dan `/distributor/inquiries`, hanya baca. Admin dan staf melihat semua catatan, bisa menyaring per customer. Catatan milik customer lain dijawab **404** (bukan 403) supaya keberadaannya tidak bocor | Keputusan client: customer menemukan jawabannya sendiri tanpa melihat data customer lain |
| 3a | **Halaman customer dan distributor dipisah** (keputusan client). Staf dan admin mengelola catatan customer di `/app/customer-inquiries` dan catatan distributor di `/app/distributor-inquiries`, masing-masing dengan menu, judul, daftar, dan pilihan pemilik sendiri. Membuka catatan lewat halaman kind lain memberi 404, dan pemilik (`customer_id`) di formulir harus berperan sesuai halaman. Di area customer dan di area distributor tetap satu halaman `/customer/inquiries` dan `/distributor/inquiries` karena tiap pengguna hanya melihat miliknya | Customer dan distributor adalah dua kelompok yang ditangani terpisah |
| 4 | Isi satu bahasa, tidak dibuat lima bahasa seperti artikel | Arsip internal untuk pengguna dashboard, bukan konten landing |
| 5 | Tidak tampil di landing dan tidak menyimpan identitas penanya (nama, perusahaan, kontak) | Keputusan client: data kontak sensitif |
| 6 | Tautan ke layanan dan kategori proses **opsional**. Bila layanan atau kategori prosesnya dihapus, tautan jadi kosong dan catatan tetap ada | Tidak kehilangan riwayat |
| 7 | Gambar: maksimal **10 per catatan**, JPG/PNG/WebP, **2 MB per gambar** (sama dengan thumbnail artikel) | Keputusan client |
| 8 | Gambar disimpan di disk **privat** (`local`, `storage/app/private/inquiries`), dikodekan ulang ke WebP dengan nama acak, diperkecil (sisi terpanjang 1600 px, tidak dipotong), lalu dilayani lewat route yang memeriksa login dan peran | Gambar bisa memuat hal yang tidak untuk umum, jadi tidak boleh lewat URL publik |

## Data

- `inquiries`: `customer_id` (wajib, relasi ke `users` berperan customer, tanpa hapus berantai; index gabungan `customer_id, asked_at`), `question` (teks), `answer` (teks berisi HTML hasil rich text yang sudah disanitasi), `asked_at` (tanggal pertanyaan masuk, **opsional**, tanpa nilai awal; bila diisi tidak boleh di masa depan; catatan tanpa tanggal tampil "—" dan diurutkan paling akhir), `service_id` dan `process_category_id` (opsional, `nullOnDelete`), `created_by` (`nullOnDelete`), cap waktu. Index: `asked_at`, `service_id`, `process_category_id`, `created_by`.
- `inquiry_images`: `inquiry_id` (`cascadeOnDelete`, index), `path`, cap waktu. Urutan gambar mengikuti id.
- `question` maks 5000 karakter dan dipangkas spasi. `answer` adalah rich text dengan editor Tiptap yang sama seperti artikel (tebal, miring, judul H2/H3, daftar, kutipan, tautan): formulir mengirim dokumen JSON editor (maks 50000 karakter, wajib berisi teks), lalu `SaveInquiry` mengubahnya lewat `ArticleBody` menjadi HTML yang hanya memuat node dan mark yang diizinkan (skrip dan tautan berbahaya dibuang). Migrasi `convert_inquiry_answers_to_html` mengubah jawaban teks biasa lama menjadi paragraf ber-escape. Pencarian `answer` masih memakai `like` pada HTML.

## Halaman

| Halaman | Alamat | Isi |
| --- | --- | --- |
| Daftar | `/app/customer-inquiries`, `/app/distributor-inquiries`, `/customer/inquiries` dan `/distributor/inquiries` | Pertanyaan (cuplikan), layanan atau kategori proses terkait, tanggal, jumlah gambar. Pencarian di pertanyaan dan jawaban (tanpa membedakan huruf), saringan layanan dan kategori proses, urutan terbaru dulu, 15 per halaman. Customer hanya mendapat catatan miliknya. Staf mendapat kolom "Customer" dan "Added by", serta saringan per customer (customer tidak melihat keduanya). Tombol Edit dan Delete muncul sesuai Policy |
| Baca | `/app/customer-inquiries/{id}`, `/app/distributor-inquiries/{id}`, `/customer/inquiries/{id}` dan `/distributor/inquiries/{id}` | Pertanyaan, jawaban (rich text, ditampilkan sebagai HTML), tautan layanan dan kategori proses, galeri gambar (klik membuka gambar penuh di tab baru). Nama customer dan nama penulis hanya untuk staf. Catatan customer lain: 404 |
| Tambah | `/app/customer-inquiries/create`, `/app/distributor-inquiries/create` | Customer atau Distributor\* (pilihan akun sesuai halaman), pertanyaan\*, jawaban\*, tanggal ditanyakan (opsional), layanan, kategori proses, unggah banyak gambar |
| Ubah | `/app/customer-inquiries/{id}/edit`, `/app/distributor-inquiries/{id}/edit` | Sama dengan Tambah. Gambar tersimpan bisa ditandai untuk dihapus (bisa dibatalkan sebelum simpan), gambar baru bisa ditarik sebelum simpan |
| Gambar | `/app/inquiry-images/{id}`, `/customer/inquiry-images/{id}`, `/distributor/inquiry-images/{id}` | Mengirim gambar dari disk privat. Guest diarahkan ke login, peran yang salah mendapat 403, gambar milik customer lain 404 |

- Hapus lewat dialog konfirmasi situs. Menghapus catatan ikut menghapus berkas gambarnya.
- Menu: grup "Support" / "Bantuan", item "Questions & Answers" / "Tanya Jawab" (ikon `chat`) untuk admin, staf, customer, dan distributor.
- Teks di `lang/{en,id}/inquiries.php`, `dashboard.nav.customer_inquiries`, `dashboard.nav.distributor_inquiries`, dan `dashboard.groups.support`. Kolom pertanyaan dan jawaban tanpa placeholder.

## Struktur kode

- Model `Inquiry`, `InquiryImage`. `InquiryPolicy`. `Role::area()` (`app`, `customer`, atau `distributor`) dipakai komponen yang dibagi dua area.
- Action di `app/Actions/Inquiries/`: `ListInquiries`, `SaveInquiry` (menyimpan catatan, menambah dan menghapus gambar dalam satu transaksi; berkas baru dibersihkan bila gagal, berkas lama dihapus setelah berhasil), `DeleteInquiry`. Service `InquiryImageStore`.
- Pilihan customer, layanan, dan kategori proses (di form dan saringan daftar) memakai dropdown pencarian `Lookup` (lihat [`../dashboard/overview.md`](../dashboard/overview.md)), jadi daftar penuh tidak ikut dimuat.
- Livewire di `app/Livewire/Inquiries/`: `Index` dan `Show` dipakai kedua area, `Editor` hanya area staf. Form `app/Livewire/Forms/InquiryForm.php`.
- `InquiryImageController` (satu, dipakai ketiga area; di luar folder per area karena dibagi). Route: `routes/app/inquiries.php` (`role:admin,staff`; satu set komponen `Index`, `Show`, `Editor` didaftarkan dua kali dengan default `kind` `customer` atau `distributor`, seperti halaman akun; trait `ScopesInquiryKind`) dan `routes/client/inquiries.php` (dimuat untuk area `customer` dan `distributor`, dijaga `role:customer` atau `role:distributor`).
- Daftar memuat relasi (`service`, `processCategory`, `creator`) dan `withCount('images')` di Action, jadi jumlah query tidak naik bersama jumlah baris.

## Aturan keamanan dan kasus tepi

- Pembatasan per customer ada di tiga tempat yang sama-sama memakai `InquiryPolicy::view`: kueri daftar (`ListInquiries` menambahkan `customer_id` untuk customer), halaman baca, dan route gambar. Saringan `customer` yang dikirim customer diabaikan.
- `customer_id` harus akun berperan `customer` atau `distributor`. Akun staf atau id yang tidak ada ditolak. Admin dan staf boleh memindahkan catatan ke customer lain saat mengubah.
- Setiap aksi Livewire memanggil `authorize`. Id catatan di komponen dikunci (`#[Locked]`). Id gambar yang dikirim untuk dihapus hanya berlaku bila milik catatan itu.
- Batas 10 gambar dihitung dari gambar tersimpan yang tidak ditandai hapus ditambah gambar baru, baik saat memilih berkas maupun saat menyimpan.
- Nama berkas dan metadata asli tidak disimpan. Gambar tidak pernah ada di disk publik.

## Ditunda

- Membuat akun customer dari form ini.
- Urutan gambar yang bisa diatur, keterangan per gambar, kategori atau tag, lampiran selain gambar, pencarian teks penuh, penandaan "dibaca customer", dan tampil di landing (FAQ publik).

## Test

`tests/Feature/Inquiries/InquiryTest.php`: akses per peran dan area, matriks Policy, pemisahan data per customer (daftar, baca, gambar, saringan), `customer_id` wajib dan harus akun customer, membuat dan mengubah (termasuk batas staf), validasi, gambar (tersimpan privat sebagai WebP, tipe dan ukuran, batas 10, menghapus dan membatalkan), pelayanan gambar per peran, pencarian dan saringan, `nullOnDelete`, jumlah query tetap, menu, dan teks dua bahasa.

Tata letak form fitur ini mengikuti pola form dashboard: [`../dashboard/overview.md`](../dashboard/overview.md), bagian "Form".
