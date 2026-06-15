<?php
header("Content-Type: application/json");
include "koneksi.php";

$query = "
    SELECT 
        laporan_patroli.*,
        users.nama,
        users.username,
        users.nim,
        users.pangkat
    FROM laporan_patroli
    JOIN users ON users.id = laporan_patroli.id_petugas
    ORDER BY laporan_patroli.waktu DESC
    LIMIT 50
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
