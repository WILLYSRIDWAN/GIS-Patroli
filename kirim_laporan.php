<?php
session_start();
include "koneksi.php";

$id = $_SESSION['id'];

$user = mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM users WHERE id='$id'"));

$lat = $_POST['lat'];
$lng = $_POST['lng'];
$aktivitas = $_POST['aktivitas'];

mysqli_query($conn,"INSERT INTO laporan 
(id_petugas,nama,ttl,nim,area,latitude,longitude,aktivitas)
VALUES 
('$id','".$user['nama']."','".$user['ttl']."','".$user['nim']."',
'".$user['area']."','$lat','$lng','$aktivitas')");
?>