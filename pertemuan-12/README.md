# pertemuan-12

Pada P12, yang saya lakukan adalah:

1. Menyalin artefak bahan pertemuan 11, sebagai baseline pertemuan 12, dan menguji tampilan `http://localhost/PWD/2627o/ti1a/2611500009-PWD-TI1A-2627O/pertemuan-12/` dimana hasilnya masih sama dengan artefak bahan pertemuan 11
2. Menyiapkan direktori dan lingkungan pengembangan pertemuan 12, pengujian: Memastikan layanan Apache dan MySQL berjalan
3. Memeriksa kesiapan basis data dan tabel kontak P12, pengujian: Memastikan basis data `db_pwd_2611500009` dan tabel `tbl_kontak_2611500009` tersedia, dan memeriksa sembilan atribut tabel yaitu: id, nama, email, semester, tanggal, jenis_pesan, minat, prodi, dan pesan, dan memeriksa data kontak dapat ditampilkan melalui tab Browse.
4. Mengaktifkan session pada halaman utama P12, pengujian: Memeriksa bagian awal `index.php` dan memastikan `session_start()` ditulis sebelum pemanggilan berkas lain dan sebelum keluaran HTML
5. Menambahkan pemeriksaan metode POST pada P12, pengujian: Mengakses halaman P12 melalui peramban, dan memastikan halaman dapat ditampilkan tanpa menjalankan pemrosesan formulir. Selanjutnya, mengirim formulir menggunakan tombol kirim dan memastikan permintaan diproses melalui metode POST
6. Mengambil dan menormalisasi data formulir P12, pengujian: Mengirim formulir dengan beberapa nilai teks yang memiliki spasi di awal atau akhir
7. Menerapkan validasi sisi peladen pada formulir P12, pengujian: Memeriksa setiap aturan validasi pada `index.php`, uji masukan yang memenuhi dan tidak memenuhi ketentuan, seperti nama terlalu pendek, format email tidak valid, semester di luar rentang, tanggal tidak valid, serta pesan kosong atau melebihi batas karakter.
8. Mengolah dan memvalidasi pilihan checkbox P12, pengujian: Mengirim  formulir dengan memilih satu topik dan kemudian dua topik, dan memastikan pilihan yang diproses hanya berasal dari nilai HTML atau CSS, dan menguji kondisi ketika tidak ada topik yang dipilih
9. Menguji validasi dan normalisasi data formulir P12, pengujian: Memastikan masukan valid tidak menghasilkan pesan kesalahan validasi, sedangkan masukan tidak valid menghasilkan pesan sesuai aturan yang dilanggar. Setelah pengujian, mengembalikan atribut formulir seperti semula
10. Menentukan kueri INSERT data kontak P12, pengujian: Memeriksa kueri pada `index.php`, dan memastikan nama tabel dan delapan kolom sesuai dengan struktur `tbl_kontak_2611500009` pada PhpMyAdmin, dan memastikan jumlah placeholder sama dengan jumlah kolom yang akan diisi
11. Menyiapkan statement INSERT menggunakan `mysqli_prepare`, pengujian: Memeriksa pemanggilan `mysqli_prepare()` dan memastikan menggunakan `$koneksi` serta `$sqlInsert`, dan memeriksa penanganan ketika hasil persiapan statement gagal
12. Mengikat parameter kueri INSERT menggunakan MySQLi, pengujian: Memeriksa jumlah tipe data dan variabel yang diikat. Memastikan terdapat delapan parameter, urutannya sesuai dengan placeholder, dan tipe data semester menggunakan i