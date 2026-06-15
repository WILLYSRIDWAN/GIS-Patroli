<?php
header("Content-Type: application/json");
include "koneksi.php";

// Petugas aktif (online dalam 5 menit terakhir)
$query_petugas_aktif = "
    SELECT COUNT(*) as count 
    FROM users 
    WHERE role = 'petugas' 
    AND status_online = 'online'
";
$result_petugas_aktif = mysqli_query($conn, $query_petugas_aktif);
$petugas_aktif = mysqli_fetch_assoc($result_petugas_aktif)['count'];

// Total petugas
$query_total_petugas = "
    SELECT COUNT(*) as count 
    FROM users 
    WHERE role = 'petugas'
";
$result_total_petugas = mysqli_query($conn, $query_total_petugas);
$total_petugas = mysqli_fetch_assoc($result_total_petugas)['count'];

// Patroli hari ini
$today = date('Y-m-d');
$query_patroli_hari_ini = "
    SELECT COUNT(*) as count 
    FROM riwayat_patroli 
    WHERE tanggal_patroli = '$today'
";
$result_patroli_hari_ini = mysqli_query($conn, $query_patroli_hari_ini);
$patroli_hari_ini = mysqli_fetch_assoc($result_patroli_hari_ini)['count'];

// Laporan hari ini
$query_laporan_hari_ini = "
    SELECT COUNT(*) as count 
    FROM laporan_patroli 
    WHERE DATE(waktu) = '$today'
";
$result_laporan_hari_ini = mysqli_query($conn, $query_laporan_hari_ini);
$laporan_hari_ini = mysqli_fetch_assoc($result_laporan_hari_ini)['count'];

// Petugas terlambat (patroli yang belum selesai dan sudah melewati jam kerja)
$query_petugas_terlambat = "
    SELECT COUNT(*) as count 
    FROM riwayat_patroli 
    WHERE tanggal_patroli = '$today' 
    AND status_patroli = 'berjalan'
    AND jam_mulai < '08:00:00'
";
$result_petugas_terlambat = mysqli_query($conn, $query_petugas_terlambat);
$petugas_terlambat = mysqli_fetch_assoc($result_petugas_terlambat)['count'];

// Total area patroli
$query_total_area = "
    SELECT COUNT(*) as count 
    FROM area_patroli
";
$result_total_area = mysqli_query($conn, $query_total_area);
$total_area = mysqli_fetch_assoc($result_total_area)['count'];

// Total checkpoint
$query_total_checkpoint = "
    SELECT COUNT(*) as count 
    FROM checkpoint
";
$result_total_checkpoint = mysqli_query($conn, $query_total_checkpoint);
$total_checkpoint = mysqli_fetch_assoc($result_total_checkpoint)['count'];

// Aktivitas patroli 7 hari terakhir
$query_aktivitas_7_hari = "
    SELECT 
        DATE(waktu) as tanggal,
        COUNT(*) as jumlah
    FROM log_aktivitas
    WHERE jenis_aktivitas = 'mulai_patroli'
    AND waktu >= DATE_SUB(NOW(), INTERVAL 7 DAY)
    GROUP BY DATE(waktu)
    ORDER BY tanggal ASC
";
$result_aktivitas_7_hari = mysqli_query($conn, $query_aktivitas_7_hari);
$aktivitas_7_hari = [];
while ($row = mysqli_fetch_assoc($result_aktivitas_7_hari)) {
    $aktivitas_7_hari[] = $row;
}

$stats = [
    "petugas_aktif" => $petugas_aktif,
    "total_petugas" => $total_petugas,
    "patroli_hari_ini" => $patroli_hari_ini,
    "laporan_hari_ini" => $laporan_hari_ini,
    "petugas_terlambat" => $petugas_terlambat,
    "total_area" => $total_area,
    "total_checkpoint" => $total_checkpoint,
    "aktivitas_7_hari" => $aktivitas_7_hari
];

echo json_encode($stats, JSON_PRETTY_PRINT);
?>
