<?php
// Memulai session untuk menyimpan data siswa sementara.
session_start();

// Membuat array siswa jika belum tersedia.
if (!isset($_SESSION['siswa'])) {
    $_SESSION['siswa'] = [];
}

// Menyiapkan variabel untuk pesan kesalahan.
$error = "";

// Mengecek apakah tombol Tambah Data ditekan.
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Mengambil nama siswa dari form.
    $nama = trim($_POST['nama'] ?? '');

    // Mengambil nilai Matematika dari form.
    $matematika = $_POST['matematika'] ?? '';

    // Mengambil nilai Bahasa dari form.
    $bahasa = $_POST['bahasa'] ?? '';

    // Mengambil nilai IPA dari form.
    $ipa = $_POST['ipa'] ?? '';

    // Memastikan nama tidak kosong.
    if ($nama == "") {
        $error = "Nama siswa harus diisi.";

    // Memastikan semua nilai berupa angka antara 0 sampai 100.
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

        // Mengubah nilai menjadi tipe data angka.
        $matematika = (float) $matematika;
        $bahasa = (float) $bahasa;
        $ipa = (float) $ipa;

        // Menghitung total nilai ketiga mata pelajaran.
        $total = $matematika + $bahasa + $ipa;

        // Menghitung rata-rata dari ketiga mata pelajaran.
        $rata_rata = $total / 3;

        // Menentukan keterangan kelulusan siswa.
        if ($rata_rata >= 70) {
            $keterangan = "Lulus";
        } else {
            $keterangan = "Tidak Lulus";
        }

        // Menyimpan data siswa ke dalam session.
        $_SESSION['siswa'][] = [
            'nama' => $nama,
            'matematika' => $matematika,
            'bahasa' => $bahasa,
            'ipa' => $ipa,
            'total' => $total,
            'rata_rata' => $rata_rata,
            'keterangan' => $keterangan
        ];

        // Mengarahkan kembali ke halaman utama setelah berhasil.
        header("Location: index.php");
        exit;
    }
}

// Mengambil seluruh data siswa dari session.
$siswa = $_SESSION['siswa'];

// Menyiapkan variabel statistik.
$total_siswa = count($siswa);
$total_nilai = 0;

// Melakukan perulangan untuk menghitung statistik.
foreach ($siswa as $data) {

    // Menambahkan total nilai seluruh siswa.
    $total_nilai += $data['total'];

    // Mengambil nilai setiap mata pelajaran.
    $daftar_nilai = [
        $data['matematika'],
        $data['bahasa'],
        $data['ipa']
    ];
}

// Fungsi untuk menampilkan angka dengan dua angka desimal.
function formatNilai($nilai) {
    return number_format($nilai, 2, '.', '');
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <!-- Mengatur karakter agar mendukung bahasa Indonesia. -->
    <meta charset="UTF-8">

    <!-- Mengatur tampilan agar responsif di berbagai perangkat. -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Memberikan judul pada tab browser. -->
    <title>Aplikasi Pengolahan Nilai Ujian</title>

    <!-- Menghubungkan Bootstrap 5 melalui CDN. -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

    <!-- Navbar website. -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-success shadow fixed-top">
        <div class="container">

            <!-- Nama aplikasi pada navbar. -->
            <a class="navbar-brand fw-bold" href="index.php">
                Pengolahan Nilai Siswa
            </a>

            <!-- Tombol menu untuk tampilan mobile. -->
            <button class="navbar-toggler" type="button"
                data-bs-toggle="collapse" data-bs-target="#menuNavbar">
                <span class="navbar-toggler-icon"></span>
            </button>

            <!-- Isi menu navbar. -->
            <div class="collapse navbar-collapse" id="menuNavbar">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item fw-bold">
                        <a class="nav-link active" href="index.php">Home</a>
                    </li>
                </ul>
            </div>

        </div>
    </nav>

    <!-- Bagian identitas sekolah. -->
    <div class="container-fluid text-center bg-white py-4 border-bottom border-3 border-dark mt-5">

        <!-- Logo sekolah, ganti logo.png dengan logo resmi sekolah. -->
        <img src="sata-removebg-preview.png" alt="Logo Sekolah"
            width="90" height="90" class="mb-2">

        <!-- Judul aplikasi. -->
        <h5 class="fw-bold mb-0">Aplikasi Pengolahan Nilai Ujian</h5>

        <!-- Nama sekolah. -->
        <h6 class="fw-bold mb-1">SMK Negeri 1 Tengaran</h6>

        <!-- Alamat sekolah sesuai contoh kisi-kisi. -->
        <small class="text-muted">
            Jl. Darun'naim Desa Karangduren Kec. Tengaran Kab. Semarang
        </small>
    </div>

    <!-- Container utama halaman. -->
    <div class="container my-4">

        <!-- Form input data siswa. -->
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-4">

                <div class="card shadow-sm border-0">
                    <div class="card-header bg-success text-white text-center">
                        <h6 class="mb-0">Input Data Siswa</h6>
                    </div>

                    <div class="card-body">

                        <!-- Menampilkan pesan kesalahan jika ada. -->
                        <?php if ($error != ""): ?>
                            <div class="alert alert-danger">
                                <?= htmlspecialchars($error) ?>
                            </div>
                        <?php endif; ?>

                        <!-- Form mengirim data menggunakan metode POST. -->
                        <form method="POST">

                            <!-- Input nama siswa. -->
                            <div class="mb-3">
                                <label class="form-label">Nama Siswa</label>
                                <input type="text" name="nama"
                                    class="form-control"
                                    placeholder="Masukkan nama siswa" required>
                            </div>

                            <!-- Input nilai Matematika. -->
                            <div class="mb-3">
                                <label class="form-label">Nilai Matematika</label>
                                <input type="number" name="matematika"
                                    class="form-control"
                                    min="0" max="100" step="any" required>
                            </div>

                            <!-- Input nilai Bahasa. -->
                            <div class="mb-3">
                                <label class="form-label">Nilai Bahasa</label>
                                <input type="number" name="bahasa"
                                    class="form-control"
                                    min="0" max="100" step="any" required>
                            </div>

                            <!-- Input nilai IPA. -->
                            <div class="mb-3">
                                <label class="form-label">Nilai IPA</label>
                                <input type="number" name="ipa"
                                    class="form-control"
                                    min="0" max="100" step="any" required>
                            </div>

                            <!-- Tombol untuk mengirim data siswa. -->
                            <button type="submit" class="btn btn-success w-100">
                                Tambah Data
                            </button>

                        </form>
                    </div>
                </div>

            </div>
        </div>

        <!-- Bagian tabel daftar nilai siswa. -->
        <h5 class="fw-bold mt-5 mb-3">Daftar Nilai Siswa</h5>

        <div class="card border-0 shadow-sm">
            <div class="card-body">

                <!-- Membuat tabel menggunakan Bootstrap. -->
                <div class="table-responsive">
                    <table class="table table-bordered table-striped table-hover align-middle">

                        <!-- Judul kolom tabel. -->
                        <thead class="table-success">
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

                        <!-- Isi tabel berdasarkan data session. -->
                        <tbody>

                            <?php if ($total_siswa > 0): ?>

                                <!-- Melakukan perulangan untuk setiap siswa. -->
                                <?php foreach ($siswa as $index => $data): ?>

                                    <tr>
                                        <td><?= $index + 1 ?></td>

                                        <td><?= htmlspecialchars($data['nama']) ?></td>

                                        <td><?= formatNilai($data['matematika']) ?></td>

                                        <td><?= formatNilai($data['bahasa']) ?></td>

                                        <td><?= formatNilai($data['ipa']) ?></td>

                                        <td><?= formatNilai($data['total']) ?></td>

                                        <td><?= formatNilai($data['rata_rata']) ?></td>

                                        <!-- Menampilkan status kelulusan. -->
                                        <td>
                                            <?php if ($data['keterangan'] == "Lulus"): ?>
                                                <span class="badge bg-success">Lulus</span>
                                            <?php else: ?>
                                                <span class="badge bg-danger">Tidak Lulus</span>
                                            <?php endif; ?>
                                        </td>

                                        <!-- Tombol menuju halaman detail siswa. -->
                                        <td>
                                            <a href="detail.php?index=<?= $index ?>"
                                                class="btn btn-primary btn-sm">
                                                Detail
                                            </a>
                                        </td>
                                    </tr>

                                <?php endforeach; ?>

                            <?php else: ?>

                                <!-- Pesan jika belum ada data siswa. -->
                                <tr>
                                    <td colspan="9" class="text-center text-muted">
                                        Belum ada data siswa.
                                    </td>
                                </tr>

                            <?php endif; ?>

                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>

    <!-- Footer website. -->
    <footer class="bg-success text-white text-center py-3 mt-5">
        <small>&copy; 2026 Aplikasi Pengolahan Nilai Ujian - SMK Negeri 1 Tengaran</small>
    </footer>

    <!-- Menghubungkan JavaScript Bootstrap untuk navbar responsif. -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
