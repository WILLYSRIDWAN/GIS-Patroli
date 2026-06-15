<?php
session_start();
header("Content-Type: application/json");
include "koneksi.php";

if(!isset($_SESSION['id'])){
    echo json_encode([]);
    exit;
}

$id_user = $_SESSION['id'];

$query = "
    SELECT 
        notifikasi.*
    FROM notifikasi
    WHERE notifikasi.id_user = '$id_user'
    ORDER BY notifikasi.waktu DESC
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
