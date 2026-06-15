<?php
session_start();
include "koneksi.php";

if(!isset($_SESSION['id']) || $_SESSION['role'] != 'admin'){
    echo json_encode([
        "status" => "error",
        "message" => "Unauthorized"
    ]);
    exit;
}

if(isset($_POST['nama']) && isset($_POST['status']) && isset($_POST['latitude']) && isset($_POST['longitude']) && isset($_POST['radius']) && isset($_POST['warna'])){
    
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $status = mysqli_real_escape_string($conn, $_POST['status']);
    $latitude = mysqli_real_escape_string($conn, $_POST['latitude']);
    $longitude = mysqli_real_escape_string($conn, $_POST['longitude']);
    $radius = mysqli_real_escape_string($conn, $_POST['radius']);
    $warna = mysqli_real_escape_string($conn, $_POST['warna']);
    $deskripsi = isset($_POST['deskripsi']) ? mysqli_real_escape_string($conn, $_POST['deskripsi']) : '';
    
    $query = "INSERT INTO zona_keamanan (nama, status, latitude, longitude, radius, warna, deskripsi) 
              VALUES ('$nama', '$status', '$latitude', '$longitude', '$radius', '$warna', '$deskripsi')";
    
    $result = mysqli_query($conn, $query);
    
    if($result){
        echo json_encode([
            "status" => "success",
            "message" => "Zona berhasil ditambahkan"
        ]);
    }else{
        echo json_encode([
            "status" => "error",
            "message" => "Gagal menambah zona: " . mysqli_error($conn)
        ]);
    }
}else{
    echo json_encode([
        "status" => "error",
        "message" => "Data tidak lengkap"
    ]);
}
?>
