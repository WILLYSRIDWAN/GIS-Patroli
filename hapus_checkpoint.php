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
    
    $query = "DELETE FROM checkpoint WHERE id = '$id'";
    
    $result = mysqli_query($conn, $query);
    
    if($result){
        echo json_encode([
            "status" => "success",
            "message" => "Checkpoint berhasil dihapus"
        ]);
    }else{
        echo json_encode([
            "status" => "error",
            "message" => "Gagal menghapus checkpoint: " . mysqli_error($conn)
        ]);
    }
}else{
    echo json_encode([
        "status" => "error",
        "message" => "ID tidak ditemukan"
    ]);
}
?>
