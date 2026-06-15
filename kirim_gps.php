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

if(isset($_POST['latitude']) && isset($_POST['longitude'])){
    
    $id_petugas = $_SESSION['id'];
    $latitude = mysqli_real_escape_string($conn, $_POST['latitude']);
    $longitude = mysqli_real_escape_string($conn, $_POST['longitude']);
    $aktivitas = isset($_POST['aktivitas']) ? mysqli_real_escape_string($conn, $_POST['aktivitas']) : 'patroli';
    
    // Insert atau update lokasi terakhir
    $query = "INSERT INTO lokasi_patroli (id_petugas, latitude, longitude, aktivitas, waktu)
              VALUES ('$id_petugas', '$latitude', '$longitude', '$aktivitas', NOW())
              ON DUPLICATE KEY UPDATE 
              latitude = '$latitude', 
              longitude = '$longitude', 
              aktivitas = '$aktivitas', 
              waktu = NOW()";
    
    $result = mysqli_query($conn, $query);
    
    if($result){
        echo json_encode([
            "status" => "success",
            "message" => "Lokasi berhasil dikirim"
        ]);
    }else{
        echo json_encode([
            "status" => "error",
            "message" => "Gagal mengirim lokasi: " . mysqli_error($conn)
        ]);
    }
}else{
    echo json_encode([
        "status" => "error",
        "message" => "Data tidak lengkap"
    ]);
}
?>
