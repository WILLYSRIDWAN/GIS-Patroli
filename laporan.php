<?php
session_start();
include "koneksi.php";

if(!isset($_SESSION['id'])){
    header("location:login.php");
    exit();
}

$nama = $_SESSION['nama'];
$data = mysqli_query($conn,"SELECT * FROM laporan ORDER BY waktu DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Laporan - Sistem Informasi Geografis Keamanan Data Pemetaan</title>
    
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        /* Navbar */
        .navbar {
            background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
            padding: 15px 0;
        }
        
        .navbar-brand {
            font-weight: 700;
            font-size: 24px;
            color: white !important;
        }
        
        .navbar-brand i {
            margin-right: 10px;
        }
        
        /* Container */
        .main-container {
            padding: 30px;
        }
        
        /* Cards */
        .card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            margin-bottom: 25px;
            overflow: hidden;
        }
        
        .card-header {
            background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
            color: white;
            font-weight: 600;
            padding: 18px 25px;
            border: none;
        }
        
        .card-header h5 {
            margin: 0;
            font-size: 18px;
        }
        
        .card-header i {
            margin-right: 10px;
        }
        
        .card-body {
            padding: 25px;
        }
        
        /* Table */
        .table {
            margin: 0;
        }
        
        .table thead th {
            background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
            color: white;
            font-weight: 600;
            border: none;
            padding: 15px;
        }
        
        .table tbody td {
            padding: 12px 15px;
            vertical-align: middle;
        }
        
        .table tbody tr {
            transition: all 0.3s ease;
        }
        
        .table tbody tr:hover {
            background-color: #f8f9fa;
            transform: scale(1.01);
        }
        
        /* Badges */
        .badge-sos {
            background: linear-gradient(135deg, #F44336, #D32F2F);
            color: white;
            padding: 8px 15px;
            border-radius: 20px;
            font-weight: 600;
        }
        
        .badge-laporan {
            background: linear-gradient(135deg, #4CAF50, #45a049);
            color: white;
            padding: 8px 15px;
            border-radius: 20px;
            font-weight: 600;
        }
        
        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: #6c757d;
        }
        
        .empty-state i {
            font-size: 80px;
            margin-bottom: 20px;
            opacity: 0.3;
        }
        
        .empty-state h4 {
            font-size: 24px;
            margin-bottom: 10px;
        }
        
        /* Footer */
        .footer {
            text-align: center;
            padding: 20px;
            color: #6c757d;
            font-size: 14px;
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .main-container {
                padding: 15px;
            }
            
            .table-responsive {
                font-size: 14px;
            }
        }
    </style>
</head>

<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container-fluid">
        <a class="navbar-brand" href="#">
            <i class="fas fa-shield-alt"></i>
            Sistem Informasi Geografis Keamanan Data Pemetaan
        </a>
        <div class="ms-auto">
            <a href="dashboard_petugas.php" class="btn btn-outline-light btn-sm me-2">
                <i class="fas fa-arrow-left me-2"></i>Kembali
            </a>
            <a href="logout.php" class="btn btn-outline-light btn-sm">
                <i class="fas fa-sign-out-alt me-2"></i>Logout
            </a>
        </div>
    </div>
</nav>

<div class="main-container">

<!-- Card -->
<div class="card">
    <div class="card-header">
        <i class="fas fa-clipboard-list"></i>
        Data Laporan Patroli
    </div>
    <div class="card-body">
        <?php if(mysqli_num_rows($data) > 0): ?>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th><i class="fas fa-user me-2"></i>Petugas</th>
                            <th><i class="fas fa-tag me-2"></i>Jenis</th>
                            <th><i class="fas fa-map-marker-alt me-2"></i>Lokasi</th>
                            <th><i class="fas fa-clock me-2"></i>Waktu</th>
                            <th><i class="fas fa-info-circle me-2"></i>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($d=mysqli_fetch_assoc($data)){ ?>
                            <tr>
                                <td>
                                    <i class="fas fa-user-circle me-2 text-primary"></i>
                                    <?php echo $d['nama']; ?>
                                </td>
                                <td>
                                    <?php if($d['jenis'] == 'SOS'): ?>
                                        <span class="badge-sos">
                                            <i class="fas fa-exclamation-triangle me-1"></i>SOS
                                        </span>
                                    <?php else: ?>
                                        <span class="badge-laporan">
                                            <i class="fas fa-clipboard-check me-1"></i>Laporan
                                        </span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <code><?php echo $d['latitude'].", ".$d['longitude']; ?></code>
                                </td>
                                <td>
                                    <small><?php echo $d['waktu']; ?></small>
                                </td>
                                <td>
                                    <?php if($d['jenis'] == 'SOS'): ?>
                                        <span class="badge bg-danger">Darurat</span>
                                    <?php else: ?>
                                        <span class="badge bg-success">Normal</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div class="empty-state">
                <i class="fas fa-inbox"></i>
                <h4>Belum Ada Laporan</h4>
                <p>Data laporan patroli belum tersedia</p>
            </div>
        <?php endif; ?>
    </div>
</div>

</div>

<div class="footer">
    <i class="fas fa-shield-alt me-1"></i>
    Sistem Informasi Geografis Patroli © 2024
</div>

</body>
</html>