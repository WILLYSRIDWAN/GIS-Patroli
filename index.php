<?php
session_start();

/*
|--------------------------------------------------------
| CEK STATUS LOGIN USER
|--------------------------------------------------------
| Jika user sudah login, arahkan ke dashboard sesuai role
| Jika belum login, arahkan ke halaman login
|
*/

if (isset($_SESSION['username'])) {

    $role = $_SESSION['role'];

    // Redirect berdasarkan role
    if ($role == "admin") {

        header("Location: dashboard_admin.php");
        exit();

    } elseif ($role == "petugas") {

        header("Location: dashboard_petugas.php");
        exit();

    }

} else {

    // Jika belum login
    header("Location: login.php");
    exit();

}
?>