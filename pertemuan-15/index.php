<?php
session_start(); #P12
require_once("fungsi.php");
require_once("koneksi.php"); #P11

// P11: Mengambil data kontak dari basis data menggunakan operasi READ.
$sql = "SELECT * FROM tbl_kontak_2611500009";
$hasil = mysqli_query($koneksi, $sql);

// P11: Memeriksa keberhasilan kueri SELECT.
if (!$hasil) {
	die("Kueri SELECT gagal dijalankan.");
}

// P11: Mengambil hasil kueri sebagai larik asosiatif.
$dataKontak = [];
while ($baris = mysqli_fetch_assoc($hasil)) {
	$dataKontak[] = $baris;
}

// Mengambil nilai teks dari $_POST (selalu string dan sudah di-trim).
function ambilTeks(string $kunci): string
{
	$nilai = $_POST[$kunci] ?? "";
	return is_scalar($nilai) ? trim((string) $nilai) : "";
}

// Memeriksa tanggal berformat Y-m-d yang benar-benar valid.
function tanggalValid(string $tanggal): bool
{
	$d = DateTime::createFromFormat("Y-m-d", $tanggal);
	return $d !== false && $d->format("Y-m-d") === $tanggal;
}

// P13: Menerima dan memvalidasi ID record melalui GET.
$pesanEdit = "";
$dataEdit = null;
if (isset($_GET["id"])) {
	// Memastikan parameter ID berupa teks.
	$idInput = is_string($_GET["id"]) ? trim($_GET["id"]) : "";

	// Memvalidasi ID sebagai bilangan bulat positif.
	$idValid = filter_var(
		$idInput,
		FILTER_VALIDATE_INT,
		["options" => ["min_range" => 1]]
	);

	if ($idValid === false) {
		$pesanEdit = "ID data tidak valid.";
	} else {
		// P13: Mengambil satu record berdasarkan ID.
		$sqlEdit = "SELECT * FROM tbl_kontak_2611500009 WHERE id = ?";
		$stmtEdit = mysqli_prepare($koneksi, $sqlEdit);

		if (!$stmtEdit) {
			$pesanEdit = "Kueri pengambilan data gagal disiapkan.";
		} else {
			mysqli_stmt_bind_param($stmtEdit, "i", $idValid);

			if (!mysqli_stmt_execute($stmtEdit)) {
				$pesanEdit = "Kueri pengambilan data gagal dijalankan.";
			} else {
				$hasilEdit = mysqli_stmt_get_result($stmtEdit);

				if ($hasilEdit === false) {
					$pesanEdit = "Hasil pengambilan data gagal dibaca.";
				} else {
					$dataEdit = mysqli_fetch_assoc($hasilEdit);
					if ($dataEdit === null) {
						$pesanEdit = "Data dengan ID tersebut tidak ditemukan.";
					} else {
						$pesanEdit = "Data berhasil ditemukan.";
					}
					mysqli_free_result($hasilEdit);
				}
			}
		}
	}

	// Statement hanya ditutup jika berhasil dibuat (ID valid).
	if (isset($stmtEdit) && $stmtEdit) {
		mysqli_stmt_close($stmtEdit);
	}
}
// ---------------------------------------------------------------
// P12: Pemrosesan formulir (POST) dengan pola yang sama untuk
// formulir Kontak dan formulir Rencana Kegiatan:
//   validasi -> simpan/proses -> flash message + old input -> PRG
//
// Session formulir Kontak:
//   form_errors, status_validasi, old_input
// Session formulir Rencana Kegiatan:
//   kegiatan_errors, kegiatan_status, kegiatan_old_input, kegiatan
// ---------------------------------------------------------------
$errors = [];
if ($_SERVER["REQUEST_METHOD"] === "POST") {

	// Menentukan formulir mana yang dikirim melalui input tersembunyi "form_type".
	$formType = ambilTeks("form_type");
	$anchor = "home";

	// P14
	$aksiForm = "";
	$idUpdate = null;

	// P14: Aksi dan primary key hanya diperiksa untuk formulir Kontak.
	if ($formType === "contact") {
		$aksiForm = is_string($_POST["aksi"] ?? null) ? $_POST["aksi"] : "";

		// P15: menamnahkan aksi hapus
		if (!in_array($aksiForm, ["tambah", "update", "hapus"], true)) {
			$_SESSION["form_errors"] = ["Aksi formulir tidak valid. Tidak ada perubahan data yang dilakukan."];
			$_SESSION["blokir_form"] = true;
			header("Location: index.php#contact");
			exit;
		}

		// P15: Memvalidasi primary key sebelum proses DELETE.
		if ($aksiForm === "hapus") {
			$idInput = is_string($_POST["id"] ?? null) ? trim($_POST["id"]) : "";
			$idHapus = filter_var($idInput, FILTER_VALIDATE_INT, ["options" => ["min_range" => 1]]);
			if ($idHapus === false) {
				$_SESSION["form_errors"] = ["ID data tidak valid. Penghapusan tidak dapat dilakukan."];
				unset($_SESSION["status_validasi"], $_SESSION["old_input"]);
			} else {
				$sqlDelete = "DELETE FROM tbl_kontak_2611500009 WHERE id = ?";
				$stmtDelete = mysqli_prepare($koneksi, $sqlDelete);

				if (!$stmtDelete) {
					$_SESSION["form_errors"] = ["Kueri DELETE gagal disiapkan."];
					unset($_SESSION["status_validasi"], $_SESSION["old_input"]);
				} else {
					mysqli_stmt_bind_param($stmtDelete, "i", $idHapus);

					if (mysqli_stmt_execute($stmtDelete)) {
						if (mysqli_stmt_affected_rows($stmtDelete) === 1) {
							$_SESSION["status_validasi"] = "Data berhasil dihapus.";
							unset($_SESSION["form_errors"], $_SESSION["old_input"]);
						} else {
							$_SESSION["form_errors"] = ["Data tidak ditemukan atau tidak ada data yang dihapus."];
							unset($_SESSION["status_validasi"], $_SESSION["old_input"]);
						}
					} else {
						$_SESSION["form_errors"] = ["Penghapusan data gagal dijalankan."];
						unset($_SESSION["status_validasi"], $_SESSION["old_input"]);
					}

					mysqli_stmt_close($stmtDelete);
				}
			}
			header("Location: index.php#contact");
			exit;
		}

		// P14: Memvalidasi primary key sebelum proses UPDATE.
		if ($aksiForm === "update") {
			$idInput = is_string($_POST["id"] ?? null) ? trim($_POST["id"]) : "";
			$idUpdate = filter_var($idInput, FILTER_VALIDATE_INT, ["options" => ["min_range" => 1]]);
			if ($idUpdate === false) {
				$_SESSION["form_errors"] = ["ID data tidak valid. Perubahan tidak dapat disimpan."];
				$_SESSION["old_input"] = [];
				$_SESSION["blokir_form"] = true;
				header("Location: index.php#contact");
				exit;
			}
		}
	}

	// =============================================================
	// FORMULIR KONTAK
	// =============================================================
	if ($formType === "contact") {
		$anchor = "contact";

		// Mengambil data teks dari formulir tambah maupun edit
		$nama = is_string($_POST["nama"] ?? null) ? trim($_POST["nama"]) : "";
		$email = is_string($_POST["email"] ?? null) ? trim($_POST["email"]) : "";
		$semesterForm = is_string($_POST["semester"] ?? null) ? trim($_POST["semester"]) : "";
		$tanggal = is_string($_POST["tanggal"] ?? null) ? trim($_POST["tanggal"]) : "";
		$jenisPesan = is_string($_POST["jenis_pesan"] ?? null) ? trim($_POST["jenis_pesan"]) : "";
		$prodi = is_string($_POST["prodi"] ?? null) ? trim($_POST["prodi"]) : "";
		$pesan = is_string($_POST["pesan"] ?? null) ? trim($_POST["pesan"]) : "";

		// Mengambil data checkbox.
		$minatInput = $_POST["minat"] ?? [];
		$minatValid = [];
		if (is_array($minatInput)) {
			foreach ($minatInput as $pilihan) {
				if (is_string($pilihan) && in_array($pilihan, ["HTML", "CSS"], true)) {
					$minatValid[] = $pilihan;
				}
			}
		}
		$minatValid = array_values(array_unique($minatValid));

		// Validasi sisi peladen (diperbarui di P14).
		if (strlen($nama) < 3 || strlen($nama) > 50) $errors[] = "Nama harus diisi 3 sampai 50 karakter.";
		if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Alamat email tidak valid.";
		$semesterValid = filter_var($semesterForm, FILTER_VALIDATE_INT);
		if ($semesterValid === false || $semesterValid < 1 || $semesterValid > 14) $errors[] = "Semester harus berupa angka 1 sampai 14.";
		$tanggalValid = false;
		if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $tanggal)) {
			$bagianTanggal = explode("-", $tanggal);
			$tanggalValid = checkdate((int) $bagianTanggal[1], (int) $bagianTanggal[2], (int) $bagianTanggal[0]);
		}
		if (!$tanggalValid) $errors[] = "Tanggal kunjungan tidak valid.";
		if (!in_array($jenisPesan, ["pertanyaan", "saran"], true)) $errors[] = "Jenis pesan tidak valid.";
		if (count($minatValid) === 0) $errors[] = "Pilih minimal satu topik yang diminati.";
		if (!in_array($prodi, ["SI", "TI"], true)) $errors[] = "Program studi tidak valid.";
		if ($pesan === "" || strlen($pesan) > 300) $errors[] = "Pesan harus diisi dan maksimal 300 karakter.";

		// Menyimpan input untuk ditampilkan kembali jika validasi gagal.
		$oldInput = [
			"nama"        => $nama,
			"email"       => $email,
			"semester"    => $semesterForm,
			"tanggal"     => $tanggal,
			"jenis_pesan" => $jenisPesan,
			"minat"       => $minatValid,
			"prodi"       => $prodi,
			"pesan"       => $pesan
		];

		if (count($errors) > 0) {
			// Menyimpan pesan kesalahan dan input lama ke session.
			$_SESSION["form_errors"] = $errors;
			$_SESSION["old_input"] = $oldInput;
			unset($_SESSION["status_validasi"]);
		} elseif ($aksiForm === "update") {
			// Memastikan primary key valid benar-benar menunjuk record yang ada.
			$sqlCek = "SELECT id FROM tbl_kontak_2611500009 WHERE id = ?";
			$stmtCek = mysqli_prepare($koneksi, $sqlCek);
			$recordAda = false;
			if ($stmtCek) {
				mysqli_stmt_bind_param($stmtCek, "i", $idUpdate);
				if (mysqli_stmt_execute($stmtCek)) {
					$hasilCek = mysqli_stmt_get_result($stmtCek);
					$recordAda = $hasilCek && mysqli_num_rows($hasilCek) === 1;
					if ($hasilCek) mysqli_free_result($hasilCek);
				}
				mysqli_stmt_close($stmtCek);
			}

			if (!$recordAda) {
				$_SESSION["form_errors"] = ["Data yang akan diubah tidak ditemukan atau tidak dapat diperiksa."];
				$_SESSION["old_input"] = $oldInput;
			} else {
				// Menggabungkan pilihan minat menjadi satu teks.
				$minat = implode(", ", $minatValid);

				$sqlUpdate = "UPDATE tbl_kontak_2611500009 SET nama = ?, email = ?, semester = ?, tanggal = ?, jenis_pesan = ?, minat = ?, prodi = ?, pesan = ? WHERE id = ?";

				$stmtUpdate = mysqli_prepare($koneksi, $sqlUpdate);

				if ($stmtUpdate) {
					mysqli_stmt_bind_param(
						$stmtUpdate,
						"ssisssssi",
						$nama,
						$email,
						$semesterValid,
						$tanggal,
						$jenisPesan,
						$minat,
						$prodi,
						$pesan,
						$idUpdate
					);

					if (mysqli_stmt_execute($stmtUpdate)) {
						$_SESSION["status_validasi"] = "Perubahan data berhasil disimpan.";
						unset($_SESSION["form_errors"], $_SESSION["old_input"]);
					} else {
						$_SESSION["form_errors"] = ["Perubahan data gagal disimpan ke database."];
						$_SESSION["old_input"] = $oldInput;
					}
					mysqli_stmt_close($stmtUpdate);
				} else {
					$_SESSION["form_errors"] = ["Kueri UPDATE gagal disiapkan."];
					$_SESSION["old_input"] = $oldInput;
				}
			}
		} else {
			// Proses CREATE: menggabungkan pilihan minat menjadi satu teks.
			$minat = implode(", ", $minatValid);

			// Menyiapkan kueri INSERT.
			$sqlInsert = "INSERT INTO tbl_kontak_2611500009
						(nama, email, semester, tanggal, jenis_pesan, minat, prodi, pesan)
						VALUES (?, ?, ?, ?, ?, ?, ?, ?)";

			$stmt = mysqli_prepare($koneksi, $sqlInsert);

			if ($stmt) {
				// Mengikat nilai ke parameter kueri.
				mysqli_stmt_bind_param(
					$stmt,
					"ssisssss",
					$nama,
					$email,
					$semesterValid,
					$tanggal,
					$jenisPesan,
					$minat,
					$prodi,
					$pesan
				);

				// Menjalankan kueri INSERT.
				if (mysqli_stmt_execute($stmt)) {
					$_SESSION["status_validasi"] =
						"Data berhasil disimpan ke database.";
					unset($_SESSION["form_errors"]);
					unset($_SESSION["old_input"]);
				} else {
					$_SESSION["form_errors"] = [
						"Data gagal disimpan ke database."
					];
					$_SESSION["old_input"] = $oldInput;
					unset($_SESSION["status_validasi"]);
				}

				mysqli_stmt_close($stmt);
			} else {
				$_SESSION["form_errors"] = [
					"Kueri penyimpanan data gagal disiapkan."
				];
				$_SESSION["old_input"] = $oldInput;
				unset($_SESSION["status_validasi"]);
			}
		}

		// =============================================================
		// FORMULIR RENCANA KEGIATAN (mengikuti pola formulir Kontak)
		// =============================================================
	} elseif ($formType === "rencanakegiatan") {
		$anchor = "rencanakegiatan";

		// Mengambil dan merapikan data formulir.
		$namaKegiatan       = ambilTeks("namakegiatan");
		$kategoriKegiatan   = ambilTeks("kategorikegiatan");
		$tanggalPelaksanaan = ambilTeks("tanggalpelaksanaan");
		$lokasiKegiatan     = ambilTeks("lokasikegiatan");
		$deskripsiKegiatan  = ambilTeks("deskripsikegiatan");

		// Validasi nama kegiatan.
		$panjangNama = mb_strlen($namaKegiatan, "UTF-8");
		if ($panjangNama < 3 || $panjangNama > 50) {
			$errors[] = "Nama kegiatan harus diisi 3 sampai 50 karakter.";
		}

		// Validasi kategori kegiatan.
		if (!in_array($kategoriKegiatan, ["Wajib", "Tidak Wajib"], true)) {
			$errors[] = "Pilih kategori kegiatan (Wajib atau Tidak Wajib).";
		}

		// Validasi tanggal pelaksanaan.
		if (!tanggalValid($tanggalPelaksanaan)) {
			$errors[] = "Tanggal pelaksanaan tidak valid.";
		}

		// Validasi lokasi kegiatan.
		if (!in_array($lokasiKegiatan, ["Di Luar Kampus", "Di Dalam Kampus"], true)) {
			$errors[] = "Pilih lokasi kegiatan.";
		}

		// Validasi deskripsi kegiatan.
		$panjangDeskripsi = mb_strlen($deskripsiKegiatan, "UTF-8");
		if ($panjangDeskripsi === 0 || $panjangDeskripsi > 300) {
			$errors[] = "Deskripsi kegiatan harus diisi dan maksimal 300 karakter.";
		}

		// Menyimpan input untuk ditampilkan kembali jika validasi gagal.
		$oldKegiatan = [
			"namakegiatan"       => $namaKegiatan,
			"kategorikegiatan"   => $kategoriKegiatan,
			"tanggalpelaksanaan" => $tanggalPelaksanaan,
			"lokasikegiatan"     => $lokasiKegiatan,
			"deskripsikegiatan"  => $deskripsiKegiatan
		];

		if (count($errors) > 0) {
			$_SESSION["kegiatan_errors"] = $errors;
			$_SESSION["kegiatan_old_input"] = $oldKegiatan;
			unset($_SESSION["kegiatan_status"]);
		} else {
			// Data valid: simpan ke session untuk ditampilkan (tanpa basis data).
			$_SESSION["kegiatan"] = $oldKegiatan;
			$_SESSION["kegiatan_status"] = "Rencana kegiatan berhasil dikirim.";
			unset($_SESSION["kegiatan_errors"]);
			unset($_SESSION["kegiatan_old_input"]);
		}
	}

	// P14: PRG; pertahankan konteks edit jika proses UPDATE gagal.
	$updateGagal = ($aksiForm === "update" && count($_SESSION["form_errors"] ?? []) > 0);
	$tujuan = $updateGagal
		? "index.php?id=" . $idUpdate . "#contact"
		: "index.php#" . $anchor;
	header("Location: " . $tujuan);
	exit;
}

// P12: Mengambil pesan sementara dari session setelah redirect (Kontak).
$errors = $_SESSION["form_errors"] ?? [];
$statusValidasi = $_SESSION["status_validasi"] ?? "";
$oldInput = $_SESSION["old_input"] ?? [];
$hasOldInput = isset($_SESSION["old_input"]);
// P14
$blokirForm = $_SESSION["blokir_form"] ?? false;

// P12: Mengambil pesan sementara dari session setelah redirect (Rencana Kegiatan).
$errorsKegiatan = $_SESSION["kegiatan_errors"] ?? [];
$statusKegiatan = $_SESSION["kegiatan_status"] ?? "";
$oldKegiatan = $_SESSION["kegiatan_old_input"] ?? [];

// Menghapus data sementara agar hanya ditampilkan satu kali.
unset($_SESSION["form_errors"]);
unset($_SESSION["status_validasi"]);
unset($_SESSION["old_input"]);
unset($_SESSION["kegiatan_errors"]);
unset($_SESSION["kegiatan_status"]);
unset($_SESSION["kegiatan_old_input"]);
// P14
unset($_SESSION["blokir_form"]);

// P13: Menentukan mode formulir dan status record.
$modeEdit = isset($_GET["id"]);
$recordDitemukan = ($dataEdit !== null);
// P14: Modif penentuan sumber nilai awal formulir.
$nilaiForm = ($recordDitemukan && !$hasOldInput) ? $dataEdit : $oldInput;

// P14: Modif mengubah data minat dari database menjadi larik.
$minatForm = ($recordDitemukan && !$hasOldInput)
	? array_map("trim", explode(",", $dataEdit["minat"]))
	: ($oldInput["minat"] ?? []);

// P6: PHP dasar dan pemrograman sisi peladen
// Bagian 1: Variabel dan konstanta
$nim = "2611500009";
$namaMahasiswa = "Willy Andreansyah";
$programStudi = "TI";
$tahunAkademik = "2026/2027";
$semester = 1;
$ipk = 3.75;
$statusAktif = true;
$catatanTambahan = null;

const NAMA_MATA_KULIAH = "Pemrograman Web Dasar";
const PROFIL_GITHUB = "willyandreansyah";

// Bagian 2: Operator
$batasSemester = 8;
$sisaSemester = $batasSemester - $semester;
$semesterValid = $semester >= 1 && $semester <= $batasSemester;
$statusSemester = ($semesterValid && $statusAktif) ? "Sesuai rentang" : "Perlu diperiksa";

// Bagian 3: Percabangan if-elseif-else
if ($semester < 3) {
	$keteranganSemester = "Semester awal";
} elseif ($semester <= 6) {
	$keteranganSemester = "Semester menengah";
} else {
	$keteranganSemester = "Semester akhir";
}

$namaProdi = ($programStudi == "SI") ? "Sistem Informasi" : (($programStudi == "TI") ? "Teknik Informatika" : "Lainnya");

// Bagian 4: Percabangan switch-case-default
switch ($programStudi) {
	case "SI":
		$fokusProgramStudi = "Sistem informasi dan proses bisnis";
		break;
	case "TI":
		$fokusProgramStudi = "Komputasi dan pengembangan perangkat lunak";
		break;
	default:
		$fokusProgramStudi = "Belum ditentukan";
}

// Bagian 5: Array label untuk menampilkan hasil Rencana Kegiatan dengan foreach
$labelKegiatan = [
	"namakegiatan"       => "Nama Kegiatan",
	"kategorikegiatan"   => "Kategori Kegiatan",
	"tanggalpelaksanaan" => "Tanggal Pelaksanaan",
	"lokasikegiatan"     => "Lokasi Kegiatan",
	"deskripsikegiatan"  => "Deskripsi Kegiatan",
];
?>
<!doctype html>
<html lang="id">

<head>
	<meta charset="UTF-8" />
	<meta name="viewport" content="width=device-width, initial-scale=1.0" />
	<title>Profil Mahasiswa</title>
	<link rel="stylesheet" href="style.css?v=5" />
</head>

<body>
	<header>
		<div class="header-top">
			<h1>Profil Mahasiswa</h1>

			<button
				class="nav-toggle"
				id="navToggle"
				type="button"
				aria-label="Buka navigasi"
				aria-controls="navMenu"
				aria-expanded="false">
				&#9776;
			</button>
		</div>

		<nav>
			<ul id="navMenu">
				<li><a href="#home">Beranda</a></li>
				<li><a href="#about">Tentang</a></li>
				<li><a href="#contact">Kontak</a></li>
				<li><a href="#rencanakegiatan">Rencana Kegiatan</a></li>
			</ul>
		</nav>
	</header>

	<main>
		<section id="home">
			<h2>Selamat Datang</h2>
			<p>Halo, saya <strong><?= bersihkan($namaMahasiswa); ?></strong>. Saya sedang mempelajari matakuliah <strong><?= bersihkan(NAMA_MATA_KULIAH); ?></strong> pada tahun akademik <?= bersihkan($tahunAkademik); ?>.</p>

			<img src="img/foto-profil.jpg?v=2" alt="Foto profil Nama Mahasiswa" />
		</section>

		<section id="about">
			<h2>Tentang Saya</h2>

			<article>
				<h3>Profil Singkat</h3>
				<p>Program Studi: <?= bersihkan($namaProdi . " (" . $programStudi . ")"); ?></p>
				<p>Fokus program studi: <?= bersihkan($fokusProgramStudi); ?></p>
				<p>Status mahasiswa: <?= $statusAktif ? "Aktif" : "Tidak aktif"; ?></p>
				<p>Semester: <?= bersihkan($semester . " (" . $keteranganSemester . ")"); ?></p>
				<p>Sisa semester hingga batas: <?= bersihkan($sisaSemester); ?></p>
				<p>Pemeriksaan rentang semester: <?= bersihkan($statusSemester); ?></p>
				<p>IPK: <?= number_format($ipk, 2, ',', '.'); ?></p>
				<p>Catatan tambahan: <?= $catatanTambahan === null ? "Belum ada" : bersihkan($catatanTambahan); ?></p>

				<h3>Target Belajar (Perulangan for)</h3>
				<ol>
					<?php
					// Perulangan for tanpa array; materi larik dibahas pada P9.
					for ($i = 1; $i <= 5; $i++) {
						echo "<li>Target belajar ke-" . $i . ": ";
						switch ($i) {
							case 1:
								echo "Memahami sintaks dasar PHP.";
								break;
							case 2:
								echo "Menggunakan variabel dan konstanta.";
								break;
							case 3:
								echo "Menerapkan operator dan percabangan.";
								break;
							case 4:
								echo "Menggunakan perulangan for dan while.";
								break;
							default:
								echo "Belum dipetakan";
								break;
						}
						echo "</li>";
					}
					?>
				</ol>

				<h3>Semester (Perulangan while):</h3>
				<ol>
					<?php
					$nomorSemester = 1;
					while ($nomorSemester <= 3) {
						echo "<li>Semester " . $nomorSemester . "</li>";
						$nomorSemester++; // operator penugasan
					}
					?>
				</ol>
			</article>
		</section>

		<section id="rencanakegiatan">
			<h2>Rencana Kegiatan Mahasiswa</h2>

			<?php if (count($errorsKegiatan) > 0): ?>
				<ul class="form-feedback-error">
					<?php foreach ($errorsKegiatan as $error): ?>
						<li><?= bersihkan($error); ?></li>
					<?php endforeach; ?>
				</ul>
			<?php elseif ($statusKegiatan !== ""): ?>
				<p class="form-feedback-success">
					<?= bersihkan($statusKegiatan); ?>
				</p>
			<?php endif; ?>

			<form id="rencanakegiatanForm" class="js-rencanakegiatan-form" data-validation="rencanakegiatan" action="index.php" method="post" novalidate>
				<input type="hidden" name="form_type" value="rencanakegiatan" />

				<p class="form-feedback" data-form-feedback aria-live="polite"></p>

				<div class="form-group">
					<label for="namakegiatan">Nama Kegiatan</label><br />

					<input class="input-form" type="text" id="namakegiatan" name="namakegiatan" placeholder="Nama Kegiatan" minlength="3" maxlength="50" required
						value="<?= htmlspecialchars($oldKegiatan["namakegiatan"] ?? "", ENT_QUOTES, "UTF-8") ?>" />
				</div>

				<div class="form-group">
					<p>Kategori Kegiatan</p>

					<input type="radio" id="wajib" name="kategorikegiatan" value="Wajib" required
						<?= ($oldKegiatan["kategorikegiatan"] ?? "") === "Wajib" ? "checked" : "" ?> />
					<label for="wajib">Wajib</label>

					<input type="radio" id="tidakwajib" name="kategorikegiatan" value="Tidak Wajib"
						<?= ($oldKegiatan["kategorikegiatan"] ?? "") === "Tidak Wajib" ? "checked" : "" ?> />
					<label for="tidakwajib">Tidak Wajib</label>
				</div>

				<div class="form-group">
					<label for="tanggalpelaksanaan">Tanggal Pelaksanaan</label><br />

					<input class="input-form" type="date" id="tanggalpelaksanaan" name="tanggalpelaksanaan" required
						value="<?= htmlspecialchars($oldKegiatan["tanggalpelaksanaan"] ?? "", ENT_QUOTES, "UTF-8") ?>" />
				</div>

				<div class="form-group">
					<label for="lokasikegiatan">Lokasi Kegiatan</label><br />

					<select class="input-form" id="lokasikegiatan" name="lokasikegiatan" required>
						<option value="">-- Pilih Lokasi Kegiatan --</option>
						<option value="Di Luar Kampus" <?= ($oldKegiatan["lokasikegiatan"] ?? "") === "Di Luar Kampus" ? "selected" : "" ?>>Di Luar Kampus</option>
						<option value="Di Dalam Kampus" <?= ($oldKegiatan["lokasikegiatan"] ?? "") === "Di Dalam Kampus" ? "selected" : "" ?>>Di Dalam Kampus</option>
					</select>
				</div>

				<div class="form-group">
					<label for="deskripsikegiatan">Deskripsi Kegiatan</label><br />

					<textarea class="input-form" id="deskripsikegiatan" name="deskripsikegiatan" maxlength="300" placeholder="Tulis deskripsi kegiatan" required><?= htmlspecialchars($oldKegiatan["deskripsikegiatan"] ?? "", ENT_QUOTES, "UTF-8") ?></textarea>
				</div>

				<button type="submit">Kirim</button>
				<button type="reset">Batal</button>
			</form>

			<?php if (isset($_SESSION["kegiatan"])): ?>
				<article id="hasilRencanakegiatan" class="submission-result" aria-live="polite">
					<h3>Data Formulir yang Dikirim</h3>
					<?php foreach ($labelKegiatan as $kunci => $label): ?>
						<?php $nilai = $_SESSION["kegiatan"][$kunci] ?? ""; ?>
						<p>
							<strong><?= bersihkan($label); ?>:</strong>
							<?= $kunci === "deskripsikegiatan" ? nl2br(bersihkan($nilai)) : bersihkan($nilai) ?>
						</p>
					<?php endforeach; ?>
				</article>
			<?php endif; ?>
		</section>

		<section id="contact">
			<h2>Kontak</h2>

			<p>
				Kunjungi
				<a target="_blank" href="https://github.com/<?= bersihkan(PROFIL_GITHUB); ?>">profil GitHub saya</a>.
			</p>

			<?php if (count($errors) > 0): ?>
				<ul class="form-feedback-error">
					<?php foreach ($errors as $error): ?>
						<li><?= bersihkan($error); ?></li>
					<?php endforeach; ?>
				</ul>
			<?php elseif ($statusValidasi !== ""): ?>
				<p class="form-feedback-success">
					<?= bersihkan($statusValidasi); ?>
				</p>
			<?php endif; ?>

			<?php if (!$blokirForm): ?>
				<form id="contactForm" class="js-contact-form <?= $modeEdit ? 'form-edit' : 'form-tambah' ?>"
					<?= !$modeEdit ? 'data-validation="contact"' : '' ?>
					action="index.php" method="post" novalidate>

					<input type="hidden" name="form_type" value="contact" />

					<?php if ($modeEdit && $recordDitemukan): ?>
						<input type="hidden" name="aksi" value="update" />
						<input type="hidden" name="id" value="<?= bersihkan($dataEdit["id"]); ?>" />
					<?php elseif (!$modeEdit): ?>
						<input type="hidden" name="aksi" value="tambah" />
					<?php endif; ?>

					<p class="form-feedback" data-form-feedback aria-live="polite"></p>

					<div class="form-group">
						<label for="nama">Nama Lengkap</label><br />

						<input
							class="input-form"
							type="text"
							id="nama"
							name="nama"
							placeholder="Masukkan nama lengkap"
							minlength="3"
							maxlength="50"
							required
							value="<?= bersihkan($nilaiForm["nama"] ?? "") ?>" />
					</div>

					<div class="form-group">
						<label for="email">Email</label><br />

						<input class="input-form" type="email" id="email" name="email" placeholder="nama@email.com" required
							value="<?= bersihkan($nilaiForm["email"] ?? "") ?>" />
					</div>

					<div class="form-group">
						<label for="semester">Semester</label><br />

						<input class="input-form" type="number" id="semester" name="semester" min="1" max="14" required
							value="<?= bersihkan($nilaiForm["semester"] ?? "") ?>" />
					</div>

					<div class="form-group">
						<label for="tanggal">Tanggal Kunjungan</label><br />

						<input class="input-form" type="date" id="tanggal" name="tanggal" required
							value="<?= bersihkan($nilaiForm["tanggal"] ?? "") ?>" />
					</div>

					<div class="form-group">
						<p>Jenis Pesan</p>

						<input type="radio" id="pertanyaan" name="jenis_pesan" value="pertanyaan" required
							<?= ($nilaiForm["jenis_pesan"] ?? "") === "pertanyaan" ? "checked" : "" ?> />
						<label for="pertanyaan">Pertanyaan</label>

						<input type="radio" id="saran" name="jenis_pesan" value="saran"
							<?= ($nilaiForm["jenis_pesan"] ?? "") === "saran" ? "checked" : "" ?> />
						<label for="saran">Saran</label>
					</div>

					<div class="form-group">
						<p>Topik yang Diminati</p>

						<input type="checkbox" id="minat-html" name="minat[]" value="HTML"
							<?= in_array("HTML", $minatForm, true) ? "checked" : "" ?> />
						<label for="minat-html">HTML</label>

						<input type="checkbox" id="minat-css" name="minat[]" value="CSS"
							<?= in_array("CSS", $minatForm, true) ? "checked" : "" ?> />
						<label for="minat-css">CSS</label>
					</div>

					<div class="form-group">
						<label for="prodi">Program Studi</label><br />

						<select class="input-form" id="prodi" name="prodi" required>
							<option value="">-- Pilih Program Studi --</option>
							<option value="SI" <?= ($nilaiForm["prodi"] ?? "") === "SI" ? "selected" : "" ?>>Sistem Informasi</option>
							<option value="TI" <?= ($nilaiForm["prodi"] ?? "") === "TI" ? "selected" : "" ?>>Teknik Informatika</option>
						</select>
					</div>

					<div class="form-group">
						<label for="pesan">Pesan</label><br />

						<textarea
							class="input-form"
							id="pesan"
							name="pesan"
							maxlength="300"
							placeholder="Tulis pesan Anda"
							required><?= bersihkan($nilaiForm["pesan"] ?? "") ?></textarea>
					</div>
					<?php if ($modeEdit && $recordDitemukan): ?>
						<button type="submit">Simpan Perubahan</button>
						<a href="index.php#contact">Batal</a>
					<?php elseif (!$modeEdit): ?>
						<button type="submit">Kirim</button>
						<button type="reset">Batal</button>
					<?php endif; ?>
				</form>
			<?php endif; ?>

			<?php if (isset($_GET["id"])): ?>
				<p><?= bersihkan($pesanEdit); ?></p>
			<?php endif; ?>

			<article id="hasilKontak" class="submission-result" aria-live="polite">
				<h3>Data Kontak dari Basis Data</h3>
				<?php if (count($dataKontak) > 0): ?>

					<!-- Perulangan foreach untuk menampilkan data kontak. -->
					<?php foreach ($dataKontak as $data): ?>
						<section>
							<!-- P13/P15-->
							<div class="aksi-data">
								<a class="btn-edit" href="index.php?id=<?= bersihkan($data["id"]); ?>#contact">Edit</a>
								<form action="index.php" method="post"
									onsubmit="return confirm('Apakah Anda yakin ingin menghapus data ini?');">
									<input type="hidden" name="form_type" value="contact" />
									<input type="hidden" name="aksi" value="hapus" />
									<input type="hidden" name="id" value="<?= bersihkan($data["id"]); ?>" />
									<button class="btn-delete" type="submit">Delete</button>
								</form>
							</div>

							<!-- Data kontak ditampilkan di sini. -->
							<p><strong>ID:</strong> <?= bersihkan($data["id"]); ?></p>
							<p><strong>Nama:</strong> <?= bersihkan($data["nama"]); ?></p>
							<p><strong>Email:</strong> <?= bersihkan($data["email"]); ?></p>
							<p><strong>Semester:</strong> <?= bersihkan($data["semester"]); ?></p>
							<p><strong>Tanggal Kunjungan:</strong> <?= bersihkan($data["tanggal"]); ?></p>
							<p><strong>Jenis Pesan:</strong> <?= bersihkan($data["jenis_pesan"]); ?></p>
							<p><strong>Topik yang Diminati:</strong> <?= bersihkan($data["minat"]); ?></p>
							<p><strong>Program Studi:</strong> <?= bersihkan($data["prodi"]); ?></p>
							<p><strong>Pesan:</strong> <?= nl2br(bersihkan($data["pesan"])); ?></p>
						</section>
					<?php endforeach; ?>
				<?php else: ?>
					<p>Belum ada data kontak yang tersimpan.</p>
				<?php endif; ?>
			</article>
		</section>
	</main>

	<footer>
		<p>&copy; <?= date("Y"); ?> <?= bersihkan($namaMahasiswa); ?> [<?= bersihkan($nim); ?>]</p>
	</footer>
	<script src="script.js?v=2"></script>
</body>

</html>