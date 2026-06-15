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
    
    // Prevent deleting yourself
    if($id == $_SESSION['id']){
        echo json_encode([
            "status" => "error",
            "message" => "Tidak dapat menghapus akun sendiri"
        ]);
        exit;
    }
    
    $query = "DELETE FROM users WHERE id = '$id'";
    
    $result = mysqli_query($conn, $query);
    
    if($result){
        echo json_encode([
            "status" => "success",
            "message" => "User berhasil dihapus"
        ]);
    }else{
        echo json_encode([
            "status" => "error",
            "message" => "Gagal menghapus user: " . mysqli_error($conn)
        ]);
    }
}else{
    echo json_encode([
        "status" => "error",
        "message" => "ID tidak ditemukan"
    ]);
}
?>
