
<?php
// Memulai session untuk menyimpan data siswa sementara.
session_start();

// Membuat array siswa jika belum tersedia.
if (!isset($_SESSION['siswa'])) {
    $_SESSION['siswa'] = [];
}

// Menyiapkan variabel pesan kesalahan.
$error = "";

// Mengecek apakah form dikirim.
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Mengambil data dari form.
    $nama = trim($_POST['nama'] ?? '');
    $matematika = $_POST['matematika'] ?? '';
    $bahasa = $_POST['bahasa'] ?? '';
    $ipa = $_POST['ipa'] ?? '';

    // Memastikan nama tidak kosong.
    if ($nama == "") {
        $error = "Nama siswa harus diisi.";

    // Memastikan nilai antara 0 sampai 100.
    } elseif (
        !is_numeric($matematika) ||
        !is_numeric($bahasa) ||
        !is_numeric($ipa) ||
        $matematika < 0 || $matematika > 100 ||
        $bahasa < 0 || $bahasa > 100 ||
        $ipa < 0 || $ipa > 100
    ) {
        $error = "Nilai harus berupa angka antara 0 sampai 100.";

    } else {

        // Mengubah nilai menjadi angka.
        $matematika = (float) $matematika;
        $bahasa = (float) $bahasa;
        $ipa = (float) $ipa;

        // Menghitung total dan rata-rata.
        $total = $matematika + $bahasa + $ipa;
        $rata_rata = $total / 3;

        // Menentukan kelulusan.
        if ($rata_rata >= 70) {
            $keterangan = "Lulus";
        } else {
            $keterangan = "Tidak Lulus";
        }

        // Menyimpan data ke session.
        $_SESSION['siswa'][] = [
            'nama' => $nama,
            'matematika' => $matematika,
            'bahasa' => $bahasa,
            'ipa' => $ipa,
            'total' => $total,
            'rata_rata' => $rata_rata,
            'keterangan' => $keterangan
        ];

        // Kembali ke halaman utama.
        header("Location: index.php");
        exit;
    }
}

// Mengambil data siswa.
$siswa = $_SESSION['siswa'];
$total_siswa = count($siswa);

// Fungsi format angka.
function formatNilai($nilai) {
    return number_format($nilai, 2, '.', '');
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aplikasi Pengolahan Nilai Ujian</title>

    <!-- CSS eksternal -->
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <!-- IDENTITAS SEKOLAH -->
    <header class="school-header">

        <img src="sata-removebg-preview.png"
            alt="Logo Sekolah"
            class="school-logo">

        <h1>Aplikasi Pengolahan Nilai Ujian</h1>
        <h2>SMK Negeri 1 Tengaran</h2>

        <p>
            Jl. Darun'naim Desa Karangduren Kec. Tengaran Kab. Semarang
        </p>

    </header>

    <!-- KONTEN UTAMA -->
    <main class="main-container">

        <!-- FORM INPUT -->
        <section class="form-section">

            <div class="card form-card">

                <div class="card-header">
                    <h3>Input Data Siswa</h3>
                </div>

                <div class="card-body">

                    <?php if ($error != ""): ?>
                        <div class="alert alert-danger">
                            <?= htmlspecialchars($error) ?>
                        </div>
                    <?php endif; ?>

                    <form method="POST">

                        <div class="form-group">
                            <label for="nama">Nama Siswa</label>

                            <input type="text"
                                id="nama"
                                name="nama"
                                class="form-control"
                                placeholder="Masukkan nama siswa"
                                required>
                        </div>

                        <div class="form-group">
                            <label for="matematika">Nilai Matematika</label>

                            <input type="number"
                                id="matematika"
                                name="matematika"
                                class="form-control"
                                min="0"
                                max="100"
                                step="any"
                                required>
                        </div>

                        <div class="form-group">
                            <label for="bahasa">Nilai Bahasa</label>

                            <input type="number"
                                id="bahasa"
                                name="bahasa"
                                class="form-control"
                                min="0"
                                max="100"
                                step="any"
                                required>
                        </div>

                        <div class="form-group">
                            <label for="ipa">Nilai IPA</label>

                            <input type="number"
                                id="ipa"
                                name="ipa"
                                class="form-control"
                                min="0"
                                max="100"
                                step="any"
                                required>
                        </div>

                        <button type="submit" class="btn-submit">
                            Tambah Data
                        </button>

                    </form>

                </div>
            </div>

        </section>

        <!-- TABEL NILAI SISWA -->
        <section class="table-section">

            <h3 class="section-title">
                Daftar Nilai Siswa
            </h3>

            <div class="card table-card">

                <div class="table-wrapper">

                    <table class="student-table">

                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama</th>
                                <th>Matematika</th>
                                <th>Bahasa</th>
                                <th>IPA</th>
                                <th>Total</th>
                                <th>Rata-rata</th>
                                <th>Keterangan</th>
                                <th>Detail</th>
                            </tr>
                        </thead>

                        <tbody>

                            <?php if ($total_siswa > 0): ?>

                                <?php foreach ($siswa as $index => $data): ?>

                                    <tr>
                                        <td><?= $index + 1 ?></td>

                                        <td>
                                            <?= htmlspecialchars($data['nama']) ?>
                                        </td>

                                        <td><?= formatNilai($data['matematika']) ?></td>
                                        <td><?= formatNilai($data['bahasa']) ?></td>
                                        <td><?= formatNilai($data['ipa']) ?></td>
                                        <td><?= formatNilai($data['total']) ?></td>
                                        <td><?= formatNilai($data['rata_rata']) ?></td>

                                        <td>
                                            <?php if ($data['keterangan'] == "Lulus"): ?>
                                                <span class="status-badge status-lulus">
                                                    Lulus
                                                </span>
                                            <?php else: ?>
                                                <span class="status-badge status-tidak-lulus">
                                                    Tidak Lulus
                                                </span>
                                            <?php endif; ?>
                                        </td>

                                        <td>
                                            <a href="detail.php?index=<?= $index ?>"
                                                class="btn-detail">
                                                Detail
                                            </a>
                                        </td>
                                    </tr>

                                <?php endforeach; ?>

                            <?php else: ?>

                                <tr>
                                    <td colspan="9" class="empty-message">
                                        Belum ada data siswa.
                                    </td>
                                </tr>

                            <?php endif; ?>

                        </tbody>

                    </table>

                </div>
            </div>

        </section>

    </main>

    <!-- FOOTER -->
    <footer class="footer">
        <small>
            &copy; 2026 Aplikasi Pengolahan Nilai Ujian - SMK Negeri 1 Tengaran
        </small>
    </footer>

    <!-- JAVASCRIPT NAVBAR -->
    <script>
        const navbarToggle = document.querySelector('.navbar-toggle');
        const navbarMenu = document.querySelector('.navbar-menu');

        navbarToggle.addEventListener('click', function () {

            const isOpen = navbarMenu.classList.toggle('show');

            navbarToggle.setAttribute('aria-expanded', isOpen);

        });
    </script>

</body>
</html>
