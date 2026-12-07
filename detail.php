
<?php
// Memulai session untuk mengambil data siswa.
session_start();

// Mengambil nomor index siswa dari URL.
$index = filter_input(INPUT_GET, 'index', FILTER_VALIDATE_INT);

// Memastikan data siswa tersedia dan index valid.
if (
    $index === false ||
    $index === null ||
    !isset($_SESSION['siswa'][$index])
) {
    // Kembali ke halaman utama jika data tidak ditemukan.
    header("Location: index.php");
    exit;
}

// Mengambil data siswa berdasarkan index yang dipilih.
$data = $_SESSION['siswa'][$index];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <!-- Mengatur karakter halaman. -->
    <meta charset="UTF-8">

    <!-- Membuat halaman responsif. -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Judul tab browser. -->
    <title>Detail Nilai Siswa</title>

    <!-- Menghubungkan Bootstrap 5. -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

    <!-- Navbar halaman detail. -->
    <nav class="navbar navbar-dark bg-success shadow">
        <div class="container">
            <a href="index.php" class="navbar-brand fw-bold">
                Pengolahan Nilai Siswa
            </a>
        </div>
    </nav>

    <!-- Container halaman detail. -->
    <div class="container my-5">

        <!-- Card untuk menampilkan detail siswa. -->
        <div class="card shadow-sm border-0">

            <!-- Judul halaman detail. -->
            <div class="card-header bg-success text-white">
                <h5 class="mb-0">Detail Nilai Siswa</h5>
            </div>

            <div class="card-body">

                <!-- Tabel informasi nilai siswa. -->
                <div class="table-responsive">
                    <table class="table table-bordered table-striped text-center align-middle">

                        <!-- Judul kolom tabel. -->
                        <thead class="table-success">
                            <tr>
                                <th>Nama</th>
                                <th>Matematika</th>
                                <th>Bahasa</th>
                                <th>IPA</th>
                                <th>Total</th>
                                <th>Rata-rata</th>
                                <th>Keterangan</th>
                            </tr>
                        </thead>

                        <!-- Isi tabel detail siswa. -->
                        <tbody>
                            <tr>
                                <td><?= htmlspecialchars($data['nama']) ?></td>

                                <td><?= number_format($data['matematika'], 2, '.', '') ?></td>

                                <td><?= number_format($data['bahasa'], 2, '.', '') ?></td>

                                <td><?= number_format($data['ipa'], 2, '.', '') ?></td>

                                <td><?= number_format($data['total'], 2, '.', '') ?></td>

                                <td><?= number_format($data['rata_rata'], 2, '.', '') ?></td>

                                <!-- Menampilkan status kelulusan siswa. -->
                                <td>
                                    <?php if ($data['keterangan'] == "Lulus"): ?>
                                        <span class="badge bg-success">Lulus</span>
                                    <?php else: ?>
                                        <span class="badge bg-danger">Tidak Lulus</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        </tbody>

                    </table>
                </div>

                <!-- Tombol kembali ke halaman utama. -->
                <a href="index.php" class="btn btn-secondary">
                    Kembali
                </a>

            </div>
        </div>

    </div>

    <!-- JavaScript Bootstrap. -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
