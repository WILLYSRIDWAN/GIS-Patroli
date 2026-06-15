<?php

session_start();
include "koneksi.php";

/* cek apakah user login */
if(!isset($_SESSION['id'])){
    echo json_encode([
        "status" => "error",
        "message" => "User belum login"
    ]);
    exit;
}

$id_petugas = $_SESSION['id'];

/* cek apakah data GPS dikirim */
if(isset($_POST['lat']) && isset($_POST['lng'])){

    $lat = $_POST['lat'];
    $lng = $_POST['lng'];

    $aktivitas = "Patroli";

    $query = "INSERT INTO lokasi_patroli 
              (id_petugas, latitude, longitude, aktivitas)
              VALUES 
              ('$id_petugas','$lat','$lng','$aktivitas')";

    $result = mysqli_query($conn,$query);

    if($result){

        echo json_encode([
            "status" => "success",
            "message" => "Lokasi berhasil dikirim"
        ]);

    }else{

        echo json_encode([
            "status" => "error",
            "message" => "Gagal menyimpan lokasi"
        ]);

    }

}else{

    echo json_encode([
        "status" => "error",
        "message" => "Data GPS tidak ditemukan"
    ]);

}

?>