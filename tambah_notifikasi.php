<?php
session_start();
include "koneksi.php";

if(isset($_POST['judul']) && isset($_POST['pesan']) && isset($_POST['id_user'])){
    
    $id_user = mysqli_real_escape_string($conn, $_POST['id_user']);
    $judul = mysqli_real_escape_string($conn, $_POST['judul']);
    $pesan = mysqli_real_escape_string($conn, $_POST['pesan']);
    $tipe = isset($_POST['tipe']) ? mysqli_real_escape_string($conn, $_POST['tipe']) : 'info';
    
    $query = "INSERT INTO notifikasi (id_user, judul, pesan, tipe) 
              VALUES ('$id_user', '$judul', '$pesan', '$tipe')";
    
    $result = mysqli_query($conn, $query);
    
    if($result){
        echo json_encode([
            "status" => "success",
            "message" => "Notifikasi berhasil ditambahkan"
        ]);
    }else{
        echo json_encode([
            "status" => "error",
            "message" => "Gagal menambahkan notifikasi: " . mysqli_error($conn)
        ]);
    }
}else{
    echo json_encode([
        "status" => "error",
        "message" => "Data tidak lengkap"
    ]);
}
?>
