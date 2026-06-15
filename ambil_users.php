<?php
header("Content-Type: application/json");
include "koneksi.php";

$query = "
    SELECT 
        id,
        nama,
        username,
        role,
        ttl,
        nim,
        area,
        foto,
        pangkat
    FROM users
    ORDER BY role ASC, nama ASC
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
