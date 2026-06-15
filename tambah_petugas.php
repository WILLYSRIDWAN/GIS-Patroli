<?php
session_start();
include "koneksi.php";

header('Content-Type: application/json');

if (!isset($_SESSION['id']) || $_SESSION['role'] != 'admin') {
    echo json_encode([
        "status" => "error",
        "message" => "Akses ditolak"
    ]);
    exit;
}

$nama     = trim($_POST['nama']);
$username = trim($_POST['username']);
$password = trim($_POST['password']);
$role     = trim($_POST['role']);
$ttl      = trim($_POST['ttl']);
$nim      = trim($_POST['nim']);
$area     = trim($_POST['area']);
$pangkat  = trim($_POST['pangkat']);

if(empty($nama) || empty($username) || empty($password)){
    echo json_encode([
        "status"=>"error",
        "message"=>"Data wajib diisi"
    ]);
    exit;
}

$cek = mysqli_query($conn,
"SELECT id FROM users WHERE username='$username'");

if(mysqli_num_rows($cek) > 0){
    echo json_encode([
        "status"=>"error",
        "message"=>"Username sudah digunakan"
    ]);
    exit;
}

$foto = '';

if(isset($_FILES['foto']) && $_FILES['foto']['error'] == 0){

    $folder = "uploads/";

    if(!is_dir($folder)){
        mkdir($folder,0777,true);
    }

    $namaFile = time().'_'.$_FILES['foto']['name'];

    move_uploaded_file(
        $_FILES['foto']['tmp_name'],
        $folder.$namaFile
    );

    $foto = $folder.$namaFile;
}

$passwordHash = password_hash(
    $password,
    PASSWORD_DEFAULT
);

$query = mysqli_query($conn,"
INSERT INTO users
(
nama,
username,
password,
role,
ttl,
nim,
area,
pangkat,
foto
)
VALUES
(
'$nama',
'$username',
'$passwordHash',
'$role',
'$ttl',
'$nim',
'$area',
'$pangkat',
'$foto'
)
");

if($query){

    echo json_encode([
        "status"=>"success",
        "message"=>"Petugas berhasil ditambahkan"
    ]);

}else{

    echo json_encode([
        "status"=>"error",
        "message"=>mysqli_error($conn)
    ]);
}
?>