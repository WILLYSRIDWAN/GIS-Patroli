<?php
session_start();
include "koneksi.php";

$id = $_SESSION['id'];

$lat = $_POST['lat'];
$lng = $_POST['lng'];

mysqli_query($conn,"INSERT INTO laporan (id_petugas,latitude,longitude,jenis)
VALUES ('$id','$lat','$lng','SOS')");
?>