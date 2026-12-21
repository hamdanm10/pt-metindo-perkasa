# Landing Page

Landing page publik PT Metindo Perkasa (electroplating, metal finishing, dan pemasok bahan kimia plating) dalam lima bahasa: `en`, `id`, `zh`, `ar`, `ja`. Dikerjakan berurutan, satu fase satu branch dari `development`, mengikuti `CLAUDE.md`. Status keseluruhan: **rencana, belum ada kode**.

## Acuan

- **Bagian dan fitur** mengikuti prototipe `http://103.125.180.65/~wwwmetin/en/homepage-2`. Tampilan dan UX **dirancang ulang**: prototipe hanya acuan isi dan fungsi, bukan visual. Desain ada di [`ui/design.md`](ui/design.md) dan [`../shared/design-system/overview.md`](../shared/design-system/overview.md).
- Urutan fase sengaja menaruh **tampilan lebih dulu** (L1 sampai L3, konten statis), supaya hasilnya bisa dilihat dan dinilai sebelum konten dipindah ke database (L4).

## Susunan halaman (dari prototipe)

Beranda: hero, video pengantar ("See how we work"), pendekatan, katalog kategori bahan kimia (produk dengan TDS dan harga "Request to admin", serta proses), layanan (Electroplating Service, Chemical Supply, Technical Consultation), klien dan mitra, artikel, ajakan menghubungi, dan footer.

Halaman lain: About Us, Processes (di prototipe Products), Services, Articles (dan detail artikel), Contact, dan halaman detail per proses (`/process/<proses>`; langkah dan bahan baru ada untuk Alkaline Zinc, lihat [`pages/overview.md`](pages/overview.md)).

## Fase

| Fase | Fitur | Dokumen | Branch | Status |
| --- | --- | --- | --- | --- |
| L1 | Kerangka landing: layout, navigasi, footer, locale (awalan URL, 5 bahasa, RTL), token tema dan font | [`foundation/overview.md`](foundation/overview.md) | `feat/landing-foundation` | Selesai, ter-merge ke `development` |
| L2 | Beranda statis lengkap: semua bagian, aset vektor Recraft, layar intro | [`home/overview.md`](home/overview.md) | `feat/landing-home` | Selesai, ter-merge ke `development` |
| L3 | Halaman dalam statis: About Us, Processes (indeks dan kategori), Services, Articles (daftar dan detail), Contact | [`pages/overview.md`](pages/overview.md) | `feat/landing-pages` | Selesai, ter-merge ke `development` |
| L3b | Redesign landing mengikuti newengen.com: palet sama, logo monogram baru, favicon baru, gerak disederhanakan | [`ui/direction.md`](ui/direction.md), [`ui/design.md`](ui/design.md) | `feat/landing-redesign` | Selesai di kode, menunggu tinjauan |
| L4 | Konten dinamis di database dan pengelolaannya oleh admin di dashboard (kategori proses, proses, langkah, produk, layanan, klien, mitra, video; kategori proses, proses, dan produk dirancang di [`../roles/admin/process-content/overview.md`](../roles/admin/process-content/overview.md)), termasuk halaman detail proses. Artikel dikerjakan lebih dulu di A2 ([`../roles/admin/articles/overview.md`](../roles/admin/articles/overview.md)) | belum ditulis | `feat/landing-content` | Rencana. Butuh login dan dashboard admin lebih dulu |
| L5 | Permintaan harga, unduhan TDS, dan formulir kontak | belum ditulis | belum ditentukan | Belum diputuskan |
| L6 | SEO dan performa: `hreflang`, sitemap, meta per bahasa, ukur Lighthouse (termasuk dampak layar intro) | belum ditulis | `feat/landing-seo` | Rencana |
| L7 | Chat berbasis aturan yang dinamis: pertanyaan, jawaban, dan pertanyaan lanjutan bersarang ditulis admin per bahasa | [`chat/overview.md`](chat/overview.md) | `feat/dynamic-chat` | Selesai di kode, menunggu tinjauan |
| L8 | Nomor WhatsApp yang dinamis: dikelola admin (nama, nomor, urutan, aktif atau nonaktif), menggantikan `.env` | [`whatsapp/overview.md`](whatsapp/overview.md) | `feat/dynamic-whatsapp` | Selesai di kode, menunggu tinjauan |
| L9 | Konten landing yang dinamis: semua teks, foto, dan daftar landing dikelola admin per bahasa, per halaman landing. Landing hanya menampilkan isi database (tanpa cadangan), semua isian wajib, dan data awal dimasukkan oleh seeder | [`content/overview.md`](content/overview.md) | `feat/landing-content-*`, `refactor/landing-content-required` | Selesai di kode, menunggu tinjauan |

Dokumen fitur ditulis **sebelum** kodenya tiap fase, lalu baris tabel ini diubah menjadi tautan.

## Keputusan

| # | Keputusan | Nilai |
| --- | --- | --- |
| 1 | Acuan bagian dan fitur | Prototipe `homepage-2`. Tampilan dirancang ulang |
| 2 | Isi awal | Teks statis di `lang/<locale>` dalam lima bahasa (L1 sampai L3), lalu dipindah ke database di L4 |
| 3 | Penanganan locale | Awalan URL, locale bawaan `en`, tanpa deteksi bahasa browser |
| 4 | Pengelola konten | Hanya `admin` |

## Belum diputuskan

- **Harga "Request to admin":** apakah harga memang tidak ditampilkan, dan lewat mana pengunjung mengirim permintaan (formulir, WhatsApp, atau email). Apakah permintaan disimpan di database dan dilihat admin.
- **TDS:** berkas PDF yang diunduh langsung atau lewat permintaan.

Keduanya menentukan isi L5. L1 sampai L4 tidak bergantung padanya. Widget chat sudah diputuskan: chat berbasis aturan yang dinamis (L7) berdampingan dengan tombol WhatsApp.

## Di luar lingkup

Dashboard dan area customer ada di indeks perannya masing-masing. Fase L4 bergantung pada fase login dan dashboard admin di `docs/roles/admin/` (indeksnya dibuat saat fitur admin pertama dirancang).
