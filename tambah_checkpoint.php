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

if(isset($_POST['id_area']) && isset($_POST['nama']) && isset($_POST['latitude']) && isset($_POST['longitude']) && isset($_POST['urutan'])){
    
    $id_area = mysqli_real_escape_string($conn, $_POST['id_area']);
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $deskripsi = isset($_POST['deskripsi']) ? mysqli_real_escape_string($conn, $_POST['deskripsi']) : '';
    $latitude = mysqli_real_escape_string($conn, $_POST['latitude']);
    $longitude = mysqli_real_escape_string($conn, $_POST['longitude']);
    $urutan = mysqli_real_escape_string($conn, $_POST['urutan']);
    $wajib_foto = isset($_POST['wajib_foto']) ? 1 : 0;
    
    $query = "INSERT INTO checkpoint (id_area, nama, deskripsi, latitude, longitude, urutan, wajib_foto) 
              VALUES ('$id_area', '$nama', '$deskripsi', '$latitude', '$longitude', '$urutan', '$wajib_foto')";
    
    $result = mysqli_query($conn, $query);
    
    if($result){
        echo json_encode([
            "status" => "success",
            "message" => "Checkpoint berhasil ditambahkan"
        ]);
    }else{
        echo json_encode([
            "status" => "error",
            "message" => "Gagal menambahkan checkpoint: " . mysqli_error($conn)
        ]);
    }
}else{
    echo json_encode([
        "status" => "error",
        "message" => "Data tidak lengkap"
    ]);
}
?>
