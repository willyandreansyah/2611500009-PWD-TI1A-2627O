# pertemuan-13

Pada P13, yang saya lakukan adalah:

## B.1 Pemeriksaan Artefak Baseline P12
- Direktori sumber: `pertemuan-12/`
- Status aplikasi: Dapat dijalankan
- Tampilan profil dan navigasi: Berfungsi
- Formulir Kontak: Dapat ditampilkan
- Fitur READ: Data kontak berhasil ditampilkan
- Fitur CREATE: Data kontak baru berhasil disimpan
Catatan hasil pemeriksaan:
Aplikasi P12 dapat dijalankan melalui localhost. Data kontak dari tabel `tbl_kontak_2611500009` berhasil
ditampilkan. Formulir tambah juga dapat digunakan untuk menyimpan data kontak baru.
Status pemeriksaan: Berhasil
Catatan kendala: Tidak ada
pertemuan - 13 \ README.md.
## B.2 Pemeriksaan Struktur Direktori dan Lingkungan Pengembangan

**Lokasi direktori proyek:**

`D:\laragon\www\PWD\2627o\ti1a\2611500009-PWD-TI1A-2627O\pertemuan-13`

**Hasil pemeriksaan struktur direktori:**

- `index.php`: Sesuai
- `fungsi.php`: Tersedia
- `koneksi.php`: Tersedia
- `script.js`: Tersedia
- `style.css`: Tersedia
- `README.md`: Tersedia
- `db_pwd_nim.sql`: Tersedia
- Direktori `img/` dan berkas `foto-profil.jpg`: Tersedia

**Hasil pemeriksaan layanan:**

- Apache: Berjalan
- MySQL: berjalan

**Alamat aplikasi P13:**

`http://localhost/PWD/2627o/ti1a/2611500009-PWD-TI1A-2627O/pertemuan-13/`

**Hasil pengujian aplikasi:**

- Halaman utama: Dapat diakses
- Tampilan profil dan navigasi: Sesuai
- Formulir Kontak: Dapat ditampilkan
- Penyajian data kontak: Data berhasil ditampilkan

**Catatan hasil pemeriksaan:**

- Aplikasi P13 dapat dijalankan melalui localhost. Data kontak dari tabel `tbl_kontak_2611500009` berhasil
ditampilkan. Formulir tambah juga dapat digunakan untuk menyimpan data kontak baru.

**Status pemeriksaan:**

- Berhasil

**Catatan kendala:**

- Tidak ada

## B.3 Pemeriksaan Basis Data dan Tabel Kontak
- Nama basis data: `db_pwd_2611500009`
- Nama tabel: `tbl_kontak_2611500009`
- Atribut primary key: id
- Tipe data id: INT
- AUTO_INCREMENT: Ya
- Jumlah record saat pemeriksaan: 7
- Record yang tersedia untuk pengujian: 7
Hasil pemeriksaan:
- Basis data tersedia: Ya
- Tabel kontak tersedia: Ya
- Primary key dan AUTO_INCREMENT sesuai: Ya
- Record kontak tersedia: Ya
Catatan: Tidak ada
## D.3 Pengujian Tautan Edit dan Pengiriman Primary Key

**Hasil pemeriksaan tautan Edit:**

| ID Record | Tautan Edit | Parameter ID pada URL | Hasil |
| --- | --- | --- | --- |
| 1 | Dipilih | `id=1` | Sesuai |
| 2 | Dipilih | `id=2` | Sesuai |

**Contoh URL yang dihasilkan:**

- Record ID 1: `index.php?id=1#contact`
- Record ID 2: `index.php?id=2#contact`

**Catatan hasil pengujian:**

- Menguji tampilan record ID yang dipilih pada localhost dan memastikan bahwa URL yang dihasilkan sesuai dengan record ID yang dipilih

**Status pengujian:**

- Berhasil

**Catatan kendala:**

- Tidak ada

## E.4 Pengujian Penerimaan dan Validasi Primary Key melalui GET

**Hasil pengujian:**

| Parameter ID | Kondisi yang Diuji | Hasil Aktual |
| ------------ | ------------------------ | ------------------------ |
| `1` | Bilangan bulat positif | Lolos validasi |
| `abc` | Bukan bilangan bulat | Ditolak|
| `0` | Di bawah batas minimal 1 | Ditolak |

**Contoh URL yang diuji:**

- ID valid: `index.php?id=1#contact`
- ID tidak valid: `index.php?id=abc#contact`
- ID tidak valid: `index.php?id=0#contact`

**Catatan hasil pengujian:**

- Menguji nilai ID valid dengan localhost, pilih ID dan pastikan URL memuat ID yang dipilih. Ubah nilai ID tersebut menjadi abc atau 0 dan pastikan muncul pesan `ID data tidak valid`

**Status pengujian:**

- Berhasil

**Catatan kendala:**

- Tidak ada
