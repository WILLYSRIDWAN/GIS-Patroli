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
    
    // Log check-in
    $query = "INSERT INTO log_aktivitas (id_petugas, id_checkpoint, jenis_aktivitas, latitude, longitude, catatan) 
              VALUES ('$id_petugas', '$id_checkpoint', 'check_in', '$latitude', '$longitude', '$catatan')";
    
    $result = mysqli_query($conn, $query);
    
    if($result){
        // Update riwayat patroli jika ada
        $today = date('Y-m-d');
        $check_riwayat = "SELECT id FROM riwayat_patroli WHERE id_petugas = '$id_petugas' AND tanggal_patroli = '$today'";
        $riwayat_result = mysqli_query($conn, $check_riwayat);
        
        if(mysqli_num_rows($riwayat_result) > 0){
            $riwayat_row = mysqli_fetch_assoc($riwayat_result);
            $riwayat_id = $riwayat_row['id'];
            $update_riwayat = "UPDATE riwayat_patroli SET checkpoint_dikunjungi = checkpoint_dikunjungi + 1 WHERE id = '$riwayat_id'";
            mysqli_query($conn, $update_riwayat);
        }
        
        echo json_encode([
            "status" => "success",
            "message" => "Check-in berhasil"
        ]);
    }else{
        echo json_encode([
            "status" => "error",
            "message" => "Gagal check-in: " . mysqli_error($conn)
        ]);
    }
}else{
    echo json_encode([
        "status" => "error",
        "message" => "Data tidak lengkap"
    ]);
}
?>
