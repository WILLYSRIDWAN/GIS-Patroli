<?php
session_start();
include "koneksi.php";

if(!isset($_SESSION['id'])){
    echo json_encode([
        "status" => "error",
        "message" => "Unauthorized"
    ]);
    exit;
}

if(isset($_POST['id_checkpoint']) && isset($_POST['latitude']) && isset($_POST['longitude'])){
    
    $id_petugas = $_SESSION['id'];
    $id_checkpoint = mysqli_real_escape_string($conn, $_POST['id_checkpoint']);
    $latitude = mysqli_real_escape_string($conn, $_POST['latitude']);
    $longitude = mysqli_real_escape_string($conn, $_POST['longitude']);
    $catatan = isset($_POST['catatan']) ? mysqli_real_escape_string($conn, $_POST['catatan']) : '';
    
    // Log check-out
    $query = "INSERT INTO log_aktivitas (id_petugas, id_checkpoint, jenis_aktivitas, latitude, longitude, catatan) 
              VALUES ('$id_petugas', '$id_checkpoint', 'check_out', '$latitude', '$longitude', '$catatan')";
    
    $result = mysqli_query($conn, $query);
    
    if($result){
        echo json_encode([
            "status" => "success",
            "message" => "Check-out berhasil"
        ]);
    }else{
        echo json_encode([
            "status" => "error",
            "message" => "Gagal check-out: " . mysqli_error($conn)
        ]);
    }
}else{
    echo json_encode([
        "status" => "error",
        "message" => "Data tidak lengkap"
    ]);
}
?>
