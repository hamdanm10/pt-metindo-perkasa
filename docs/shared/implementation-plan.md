# Fondasi Dashboard (Lintas Peran)

Fondasi yang dipakai admin, staf, customer, dan distributor: infrastruktur pemeriksaan kode, akun dan login, serta kerangka dashboard. Dikerjakan berurutan, satu fase satu branch dari `development`, mengikuti `CLAUDE.md`. Fitur khusus peran ada di indeks perannya.

## Fase

| Fase | Fitur | Dokumen | Branch | Status |
| --- | --- | --- | --- | --- |
| D0 | Infrastruktur: test di MariaDB 10.11 (awalnya PostgreSQL, dipindah ke MariaDB di `refactor/mariadb-migration` karena hosting cPanel tidak mendukung PostgreSQL), pengaman database, Larastan level 8, dan `composer check` | bagian Testing dan Tooling di [`../../CLAUDE.md`](../../CLAUDE.md) dan [`../setup.md`](../setup.md) | `build/postgres-testing` | Selesai, ter-merge ke `development` |
| D1 | Fondasi akun: peran, login `/app/login` dan `/portal/login` (login customer dan distributor disatukan), middleware per peran, perintah admin pertama | [`auth/overview.md`](auth/overview.md) | `feat/auth-foundation` | Selesai, ter-merge ke `development` |
| D2 | Kerangka dashboard: tata letak, menu per peran, pemilih bahasa (`en` dan `id`), halaman beranda, dan desain dasar | [`dashboard/overview.md`](dashboard/overview.md) | `feat/dashboard-shell` | Selesai, ter-merge ke `development` |
| D3 | Tanya Jawab: arsip pertanyaan customer dan jawabannya. Admin dan staf mencatat (staf hanya mengubah dan menghapus miliknya), customer hanya membaca; layanan atau kategori proses terkait opsional, hingga 10 gambar | [`inquiries/overview.md`](inquiries/overview.md) | `feat/inquiries` | Selesai di kode, menunggu tinjauan |
| D4 | Catatan Pembelian: arsip pembelian customer dan distributor di dua halaman terpisah (pembeli, produk dan jumlah, berkas unggahan). Admin dan staf mencatat dan melihat semua (staf hanya mengubah dan menghapus miliknya). Customer dan distributor hanya membaca dan mengunduh berkas miliknya sendiri | [`purchases/overview.md`](purchases/overview.md) | `feat/purchase-records` | Selesai di kode, menunggu tinjauan |
| D5 | Riwayat: catatan kronologis customer dan distributor di dua halaman terpisah (kunjungan, kekurangan produk, dan lainnya; judul, deskripsi, tanggal, pertanyaan dan jawaban, berkas gambar, PDF, Word, Excel, dan video). Admin dan staf mencatat dan melihat semua (staf hanya mengubah dan menghapus miliknya). Customer dan distributor hanya membaca dan mengunduh berkas miliknya sendiri | [`histories/overview.md`](histories/overview.md) | `feat/history-records` | Selesai di kode, menunggu tinjauan |

## Keputusan

| # | Keputusan | Nilai |
| --- | --- | --- |
| 1 | Akun | Dibuat oleh admin, tanpa pendaftaran mandiri |
| 2 | Antarmuka admin dan staf | Livewire, dipasang saat fitur interaktif pertama (A1). Kerangka D2 memakai Blade biasa dan siap dipakai halaman Livewire. Halaman login tetap Blade |
| 3 | Peran | `admin`, `staff`, `customer`, `distributor` dalam satu tabel `users` |
| 4 | Desain dashboard | Dibahas di D2, setelah desain landing dianggap cukup |

## Belum diputuskan

- **Fitur tiap peran.** Apa yang dikerjakan admin, staf, dan customer di dashboard menyusul dan dirancang per fitur. Indeks tiap peran dibuat saat fitur pertamanya dirancang.
- **Kata sandi:** apakah pengguna kelak mengganti kata sandinya sendiri atau mengaturnya ulang lewat email.
