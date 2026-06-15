<?php
header("Content-Type: application/json");
include "koneksi.php";

$query = "
    SELECT 
        laporan.id,
        users.username,
        users.nama,
        laporan.jenis,
        laporan.latitude,
        laporan.longitude,
        laporan.aktivitas,
        laporan.waktu
    FROM laporan
    JOIN users ON users.id = laporan.id_petugas
    ORDER BY laporan.waktu DESC
    LIMIT 20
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
