<?php
session_start();
date_default_timezone_set("Asia/Jakarta");

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nama_raw       = trim($_POST['nama'] ?? '');
    $layanan_raw    = trim($_POST['layanan'] ?? 'Bimbingan Privat (1-on-1)');
    $matkul_raw     = trim($_POST['matkul'] ?? '');
    $mentor_raw     = trim($_POST['mentor'] ?? '');
    $jadwal_raw     = trim($_POST['jadwal'] ?? '');
    $metode_raw     = trim($_POST['metode'] ?? 'Online (Zoom / Google Meet)');
    $jumlah         = max(1, (int)($_POST['jumlah'] ?? 1));
    $pembayaran_raw = trim($_POST['pembayaran'] ?? 'Transfer Bank');
    $catatan_raw    = trim($_POST['catatan'] ?? '');

    $mentor_clean = $mentor_raw !== '' ? $mentor_raw : 'Rekomendasi Admin';
    $jadwal_clean = $jadwal_raw !== '' ? str_replace('T', ' Jam ', $jadwal_raw) : '-';

    $tarif = 50000;
    if (strpos($layanan_raw, 'Konsultasi') !== false) {
        $tarif = 60000;
    } elseif (strpos($layanan_raw, 'Kelompok') !== false) {
        $tarif = 30000;
    }
    $estimasi_rp = "Rp " . number_format($tarif * $jumlah, 0, ',', '.');

    $waktu_input = date("Y-m-d H:i:s") . " WIB";

    $log_data = "[$waktu_input] Nama: $nama_raw | Layanan: $layanan_raw | Jumlah: $jumlah | Estimasi: $estimasi_rp | Bayar: $pembayaran_raw | Matkul: $matkul_raw | Mentor: $mentor_clean | Jadwal: $jadwal_clean | Metode: $metode_raw | Catatan: $catatan_raw" . PHP_EOL;
    file_put_contents("data_booking.txt", $log_data, FILE_APPEND | LOCK_EX);

    $nomor_wa = "6285716899601";
    $pesan = "Halo Admin TemanKuliah! Saya mau booking sesi belajar:\n\n"
           . "*Nama/Jurusan:* $nama_raw\n"
           . "*Layanan:* $layanan_raw\n"
           . "*Jumlah Sesi/Orang:* $jumlah\n"
           . "*Estimasi Biaya:* $estimasi_rp\n"
           . "*Metode Pembayaran:* $pembayaran_raw\n"
           . "*Mata Kuliah:* $matkul_raw\n"
           . "*Pengajar:* $mentor_clean\n"
           . "*Jadwal:* $jadwal_clean\n"
           . "*Metode Pertemuan:* $metode_raw\n"
           . "*Catatan Materi/Tugas:* $catatan_raw";

    $url_wa = "https://wa.me/" . $nomor_wa . "?text=" . urlencode($pesan);

    header("Location: " . $url_wa);
    exit();
} else {
    header("Location: index.php");
    exit();
}
?>