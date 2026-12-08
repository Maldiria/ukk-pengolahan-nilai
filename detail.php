
<?php
// Memulai session.
session_start();

// Mengambil index siswa dari URL.
$index = filter_input(INPUT_GET, 'index', FILTER_VALIDATE_INT);

// Memastikan index valid dan data tersedia.
if (
    $index === false ||
    $index === null ||
    !isset($_SESSION['siswa'][$index])
) {
    header("Location: index.php");
    exit;
}

// Mengambil data siswa.
$data = $_SESSION['siswa'][$index];
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Detail Nilai Siswa</title>

    <!-- CSS eksternal -->
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <!-- NAVBAR -->
    <nav class="navbar">

        <div class="navbar-container">

            <a href="index.php" class="navbar-brand">
                Pengolahan Nilai Siswa
            </a>

        </div>

    </nav>

    <!-- KONTEN DETAIL -->
    <main class="detail-container">

        <section class="card detail-card">

            <!-- JUDUL -->
            <div class="detail-card-header">

                <h1>Detail Nilai Siswa</h1>

            </div>

            <div class="detail-card-body">

                <!-- TABEL DETAIL -->
                <div class="table-wrapper">

                    <table class="student-table detail-table">

                        <thead>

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

                        <tbody>

                            <tr>

                                <td>
                                    <?= htmlspecialchars($data['nama']) ?>
                                </td>

                                <td>
                                    <?= number_format($data['matematika'], 2, '.', '') ?>
                                </td>

                                <td>
                                    <?= number_format($data['bahasa'], 2, '.', '') ?>
                                </td>

                                <td>
                                    <?= number_format($data['ipa'], 2, '.', '') ?>
                                </td>

                                <td>
                                    <?= number_format($data['total'], 2, '.', '') ?>
                                </td>

                                <td>
                                    <?= number_format($data['rata_rata'], 2, '.', '') ?>
                                </td>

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

                            </tr>

                        </tbody>

                    </table>

                </div>

                <!-- TOMBOL KEMBALI -->
                <a href="index.php" class="btn-back">
                    Kembali
                </a>

            </div>

        </section>

    </main>

</body>
</html>
