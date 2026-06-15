<?php
header("Content-Type: application/json");
include "koneksi.php";

$query = "
    SELECT 
        laporan.id,
        users.username,
        users.nama,
        laporan.latitude,
        laporan.longitude,
        laporan.waktu,
        laporan.jenis
    FROM laporan
    JOIN users ON users.id = laporan.id_petugas
    WHERE laporan.jenis = 'SOS'
    ORDER BY laporan.waktu DESC
    LIMIT 10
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
