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

if(isset($_POST['nama']) && isset($_POST['latitude']) && isset($_POST['longitude']) && isset($_POST['radius'])){
    
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $deskripsi = isset($_POST['deskripsi']) ? mysqli_real_escape_string($conn, $_POST['deskripsi']) : '';
    $latitude = mysqli_real_escape_string($conn, $_POST['latitude']);
    $longitude = mysqli_real_escape_string($conn, $_POST['longitude']);
    $radius = mysqli_real_escape_string($conn, $_POST['radius']);
    $warna = isset($_POST['warna']) ? mysqli_real_escape_string($conn, $_POST['warna']) : '#1e3c72';
    
    $query = "INSERT INTO area_patroli (nama, deskripsi, latitude, longitude, radius, warna) 
              VALUES ('$nama', '$deskripsi', '$latitude', '$longitude', '$radius', '$warna')";
    
    $result = mysqli_query($conn, $query);
    
    if($result){
        echo json_encode([
            "status" => "success",
            "message" => "Area patroli berhasil ditambahkan"
        ]);
    }else{
        echo json_encode([
            "status" => "error",
            "message" => "Gagal menambahkan area patroli: " . mysqli_error($conn)
        ]);
    }
}else{
    echo json_encode([
        "status" => "error",
        "message" => "Data tidak lengkap"
    ]);
}
?>
