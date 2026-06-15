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

if(isset($_POST['id'])){
    
    $id = mysqli_real_escape_string($conn, $_POST['id']);
    
    $query = "DELETE FROM area_patroli WHERE id = '$id'";
    
    $result = mysqli_query($conn, $query);
    
    if($result){
        echo json_encode([
            "status" => "success",
            "message" => "Area patroli berhasil dihapus"
        ]);
    }else{
        echo json_encode([
            "status" => "error",
            "message" => "Gagal menghapus area patroli: " . mysqli_error($conn)
        ]);
    }
}else{
    echo json_encode([
        "status" => "error",
        "message" => "ID tidak ditemukan"
    ]);
}
?>
