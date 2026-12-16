# pertemuan-14

Pada P14, yang saya lakukan adalah:

# PWD – Pertemuan 14 (UPDATE II)

## Identitas Pengembangan

- Mata kuliah: Pemrograman Web Dasar
- Pertemuan: 14
- Topik: CRUD – UPDATE II: Validasi dan Penyimpanan Perubahan Data
- Direktori pengembangan: `pertemuan-14/`
- Baseline: Kode final P13

## Ruang Lingkup P14

Pengembangan P14 melanjutkan aplikasi P13 dengan menambahkan proses validasi dan penyimpanan
perubahan data melalui operasi UPDATE pada tabel `tbl_kontak_2611500009`.
Ruang lingkup pengembangan meliputi:

1. Pemrosesan formulir edit menggunakan metode POST.
2. Validasi primary key dan data masukan di sisi peladen.
3. Normalisasi masukan sebelum penyimpanan.
4. Penyimpanan perubahan menggunakan MySQLi Prepared Statement.
5. Penerapan PRG dan flash message berbasis session.
6. Pemertahanan nilai masukan ketika validasi atau UPDATE tidak berhasil.
7. Pengujian UPDATE dan verifikasi hasil melalui READ.
8. Dokumentasi dan pengelolaan perkembangan kode menggunakan Git/GitHub.
Operasi CREATE dan READ dari P13 tetap dipertahankan. Operasi DELETE tidak termasuk dalam pembahasan
P14.

## Catatan Tahapan Pengembangan

**Tahap A – Pendahuluan**

- Posisi P14: Melanjutkan proses UPDATE dari pemilihan data dan formulir edit pada P13.
- Fokus pengembangan: Validasi dan penyimpanan perubahan data.
- Status: Ruang lingkup pengembangan telah dipahami.
- Perubahan kode: Belum dilakukan pada tahap ini.

## B.1 Pemeriksaan Artefak P13

- Direktori sumber: `pertemuan-13/`
- Status aplikasi: Dapat dijalankan
- Tampilan profil dan navigasi: Berfungsi
- Fitur READ: Data berhasil ditampilkan
- Formulir edit: Data record berhasil ditampilkan
- Fitur CREATE: Berhasil

**Catatan hasil pemeriksaan:**

- Memastikan aplikasi P13 dapat diakses, data kontak dapat ditampilkan, formulir edit dapat menyajikan data record yang dipilih, dan fitur CREATE tetap berfungsi

**Status pemeriksaan:**

- Berhasil

**Catatan kendala:**

- Tidak ada

## B.2 Pemeriksaan Struktur Direktori dan Lingkungan Pengembangan

**Lokasi direktori proyek:**

`D:\laragon\www\PWD\2627o\ti1a\2611500009-PWD-TI1A-2627O\pertemuan-14`

**Hasil pemeriksaan struktur direktori:**

- `index.php`: Tersedia
- `fungsi.php`: Tersedia
- `koneksi.php`: Tersedia
- `script.js`: Tersedia
- `style.css`: Tersedia
- `README.md`: Tersedia
- `database p13.sql`: Tersedia
- Direktori `img/` dan berkas `foto-profil.jpg`: Tersedia

**Hasil pemeriksaan layanan:**

- Apache: Berjalan
- MySQL: Berjalan

**Alamat aplikasi P14:**

`http://localhost/PWD/2627o/ti1a/2611500009-PWD-TI1A-2627O/pertemuan-14/`

**Hasil pengujian aplikasi:**

- Halaman utama: Dapat diakses
- Tampilan profil dan navigasi: Sesuai
- Penyajian data kontak: Data berhasil ditampilkan

**Catatan hasil pemeriksaan:**

- Memastikan struktur direktori P14 sesuai dengan susunan yang ditentukan, layanan Apache dan MySQL berjalan, serta aplikasi dapat diakses melalui peramban. Memeriksa halaman utama dan penyajian data kontak

**Status pemeriksaan:**

- Berhasil

**Catatan kendala:**

- Tidak ada

## B.3 Pemeriksaan Basis Data dan Tabel Kontak

- Nama basis data: `db_pwd_2611500009`
- Nama tabel: `tbl_kontak_2611500009`
- Atribut primary key: `id`
- Tipe data `id`: `INT`
- `AUTO_INCREMENT`: Ya
- Jumlah record saat pemeriksaan: 8
- Record yang tersedia untuk pengujian: 8

**Hasil pemeriksaan:**

- Basis data tersedia: Ya
- Tabel kontak tersedia: Ya
- Struktur atribut sesuai: Ya
- Primary key dan `AUTO_INCREMENT` sesuai: Ya
- Record kontak tersedia : Ya

**Catatan hasil pemeriksaan:**

- Memastikan basis data `db_pwd_2611500009` dan tabel `tbl_kontak_2611500009` tersedia, dan memeriksa struktur atribut primary key, AUTO_INCREMENT, dan keberadaan record

**Status pemeriksaan:**

- Berhasil

**Catatan kendala:**

- Tidak ada

## C. Pemahaman Alur Validasi dan Penyimpanan Perubahan Data

Materi yang telah dipelajari:

1. Alur UPDATE tahap kedua.
2. Pengiriman data formulir edit menggunakan POST.
3. Pemeriksaan metode permintaan dan aksi formulir.
4. Validasi primary key sebelum UPDATE.
5. Normalisasi dan validasi data masukan.
6. Penyimpanan perubahan menggunakan MySQLi Prepared Statement.
7. Pola Post - Redirect - Get (PRG) dan flash message.
8. Pemertahanan nilai masukan menggunakan session.
9. Verifikasi perubahan melalui operasi READ.

**Hasil pemahaman:**

1. Menampilkan Data Lama (Edit)
2. Mengirim Perubahan (POST)
3. Memeriksa Aksi & Primary Key
4. Normalisasi Data & Validasi Data
5. Memastikan Record Tersedia
6. Menyimpan Perubahan (UPDATE)
7. Redirect & Pesan Hasil
8. Mempertahankan Nilai Masukan (Jika Gagal)
9. Verifikasi Perubahan (READ)

**Status pembelajaran:**

- Selesai

**Perubahan kode:**
- Belum ada. Pembahasan bagian C berfokus pada pemahaman konsep dan alur pengembangan P14.

## D.1 Pemeriksaan Struktur Formulir Edit

- Berkas yang diperiksa: `index.php`
- Elemen formulir: `#contactForm`
- Metode formulir: `POST`
- Tujuan pengiriman: `index.php`
- Pencegahan pengiriman pada mode edit: Ditemukan
- Data lama pada formulir edit: Ditampilkan
- Tombol formulir tambah: Tersedia

**Hasil pemeriksaan aktual:**

- Membuka aplikasi P14 melalui localhost dan memilih tautan Edit pada salah satu record, contoh: `http://localhost/PWD/2627o/ti1a/2611500009-PWD-TI1A-2627O/pertemuan-14/index.php?id=1#contact`. Memastikan formulir dapat menampilkan data lama dan belum dapat mengirimkan perubahan

**Status pemeriksaan:**

- Selesai

# D.2 Mengaktifkan Pengiriman Formulir Edit

- Berkas: `index.php`
- Lokasi perubahan: Elemen pembuka `#contactForm`
- Metode pengiriman: `POST`
- Atribut `onsubmit="return false;"`: Sudah dihapus

**Hasil pemeriksaan aktual:**

- Memeriksa kode dan memastikan atribut `onsubmit="return false;"` tidak lagi digunakan pada elemen formulir

**Status:**

- Selesai

**Catatan:**

- Pengiriman formulir telah diaktifkan. Informasi aksi dan primary key akan ditambahkan pada tahap berikutnya.

## D.3 Menambahkan Aksi Formulir dan Primary Key

- Berkas: `index.php`
- Lokasi penambahan: Setelah elemen pembuka `<form>` dan sebelum `form - feedback`.
- Input tersembunyi `aksi`: Sudah ditambahkan
- Input tersembunyi `id` pada mode edit: Sudah ditambahkan

**Hasil pemeriksaan formulir edit:**

- Nilai `aksi`: update
- Nilai `id`: 1

**Hasil pemeriksaan formulir tambah:**

- Nilai `aksi`: tambah

**Status:**

- Selesai

**Catatan kendala:**

- Tidak ada

## D.4 Pemisahan Tombol Formulir Tambah dan Edit

**Hasil pemeriksaan formulir tambah:**

- Tombol Kirim: Ditampilkan
- Tombol Batal: Ditampilkan

**Hasil pemeriksaan formulir edit:**

- Tombol Simpan Perubahan: Ditampilkan
- Tautan Batal: Ditampilkan
- Tujuan tautan Batal: Sesuai

**Hasil pemeriksaan record tidak ditemukan:**

- Tombol pengiriman formulir: Tidak ditampilkan

**Catatan hasil pengujian:**

- Membuka aplikasi melalui localhost dan melakukan pemeriksaan sebagai berikut:
1. Pada mode tambah, memastikan tombol Kirim dan Batal ditampilan
2. Pada mode edit dengan record yang ditemukan, memastikan tombol Simpan Perubahan dan tautan Batal ditampikan
3. Pada mode edit dengan record yang tidak ditemukan, memastikan tombol pengiriman tidak ditampilkan
4. Klik tautan Batal pada mode edit dan memastikan peramban kembali ke `index.php#contact`

**Status:**

- Selesai

**Catatan kendala:**

- Tidak ada

## E.1 Pemeriksaan Metode Permintaan

- Berkas: `index.php`
- Pemeriksaan: `$_SERVER["REQUEST_METHOD"] === "POST"`
- Kondisi pemeriksaan: Tetap tersedia
- Posisi pemeriksaan: Sebelum pemrosesan data formulir.

**Hasil pemeriksaan aktual:**

- Memeriksa `index.php` dan memastikan blok pemrosesan formulir tetap diawali dengan pemeriksaan metode POST

**Status:**

- Selesai

## E.2 Pemeriksaan Aksi Formulir

- Berkas: `index.php`
- Variabel aksi: `$aksiForm`
- Nilai yang diizinkan: `tambah` dan `update`
- Pemeriksaan menggunakan: `in_array()`
- Penanganan aksi tidak valid: Session, redirect, dan `exit`.

**Hasil pemeriksaan aktual:**

- Memeriksa bahwa kode pemeriksaan aksi ditempatkan di dalam blok POST dan sebelum pengambilan data formulir

**Status:**

- Selesai

**Catatan kendala:**

- Tidak ada

## E.3 Validasi Primary Key

- Berkas: `index.php`
- Variabel masukan: `$idInput`
- Variabel hasil validasi: `$idUpdate`
- Sumber nilai: `$_POST["id"]`
- Fungsi validasi: `FILTER_VALIDATE_INT`
- Batas minimum: `1`
- Penanganan primary key tidak valid: Session, redirect, dan `exit`.

**Hasil pemeriksaan aktual:**

- Memeriksa bahwa kode validasi primary key berada setelah pemeriksaan aksi dan sebelum pemrosesan data formulir. Memastikan validasi hanya dijalankan untuk aksi update, bukan untuk aksi tambah

**Status:**

- Selesai

## E.4 Pemeriksaan Penanganan Permintaan Tidak Valid

**Hasil pemeriksaan kode:**

- Aksi formulir tidak valid: Ditangani
- Primary key tidak valid: Ditangani
- Pesan kesalahan disimpan melalui session: Ya
- Redirect dilakukan: Ya
- Pemrosesan dihentikan menggunakan `exit`: Ya
- Urutan pemeriksaan: Sesuai

**Catatan hasil pemeriksaan:**

- Memeriksa kembali urutan kode, nama variabel, kondisi pemeriksaan, pesan kesalahan, dan tujuan redirect. Memastikan setiap kondisi tidak valid diikuti exit sehingga pemrosesan tidak berlanjut ke pengambilan data formulir

**Status:** 

- Selesai

**Catatan kendala:**

- Tidak ada

## F.1 Pengambilan Data Masukan Formulir

- Berkas: `index.php`
- Sumber data: `$_POST`
- Data teks: nama, email, semester, tanggal, jenis pesan, program studi, dan pesan.
- Data checkbox: `minat`
- Pemeriksaan tipe data: `is_string()` dan `is_array()`
- Pembatasan pilihan checkbox: `HTML` dan `CSS`
- Penghapusan pilihan ganda: `array_unique()`

**Hasil pemeriksaan aktual:**

- Memeriksa kode dan memastikan seluruh elemen formulir diambil melalui `$_POST`. Memastikan data teks diperiksa menggunakan `is_string()` dan `trim()`, sedangkan data checkbox diperiksa sebagai larik serta dibatasi pada nilai yang diizinkan

**Status:** 

- Selesai

**Catatan kendala:**

- Tidak ada

## F.2 Normalisasi Data Masukan

- Normalisasi teks: `trim()`
- Pembatasan checkbox: `in_array()` dengan nilai `HTML` dan `CSS`
- Penghapusan duplikasi: `array_unique()`
- Penyusunan ulang indeks: `array_values()`

**Hasil pemeriksaan aktual:**

- Memeriksa bahwa normalisasi teks menggunakan `trim()` dan nilai checkbox telah dibatasi serta dihilangkan duplikasinya

**Status:** 

- Selesai

**Catatan kendala:**

- Tidak ada

## F.3 Validasi Data Masukan

Validasi sisi peladen telah disesuaikan untuk memeriksa nama, email, semester, tanggal, jenis
pesan, minat, program studi, dan pesan.

**Hasil pemeriksaan aktual:**

- Nama: Sesuai
- Email: Sesuai
- Semester: Sesuai
- Tanggal: Sesuai
- Jenis pesan: Sesuai
- Minat: Sesuai
- Program studi: Sesuai
- Pesan: Sesuai

**Status:** 

- Selesai

**Catatan kendala:**

- Tidak ada

## F.4 Penyusunan Nilai Masukan

- Nama larik: `$oldInput`
- Jumlah elemen: 8
- Data yang disimpan: nama, email, semester, tanggal, jenis pesan, minat, program studi, dan pesan.

**Hasil pemeriksaan aktual:**

- Memeriksa bahwa seluruh delapan elemen formulir telah dimasukkan ke dalam `$oldInput` dan nama setiap kunci sesuai dengan nama elemen formulir

**Status:** 

- Selesai

**Catatan kendala:**

- Tidak ada

## F.5 Penanganan Kesalahan Validasi

- Pemeriksaan kesalahan: `count($errors) > 0`
- Session pesan kesalahan: `$_SESSION["form_errors"]`
- Session nilai masukan: `$_SESSION["old_input"]`
- Penghapusan pesan keberhasilan sebelumnya: `unset($_SESSION["status_validasi"])`
- Proses penyimpanan hanya dilanjutkan jika tidak terdapat kesalahan.

**Hasil pemeriksaan aktual:**

- Memeriksa bahwa kesalahan validasi menyebabkan pesan kesalahan dan nilai masukan disimpan ke session. Memastikan proses UPDATE maupun CREATE hanya dijalankan ketika `$errors` kosong

**Status:**

- Selesai

**Catatan kendala:**

- Tidak ada

## G.1 Pemeriksaan Keberadaan Record

- Berkas: `index.php`
- Variabel kueri: `$sqlCek`
- Tabel: `tbl_kontak_2611500009`
- Kondisi pencarian: `WHERE id = ?`
- Variabel statement: `$stmtCek`
- Variabel hasil pemeriksaan: `$recordAda`
- Parameter: `$idUpdate`
- Tipe parameter: `i`

**Hasil pemeriksaan aktual:**

- Memeriksa kode dan memastikan kueri menggunakan `SELECT id FROM tbl_kontak_2611500009 WHERE id = ?` bukan menggabungkan nilai primary key langsung ke dalam SQL. Memastikan parameter yang diikat adalah `$idUpdate` dengan tipe i

**Status:** 

- Selesai

**Catatan kendala:**

- Tidak ada

## G.2 Penyusunan Kueri UPDATE

- Nama tabel: `tbl_kontak_2611500009`
- Variabel kueri: `$sqlUpdate`
- Jumlah atribut yang diperbarui: 8
- Kondisi record: `WHERE id = ?`
- Penggabungan pilihan minat: `implode(", ", $minatValid)`

**Hasil pemeriksaan aktual:**

- Memeriksa bahwa kueri menggunakan satu tabel, memiliki delapan kolom yang diperbarui, dan menggunakan primary key pada kondisi WHERE. Memastikan `$minat` dibentuk sebelum digunakan sebagai parameter UPDATE

**Status:** 

- Selesai

## G.3 Persiapan Kueri UPDATE

- Fungsi: `mysqli_prepare()`
- Koneksi: `$koneksi`
- Kueri: `$sqlUpdate`
- Variabel statement: `$stmtUpdate`

**Hasil pemeriksaan aktual:**

-  Memeriksa bahwa `mysqli_prepare()` menggunakan koneksi `$koneksi` dan kueri `$sqlUpdate`. Memastikan hasilnya disimpan pada `$stmtUpdate`.

**Status:** 

- Selesai

## G.4 Pengikatan Parameter UPDATE

- Fungsi: `mysqli_stmt_bind_param()`
- Statement: `$stmtUpdate`
- String tipe: `ssisssssi`
- Jumlah parameter: 9
- Primary key: `$idUpdate`

**Hasil pemeriksaan aktual:**

- Memeriksa urutan variabel yang diikat agar sama dengan urutan placeholder pada `$sqlUpdate`. Memastikan tipe parameter dan jumlah placeholder sesuai

**Status:** 

- Selesai

## G.5 Eksekusi Kueri UPDATE

- Fungsi eksekusi: `mysqli_stmt_execute()`
- Statement: `$stmtUpdate`
- Pesan keberhasilan: `$_SESSION["status_validasi"]`
- Pesan kegagalan: `$_SESSION["form_errors"]`
- Pemertahanan nilai masukan: `$_SESSION["old_input"]`
- Penutupan statement: `mysqli_stmt_close()`

**Hasil pemeriksaan aktual:**

- Memeriksa struktur kode dan Memastikan pemanggilan `mysqli_stmt_execute()` dilakukan setelah parameter diikat. Pengujian keberhasilan UPDATE dilakukan setelah seluruh alur pemrosesan dan redirect selesai dikembangkan.

**Status:** 

- Selesai

## G.6 Penanganan Hasil dan Kegagalan UPDATE

**Hasil pemeriksaan kode:**

- Record tidak ditemukan atau tidak dapat diperiksa: Ditangani
- Kueri UPDATE gagal disiapkan: Ditangani
- Eksekusi UPDATE gagal: Ditangani
- Eksekusi UPDATE berhasil: Ditangani
- Nilai masukan dipertahankan ketika gagal: Ya
- Statement ditutup: Ya
- Kode CREATE P13 tetap dipertahankan: Ya

**Catatan hasil pemeriksaan:**

1. Pemeriksaan keberadaan record dilakukan sebelum UPDATE.
2. Kueri UPDATE menggunakan `WHERE id = ?`.
3. Seluruh sembilan parameter diikat dengan tipe `"ssisssssi"`.
4. Hasil eksekusi berhasil dan gagal ditangani.
5. Kegagalan persiapan statement juga ditangani.
6. Statement ditutup setelah digunakan.
7. Kode CREATE tetap tersedia pada cabang else.

**Status:** 

- Selesai

**Catatan kendala:**

- Tidak ada

## H.1 Memahami Pola PRG

- Metode pengiriman formulir: POST
- Metode setelah redirect: GET
- Fungsi redirect: `header()`
- Penghentian pemrosesan: `exit`
- Penyimpanan pesan sementara: Session

**Hasil pemeriksaan aktual:**

1. Kirim Formulir (POST)
2. Validasi & Proses Data
3. Simpan Pesan di Session
4. Tentukan Redirect
5. Minta Halaman Ulang (GET)
6. Tampilkan Hasil

**Status:**

- Selesai

# H.2 Penentuan Tujuan Redirect

- Variabel pemeriksaan: `$updateGagal`
- Kondisi: Aksi `update` dan terdapat pesan kesalahan.
- Tujuan ketika UPDATE gagal: `index.php?id={id}#contact`
- Tujuan ketika UPDATE berhasil: `index.php#contact`
- Fungsi redirect: `header()`
- Penghentian pemrosesan: `exit`

**Hasil pemeriksaan aktual:**

- Memeriksa kondisi `$updateGagal`, kedua kemungkinan nilai `$tujuan`, serta posisi `header()` dan `exit`

**Status:** 

- Selesai

**Catatan kendala:**

- Tidak ada

## H.3 Pemertahanan Konteks Edit

**Hasil pemeriksaan kode:**

- Kondisi kegagalan UPDATE: Sesuai
- Primary key disertakan pada tujuan redirect ketika gagal: Ya
- Tujuan redirect ketika gagal: `index.php?id={id}#contact`
- Tujuan redirect ketika berhasil: `index.php#contact`

**Catatan hasil pemeriksaan:**

- Memeriksa bahwa tujuan redirect ketika UPDATE gagal memuat kembali parameter id yang sama. Memastikan tujuan redirect ketika UPDATE berhasil tidak menyertakan parameter id

**Status:** 

- Selesai

## H.4 Penampilan Flash Message

- Variabel pesan kesalahan: `$errors`
- Variabel pesan keberhasilan: `$statusValidasi`
- Tampilan pesan kesalahan: `form-feedback-error`
- Tampilan pesan keberhasilan: `form-feedback-success`
- Fungsi penanganan keluaran: `bersihkan()`

**Hasil pemeriksaan aktual:**

- Pesan kesalahan: Tersedia
- Pesan keberhasilan: Tersedia
- Posisi pesan: Sebelum formulir

**Status:** 

- Selesai

## H.5 Pengelolaan Flash Message dan Session

**Hasil pemeriksaan aktual:**

- Pengambilan `form_errors`: Sesuai
- Pengambilan `status_validasi`: Sesuai
- Pengambilan `old_input`: Sesuai
- Pemeriksaan `hasOldInput`: Sesuai
- Pengambilan `blokir_form`: Sesuai
- Penghapusan session setelah diambil: Sesuai

**Status:** 

- Selesai

**Catatan kendala:**

- Tidak ada

## I.1 Penyimpanan Nilai Masukan ke Session

**Hasil pemeriksaan kode:**

- Validasi gagal: Tersedia
- Record tidak ditemukan: Tersedia
- Kueri UPDATE gagal disiapkan: Tersedia
- Eksekusi UPDATE gagal: Tersedia

**Catatan hasil pemeriksaan:**

- Memeriksa setiap kondisi kegagalan pada kode pemrosesan POST. Memastikan `$oldInput` disimpan ke dalam session pada kondisi yang disebutkan

**Status pemeriksaan:** 

- Sesuai

**Catatan kendala:**

- Tidak ada

## I.2 Pengambilan Nilai Masukan dari Session
**Hasil pemeriksaan kode:**

- Pengambilan `$oldInput`: Sesuai
- Deklarasi `$hasOldInput`: Sesuai
- Penghapusan `$_SESSION["old_input"]`: Sesuai
- Urutan penempatan kode: Sesuai

**Catatan hasil pemeriksaan:**

- Memeriksa urutan pengambilan `$oldInput` , deklarasi `$hasOldInput` , dan penghapusan `$_SESSION["old_input"]`. Memastikan ketiganya berada sebelum penentuan sumber nilai formulir

**Status pemeriksaan:** 

- Sesuai

**Catatan kendala:**

- Tidak ada

## I.3 Penentuan Sumber Nilai Formulir

**Hasil pemeriksaan kode:**

- `$nilaiForm` menggunakan `$dataEdit` ketika record ditemukan dan tidak terdapat old input: Sesuai
- `$nilaiForm` menggunakan `$oldInput` ketika old input tersedia: Sesuai
- `$minatForm` menggunakan sumber nilai yang sesuai: Sesuai

**Catatan hasil pemeriksaan:**

- Memeriksa deklarasi `$nilaiForm` dan `$minatForm`. Memastikan keduanya menggunakan `$hasOldInput` dan tetap ditempatkan setelah proses pengambilan nilai session

**Status pemeriksaan:** 

- Sesuai

**Catatan kendala:**

- Tidak ada

## I.4 Pengujian Pemertahanan Nilai Formulir

**Data record yang diuji:**

- ID record: 1
- Nama: Willy Andreansyah

**Hasil pengujian:**

| Elemen formulir | Hasil tampilan |
| -------------------- | --------------------- |
| Nama | Sesuai |
| Email | Sesuai |
| Semester | Sesuai |
| Tanggal | Sesuai |
| Radio jenis pesan | Sesuai |
| Checkbox minat | Sesuai |
| Select program studi | Sesuai |
| Pesan | Sesuai |

**Catatan hasil pengujian:**

1. Membuka salah satu record melalui tautan Edit
2. Memastikan seluruh elemen formulir menampilkan data awal sesuai record
3. Melakukan pengujian UPDATE dengan data yang tidak memenuhi validasi, contohnya memberi nilai semester dengan 0
4. Setelah peramban kembali ke formulir Edit, periksa apakah seluruh nilai masukan yang dikirim sebelumnya ditampilkan kembali
5. Memastikan pilihan radio, checkbox, dan select juga mempertahankan pilihan sebelumnya

**Status pengujian:** 

- Berhasil

**Catatan kendala:**

- Tidak ada

## I.5 Pengujian Primary Key dan Record Tidak Ditemukan

**Hasil pengujian primary key tidak valid:**

- ID yang diuji: 0
- Pesan kesalahan: Ditampilkan
- Formulir: Tidak diblokir

**Hasil pengujian record tidak ditemukan:**

- ID yang diuji: 90
- Pesan kesalahan: Ditampilkan
- Formulir edit: Ditampilkan
- Tombol Simpan Perubahan: Tidak ditampilkan

**Catatan hasil pengujian:**

1. Akses halaman menggunakan ID yang tidak valid
2. Memastikan pesan kesalahan ditampikan. Periksa pula apakah formulir masih ditampilkan pada halaman
3. Akses halaman menggunakan ID positif yang tidak memiliki record
4. Memastikan pesan bahwa data tidak ditemukan ditampilkan
5. Memastikan tombol Simpan Perubahan tidak tersedia ketika record tidak ditemukan

**Status pengujian:** 

- Berhasil

**Catatan kendala:**

- Tidak ada

## J.1 Memastikan Pemisahan Aksi Formulir

**Hasil pemeriksaan formulir tambah:**

- Nilai `aksi`: tambah
- Primary key: Tidak dikirimkan

**Hasil pemeriksaan formulir edit:**

- Nilai `aksi`: update
- Primary key: 1

**Hasil pemeriksaan record tidak ditemukan:**

- Aksi UPDATE: Tidak dikirimkan
- Primary key UPDATE: Tidak dikirimkan

**Catatan hasil pemeriksaan:**

1. Membuka aplikasi melalui peramban pada mode tambah. Memeriksa bahwa formulir mengirimkan nilai `aksi=tambah`
2. Memilih tautan Edit pada salah satu record. Memeriksa bahwa formulir mengirimkan nilai `aksi=update` dan primary key sesuai record yang dipilih

**Status:** 

- Selesai

## J.2 Memastikan Formulir Edit Berdasarkan Record

**Hasil pemeriksaan record ditemukan:**

- Data awal formulir: Ditampilkan
- Tombol Simpan Perubahan: Ditampilkan
- Tautan Batal: Ditampilkan

**Hasil pemeriksaan record tidak ditemukan:**

- Pesan data tidak ditemukan: Ditampilkan
- Tombol pengiriman formulir: Tidak ditampilkan

**Hasil pemeriksaan mode tambah:**

- Tombol Kirim: Ditampilkan
- Tombol Batal: Ditampilkan

**Catatan hasil pengujian:**

1. Memilih tautan Edit pada record yang tersedia. Memastikan tombol Simpan Perubahan dan tautan Batal ditampikan
2. Memastikan tautan Batal mengarahkan pengguna ke `index.php#contact`
3. Membuka alamat edit menggunakan ID yang tidak ditemukan. Memastikan pesan bahwa data tidak ditemukan ditampilkan dan tombol pengiriman formulir tidak tersedia
4. Membuka halaman mode tambah. Memastikan tombol Kirim dan Batal tetap ditampilkan

**Status:** 

- Selesai

## J.3 Menerapkan dan Menguji Kondisi Penampilan Formulir

- Kondisi penampilan: `if (!$blokirForm)`
- Pengujian kondisi normal: Formulir ditampilkan
- Pengujian sementara `$blokirForm = true`: Formulir disembunyikan
- Setelah perintah sementara dihapus: Formulir ditampilkan
- Perintah pengujian sementara: Sudah dihapus

**Catatan hasil pengujian:**

1. Membuka aplikasi melalui peramban. Memastikan formulir tambah ditampikan pada kondisi normal
2. Untuk menguji kondisi formulir disembunyikan, buka `pertemuan-14\index.php` dan cari bagian pengambilan nilai session `$blokirForm`
3. Menambahkan sementara perintah `$blokirForm = true;` setelah pengambilan nilai session dan sebelum variabel session dihapus menggunakan `unset()`
4. Menyimpan perubahan dan muat ulang halaman melalui peramban. Pastikan formulir tidak ditampilkan
5. Hapus kembali perintah sementara `$blokirForm = true;`, simpan perubahan, dan muat ulang halaman. Pastikan formulir ditampilkan kembali

**Status:** 

- Selesai

## J.4 Memverifikasi Hasil UPDATE melalui READ

**Data record yang diuji:**

- ID record: 1
- Nama sebelum UPDATE: Pesan: Jangan Banyak Tingkah
- Nama setelah UPDATE: Pesan: Hebat

**Hasil pengujian:**

- Proses UPDATE: Berhasil
- Pesan keberhasilan: Ditampilkan
- Data terbaru pada READ: Ditampilkan
- Kesesuaian data hasil READ: Sesuai

**Catatan hasil pengujian:**

1. Memilih salah satu record yang tersedia melalui tautan Edit (ID 1)
2. Mengubah satu atau beberapa atribut data (Pesan)
3. Mengirim perubahan menggunakan tombol Simpan Perubahan
4. Memastikan pesan keberhasilan UPDATE ditampikan setelah redirect
5. Memeriksa kembali record pada daftar data kontak
6. Memastikan nilai yang ditampilkan telah sesuai dengan perubahan yang dikirimkan

**Status:** 

- Berhasil

**Catatan kendala:**

- Tidak ada
