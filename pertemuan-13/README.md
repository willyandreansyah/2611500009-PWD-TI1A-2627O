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

## F.7 Pengujian Pengambilan Satu Record Menggunakan MySQLi Prepared Statement

### 1. Kueri SELECT

Kueri yang digunakan untuk mengambil satu record berdasarkan primary key:
```sql
SELECT * FROM tbl_kontak_2611500009 WHERE id = ?
```
### 2. Penggunaan MySQLi Prepared Statement

- `mysqli_prepare()`: menyiapkan statement SELECT.
- `mysqli_stmt_bind_param()`: mengikat parameter ID menggunakan tipe `i` (integer).
- `mysqli_stmt_execute()`: menjalankan statement.
- `mysqli_stmt_get_result()`: mengambil hasil kueri.
- `mysqli_fetch_assoc()`: mengambil satu record dalam bentuk larik asosiatif.
- `mysqli_free_result()`: melepaskan hasil kueri.
- `mysqli_stmt_close()`: menutup statement.

### 3. Penanganan Kondisi

| Kondisi | Pesan aplikasi |
| ------------------------- | ---------------------------------------- |
| Persiapan statement gagal | Kueri pengambilan data gagal disiapkan. |
| Eksekusi kueri gagal | Kueri pengambilan data gagal dijalankan. |
| Hasil kueri gagal dibaca | Hasil pengambilan data gagal dibaca. |
| Record tidak ditemukan | Data dengan ID tersebut tidak ditemukan. |
| Record ditemukan | Data berhasil ditemukan. |

### 4. Hasil Pengujian

| ID yang Diuji | Kondisi Record | Pesan Aktual | Hasil |
| ------------- | --------------------- | ---------------------------- | --------------------- |
| 1 | Record tersedia | Data berhasil ditemukan. | Sesuai |
| 120 | Record tidak tersedia | Data dengan ID tersebut tidak ditemukan. | Sesuai |

### 5. Catatan Hasil Pengujian

- Menguji pengambilan satu record menggunakan MySQLi Prepared Statement di localhost. Pertama data ID yang diuji tersedia dan menampilkan pesan `Data berhasil ditemukan.`, kedua menguji ID yang salah dan menampilkan pesan kesalahan berupa `Data dengan ID tersebut tidak ditemukan.`

**Status pengujian:**

- Berhasil

**Catatan kendala:**

- Tidak ada

## G.1 Penentuan Sumber Nilai Formulir

**Variabel yang digunakan:**

| Variabel | Fungsi |
| ------------------ | ---------------------------------------------------------- |
| `$modeEdit` | Menentukan apakah URL memuat parameter `id` |
| `$recordDitemukan` | Menentukan apakah record berhasil diperoleh melalui SELECT |
| `$nilaiForm` | Menentukan sumber nilai awal formulir |
| `$oldInput` | Mempertahankan masukan sebelumnya pada formulir tambah |

**Hasil pemeriksaan kode:**

- Kode pengambilan `$oldInput` dari session: Tetap tersedia
- Deklarasi `$modeEdit`: Sesuai
- Deklarasi `$recordDitemukan`: Sesuai
- Penentuan `$nilaiForm`: Sesuai

**Catatan hasil pemeriksaan:**

- Memeriksa penempatan kode dan memastikan `$modeEdit`, `$recordDitemukan`, serta `$nilaiForm` dideklarasikan setelah proses pengambilan data session. Memastikan kode `$oldInput = $_SESSION["old_input"] ?? [];` tetap tersedia

**Status pemeriksaan:**

- Sesuai

**Catatan kendala:**

-Tidak ada

## G.2 Pengolahan Data Minat untuk Checkbox

**Kode pengolahan:**

```php
$minatForm = $recordDitemukan
? array_map("trim", explode(",", $dataEdit["minat"]))
: ($oldInput["minat"] ?? []);
```

**Hasil pemeriksaan kode:**

- Sumber data mode edit: `$dataEdit["minat"]`
- Pemisah data: koma (`,`)
- Fungsi pemisah teks: `explode()`
- Fungsi penghapus spasi: `array_map("trim", ...)`
- Sumber data mode tambah: `$oldInput["minat"]`

**Contoh perubahan data:**

Data teks: `HTML, CSS`
Hasil larik: `["HTML", "CSS"]`

**Catatan hasil pemeriksaan:**

- Memeriksa penempatan deklarasi `$minatForm` setelah deklarasi `$nilaiForm`. Memastikan ketika record ditemukan, data minat dari `$dataEdit` diubah menjadi larik menggunakan `explode()` dan `array_map("trim", ...)`. Memastikan ketika record tidak ditemukan, pilihan minat tetap menggunakan `$oldInput["minat"]` atau larik kosong jika tidak tersedia.

**Status pemeriksaan:**

- Sesuai

**Catatan kendala:**

- Tidak ada

## G.3 Penerapan Nilai Awal pada Input dan Textarea

**Elemen formulir yang diperbarui:**

| Elemen | Sumber nilai | Pengamanan keluaran |
| -------- | ------------------------ | ------------------- |
| Nama | `$nilaiForm["nama"]` | `bersihkan()` |
| Email | `$nilaiForm["email"]` | `bersihkan()` |
| Semester | `$nilaiForm["semester"]` | `bersihkan()` |
| Tanggal | `$ nilaiForm["tanggal"]` | `bersihkan()` |
| Pesan | `$nilaiForm["pesan"]` | `bersihkan()` |

**Hasil pemeriksaan kode:**

- Input nama: Sesuai
- Input email: Sesuai
- Input semester: Sesuai
- Input tanggal: Sesuai
- Textarea pesan: Sesuai

**Catatan hasil pemeriksaan:**

- Memeriksa keempat elemen input dan satu elemen textarea. Memastikan seluruhnya menggunakan `$nilaiForm` dan tetap menggunakan `bersihkan()` sebelum nilai ditampilkan ke HTML

**Status pemeriksaan:**

- Sesuai

**Catatan kendala:**

- Tidak ada

## G.4 Pengujian Prefill Radio, Checkbox, dan Select

**Data pilihan pada record yang diuji:**

- ID record: 1
- Jenis pesan: Saran
- Minat: HTML, CSS
- Program studi: Teknik Informatika

**Hasil pemeriksaan formulir edit:**

| Elemen | Data pada record | Hasil tampilan |
| -------------------- | ----------------------- | --------------------- |
| Radio jenis pesan | Saran | Sesuai |
| Checkbox HTML | Dipilih | Sesuai |
| Checkbox CSS | Dipilih | Sesuai |
| Select program studi | Teknik Informatika | Sesuai |

**Pemeriksaan formulir tambah:**

- Radio jenis pesan: Saran
- Checkbox minat: HTML, CSS
- Select program studi: Teknik Informatika
**Catatan hasil pengujian:**

- Membuka formulir edit melalui tautan Edit pada record yang memiliki data pilihan. Memeriksa apakah radio jenis pesan, checkbox minat, dan select program studi menampilkan pilihan sesuai dengan data record. Setelah itu, membuka formulir tambah dan memastikan pilihan sebelumnya dari old input tetap dapat digunakan apabila tersedia

**Status pengujian:**

- Berhasil

**Catatan kendala:**

- Tidak ada

## G.5 Pengujian Mode Formulir Tambah dan Edit

### 1. Mode Tambah

- Tombol Kirim: Ditampilkan
- Tombol Batal: Ditampilkan
- Validasi JavaScript: Berfungsi

### 2. Mode Edit

- Data awal formulir: Sesuai
- Tombol Kirim: Tidak ditampilkan
- Tombol Batal: Tidak ditampilkan
- Keterangan penyimpanan perubahan P14: Ditampilkan
- Pengiriman formulir edit: Dicegah

**Catatan hasil pengujian:**

- Membuka halaman aplikasi melalui mode tambah dan memastikan formulir menampilkan tombol Kirim dan Batal, Memeriksa validasi javascript formulir tambah berjalan sebagaimana mestinya. Memilih tautan Edit pada salah satu record yang tersedia (contohnya ID 1) dan memastikan formulir menampilkan data awal sesuai record yang dipilih, memastikan tombol Kirim dan Batal tidak ditampilkan pada mode Edit. Memastikan keterangan bahwa penyimpanan perubahan akan diterapkan pada P14 ditampilkan, dan memastikan formulir Edit tidak mengirimkan perubahan ketika mekanisme submit dipicu

**Batas implementasi P13:**

Formulir edit belum memiliki mekanisme penyimpanan perubahan. Operasi UPDATE akan dikembangkan
pada P14.

**Status pengujian:**

- Berhasil

**Catatan kendala:**

- Tidak ada

## Penyempurnaan Tampilan Formulir dan Penyajian Data Kontak Dalam Bentuk Kartu yang Responsif

**Catatan hasil pengujian:**

- Mengubah tampilan formulir kontak (`style.css`) supaya lebih rapi dan mudah dilihat, mengujinya dengan cara membuka aplikasi halaman formulir kontak P13 dan mengecek bahwa jika di mode tambah memiliki tampilan garis biru di samping kiri dan jika di mode edit memiliki tampilan garis orange di samping kiri juga, dan mengubah penyajian data kontak ke dalam bentuk kartu yang responsif