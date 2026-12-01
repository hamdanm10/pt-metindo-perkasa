# Prasyarat Lingkungan

Yang perlu ada sebelum mengerjakan proyek ini di mesin baru. Aturan kerja ada di [`CLAUDE.md`](../CLAUDE.md) (`AGENTS.md` adalah symlink ke berkas yang sama).

Pastikan PHP dan Composer tersedia:

```sh
php -v
composer -V
```

Jika salah satu perintah tidak tersedia, deteksi sistem operasi pengguna lalu instal prasyarat dengan perintah yang sesuai:

macOS:

```sh
/bin/bash -c "$(curl -fsSL https://php.new/install/mac/8.5)"
```

Windows PowerShell:

```powershell
Set-ExecutionPolicy Bypass -Scope Process -Force; [System.Net.ServicePointManager]::SecurityProtocol = [System.Net.ServicePointManager]::SecurityProtocol -bor 3072; iex ((New-Object System.Net.WebClient).DownloadString('https://php.new/install/windows/8.5'))
```

Linux:

```sh
/bin/bash -c "$(curl -fsSL https://php.new/install/linux/8.5)"
```

Setelah instalasi, minta pengguna me-restart terminal. Jika agent membutuhkan shell yang sudah di-restart untuk melanjutkan, minta pengguna membuka ulang terminal dan menjalankan kembali prompt awalnya.

## Catatan

- Laravel Boost belum dipakai di proyek ini. Instruksi bootstrap-nya (`composer require laravel/boost` dan `php artisan boost:install`) dihapus dari `CLAUDE.md` karena tidak pernah dijalankan dan menyuruh agent memasangnya di setiap sesi. Pasang hanya bila tim memutuskan memakainya.
- Database pengembangan memakai MariaDB 10.11, versi yang sama dengan hosting produksi (cPanel shared hosting yang tidak mendukung PostgreSQL). Di Lerd: `lerd service preset mariadb --version 10.11`, `lerd service start mariadb-10-11`, lalu `lerd env` di folder proyek (layanan `mariadb-10-11` di `.lerd.yaml`). `lerd env` menulis `DB_CONNECTION=mysql` dan `DB_HOST=lerd-mariadb-10-11`, serta membuat database `pt_metindo_perkasa` dan `pt_metindo_perkasa_testing`. Driver `mysql` dipakai juga di produksi.
- Di produksi, buat database lewat cPanel lalu impor dump SQL lewat phpMyAdmin. Server cPanel memakai charset bawaan latin1, tetapi setiap tabel dibuat dengan `utf8mb4_unicode_ci` sehingga teks Mandarin, Arab, dan Jepang tetap tersimpan benar.
- Database test (`pt_metindo_perkasa_testing`, harus berakhiran `_testing`) dibuat otomatis oleh `lerd env` (atau manual: `create database pt_metindo_perkasa_testing`). `phpunit.xml` sudah memakai MariaDB ini, dan test menolak berjalan di database lain.
- Perintah pemeriksaan: `composer lint` (Pint), `composer analyse` (Larastan level 8), `composer test`, dan `composer check` yang menjalankan ketiganya.
- Batas unggahan PHP harus minimal sekitar 55M supaya video proses (maks 50 MB) bisa diunggah. Bawaan PHP hanya 2M (`upload_max_filesize`) dan 8M (`post_max_size`). Di Lerd, buka komentar dan ubah baris di `~/.local/share/lerd/php/8.5/98-user.ini` menjadi `upload_max_filesize = 64M` dan `post_max_size = 64M`, lalu jalankan `systemctl --user restart lerd-php85-fpm`. Di server produksi, atur nilai yang sama di `php.ini`.
