<?php
header("Content-Type: application/json");
include "koneksi.php";

$query = "
    SELECT 
        riwayat_patroli.*,
        users.nama,
        users.username,
        users.nim,
        users.pangkat
    FROM riwayat_patroli
    JOIN users ON users.id = riwayat_patroli.id_petugas
    ORDER BY riwayat_patroli.tanggal_patroli DESC, riwayat_patroli.jam_mulai DESC
    LIMIT 100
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
