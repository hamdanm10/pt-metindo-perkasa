# Nomor WhatsApp yang dinamis (L8)

Tombol WhatsApp di pojok kanan bawah landing, dan halaman Contact (satu pilihan dan satu halaman per nomor), memakai nomor customer service. Nomor itu sekarang **dikelola admin di dashboard**, bukan lagi dari `.env`. Tampilan tombol dan panelnya ada di [`../ui/design.md`](../ui/design.md) (bagian "Tombol WhatsApp dan chat"). Aturan umum ada di `CLAUDE.md`.

## Keputusan

| # | Keputusan | Alasan |
| --- | --- | --- |
| 1 | Nomor disimpan di tabel `whatsapp_agents`: `name`, `slug` (unik), `number` (angka saja, unik), `position`, `is_active` | Admin mengubah nomor tanpa menyentuh server |
| 2 | **Database saja** (keputusan client). `LANDING_WHATSAPP_AGENTS` dan `LANDING_CONTACT_WHATSAPP` dihapus dari `config/landing.php` dan `.env.example`. **Tanpa nomor aktif, tombol WhatsApp tidak tampil** | Satu sumber kebenaran. Tanpa seeder dan tanpa nomor contoh |
| 3 | Admin mengisi **nama** (satu teks untuk semua bahasa, wajib, maks 100 karakter) dan **nomor** | Nama orang atau divisi sama di semua bahasa. Nama bawaan "Customer service" ikut dihapus karena nama sekarang wajib |
| 4 | Nomor ditulis bebas (`+62 812-0000-0001`); spasi, strip, dan tanda plus dibuang dan yang disimpan hanya angka. Harus diawali kode negara tanpa angka nol di depan, 8 sampai 15 angka, dan tidak boleh kembar | Format `wa.me` meminta angka saja; batas panjang mengikuti nomor internasional |
| 5 | **Urutan** diatur admin dengan tombol Naik dan Turun, dan **sakelar aktif** mematikan nomor sementara tanpa menghapusnya. Hanya nomor aktif yang tampil, sesuai urutan. Nomor baru ada di urutan terakhir dan langsung aktif | Keputusan client |
| 6 | **Hanya admin** yang mengelola (`WhatsappAgentPolicy`), di grup Content. Staf, customer, dan distributor mendapat 403 | Konten landing hanya untuk admin |
| 7 | Daftar nomor aktif disimpan di cache (`landing.whatsapp`) dan dibersihkan otomatis lewat event model (`saved` dan `deleted`) setiap nomor berubah | Sesuai aturan cache konten landing |
| 8 | **Setiap nomor aktif adalah satu halaman kontak** di `/{locale}/contact/{slug}`, dan `/{locale}/contact` berisi pilihannya (keputusan client, Des 2026). `slug` dibuat sekali dari nama saat nomor ditambahkan (huruf kecil, tanda hubung; nama tanpa huruf Latin menjadi `contact`; bentrok diberi akhiran `-2`, `-3`) dan **tidak berubah saat nama diganti**, supaya tautan yang sudah dibagikan tetap berlaku. Nomor yang dimatikan atau dihapus menghasilkan 404 | Halaman terpisah per kontak, jumlahnya mengikuti data admin |
| 9 | Tiap nomor punya **teks halaman kontak** opsional (`descriptions`, kolom JSON `locale => teks`, maks 500 karakter per bahasa), misalnya ajakan "Jika ingin mendaftar, hubungi WhatsApp di bawah ini". Diisi admin di formulir nomor dengan tab lima bahasa landing (bahasa kosong tidak disimpan). Tampil di kartu kontak halaman `/contact/{slug}`, di atas nomor dan tombol, dalam bahasa halaman dengan cadangan `en`. Kosong di semua bahasa: tidak ada paragraf. Tidak tampil di daftar `/contact` | Tiap jenis kontak (pemasok, distributor, customer) butuh ajakan yang berbeda |

## Halaman admin

Menu "WhatsApp numbers" / "Nomor WhatsApp" (ikon `phone`) di grup Content.

| Halaman | Alamat | Isi |
| --- | --- | --- |
| Daftar | `/app/whatsapp` | Nama, nomor, status (On/Off), dan aksi: Ubah, Nyalakan/Matikan, Naik, Turun, Hapus (dengan dialog konfirmasi). Tanpa paginasi karena jumlahnya sedikit |
| Tambah | `/app/whatsapp/create` | Nama, nomor, dan teks halaman kontak per bahasa (tab Inggris, Indonesia, Mandarin, Arab, Jepang; dengan penanda bahasa yang terisi) |
| Ubah | `/app/whatsapp/{id}/edit` | Sama. Nomor sendiri tidak dianggap kembar |

## Nomor telepon dan pemilih nomor

Nomor yang sama dipakai sebagai **nomor telepon** di landing. `LANDING_CONTACT_PHONE` dan `landing.contact.phone` dihapus.

- **Telepon:** footer, kartu ajakan, dan halaman Contact menampilkan **semua** nomor aktif (tautan `tel:+<nomor>`, berlabel nama). Halaman Contact berupa **daftar pilihan** dan **satu halaman per nomor** (`/{locale}/contact/{slug}`) (lihat [`../ui/design.md`](../ui/design.md), bagian Halaman Contact), dengan tombol Copy.
- **Pemilih nomor** (`<x-landing.number-picker>`, `resources/js/landing/number-picker.js`): tombol "Enquire on WhatsApp" di detail layanan, serta "Chat on WhatsApp" di hero Contact. Satu nomor: tautan biasa. Dua nomor atau lebih: tombol membuka **dialog** berisi semua nomor (nama, nomor, tombol Chat). Tanpa JavaScript tombol membuka nomor pertama. Tombol "Send on WhatsApp" di formulir halaman kontak mengarah ke nomor kontak itu.
- Teks dialog ada di `lang/<locale>/chat.php` (`whatsapp.*`, `call.*`) dalam lima bahasa.

## Di landing

- `App\Services\Landing\LandingContact::agents()` mengembalikan `{name, slug, number, display, description}` (`description` sudah dipilih untuk bahasa halaman, cadangan `en`, atau null) untuk nomor aktif, dan `find($slug)` mencari satu nomor aktif (tidak ada: 404). Dipakai tombol WhatsApp, panel, halaman Contact (`ContactController::index` untuk daftar, `show` untuk satu kontak), dan `ContactController`.
- Tombol WhatsApp tampil bila ada minimal satu nomor aktif; tombol chat tampil bila bahasa halaman punya pertanyaan ([`../chat/overview.md`](../chat/overview.md)). Tanpa keduanya, `data-widgets` tidak dirender.

## Pengujian

`tests/Feature/Whatsapp/WhatsappAgentTest.php`: akses per peran, menyimpan angka saja di urutan terakhir, validasi (nama wajib, format, kembar), mengubah dengan nomor sendiri, naik-turun dan nyala-mati, hapus, staf ditolak di komponen, tombol di landing mengikuti aksi admin (tampil, mati, hapus), jumlah query daftar tetap, dan teks tersedia di en dan id. `tests/Feature/Landing/NumberPickerTest.php` (semua nomor di tombol dan telepon, satu nomor, tanpa nomor, lima bahasa, jumlah query), `ContactWidgetsTest.php` dan `ContactPageTest.php` untuk urutan, cache, daftar pilihan, halaman per kontak (isi, 404, lima bahasa, jumlah query), serta `WhatsappAgentTest` untuk pembuatan dan kestabilan slug dan penyimpanan teks per bahasa (dipangkas, kosong dibuang, batas 500, bahasa tak dikenal diabaikan).

## Ditunda

- Nama per bahasa dan keterangan jam layanan per nomor.
- Pesan sapaan per nomor (sekarang satu sapaan untuk semua: `chat.whatsapp.message`).
- Memigrasikan nomor dari `.env` lama: tidak ada otomatisasi, admin memasukkannya sekali lewat dashboard.

Tata letak form fitur ini mengikuti pola form dashboard: [`../../shared/dashboard/overview.md`](../../shared/dashboard/overview.md), bagian "Form".
