<?php
header("Content-Type: application/json");
include "koneksi.php";

$query = "
    SELECT 
        users.username,
        users.nama,
        users.nim,
        users.foto,
        users.pangkat,
        lokasi_patroli.latitude,
        lokasi_patroli.longitude,
        lokasi_patroli.aktivitas,
        lokasi_patroli.waktu
    FROM lokasi_patroli
    JOIN users ON users.id = lokasi_patroli.id_petugas
    ORDER BY lokasi_patroli.waktu DESC
";

$result = mysqli_query($conn, $query);

$data = [];

if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        $data[] = $row;
    }
}

echo json_encode($data, JSON_PRETTY_PRINT);
?>