<?php
header("Content-Type: application/json");
include "koneksi.php";

$id_petugas = isset($_GET['id_petugas']) ? mysqli_real_escape_string($conn, $_GET['id_petugas']) : '';
$tanggal = isset($_GET['tanggal']) ? mysqli_real_escape_string($conn, $_GET['tanggal']) : date('Y-m-d');

if($id_petugas){
    // Ambil rute patroli untuk petugas tertentu pada tanggal tertentu
    $query = "
        SELECT 
            latitude,
            longitude,
            waktu
        FROM lokasi_patroli
        WHERE id_petugas = '$id_petugas'
        AND DATE(waktu) = '$tanggal'
        ORDER BY waktu ASC
    ";
}else{
    // Ambil semua rute patroli untuk hari ini
    $query = "
        SELECT 
            lokasi_patroli.*,
            users.nama,
            users.username,
            users.pangkat
        FROM lokasi_patroli
        JOIN users ON users.id = lokasi_patroli.id_petugas
        WHERE DATE(waktu) = '$tanggal'
        ORDER BY waktu ASC
    ";
}

$result = mysqli_query($conn, $query);

$data = [];

if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        $data[] = $row;
    }
}

echo json_encode($data, JSON_PRETTY_PRINT);
?>
