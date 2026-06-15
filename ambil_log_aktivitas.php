<?php
header("Content-Type: application/json");
include "koneksi.php";

$query = "
    SELECT 
        log_aktivitas.*,
        users.nama,
        users.username,
        checkpoint.nama as nama_checkpoint
    FROM log_aktivitas
    JOIN users ON users.id = log_aktivitas.id_petugas
    LEFT JOIN checkpoint ON checkpoint.id = log_aktivitas.id_checkpoint
    ORDER BY log_aktivitas.waktu DESC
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
