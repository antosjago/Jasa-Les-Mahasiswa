<?php
session_start();
date_default_timezone_set("Asia/Jakarta");

$mhs_nama   = trim($_SESSION['mahasiswa']['nama'] ?? '');
$mhs_kampus = trim($_SESSION['mahasiswa']['kampus'] ?? '');
$mhs_gabung = trim($mhs_nama . ($mhs_kampus !== '' ? " - " . $mhs_kampus : ''));

$total_booking = 0;
if (file_exists("data_booking.txt")) {
    $lines = file("data_booking.txt", FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    $total_booking = count($lines);
}
$waktu_sekarang = date("d M Y, H:i") . " WIB";
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard TemanKuliah — Jasa Les & Konsultasi Tugas Mahasiswa</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css?v=13">
    <style>
    /* Tema biru navy */
    body.dash-elegant { background: #0b3d68; position: relative; isolation: isolate; }
    body.dash-elegant::before {
        content: ""; position: fixed; inset: 0; z-index: -3; pointer-events: none;
        background: linear-gradient(125deg, #082c4d, #0b3d68, #12558a, #0b3d68, #071f38);
        background-size: 300% 300%;
        animation: gradasiGerak 12s ease-in-out infinite alternate;
    }
    /* Garis kisi dan garis miring */
    body.dash-elegant::after {
        content: ""; position: fixed; inset: 0; z-index: -2; pointer-events: none;
        background:
            linear-gradient(115deg, transparent 62%, rgba(255,255,255,.10) 62% 66%, transparent 66% 67%, rgba(255,255,255,.14) 67% 67.4%, transparent 67.4% 68.4%, rgba(255,255,255,.14) 68.4% 68.8%, transparent 68.8%),
            linear-gradient(rgba(169,214,245,.07) 1px, transparent 1px) 0 0 / 44px 44px,
            linear-gradient(90deg, rgba(169,214,245,.07) 1px, transparent 1px) 0 0 / 44px 44px;
    }
    .dekor { position: fixed; inset: 0; z-index: -1; overflow: hidden; pointer-events: none; }
    .dekor span {
        position: absolute; white-space: nowrap; color: rgba(190,227,255,.34);
        font-weight: 700; text-shadow: 0 0 14px rgba(125,211,252,.55);
        animation: melayang 9s ease-in-out infinite alternate;
    }
    .dekor .kode { font-family: Consolas, "Courier New", monospace; }
    .dekor .gear { display: inline-block; line-height: 1; animation: putar 18s linear infinite; }

    body.dash-elegant .hero,
    body.dash-elegant .section.bg-white { background: transparent; }
    body.dash-elegant .hero-orb { display: none; }
    body.dash-elegant .section.bg-white { border-color: rgba(169,214,245,.18); }
    body.dash-elegant .navbar { background: rgba(7,31,56,.85); border-color: rgba(169,214,245,.2); }
    body.dash-elegant .logo, body.dash-elegant .nav-links a { color: #e8f4fd; }
    body.dash-elegant .logo span, body.dash-elegant .nav-links a:hover { color: #7dd3fc; }

    /* Teks di atas latar gelap */
    body.dash-elegant .hero-text h1 {
        background-image: linear-gradient(90deg, #ffffff, #7dd3fc, #c7d2fe, #ffffff);
    }
    body.dash-elegant .hero-text p,
    body.dash-elegant .section-header p,
    body.dash-elegant .mentor-header p { color: #cfe8fb; }
    body.dash-elegant .section-header h2,
    body.dash-elegant .mentor-header h2 { color: #ffffff; }

    body.dash-elegant .card,
    body.dash-elegant .mentor-card,
    body.dash-elegant .hero-card,
    body.dash-elegant .form-wrapper {
        background: rgba(232,244,253,.94);
        border: 1px solid rgba(169,214,245,.6);
        color: #1e3a52;
        box-shadow: 0 20px 48px rgba(0,0,0,.35);
    }
    body.dash-elegant .card-featured { border: 2px solid #38bdf8; }
    body.dash-elegant .card:hover,
    body.dash-elegant .mentor-card:hover { border-color: #38bdf8; box-shadow: 0 0 34px rgba(56,189,248,.55); }
    body.dash-elegant .filter-btn:not(.active):not(:hover) { background: rgba(232,244,253,.92); color: #0b3d68; }
    body.dash-elegant .footer { background: rgba(5,22,40,.92); color: #cfe8fb; }
    body.dash-elegant .footer-brand { color: #ffffff; }

    @keyframes melayang { from { transform: translateY(-18px) rotate(-5deg); } to { transform: translateY(22px) rotate(6deg); } }
    @keyframes putar { to { transform: rotate(360deg); } }
    @media (max-width: 768px) { .dekor span:nth-child(even) { display: none; } }
    @media (prefers-reduced-motion: reduce) {
        body.dash-elegant::before, .dekor span, .dekor .gear { animation: none !important; }
    }
    /* ===== Bagian atas supaya hidup ===== */
    body.dash-elegant .badge-amber { animation: naik .7s ease backwards, denyut 2.4s ease-in-out .8s infinite; }
    body.dash-elegant .hero-text h1 { animation: naik .8s ease .15s backwards, kilauJudul 5s linear infinite; }
    body.dash-elegant .hero-text p { animation: naik .8s ease .3s backwards; }
    body.dash-elegant .hero-buttons .btn { position: relative; overflow: hidden; animation: naik .7s ease backwards; }
    body.dash-elegant .hero-buttons .btn:nth-child(1) { animation-delay: .45s; }
    body.dash-elegant .hero-buttons .btn:nth-child(2) { animation-delay: .6s; }
    body.dash-elegant .hero-buttons .btn:nth-child(3) { animation-delay: .75s; }
    body.dash-elegant .hero-buttons .btn:hover { transform: translateY(-4px) scale(1.04); box-shadow: 0 0 26px rgba(125,211,252,.7); }
    body.dash-elegant .hero-buttons .btn-amber::after {
        content: ""; position: absolute; top: 0; bottom: 0; left: -40%; width: 30%; pointer-events: none;
        background: linear-gradient(100deg, transparent, rgba(255,255,255,.5), transparent);
        animation: shimmer 2.8s ease-in-out infinite;
    }
    body.dash-elegant .hero-card { animation: naik .9s ease .25s backwards, apung 5s ease-in-out 1.2s infinite; }
    body.dash-elegant .hero-card .highlight-item {
        padding: 8px; margin-bottom: 8px; border-radius: 14px;
        animation: geser .7s ease backwards;
        transition: transform .25s, background-color .25s, box-shadow .25s;
    }
    body.dash-elegant .hero-card .highlight-item:nth-of-type(1) { animation-delay: .6s; }
    body.dash-elegant .hero-card .highlight-item:nth-of-type(2) { animation-delay: .8s; }
    body.dash-elegant .hero-card .highlight-item:nth-of-type(3) { animation-delay: 1s; }
    body.dash-elegant .hero-card .highlight-item:hover { transform: translateX(8px); background: #fff; box-shadow: 0 10px 24px rgba(31,127,193,.22); }
    body.dash-elegant .highlight-item .num { transition: transform .35s, background-color .25s, color .25s; }
    body.dash-elegant .highlight-item:hover .num { transform: rotate(-8deg) scale(1.15); background: #1f7fc1; color: #fff; }
    @keyframes naik { from { opacity: 0; transform: translateY(26px); } }
    @keyframes geser { from { opacity: 0; transform: translateX(30px); } }
    @keyframes apung { 50% { transform: translateY(-12px); } }
    @keyframes denyut { 50% { box-shadow: 0 0 0 8px rgba(125,211,252,.22); } }
    @media (prefers-reduced-motion: reduce) {
        body.dash-elegant .badge-amber, body.dash-elegant .hero-text h1, body.dash-elegant .hero-text p,
        body.dash-elegant .hero-buttons .btn, body.dash-elegant .hero-buttons .btn::after,
        body.dash-elegant .hero-card, body.dash-elegant .hero-card .highlight-item { animation: none !important; }
    }
    /* ===== Responsif: PC, tablet, HP ===== */
    body.dash-elegant { overflow-x: hidden; }
    body.dash-elegant section { scroll-margin-top: 70px; }
    body.dash-elegant .section.container { padding-left: 20px; padding-right: 20px; }
    body.dash-elegant .hero-grid > *, body.dash-elegant .form-row > * { min-width: 0; }
    body.dash-elegant .form-group input, body.dash-elegant .form-group select, body.dash-elegant .form-group textarea { min-width: 0; max-width: 100%; }

    @media (min-width: 1200px) {
        body.dash-elegant .container:not(.form-wrapper) { max-width: 1200px; }
        body.dash-elegant .hero { padding: 100px 0; }
        body.dash-elegant .hero-text h1 { font-size: 3.2rem; }
    }
    @media (min-width: 769px) and (max-width: 1024px) {
        body.dash-elegant .hero-grid { grid-template-columns: 1fr; }
        body.dash-elegant .grid-3 { grid-template-columns: repeat(2, 1fr); }
    }
    @media (max-width: 768px) {
        body.dash-elegant .hero { padding: 40px 0 48px; }
        body.dash-elegant .hero-grid { grid-template-columns: minmax(0, 1fr); gap: 32px; }
        body.dash-elegant .grid-3 { grid-template-columns: minmax(0, 1fr); gap: 18px; }
        body.dash-elegant .hero-text h1 { font-size: clamp(1.7rem, 8vw, 2.3rem); }
        body.dash-elegant .hero-buttons { flex-direction: column; }
        body.dash-elegant .hero-buttons .btn { width: 100%; text-align: center; }
        body.dash-elegant .hero-card { padding: 20px 14px; }
        body.dash-elegant .section { padding-top: 48px; padding-bottom: 48px; }
        body.dash-elegant .section-header { margin-bottom: 28px; }
        body.dash-elegant .section-header h2, body.dash-elegant .mentor-header h2 { font-size: 1.5rem; }
        body.dash-elegant .form-header { padding: 24px 18px; }
        body.dash-elegant .booking-form { padding: 20px 16px; }
        body.dash-elegant .payment-box { padding: 14px; }
        body.dash-elegant .payment-header { flex-wrap: wrap; }
        body.dash-elegant .payment-info-list { grid-template-columns: minmax(0, 1fr); }
        body.dash-elegant .form-group input, body.dash-elegant .form-group select, body.dash-elegant .form-group textarea { font-size: 16px; }
        body.dash-elegant .dekor span { opacity: .55; }
    }
    </style>
</head>
<body class="dash-elegant">

    <!-- Dekorasi latar (hanya hiasan) -->
    <div class="dekor" aria-hidden="true">
        <span class="" style="left:3%;top:14%;font-size:30px;animation-delay:-0s">∫ f(x) dx</span>
        <span class="kode" style="left:72%;top:10%;font-size:18px;animation-delay:-1s">&lt;?php echo "Halo"; ?&gt;</span>
        <span style="left:90%;top:24%;font-size:90px;animation:none"><i class="gear" style="font-style:normal">⚙&#xFE0E;</i></span>
        <span class="" style="left:44%;top:18%;font-size:26px;animation-delay:-3s">E = mc²</span>
        <span class="" style="left:58%;top:30%;font-size:44px;animation-delay:-4s">🎓</span>
        <span class="kode" style="left:2%;top:46%;font-size:26px;animation-delay:-5s">{ code }</span>
        <span class="" style="left:80%;top:48%;font-size:24px;animation-delay:-6s">a² + b² = c²</span>
        <span class="" style="left:93%;top:66%;font-size:40px;animation-delay:-0s">📚</span>
        <span style="left:1%;top:70%;font-size:110px;animation:none"><i class="gear" style="font-style:normal">⚙&#xFE0E;</i></span>
        <span class="" style="left:14%;top:86%;font-size:28px;animation-delay:-2s">Σ xᵢ / n</span>
        <span class="kode" style="left:62%;top:88%;font-size:17px;animation-delay:-3s">for (i = 0; i &lt; n; i++)</span>
        <span class="" style="left:38%;top:70%;font-size:22px;animation-delay:-4s">π ≈ 3,14159</span>
        <span class="" style="left:30%;top:8%;font-size:32px;animation-delay:-5s">✏️</span>
        <span style="left:47%;top:92%;font-size:55px;animation:none"><i class="gear" style="font-style:normal">⚙&#xFE0E;</i></span>
        <span class="" style="left:86%;top:82%;font-size:24px;animation-delay:-0s">F = m · a</span>
        <span class="kode" style="left:20%;top:34%;font-size:16px;animation-delay:-1s">SELECT * FROM ilmu;</span>
    </div>


    <!-- Navbar -->
    <nav class="navbar">
        <div class="container nav-content">
            <a href="dashboard.php" class="logo">Teman<span>Kuliah.</span></a>
            <div class="nav-links">
                <a href="#layanan">Layanan</a>
                <a href="#pengajar">Cari Pengajar</a>
                <a href="#booking">Jadwal Fleksibel</a>
            </div>
            <a href="#booking" class="btn btn-primary btn-sm">Booking Sesi</a>
        </div>
    </nav>

    <!-- Hero Section -->
    <header class="hero hero-elegant">
        <div class="hero-orb hero-orb-1"></div>
        <div class="hero-orb hero-orb-2"></div>

        <div class="container hero-grid">
            <div class="hero-text reveal-item">
                <span class="badge-amber">
                    <?= $mhs_kampus !== '' ? htmlspecialchars($mhs_kampus) : 'Dashboard Mahasiswa' ?> • <?= htmlspecialchars($waktu_sekarang) ?>
                </span>
                <h1>
                    <?= $mhs_nama !== '' ? 'Halo ' . htmlspecialchars($mhs_nama) . ', Pahami Materi Kuliah Lebih Cepat.' : 'Pahami Materi Kuliah Lebih Cepat, Tugas Kelar Tanpa Panik.' ?>
                </h1>
                <p>Bimbingan belajar mata kuliah secara individu maupun kelompok kecil. Terbuka untuk mahasiswa berbagai kampus dengan jadwal fleksibel.</p>
                <div class="hero-buttons">
                    <a href="#booking" class="btn btn-amber">Atur Jadwal Sekarang</a>
                    <a href="#pengajar" class="btn btn-outline">Lihat Daftar Pengajar</a>
                    <?php if ($mhs_nama !== '' || $mhs_kampus !== ''): ?>
                        <a href="index.php" class="btn btn-outline">Ganti Nama / Kampus</a>
                    <?php endif; ?>
                </div>
            </div>

            <div class="hero-card glass-card reveal-item">
                <h3>Ringkasan Platform</h3>
                <div class="highlight-item">
                    <div class="num"><?= $total_booking ?></div>
                    <div>
                        <h4>Booking Tercatat di Sistem</h4>
                        <p>Setiap pengajuan otomatis tersimpan dan siap diteruskan ke WhatsApp admin.</p>
                    </div>
                </div>
                <div class="highlight-item">
                    <div class="num">02</div>
                    <div>
                        <h4>Konsultasi & Bedah Tugas</h4>
                        <p>Diskusi langsung saat kesulitan mengerjakan tugas agar tidak terbengkalai.</p>
                    </div>
                </div>
                <div class="highlight-item">
                    <div class="num">03</div>
                    <div>
                        <h4>100% Jadwal Fleksibel</h4>
                        <p>Atur sesi belajar menyesuaikan jadwal kuliah dan kesibukanmu.</p>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <!-- Layanan Section -->
    <section id="layanan" class="section container">
        <div class="section-header reveal-item">
            <h2>Pilihan Layanan Bimbingan</h2>
            <p>Sesuaikan metode belajar dengan kebutuhan akademik dan target nilaimu semester ini.</p>
        </div>

        <div class="grid-3">
            <!-- Layanan 1 -->
            <div class="card card-elegant reveal-item">
                <div>
                    <span class="tag tag-teal">Privat 1-on-1</span>
                    <h3>Bimbingan Mata Kuliah</h3>
                    <p class="desc">Pendampingan intensif untuk mengejar materi kuliah yang belum dikuasai agar siap menghadapi UTS & UAS.</p>
                    <ul class="feature-list">
                        <li>✓ Materi disesuaikan silabus kampus</li>
                        <li>✓ Bebas tanya jawab tanpa malu</li>
                        <li>✓ Pilihan Online (Zoom) / Offline</li>
                    </ul>
                </div>
                <div class="price-box">
                    <small>Mulai dari</small>
                    <div class="price">Rp 50.000 <span>/ sesi (90 mnt)</span></div>
                </div>
            </div>

            <!-- Layanan 2 -->
            <div class="card card-featured card-elegant reveal-item">
                <div>
                    <span class="tag tag-amber">Paling Populer</span>
                    <h3>Konsultasi & Diskusi Tugas</h3>
                    <p class="desc">Sesi khusus membedah tugas kuliah, proyek, atau studi kasus yang bikin mentok agar selesai tepat waktu.</p>
                    <ul class="feature-list">
                        <li>✓ Kirim soal/brief sebelum sesi mulai</li>
                        <li>✓ Bimbingan langkah demi langkah</li>
                        <li>✓ Bisa booking mendadak (H-1)</li>
                    </ul>
                </div>
                <div class="price-box">
                    <small>Mulai dari</small>
                    <div class="price text-amber">Rp 60.000 <span>/ sesi</span></div>
                </div>
            </div>

            <!-- Layanan 3 -->
            <div class="card card-elegant reveal-item">
                <div>
                    <span class="tag tag-amber-light">Kelompok Kecil (2-4 Org)</span>
                    <h3>Belajar Bareng Teman</h3>
                    <p class="desc">Belajar bareng teman sekelas dengan biaya jauh lebih hemat dan suasana diskusi yang interaktif.</p>
                    <ul class="feature-list">
                        <li>✓ Patungan biaya lebih terjangkau</li>
                        <li>✓ Fokus bahas kisi-kisi ujian</li>
                        <li>✓ Jadwal ditentukan kelompok</li>
                    </ul>
                </div>
                <div class="price-box">
                    <small>Mulai dari</small>
                    <div class="price">Rp 30.000 <span>/ mahasiswa</span></div>
                </div>
            </div>
        </div>
    </section>

    <!-- Katalog Pengajar -->
    <section id="pengajar" class="section bg-white border-y">
        <div class="container">
            <div class="mentor-header reveal-item">
                <div>
                    <h2>Pengajar Kompeten & Terpercaya</h2>
                    <p>Pilih mentor sesuai rumpun mata kuliah yang sedang kamu ambil.</p>
                </div>
                <div class="filter-group">
                    <button type="button" class="filter-btn active" onclick="filterMentor('all', this)">Semua</button>
                    <button type="button" class="filter-btn" onclick="filterMentor('teknik', this)">IT & Teknik</button>
                    <button type="button" class="filter-btn" onclick="filterMentor('ekonomi', this)">Ekonomi & Bisnis</button>
                    <button type="button" class="filter-btn" onclick="filterMentor('umum', this)">Statistika & Umum</button>
                    <button type="button" class="filter-btn" onclick="filterMentor('mesin', this)">Teknik Mesin</button>
                </div>
            </div>

            <div class="grid-3">
                <!-- Kartu Janis -->
                <div class="mentor-card mentor-elegant reveal-item" data-category="teknik">
                    <div class="mentor-profile">
                        <div class="avatar bg-teal">JT</div>
                        <div>
                            <h4>Janis Tri Putra, S.Kom</h4>
                            <span>Asisten Lab • IPK 3.80</span>
                        </div>
                    </div>
                    <p>Spesialis Algoritma, Pemrograman Web (PHP/JS), Basis Data, dan Struktur Data.</p>
                    <div class="mentor-footer">
                        <span>⭐ 4.9 (48 Sesi)</span>
                        <button type="button" onclick="pilihMentor('Janis Tri Putra, S.Kom - IT/Programming')">Pilih Pengajar →</button>
                    </div>
                </div>

                <!-- Kartu Alivia -->
                <div class="mentor-card mentor-elegant reveal-item" data-category="ekonomi">
                    <div class="mentor-profile">
                        <div class="avatar bg-amber">AL</div>
                        <div>
                            <h4>Alivia, S.E</h4>
                            <span>Asdos Akuntansi • IPK 3.89</span>
                        </div>
                    </div>
                    <p>Spesialis Pengantar Akuntansi, Manajemen Keuangan, Ekonomi Mikro, dan Excel Bisnis.</p>
                    <div class="mentor-footer">
                        <span>⭐ 5.0 (62 Sesi)</span>
                        <button type="button" onclick="pilihMentor('Alivia, S.E - Ekonomi/Akuntansi')">Pilih Pengajar →</button>
                    </div>
                </div>

                <!-- Kartu Adina -->
                <div class="mentor-card mentor-elegant reveal-item" data-category="umum">
                    <div class="mentor-profile">
                        <div class="avatar bg-dark">AD</div>
                        <div>
                            <h4>Adina, S.Si</h4>
                            <span>Mentor Kalkulus & Statistika</span>
                        </div>
                    </div>
                    <p>Spesialis Kalkulus Dasar, Statistika Penelitian (SPSS), dan Metode Kuantitatif.</p>
                    <div class="mentor-footer">
                        <span>⭐ 4.9 (39 Sesi)</span>
                        <button type="button" onclick="pilihMentor('Adina, S.Si - Kalkulus/Statistika')">Pilih Pengajar →</button>
                    </div>
                </div>

                <!-- Kartu Daffa -->
                <div class="mentor-card mentor-elegant reveal-item" data-category="mesin">
                    <div class="mentor-profile">
                        <div class="avatar bg-teal">DF</div>
                        <div>
                            <h4>Daffa, S.T.</h4>
                            <span>Mentor Teknik Mesin & CAD</span>
                        </div>
                    </div>
                    <p>Spesialis Termodinamika, Mekanika Fluida, Elemen Mesin, Statika Struktur, dan Gambar Teknik (AutoCAD/SolidWorks).</p>
                    <div class="mentor-footer">
                        <span>⭐ 4.9 (39 Sesi)</span>
                        <button type="button" onclick="pilihMentor('Daffa, S.T. - Teknik Mesin')">Pilih Pengajar →</button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Form Booking (Mengirim ke proses_booking.php) -->
    <section id="booking" class="section container">
        <div class="form-wrapper form-elegant reveal-item">
            <div class="form-header">
                <h2>Atur Jadwal & Konsultasi Materi</h2>
                <p>Isi detail kebutuhan belajarmu. Sistem akan mencatat pesanan dan mengarahkanmu ke WhatsApp admin.</p>
            </div>

            <form action="proses_booking.php" method="POST" class="booking-form">
                <div class="form-row">
                    <div class="form-group">
                        <label>Nama Lengkap, Kampus & Jurusan</label>
                        <input type="text" name="nama" required value="<?= htmlspecialchars($mhs_gabung) ?>" placeholder="Contoh: Budi - Teknik Informatika">
                    </div>
                    <div class="form-group">
                        <label>Jenis Layanan</label>
                        <select name="layanan" id="layananSelect" onchange="hitungEstimasi()">
                            <option value="Bimbingan Privat (1-on-1)">Bimbingan Privat (1-on-1)</option>
                            <option value="Konsultasi & Diskusi Tugas">Konsultasi & Diskusi Tugas</option>
                            <option value="Belajar Kelompok Kecil (2-4 Orang)">Belajar Kelompok Kecil (2-4 Orang)</option>
                        </select>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label>Mata Kuliah / Topik</label>
                        <input type="text" name="matkul" required placeholder="Contoh: Termodinamika / Pemrograman Web">
                    </div>
                    <div class="form-group">
                        <label>Preferensi Pengajar (Opsional)</label>
                        <input type="text" name="mentor" id="mentorInput" placeholder="Pilih dari daftar atau biarkan kosong">
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label>Jadwal Belajar yang Diinginkan</label>
                        <input type="datetime-local" name="jadwal" required>
                    </div>
                    <div class="form-group">
                        <label>Metode Pertemuan</label>
                        <select name="metode">
                            <option value="Online (Zoom / Google Meet)">Online (Zoom / Google Meet)</option>
                            <option value="Offline (Area Kampus / Kafe)">Offline (Area Kampus / Kafe)</option>
                        </select>
                    </div>
                </div>

                <div class="form-group">
                    <label>Detail Materi atau Tugas yang Sulit Dipahami</label>
                    <textarea name="catatan" rows="3" required placeholder="Ceritakan bagian mana yang bikin bingung atau detail tugas yang ingin didiskusikan..."></textarea>
                </div>

                <!-- Bagian Metode & Estimasi Pembayaran -->
                <div class="payment-box">
                    <div class="payment-header">
                        <h4>Metode & Estimasi Pembayaran</h4>
                        <span id="estimasiHarga" class="price-badge">Rp 50.000</span>
                    </div>
                    <p class="payment-note">
                        Pembayaran dilakukan setelah jadwal & mentor dikonfirmasi admin (DP / pelunasan sebelum sesi dimulai).
                    </p>

                    <div class="form-row">
                        <div class="form-group">
                            <label>Jumlah Sesi / Peserta</label>
                            <input type="number" name="jumlah" id="jumlahInput" min="1" max="20" value="1" oninput="hitungEstimasi()">
                        </div>
                        <div class="form-group">
                            <label>Metode Pembayaran</label>
                            <select name="pembayaran" id="pembayaranSelect">
                                <option value="Transfer Bank (BCA / Mandiri / BRI)">Transfer Bank (BCA / Mandiri / BRI)</option>
                                <option value="E-Wallet (GoPay / DANA / OVO)">E-Wallet (GoPay / DANA / OVO)</option>
                                <option value="Tunai (Khusus Sesi Offline)">Tunai (Khusus Sesi Offline)</option>
                            </select>
                        </div>
                    </div>

                    <div class="payment-info-list">
                        <div><strong>Transfer BCA:</strong> 1234-567-890 a.n. TemanKuliah</div>
                        <div><strong>DANA / GoPay / OVO:</strong> 0812-3456-7890</div>
                        <div><strong>Tunai:</strong> Bayar saat sesi offline</div>
                    </div>
                </div>

                <button type="submit" class="btn btn-amber btn-block btn-shimmer">
                    Kirim Jadwal & Lanjut ke WhatsApp
                </button>
            </form>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <p class="footer-brand">TemanKuliah.</p>
        <p>Pendamping Belajar & Diskusi Tugas Mahasiswa yang Terarah dan Fleksibel.</p>
    </footer>

    <script src="script.js?v=11"></script>
</body>
</html>