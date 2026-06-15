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
    
    // Update status offline
    $update_user = "UPDATE users SET status_online = 'offline' WHERE id = '$id_petugas'";
    mysqli_query($conn, $update_user);
    
    // Log selesai patroli
    $query = "INSERT INTO log_aktivitas (id_petugas, jenis_aktivitas, latitude, longitude, catatan) 
              VALUES ('$id_petugas', 'selesai_patroli', '$latitude', '$longitude', '$catatan')";
    
    $result = mysqli_query($conn, $query);
    
    if($result){
        // Update riwayat patroli
        $today = date('Y-m-d');
        $now = date('H:i:s');
        
        $update_riwayat = "UPDATE riwayat_patroli 
                          SET jam_selesai = '$now', 
                              status_patroli = 'selesai',
                              catatan = '$catatan'
                          WHERE id_petugas = '$id_petugas' 
                          AND tanggal_patroli = '$today' 
                          AND status_patroli = 'berjalan'";
        mysqli_query($conn, $update_riwayat);
        
        echo json_encode([
            "status" => "success",
            "message" => "Patroli selesai"
        ]);
    }else{
        echo json_encode([
            "status" => "error",
            "message" => "Gagal menyelesaikan patroli: " . mysqli_error($conn)
        ]);
    }
}else{
    echo json_encode([
        "status" => "error",
        "message" => "Data tidak lengkap"
    ]);
}
?>
