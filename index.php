<?php
session_start();
date_default_timezone_set("Asia/Jakarta");

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nama_mhs   = trim($_POST['nama_mhs'] ?? '');
    $asal_kampus = trim($_POST['asal_kampus'] ?? '');

    if ($nama_mhs !== "" && $asal_kampus !== "") {
        $_SESSION['mahasiswa'] = [
            'nama'     => $nama_mhs,
            'kampus'   => $asal_kampus,
            'masuk_at' => date("d M Y, H:i") . " WIB"
        ];
        header("Location: dashboard.php");
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TemanKuliah — Selamat Datang</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css?v=10">
</head>
<body class="splash-body" onload="tampilkanFormSetelahLogo()">

    <div class="splash-wrapper">
        <div class="splash-glow"></div>

        <!-- Tahap 1: Animasi Logo -->
        <div id="logoStage">
            <div class="splash-logo-stage">
                <div class="splash-ring"></div>
                <div class="splash-badge">TK</div>
            </div>
            <h1 class="splash-brand">Teman<span>Kuliah.</span></h1>
            <p class="splash-tagline">Jasa Les & Konsultasi Tugas Mahasiswa • Lintas Kampus</p>
        </div>

        <!-- Tahap 2: Form Nama & Asal Kampus -->
        <div id="quickEntryCard" class="quick-entry-card">
            <h2>Halo Mahasiswa!</h2>
            <p class="quick-entry-sub">Isi nama dan asal kampusmu dulu sebelum masuk ke dashboard.</p>

            <form method="POST" action="index.php" class="auth-form">
                <div class="form-group">
                    <label>Nama Lengkap</label>
                    <input type="text" name="nama_mhs" required placeholder="Contoh: Budi Santoso">
                </div>

                <div class="form-group">
                    <label>Asal Kampus</label>
                    <input type="text" name="asal_kampus" required placeholder="Contoh: Universitas Indonesia / Binus / Kampus lain">
                </div>

                <button type="submit" class="btn btn-amber btn-block">
                    Masuk ke Dashboard →
                </button>
            </form>
        </div>
    </div>

    <script src="script.js?v=10"></script>
</body>
</html>