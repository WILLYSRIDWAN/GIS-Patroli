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
    $catatan = isset($_POST['catatan']) ? mysqli_real_escape_string($conn, $_POST['catatan']) : '';
    
    // Update status online
    $update_user = "UPDATE users SET status_online = 'online' WHERE id = '$id_petugas'";
    mysqli_query($conn, $update_user);
    
    // Log mulai patroli
    $query = "INSERT INTO log_aktivitas (id_petugas, jenis_aktivitas, latitude, longitude, catatan) 
              VALUES ('$id_petugas', 'mulai_patroli', '$latitude', '$longitude', '$catatan')";
    
    $result = mysqli_query($conn, $query);
    
    if($result){
        // Buat riwayat patroli baru
        $today = date('Y-m-d');
        $now = date('H:i:s');
        
        // Hitung total checkpoint
        $count_checkpoint = "SELECT COUNT(*) as total FROM checkpoint";
        $checkpoint_result = mysqli_query($conn, $count_checkpoint);
        $checkpoint_row = mysqli_fetch_assoc($checkpoint_result);
        $total_checkpoint = $checkpoint_row['total'];
        
        $insert_riwayat = "INSERT INTO riwayat_patroli (id_petugas, tanggal_patroli, jam_mulai, total_checkpoint) 
                          VALUES ('$id_petugas', '$today', '$now', '$total_checkpoint')";
        mysqli_query($conn, $insert_riwayat);
        
        echo json_encode([
            "status" => "success",
            "message" => "Patroli dimulai"
        ]);
    }else{
        echo json_encode([
            "status" => "error",
            "message" => "Gagal memulai patroli: " . mysqli_error($conn)
        ]);
    }
}else{
    echo json_encode([
        "status" => "error",
        "message" => "Data tidak lengkap"
    ]);
}
?>
