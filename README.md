# Fresh Consultant — WordPress Theme

Tema WordPress kustom untuk **Fresh Consultant** yang dibangun menggunakan pendekatan responsif untuk menampilkan informasi program pelatihan, halaman pendaftaran, serta navigasi *header* dan *footer*.

## Cara Instalasi

1. Salin atau *clone* repositori ini ke folder `wp-content/themes/fresh-consultant` pada instalasi WordPress.
2. Buka **WordPress Admin** → **Appearance** → **Themes**.
3. Aktifkan tema **Fresh Consultant**.
4. Atur **Permalink** ke **Post name** pada **Settings → Permalinks** agar *custom post type* `pelatihan` dan halaman pendaftaran berjalan lancar.
5. Pastikan aset pada folder `assets/css/`, `assets/js/`, dan `assets/images/` (termasuk logo dan aset visual/sertifikasi) tersedia di dalam folder tema.

## Penggunaan AI & Penyesuaian Mandiri

### Bagian yang Dibantu AI
- Penyusunan kerangka *layout* awal dan penataan kelas gaya responsif pada beberapa bagian halaman serta komponen navigasi.
- Penulisan awal struktur *template* WordPress, *custom post type* `pelatihan`, dan skrip interaksi UI (*dropdown* dan menu *mobile*).

### Bagian yang Diperbaiki / Disesuaikan Sendiri
- Penyesuaian struktur *custom post type* `pelatihan` beserta *meta field* dan tampilan detail (`single-pelatihan.php`).
- Penyeragaman tautan *header* dan *footer* (mengarahkan tautan seperti Beranda, Tentang Kami, Artikel, dan Aktivitas ke `home_url('/')` serta tautan kontak ke `#footer-utama`).
- Perapian perilaku *dropdown* ("Program Pelatihan" dan "Pendaftaran Individu"), menu *mobile*, halaman pendaftaran (`page-pendaftaran.php`), dan penempatan aset gambar di `assets/images/`.