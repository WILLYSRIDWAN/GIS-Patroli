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

if(isset($_POST['judul']) && isset($_POST['deskripsi']) && isset($_POST['latitude']) && isset($_POST['longitude'])){
    
    $id_petugas = $_SESSION['id'];
    $judul = mysqli_real_escape_string($conn, $_POST['judul']);
    $deskripsi = mysqli_real_escape_string($conn, $_POST['deskripsi']);
    $latitude = mysqli_real_escape_string($conn, $_POST['latitude']);
    $longitude = mysqli_real_escape_string($conn, $_POST['longitude']);
    $status_area = isset($_POST['status_area']) ? mysqli_real_escape_string($conn, $_POST['status_area']) : 'aman';
    $jenis_laporan = isset($_POST['jenis_laporan']) ? mysqli_real_escape_string($conn, $_POST['jenis_laporan']) : 'rutin';
    
    $query = "INSERT INTO laporan_patroli (id_petugas, judul, deskripsi, latitude, longitude, status_area, jenis_laporan) 
              VALUES ('$id_petugas', '$judul', '$deskripsi', '$latitude', '$longitude', '$status_area', '$jenis_laporan')";
    
    $result = mysqli_query($conn, $query);
    
    if($result){
        // Log aktivitas
        $log_query = "INSERT INTO log_aktivitas (id_petugas, jenis_aktivitas, latitude, longitude, catatan) 
                      VALUES ('$id_petugas', 'kirim_laporan', '$latitude', '$longitude', '$judul')";
        mysqli_query($conn, $log_query);
        
        echo json_encode([
            "status" => "success",
            "message" => "Laporan patroli berhasil dikirim"
        ]);
    }else{
        echo json_encode([
            "status" => "error",
            "message" => "Gagal mengirim laporan: " . mysqli_error($conn)
        ]);
    }
}else{
    echo json_encode([
        "status" => "error",
        "message" => "Data tidak lengkap"
    ]);
}
?>
