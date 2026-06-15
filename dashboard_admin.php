<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Dashboard Admin - Sistem Informasi Geografis Monitoring Lokasi dan Pelaporan Petugas Patroli Berbasis Web pada PT Servanda Service Kebayoran Lama</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
<link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css"/>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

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

/* Map */
#map {
    height: 550px;
    border-radius: 10px;
    box-shadow: inset 0 0 20px rgba(0, 0, 0, 0.1);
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

/* Stats Cards */
.stats-card {
    background: white;
    border-radius: 15px;
    padding: 25px;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
    text-align: center;
    transition: all 0.3s ease;
}

.stats-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 15px 40px rgba(0, 0, 0, 0.15);
}

.stats-card .icon {
    font-size: 40px;
    margin-bottom: 15px;
}

.stats-card .number {
    font-size: 32px;
    font-weight: 700;
    color: #1e3c72;
}

.stats-card .label {
    color: #6c757d;
    font-size: 14px;
    margin-top: 5px;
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
    #map {
        height: 400px;
    }
    
    .main-container {
        padding: 15px;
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
    PT Servanda Service - GIS Patroli
</a>
<div class="ms-auto">
    <a href="logout.php" class="btn btn-outline-light btn-sm">
        <i class="fas fa-sign-out-alt me-2"></i>Logout
    </a>
</div>
</div>
</nav>

<div class="main-container">

<!-- Stats Cards -->
<div class="row mb-4">
    <div class="col-md-3">
        <div class="stats-card">
            <div class="icon text-primary">
                <i class="fas fa-users"></i>
            </div>
            <div class="number" id="petugasAktif">0</div>
            <div class="label">Petugas Aktif</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stats-card">
            <div class="icon text-success">
                <i class="fas fa-route"></i>
            </div>
            <div class="number" id="patroliHariIni">0</div>
            <div class="label">Patroli Hari Ini</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stats-card">
            <div class="icon text-warning">
                <i class="fas fa-file-alt"></i>
            </div>
            <div class="number" id="laporanHariIni">0</div>
            <div class="label">Laporan Hari Ini</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stats-card">
            <div class="icon text-danger">
                <i class="fas fa-clock"></i>
            </div>
            <div class="number" id="petugasTerlambat">0</div>
            <div class="label">Petugas Terlambat</div>
        </div>
    </div>
</div>

<!-- Additional Stats -->
<div class="row mb-4">
    <div class="col-md-4">
        <div class="stats-card">
            <div class="icon text-info">
                <i class="fas fa-map-marked-alt"></i>
            </div>
            <div class="number" id="totalArea">0</div>
            <div class="label">Total Area Patroli</div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stats-card">
            <div class="icon text-secondary">
                <i class="fas fa-flag-checkered"></i>
            </div>
            <div class="number" id="totalCheckpoint">0</div>
            <div class="label">Total Checkpoint</div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stats-card">
            <div class="icon text-dark">
                <i class="fas fa-users-cog"></i>
            </div>
            <div class="number" id="totalPetugas">0</div>
            <div class="label">Total Petugas</div>
        </div>
    </div>
</div>

<!-- Activity Chart -->
<div class="row mb-4">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <i class="fas fa-chart-line"></i>
                Grafik Aktivitas Patroli (7 Hari Terakhir)
            </div>
            <div class="card-body">
                <canvas id="activityChart" height="100"></canvas>
            </div>
        </div>
    </div>
</div>

<!-- Area Patroli Management -->
<div class="row mb-4">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <i class="fas fa-draw-polygon"></i>
                Manajemen Area Patroli
                <button class="btn btn-sm btn-light float-end" onclick="tambahArea()">
                    <i class="fas fa-plus me-2"></i>Tambah Area
                </button>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th><i class="fas fa-map me-2"></i>Nama Area</th>
                                <th><i class="fas fa-info-circle me-2"></i>Deskripsi</th>
                                <th><i class="fas fa-map-pin me-2"></i>Koordinat</th>
                                <th><i class="fas fa-expand-arrows-alt me-2"></i>Radius</th>
                                <th><i class="fas fa-flag-checkered me-2"></i>Checkpoint</th>
                                <th><i class="fas fa-edit me-2"></i>Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="dataArea"></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Checkpoint Management -->
<div class="row mb-4">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <i class="fas fa-flag-checkered"></i>
                Manajemen Checkpoint
                <button class="btn btn-sm btn-light float-end" onclick="tambahCheckpoint()">
                    <i class="fas fa-plus me-2"></i>Tambah Checkpoint
                </button>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th><i class="fas fa-flag me-2"></i>Nama Checkpoint</th>
                                <th><i class="fas fa-map me-2"></i>Area</th>
                                <th><i class="fas fa-info-circle me-2"></i>Deskripsi</th>
                                <th><i class="fas fa-map-pin me-2"></i>Koordinat</th>
                                <th><i class="fas fa-sort-numeric-down me-2"></i>Urutan</th>
                                <th><i class="fas fa-camera me-2"></i>Wajib Foto</th>
                                <th><i class="fas fa-edit me-2"></i>Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="dataCheckpoint"></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Map Card -->
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <i class="fas fa-globe-asia"></i>
                Peta Monitoring Lokasi Petugas
            </div>
            <div class="card-body">
                <div id="map"></div>
            </div>
        </div>
    </div>
</div>

<!-- Table Card -->
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <i class="fas fa-table"></i>
                Data Monitoring Petugas - PT Servanda Service 
                <div class="float-end">
                    <select class="form-select form-select-sm d-inline-block w-auto" id="filterPetugas" onchange="filterDataPetugas()">
                        <option value="all">Semua Petugas</option>
                    </select>
                    <select class="form-select form-select-sm d-inline-block w-auto ms-2" id="limitPetugas" onchange="filterDataPetugas()">
                        <option value="10">10 Baris</option>
                        <option value="20">20 Baris</option>
                        <option value="50">50 Baris</option>
                        <option value="all">Semua</option>
                    </select>
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive" style="max-height: 400px; overflow-y: auto;">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th><i class="fas fa-user me-2"></i>Nama</th>
                                <th><i class="fas fa-id-card me-2"></i>NIM</th>
                                <th><i class="fas fa-star me-2"></i>Pangkat</th>
                                <th><i class="fas fa-map-pin me-2"></i>Latitude</th>
                                <th><i class="fas fa-map-pin me-2"></i>Longitude</th>
                                <th><i class="fas fa-clock me-2"></i>Waktu</th>
                                <th><i class="fas fa-tasks me-2"></i>Aktivitas</th>
                            </tr>
                        </thead>
                        <tbody id="dataPetugas"></tbody>
                    </table>
                </div>
                <div class="mt-3">
                    <small class="text-muted" id="dataPetugasInfo">Menampilkan 0 data</small>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- SOS Alerts Card -->
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header" style="background: linear-gradient(135deg, #F44336, #D32F2F);">
                <i class="fas fa-exclamation-triangle"></i>
                Alert SOS Darurat
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th><i class="fas fa-user me-2"></i>Petugas</th>
                                <th><i class="fas fa-map-marker-alt me-2"></i>Lokasi</th>
                                <th><i class="fas fa-clock me-2"></i>Waktu</th>
                                <th><i class="fas fa-info-circle me-2"></i>Status</th>
                                <th><i class="fas fa-check me-2"></i>Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="dataSOS"></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Reports Card -->
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <i class="fas fa-clipboard-list"></i>
                Laporan Aktivitas Patroli
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th><i class="fas fa-user me-2"></i>Petugas</th>
                                <th><i class="fas fa-tag me-2"></i>Jenis</th>
                                <th><i class="fas fa-map-marker-alt me-2"></i>Lokasi</th>
                                <th><i class="fas fa-tasks me-2"></i>Aktivitas</th>
                                <th><i class="fas fa-clock me-2"></i>Waktu</th>
                            </tr>
                        </thead>
                        <tbody id="dataLaporan"></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Zone Management Card -->
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <i class="fas fa-draw-polygon"></i>
                Manajemen Zona Keamanan
            </div>
            <div class="card-body">
                <button class="btn btn-primary mb-3" onclick="tambahZona()">
                    <i class="fas fa-plus me-2"></i>Tambah Zona
                </button>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th><i class="fas fa-tag me-2"></i>Nama Zona</th>
                                <th><i class="fas fa-shield-alt me-2"></i>Status</th>
                                <th><i class="fas fa-map-marker-alt me-2"></i>Koordinat</th>
                                <th><i class="fas fa-ruler me-2"></i>Radius</th>
                                <th><i class="fas fa-palette me-2"></i>Warna</th>
                                <th><i class="fas fa-edit me-2"></i>Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="dataZona"></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- User Management Card -->
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <i class="fas fa-users-cog"></i>
                Manajemen Petugas
            </div>
            <div class="card-body">
                <button class="btn btn-primary mb-3" onclick="tambahPetugas()">
                    <i class="fas fa-user-plus me-2"></i>Tambah Petugas
                </button>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th><i class="fas fa-user me-2"></i>Nama</th>
                                <th><i class="fas fa-id-badge me-2"></i>Username</th>
                                <th><i class="fas fa-shield-alt me-2"></i>Role</th>
                                <th><i class="fas fa-birthday-cake me-2"></i>TTL</th>
                                <th><i class="fas fa-id-card me-2"></i>NIM</th>
                                <th><i class="fas fa-star me-2"></i>Pangkat</th>
                                <th><i class="fas fa-map-marker-alt me-2"></i>Area</th>
                                <th><i class="fas fa-edit me-2"></i>Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="dataUsers"></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Patrol History Card -->
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <i class="fas fa-route"></i>
                Riwayat Rute Patroli
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-4">
                        <label class="form-label">Pilih Tanggal</label>
                        <input type="date" class="form-control" id="tanggalRute" onchange="loadPatrolRoutesByDate()">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Pilih Petugas</label>
                        <select class="form-select" id="petugasRute" onchange="loadPatrolRoutesByDate()">
                            <option value="">Semua Petugas</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Aksi</label>
                        <button class="btn btn-primary" onclick="loadPatrolRoutesByDate()">
                            <i class="fas fa-search me-2"></i>Tampilkan Rute
                        </button>
                        <button class="btn btn-secondary" onclick="resetPatrolRoutes()">
                            <i class="fas fa-sync me-2"></i>Reset
                        </button>
                    </div>
                </div>
                <div class="alert alert-info">
                    <i class="fas fa-info-circle me-2"></i>
                    Rute patroli akan ditampilkan sebagai garis berwarna pada peta. Klik pada garis untuk melihat detail petugas.
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Laporan Patroli Card -->
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <i class="fas fa-file-alt"></i>
                Laporan Patroli
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th><i class="fas fa-user me-2"></i>Petugas</th>
                                <th><i class="fas fa-heading me-2"></i>Judul</th>
                                <th><i class="fas fa-info-circle me-2"></i>Deskripsi</th>
                                <th><i class="fas fa-map-pin me-2"></i>Lokasi</th>
                                <th><i class="fas fa-shield-alt me-2"></i>Status</th>
                                <th><i class="fas fa-tag me-2"></i>Jenis</th>
                                <th><i class="fas fa-clock me-2"></i>Waktu</th>
                            </tr>
                        </thead>
                        <tbody id="dataLaporanPatroli"></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Riwayat Patroli Card -->
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <i class="fas fa-history"></i>
                Riwayat Patroli
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th><i class="fas fa-user me-2"></i>Petugas</th>
                                <th><i class="fas fa-calendar me-2"></i>Tanggal</th>
                                <th><i class="fas fa-clock me-2"></i>Jam Mulai</th>
                                <th><i class="fas fa-clock me-2"></i>Jam Selesai</th>
                                <th><i class="fas fa-flag-checkered me-2"></i>Checkpoint</th>
                                <th><i class="fas fa-file-alt me-2"></i>Laporan</th>
                                <th><i class="fas fa-info-circle me-2"></i>Status</th>
                            </tr>
                        </thead>
                        <tbody id="dataRiwayatPatroli"></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

</div>

<!-- Modal Tambah Petugas -->
<div class="modal fade" id="modalPetugas" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Tambah Petugas Baru</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="formPetugas" onsubmit="event.preventDefault(); simpanPetugas();">
                    <div class="mb-3">
                        <label class="form-label">Nama Lengkap</label>
                        <input type="text" class="form-control" name="nama" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Username</label>
                        <input type="text" class="form-control" name="username" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <input type="password" class="form-control" name="password" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Role</label>
                        <select class="form-select" name="role" required>
                            <option value="petugas">Petugas</option>
                            <option value="admin">Admin</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">TTL</label>
                        <input type="text" class="form-control" name="ttl" placeholder="Jakarta, 01-01-1990" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">NIM</label>
                        <input type="text" class="form-control" name="nim" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Area</label>
                        <input type="text" class="form-control" name="area" placeholder="Bumi Pakubuwono" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Pangkat</label>
                        <select class="form-select" name="pangkat" required>
                            <option value="">Pilih Pangkat</option>
                            <option value="Security Guard">Security Guard</option>
                            <option value="Chief Security">Chief Security</option>
                            <option value="Supervisor">Supervisor</option>
                            <option value="Manager">Manager</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">URL Foto</label>
                        <input type="text" class="form-control" name="foto" placeholder="https://example.com/foto.jpg">
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary" form="formPetugas">Simpan</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal Tambah Area Patroli -->
<div class="modal fade" id="modalArea" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Tambah Area Patroli</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="formArea" onsubmit="event.preventDefault(); simpanArea();">
                    <div class="mb-3">
                        <label class="form-label">Nama Area</label>
                        <input type="text" class="form-control" name="nama" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Deskripsi</label>
                        <textarea class="form-control" name="deskripsi" rows="2"></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Latitude</label>
                        <input type="number" step="any" class="form-control" name="latitude" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Longitude</label>
                        <input type="number" step="any" class="form-control" name="longitude" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Radius (meter)</label>
                        <input type="number" class="form-control" name="radius" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Warna</label>
                        <input type="color" class="form-control" name="warna" value="#1e3c72" required>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary" form="formArea">Simpan</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal Tambah Checkpoint -->
<div class="modal fade" id="modalCheckpoint" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Tambah Checkpoint</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="formCheckpoint" onsubmit="event.preventDefault(); simpanCheckpoint();">
                    <div class="mb-3">
                        <label class="form-label">Area Patroli</label>
                        <select class="form-select" name="id_area" required id="selectArea">
                            <option value="">Pilih Area</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Nama Checkpoint</label>
                        <input type="text" class="form-control" name="nama" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Deskripsi</label>
                        <textarea class="form-control" name="deskripsi" rows="2"></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Latitude</label>
                        <input type="number" step="any" class="form-control" name="latitude" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Longitude</label>
                        <input type="number" step="any" class="form-control" name="longitude" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Urutan</label>
                        <input type="number" class="form-control" name="urutan" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Wajib Foto</label>
                        <select class="form-select" name="wajib_foto">
                            <option value="1">Ya</option>
                            <option value="0">Tidak</option>
                        </select>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary" form="formCheckpoint">Simpan</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal Tambah Zona -->
<div class="modal fade" id="modalZona" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Tambah Zona Keamanan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="formZona">
                    <div class="mb-3">
                        <label class="form-label">Nama Zona</label>
                        <input type="text" class="form-control" name="nama" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Status</label>
                        <select class="form-select" name="status" required>
                            <option value="aman">Aman</option>
                            <option value="waspada">Waspada</option>
                            <option value="bahaya">Bahaya</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Latitude</label>
                        <input type="number" step="any" class="form-control" name="latitude" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Longitude</label>
                        <input type="number" step="any" class="form-control" name="longitude" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Radius (meter)</label>
                        <input type="number" class="form-control" name="radius" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Warna</label>
                        <input type="color" class="form-control" name="warna" value="#4CAF50" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Deskripsi</label>
                        <textarea class="form-control" name="deskripsi" rows="3"></textarea>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-primary" onclick="simpanZona()">Simpan</button>
            </div>
        </div>
    </div>
</div>

<div class="footer">
    <i class="fas fa-shield-alt me-1"></i>
    PT Servanda Service Kebayoran Lama - Sistem Informasi Geografis Monitoring Lokasi dan Pelaporan Petugas Patroli © 2024
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>

<script>

// Load Stats
function loadStats(){
    fetch("ambil_stats.php")
    .then(response => response.json())
    .then(data => {
        document.getElementById("petugasAktif").textContent = data.petugas_aktif;
        document.getElementById("patroliHariIni").textContent = data.patroli_hari_ini;
        document.getElementById("laporanHariIni").textContent = data.laporan_hari_ini;
        document.getElementById("petugasTerlambat").textContent = data.petugas_terlambat;
        document.getElementById("totalArea").textContent = data.total_area;
        document.getElementById("totalCheckpoint").textContent = data.total_checkpoint;
        document.getElementById("totalPetugas").textContent = data.total_petugas;
        
        // Create activity chart
        createActivityChart(data.aktivitas_7_hari);
    });
}

// Load stats on page load
loadStats();
loadAreas();
loadCheckpoints();
loadLaporanPatroli();
loadRiwayatPatroli();

// Load Areas
function loadAreas(){
    fetch("ambil_area_patroli.php")
    .then(response => response.json())
    .then(data => {
        document.getElementById("dataArea").innerHTML = "";
        
        if(data.length === 0){
            document.getElementById("dataArea").innerHTML = `
                <tr>
                    <td colspan="6" class="text-center text-muted">
                        <i class="fas fa-inbox me-2"></i>Belum ada area patroli
                    </td>
                </tr>
            `;
            return;
        }
        
        data.forEach(function(row){
            var table = `
                <tr>
                    <td><i class="fas fa-map me-2 text-primary"></i>${row.nama}</td>
                    <td>${row.deskripsi || '-'}</td>
                    <td><code>${row.latitude}, ${row.longitude}</code></td>
                    <td>${row.radius} m</td>
                    <td><span class="badge bg-info">${row.jumlah_checkpoint} Checkpoint</span></td>
                    <td>
                        <button class="btn btn-sm btn-danger" onclick="hapusArea(${row.id})">
                            <i class="fas fa-trash"></i>
                        </button>
                    </td>
                </tr>
            `;
            document.getElementById("dataArea").innerHTML += table;
        });
    });
}

// Tambah Area
function tambahArea(){
    var modal = new bootstrap.Modal(document.getElementById('modalArea'));
    modal.show();
}

// Simpan Area
function simpanArea(){
    var form = document.getElementById("formArea");
    var formData = new FormData(form);
    
    fetch("tambah_area_patroli.php", {
        method: "POST",
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if(data.status === "success"){
            alert(data.message);
            bootstrap.Modal.getInstance(document.getElementById('modalArea')).hide();
            loadAreas();
            loadZones();
        }else{
            alert(data.message);
        }
    });
}

// Hapus Area
function hapusArea(id){
    if(confirm("Apakah Anda yakin ingin menghapus area ini?")){
        var formData = new FormData();
        formData.append("id", id);
        
        fetch("hapus_area_patroli.php", {
            method: "POST",
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if(data.status === "success"){
                alert(data.message);
                loadAreas();
                loadZones();
            }else{
                alert(data.message);
            }
        });
    }
}

// Load Checkpoints
function loadCheckpoints(){
    fetch("ambil_checkpoint.php")
    .then(response => response.json())
    .then(data => {
        document.getElementById("dataCheckpoint").innerHTML = "";
        
        if(data.length === 0){
            document.getElementById("dataCheckpoint").innerHTML = `
                <tr>
                    <td colspan="7" class="text-center text-muted">
                        <i class="fas fa-inbox me-2"></i>Belum ada checkpoint
                    </td>
                </tr>
            `;
            return;
        }
        
        data.forEach(function(row){
            var table = `
                <tr>
                    <td><i class="fas fa-flag me-2 text-primary"></i>${row.nama}</td>
                    <td><span class="badge bg-info">${row.nama_area || '-'}</span></td>
                    <td>${row.deskripsi || '-'}</td>
                    <td><code>${row.latitude}, ${row.longitude}</code></td>
                    <td><span class="badge bg-secondary">#${row.urutan}</span></td>
                    <td><span class="badge ${row.wajib_foto ? 'bg-success' : 'bg-secondary'}">${row.wajib_foto ? 'Ya' : 'Tidak'}</span></td>
                    <td>
                        <button class="btn btn-sm btn-danger" onclick="hapusCheckpoint(${row.id})">
                            <i class="fas fa-trash"></i>
                        </button>
                    </td>
                </tr>
            `;
            document.getElementById("dataCheckpoint").innerHTML += table;
        });
    });
}

// Tambah Checkpoint
function tambahCheckpoint(){
    // Load areas for dropdown
    fetch("ambil_area_patroli.php")
    .then(response => response.json())
    .then(data => {
        var select = document.getElementById("selectArea");
        select.innerHTML = '<option value="">Pilih Area</option>';
        data.forEach(function(area){
            select.innerHTML += `<option value="${area.id}">${area.nama}</option>`;
        });
    });
    
    var modal = new bootstrap.Modal(document.getElementById('modalCheckpoint'));
    modal.show();
}

// Simpan Checkpoint
function simpanCheckpoint(){
    var form = document.getElementById("formCheckpoint");
    var formData = new FormData(form);
    
    fetch("tambah_checkpoint.php", {
        method: "POST",
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if(data.status === "success"){
            alert(data.message);
            bootstrap.Modal.getInstance(document.getElementById('modalCheckpoint')).hide();
            loadCheckpoints();
        }else{
            alert(data.message);
        }
    });
}

// Hapus Checkpoint
function hapusCheckpoint(id){
    if(confirm("Apakah Anda yakin ingin menghapus checkpoint ini?")){
        var formData = new FormData();
        formData.append("id", id);
        
        fetch("hapus_checkpoint.php", {
            method: "POST",
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if(data.status === "success"){
                alert(data.message);
                loadCheckpoints();
            }else{
                alert(data.message);
            }
        });
    }
}

// Load Laporan Patroli
function loadLaporanPatroli(){
    fetch("ambil_laporan_patroli.php")
    .then(response => response.json())
    .then(data => {
        document.getElementById("dataLaporanPatroli").innerHTML = "";
        
        if(data.length === 0){
            document.getElementById("dataLaporanPatroli").innerHTML = `
                <tr>
                    <td colspan="7" class="text-center text-muted">
                        <i class="fas fa-inbox me-2"></i>Belum ada laporan patroli
                    </td>
                </tr>
            `;
            return;
        }
        
        data.forEach(function(row){
            var table = `
                <tr>
                    <td><i class="fas fa-user-circle me-2 text-primary"></i>${row.username}</td>
                    <td><strong>${row.judul}</strong></td>
                    <td>${row.deskripsi || '-'}</td>
                    <td><code>${row.latitude}, ${row.longitude}</code></td>
                    <td><span class="badge ${row.status_area === 'aman' ? 'bg-success' : 'bg-danger'}">${row.status_area}</span></td>
                    <td><span class="badge bg-info">${row.jenis_laporan}</span></td>
                    <td><small>${row.waktu}</small></td>
                </tr>
            `;
            document.getElementById("dataLaporanPatroli").innerHTML += table;
        });
    });
}

// Load Riwayat Patroli
function loadRiwayatPatroli(){
    fetch("ambil_riwayat_patroli.php")
    .then(response => response.json())
    .then(data => {
        document.getElementById("dataRiwayatPatroli").innerHTML = "";
        
        if(data.length === 0){
            document.getElementById("dataRiwayatPatroli").innerHTML = `
                <tr>
                    <td colspan="7" class="text-center text-muted">
                        <i class="fas fa-inbox me-2"></i>Belum ada riwayat patroli
                    </td>
                </tr>
            `;
            return;
        }
        
        data.forEach(function(row){
            var table = `
                <tr>
                    <td><i class="fas fa-user-circle me-2 text-primary"></i>${row.username}</td>
                    <td>${row.tanggal_patroli}</td>
                    <td>${row.jam_mulai}</td>
                    <td>${row.jam_selesai || '-'}</td>
                    <td><span class="badge bg-info">${row.checkpoint_dikunjungi}/${row.total_checkpoint}</span></td>
                    <td><span class="badge bg-warning">${row.total_laporan}</span></td>
                    <td><span class="badge ${row.status_patroli === 'selesai' ? 'bg-success' : row.status_patroli === 'terlambat' ? 'bg-danger' : 'bg-warning'}">${row.status_patroli}</span></td>
                </tr>
            `;
            document.getElementById("dataRiwayatPatroli").innerHTML += table;
        });
    });
}

// Create Activity Chart
function createActivityChart(data){
    const ctx = document.getElementById('activityChart').getContext('2d');
    
    const labels = data.map(item => {
        const date = new Date(item.tanggal);
        return date.toLocaleDateString('id-ID', { day: 'numeric', month: 'short' });
    });
    const values = data.map(item => item.jumlah);
    
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: labels,
            datasets: [{
                label: 'Jumlah Patroli',
                data: values,
                borderColor: '#1e3c72',
                backgroundColor: 'rgba(30, 60, 114, 0.1)',
                borderWidth: 2,
                fill: true,
                tension: 0.4
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        stepSize: 1
                    }
                }
            }
        }
    });
}

var map = L.map('map').setView([-6.260000,106.770000],15);

L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png',{
attribution:'© OpenStreetMap contributors'
}).addTo(map);

// Batasi peta ke area Pondok Indah
var pondokIndahBounds = [
    [-6.280000, 106.750000], // Southwest corner
    [-6.240000, 106.790000]  // Northeast corner
];
map.setMaxBounds(pondokIndahBounds);
map.setMinZoom(13);
map.setMaxZoom(18);

// Tambahkan marker kantor PT Servanda Service
var kantorIcon = L.icon({
    iconUrl: 'https://cdn-icons-png.flaticon.com/512/684/684908.png',
    iconSize: [40, 40],
    iconAnchor: [20, 40],
    popupAnchor: [0, -40]
});

var kantorMarker = L.marker([-6.260000, 106.770000], {icon: kantorIcon}).addTo(map);
kantorMarker.bindPopup("<b>PT Servanda Service</b><br>Jalan Iskandar Muda No. 15<br>Pondok Indah");

// Tambahkan marker lokasi petugas saat ini
if (navigator.geolocation) {
    navigator.geolocation.getCurrentPosition(function(position) {
        var currentLat = position.coords.latitude;
        var currentLng = position.coords.longitude;
        
        var currentIcon = L.icon({
            iconUrl: 'https://cdn-icons-png.flaticon.com/512/684/684914.png',
            iconSize: [30, 30],
            iconAnchor: [15, 30],
            popupAnchor: [0, -30]
        });
        
        var currentMarker = L.marker([currentLat, currentLng], {icon: currentIcon}).addTo(map);
        currentMarker.bindPopup("<b>Lokasi Anda Saat Ini</b><br>Lat: " + currentLat + "<br>Lng: " + currentLng);
    });
}

// Load current location markers for patrol officers
var officerMarkers = {};

function loadOfficerLocations(){
    fetch("ambil_lokasi_petugas.php")
    .then(response => response.json())
    .then(data => {
        // Remove existing markers
        Object.keys(officerMarkers).forEach(function(key){
            map.removeLayer(officerMarkers[key]);
        });
        officerMarkers = {};
        
        if(data.length === 0){
            console.log("Tidak ada petugas online");
            return;
        }
        
        data.forEach(function(officer){
            var iconColor = officer.is_online ? 'green' : 'red';
            var iconUrl = officer.is_online 
                ? 'https://cdn-icons-png.flaticon.com/512/684/684914.png'
                : 'https://cdn-icons-png.flaticon.com/512/684/684915.png';
            
            var officerIcon = L.icon({
                iconUrl: iconUrl,
                iconSize: [35, 35],
                iconAnchor: [17, 35],
                popupAnchor: [0, -35]
            });
            
            var marker = L.marker([officer.latitude, officer.longitude], {icon: officerIcon}).addTo(map);
            
            var statusText = officer.is_online ? '🟢 Online' : '🔴 Offline';
            var lastUpdate = officer.last_update_minutes + ' menit yang lalu';
            
            marker.bindPopup(`
                <div style="min-width: 200px;">
                    <h6><b>${officer.nama}</b></h6>
                    <p style="margin: 5px 0;">
                        <small>Username: ${officer.username}</small><br>
                        <small>Pangkat: ${officer.pangkat}</small><br>
                        <small>NIM: ${officer.nim}</small><br>
                        <small>Status: ${statusText}</small><br>
                        <small>Update: ${lastUpdate}</small><br>
                        <small>Aktivitas: ${officer.aktivitas}</small>
                    </p>
                    <p style="margin: 5px 0;">
                        <small>Lat: ${officer.latitude}</small><br>
                        <small>Lng: ${officer.longitude}</small>
                    </p>
                </div>
            `);
            
            officerMarkers[officer.id_petugas] = marker;
        });
        
        console.log("Loaded " + data.length + " officer locations");
    });
}

// Load officer locations initially
loadOfficerLocations();

// Load patrol routes as polylines
var patrolPolylines = [];

function loadPatrolRoutes(tanggal = null){
    var url = "ambil_rute_patroli.php";
    if(tanggal){
        url += "?tanggal=" + tanggal;
    }
    
    fetch(url)
    .then(response => response.json())
    .then(data => {
        // Remove existing polylines
        patrolPolylines.forEach(polyline => map.removeLayer(polyline));
        patrolPolylines = [];
        
        // Group by petugas
        var routesByPetugas = {};
        data.forEach(function(point){
            if(!routesByPetugas[point.id_petugas]){
                routesByPetugas[point.id_petugas] = {
                    nama: point.nama,
                    username: point.username,
                    pangkat: point.pangkat,
                    points: []
                };
            }
            routesByPetugas[point.id_petugas].points.push([point.latitude, point.longitude]);
        });
        
        // Create polylines for each petugas
        Object.keys(routesByPetugas).forEach(function(petugasId){
            var route = routesByPetugas[petugasId];
            if(route.points.length > 1){
                var polyline = L.polyline(route.points, {
                    color: getRandomColor(),
                    weight: 4,
                    opacity: 0.7
                }).addTo(map);
                
                polyline.bindPopup(`
                    <b>${route.nama}</b><br>
                    Username: ${route.username}<br>
                    Pangkat: ${route.pangkat}<br>
                    Titik: ${route.points.length}
                `);
                
                patrolPolylines.push(polyline);
            }
        });
    });
}

// Generate random color for polylines
function getRandomColor(){
    var colors = ['#FF0000', '#00FF00', '#0000FF', '#FFFF00', '#FF00FF', '#00FFFF', '#FFA500', '#800080'];
    return colors[Math.floor(Math.random() * colors.length)];
}

// Load patrol routes for today
loadPatrolRoutes();

// Load petugas list for dropdown
function loadPetugasList(){
    fetch("ambil_users.php")
    .then(response => response.json())
    .then(data => {
        var select = document.getElementById("petugasRute");
        select.innerHTML = '<option value="">Semua Petugas</option>';
        data.forEach(function(user){
            if(user.role === 'petugas'){
                select.innerHTML += `<option value="${user.id}">${user.nama} (${user.username})</option>`;
            }
        });
    });
}

// Load patrol routes by date and petugas
function loadPatrolRoutesByDate(){
    var tanggal = document.getElementById("tanggalRute").value;
    var idPetugas = document.getElementById("petugasRute").value;
    
    var url = "ambil_rute_patroli.php";
    var params = [];
    
    if(tanggal){
        params.push("tanggal=" + tanggal);
    }
    if(idPetugas){
        params.push("id_petugas=" + idPetugas);
    }
    
    if(params.length > 0){
        url += "?" + params.join("&");
    }
    
    fetch(url)
    .then(response => response.json())
    .then(data => {
        // Remove existing polylines
        patrolPolylines.forEach(polyline => map.removeLayer(polyline));
        patrolPolylines = [];
        
        if(data.length === 0){
            alert("Tidak ada data rute patroli untuk tanggal dan petugas yang dipilih");
            return;
        }
        
        // Group by petugas
        var routesByPetugas = {};
        data.forEach(function(point){
            if(!routesByPetugas[point.id_petugas]){
                routesByPetugas[point.id_petugas] = {
                    nama: point.nama,
                    username: point.username,
                    pangkat: point.pangkat,
                    points: []
                };
            }
            routesByPetugas[point.id_petugas].points.push([point.latitude, point.longitude]);
        });
        
        // Create polylines for each petugas
        Object.keys(routesByPetugas).forEach(function(petugasId){
            var route = routesByPetugas[petugasId];
            if(route.points.length > 1){
                var polyline = L.polyline(route.points, {
                    color: getRandomColor(),
                    weight: 4,
                    opacity: 0.7
                }).addTo(map);
                
                polyline.bindPopup(`
                    <b>${route.nama}</b><br>
                    Username: ${route.username}<br>
                    Pangkat: ${route.pangkat}<br>
                    Titik: ${route.points.length}
                `);
                
                patrolPolylines.push(polyline);
            }
        });
        
        // Fit map to show all routes
        if(patrolPolylines.length > 0){
            var group = new L.featureGroup(patrolPolylines);
            map.fitBounds(group.getBounds());
        }
    });
}

// Reset patrol routes to today
function resetPatrolRoutes(){
    document.getElementById("tanggalRute").value = "";
    document.getElementById("petugasRute").value = "";
    loadPatrolRoutes();
}

// Real-time monitoring - update every 30 seconds
var monitoringInterval;

function startRealTimeMonitoring(){
    monitoringInterval = setInterval(function(){
        loadOfficerLocations();
        loadPatrolRoutes();
        loadZones();
    }, 30000); // 30 detik
}

function stopRealTimeMonitoring(){
    if(monitoringInterval){
        clearInterval(monitoringInterval);
    }
}

// Load petugas list and start monitoring
loadPetugasList();
startRealTimeMonitoring();

// Add Security Zones to Map
var securityZones = [];

function loadZones() {
    fetch("ambil_zona.php")
    .then(response => response.json())
    .then(data => {
        securityZones = data;
        
        // Remove existing zone circles
        window.zoneCircles = window.zoneCircles || [];
        window.zoneCircles.forEach(circle => map.removeLayer(circle));
        window.zoneCircles = [];
        
        data.forEach(function(zone) {
            var circle = L.circle([zone.latitude, zone.longitude], {
                color: zone.warna,
                fillColor: zone.warna,
                fillOpacity: 0.2,
                radius: zone.radius
            }).addTo(map).bindPopup("<strong>" + zone.nama + "</strong><br><small>" + zone.deskripsi + "</small>");
            
            window.zoneCircles.push(circle);
        });
    });
}

loadZones();

var markers = [];
var allPetugasData = [];

function loadLokasi(){

fetch("ambil_lokasi.php")

.then(response => response.json())

.then(data => {

allPetugasData = data;
filterDataPetugas();

markers.forEach(marker => map.removeLayer(marker));
markers = [];

let totalPetugas = new Set();
let totalLokasi = 0;

data.forEach(function(row){

totalPetugas.add(row.nama);
totalLokasi++;

var marker = L.marker([row.latitude,row.longitude],{
    icon: L.divIcon({
        className: 'custom-marker',
        html: '<div style="background: #1e3c72; color: white; padding: 5px 10px; border-radius: 20px; font-size: 12px; font-weight: bold; box-shadow: 0 2px 10px rgba(0,0,0,0.3);"><i class="fas fa-user-shield"></i></div>',
        iconSize: [30, 30]
    })
}).addTo(map)
.bindPopup(`
    <div style="padding: 10px; min-width: 250px;">
        <div style="text-align: center; margin-bottom: 10px;">
            ${row.foto ? `<img src="${row.foto}" style="width: 80px; height: 80px; border-radius: 50%; object-fit: cover; border: 3px solid #1e3c72;" alt="Foto Petugas">` : '<div style="width: 80px; height: 80px; border-radius: 50%; background: #1e3c72; color: white; display: flex; align-items: center; justify-content: center; margin: 0 auto; border: 3px solid #1e3c72;"><i class="fas fa-user" style="font-size: 30px;"></i></div>'}
        </div>
        <h6 style="margin: 5px 0; color: #1e3c72; text-align: center; font-weight: bold;">${row.nama}</h6>
        <div style="background: #f0f0f0; padding: 8px; border-radius: 5px; margin-bottom: 10px;">
            <p style="margin: 3px 0; font-size: 12px;"><strong><i class="fas fa-id-badge me-2"></i>Username:</strong> ${row.username}</p>
            <p style="margin: 3px 0; font-size: 12px;"><strong><i class="fas fa-id-card me-2"></i>NIM:</strong> ${row.nim || '-'}</p>
            <p style="margin: 3px 0; font-size: 12px;"><strong><i class="fas fa-star me-2"></i>Pangkat:</strong> ${row.pangkat || '-'}</p>
        </div>
        <p style="margin: 5px 0; font-size: 12px;"><strong><i class="fas fa-map-marker-alt me-2"></i>Latitude:</strong> ${row.latitude}</p>
        <p style="margin: 5px 0; font-size: 12px;"><strong><i class="fas fa-map-marker-alt me-2"></i>Longitude:</strong> ${row.longitude}</p>
        <p style="margin: 5px 0; font-size: 12px;"><strong><i class="fas fa-tasks me-2"></i>Aktivitas:</strong> ${row.aktivitas}</p>
        <p style="margin: 5px 0; font-size: 12px;"><strong><i class="fas fa-clock me-2"></i>Waktu:</strong> ${row.waktu}</p>
    </div>
`);

markers.push(marker);

});

document.getElementById("totalPetugas").textContent = totalPetugas.size;
document.getElementById("totalLokasi").textContent = totalLokasi;

// Update petugas filter dropdown
updatePetugasFilter(data);

});

}

function updatePetugasFilter(data){
    const petugasSet = new Set();
    data.forEach(row => petugasSet.add(row.nama));
    
    const filterSelect = document.getElementById('filterPetugas');
    const currentValue = filterSelect.value;
    
    filterSelect.innerHTML = '<option value="all">Semua Petugas</option>';
    
    petugasSet.forEach(nama => {
        filterSelect.innerHTML += `<option value="${nama}">${nama}</option>`;
    });
    
    filterSelect.value = currentValue;
}

function filterDataPetugas(){
    const filterValue = document.getElementById('filterPetugas').value;
    const limitValue = document.getElementById('limitPetugas').value;
    
    let filteredData = allPetugasData;
    
    // Filter by petugas name
    if(filterValue !== 'all'){
        filteredData = filteredData.filter(row => row.nama === filterValue);
    }
    
    // Limit rows
    let displayData = filteredData;
    if(limitValue !== 'all'){
        displayData = filteredData.slice(0, parseInt(limitValue));
    }
    
    // Render table
    document.getElementById("dataPetugas").innerHTML = "";
    
    displayData.forEach(function(row){
        var table = `
            <tr>
            <td><i class="fas fa-user-circle me-2 text-primary"></i>${row.nama}</td>
            <td><code>${row.nim || '-'}</code></td>
            <td><span class="badge bg-info">${row.pangkat || '-'}</span></td>
            <td><code>${row.latitude}</code></td>
            <td><code>${row.longitude}</code></td>
            <td><small>${row.waktu}</small></td>
            <td><span class="badge bg-success">${row.aktivitas}</span></td>
            </tr>
        `;
        document.getElementById("dataPetugas").innerHTML += table;
    });
    
    // Update info
    document.getElementById("dataPetugasInfo").textContent = 
        `Menampilkan ${displayData.length} dari ${filteredData.length} data ${filterValue !== 'all' ? '(' + filterValue + ')' : ''}`;
}

// Load SOS Alerts
function loadSOS(){
    fetch("ambil_sos.php")
    .then(response => response.json())
    .then(data => {
        document.getElementById("dataSOS").innerHTML = "";
        
        if(data.length === 0){
            document.getElementById("dataSOS").innerHTML = `
                <tr>
                    <td colspan="5" class="text-center text-muted">
                        <i class="fas fa-check-circle me-2"></i>Tidak ada alert SOS aktif
                    </td>
                </tr>
            `;
            return;
        }
        
        data.forEach(function(row){
            var table = `
                <tr>
                    <td><i class="fas fa-user-circle me-2 text-danger"></i>${row.username}</td>
                    <td><code>${row.latitude}, ${row.longitude}</code></td>
                    <td><small>${row.waktu}</small></td>
                    <td><span class="badge bg-danger">SOS Aktif</span></td>
                    <td>
                        <button class="btn btn-sm btn-success" onclick="tanganiSOS(${row.id})">
                            <i class="fas fa-check"></i> Tangani
                        </button>
                    </td>
                </tr>
            `;
            document.getElementById("dataSOS").innerHTML += table;
        });
    });
}

// Load Reports
function loadLaporan(){
    fetch("ambil_laporan_admin.php")
    .then(response => response.json())
    .then(data => {
        document.getElementById("dataLaporan").innerHTML = "";
        
        if(data.length === 0){
            document.getElementById("dataLaporan").innerHTML = `
                <tr>
                    <td colspan="5" class="text-center text-muted">
                        <i class="fas fa-inbox me-2"></i>Belum ada laporan
                    </td>
                </tr>
            `;
            return;
        }
        
        data.forEach(function(row){
            var badgeClass = row.jenis === 'SOS' ? 'bg-danger' : 'bg-success';
            var table = `
                <tr>
                    <td><i class="fas fa-user-circle me-2 text-primary"></i>${row.username}</td>
                    <td><span class="badge ${badgeClass}">${row.jenis}</span></td>
                    <td><code>${row.latitude}, ${row.longitude}</code></td>
                    <td>${row.aktivitas || '-'}</td>
                    <td><small>${row.waktu}</small></td>
                </tr>
            `;
            document.getElementById("dataLaporan").innerHTML += table;
        });
    });
}

// Load Zone Management
function loadZonaManagement(){
    fetch("ambil_zona.php")
    .then(response => response.json())
    .then(data => {
        document.getElementById("dataZona").innerHTML = "";
        
        data.forEach(function(row){
            var statusBadge = row.status === 'aman' ? 'bg-success' : (row.status === 'waspada' ? 'bg-warning' : 'bg-danger');
            var table = `
                <tr>
                    <td><strong>${row.nama}</strong></td>
                    <td><span class="badge ${statusBadge}">${row.status}</span></td>
                    <td><code>${row.latitude}, ${row.longitude}</code></td>
                    <td>${row.radius} m</td>
                    <td>
                        <span class="badge" style="background-color: ${row.warna}; color: white;">${row.warna}</span>
                    </td>
                    <td>
                        <button class="btn btn-sm btn-danger" onclick="hapusZona(${row.id})">
                            <i class="fas fa-trash"></i>
                        </button>
                    </td>
                </tr>
            `;
            document.getElementById("dataZona").innerHTML += table;
        });
    });
}

// Handle SOS
function tanganiSOS(id){
    if(confirm('Tandai SOS ini sebagai sudah ditangani?')){
        // Update status in database (optional - you may want to add a status column)
        alert('SOS ditandai sebagai ditangani');
        loadSOS();
    }
}

// Add Zone Modal
function tambahZona(){
    var modal = new bootstrap.Modal(document.getElementById('modalZona'));
    modal.show();
}

// Save Zone
function simpanZona(){
    var form = document.getElementById('formZona');
    var formData = new FormData(form);
    
    fetch("tambah_zona.php", {
        method: "POST",
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if(data.status === 'success'){
            alert('Zona berhasil ditambahkan');
            var modal = bootstrap.Modal.getInstance(document.getElementById('modalZona'));
            modal.hide();
            form.reset();
            loadZonaManagement();
            loadZones(); // Refresh map zones
        }else{
            alert('Gagal menambah zona: ' + data.message);
        }
    });
}

// Delete Zone
function hapusZona(id){
    if(confirm('Yakin ingin menghapus zona ini?')){
        fetch("hapus_zona.php", {
            method: "POST",
            headers: {"Content-Type": "application/x-www-form-urlencoded"},
            body: "id=" + id
        })
        .then(response => response.json())
        .then(data => {
            if(data.status === 'success'){
                alert('Zona berhasil dihapus');
                loadZonaManagement();
                loadZones(); // Refresh map zones
            }else{
                alert('Gagal menghapus zona: ' + data.message);
            }
        });
    }
}

// Load Users
function loadUsers(){
    fetch("ambil_users.php")
    .then(response => response.json())
    .then(data => {
        document.getElementById("dataUsers").innerHTML = "";
        
        data.forEach(function(row){
            var roleBadge = row.role === 'admin' ? 'bg-primary' : 'bg-success';
            var table = `
                <tr>
                    <td><i class="fas fa-user-circle me-2 text-primary"></i>${row.nama}</td>
                    <td><code>${row.username}</code></td>
                    <td><span class="badge ${roleBadge}">${row.role}</span></td>
                    <td>${row.ttl}</td>
                    <td><code>${row.nim}</code></td>
                    <td><span class="badge bg-warning">${row.pangkat || '-'}</span></td>
                    <td><span class="badge bg-info">${row.area || '-'}</span></td>
                    <td>
                        <button class="btn btn-sm btn-danger" onclick="hapusUser(${row.id})">
                            <i class="fas fa-trash"></i>
                        </button>
                    </td>
                </tr>
            `;
            document.getElementById("dataUsers").innerHTML += table;
        });
    });
}

// Add User Modal
function tambahPetugas(){
    var modal = new bootstrap.Modal(document.getElementById('modalPetugas'));
    modal.show();
}

// Save User
function simpanPetugas(){
    var form = document.getElementById('formPetugas');
    var formData = new FormData(form);
    
    fetch("tambah_petugas.php", {
        method: "POST",
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if(data.status === 'success'){
            alert('Petugas berhasil ditambahkan');
            var modal = bootstrap.Modal.getInstance(document.getElementById('modalPetugas'));
            modal.hide();
            form.reset();
            loadUsers();
        }else{
            alert('Gagal menambah petugas: ' + data.message);
        }
    });
}

// Delete User
function hapusUser(id){
    if(confirm('Yakin ingin menghapus user ini?')){
        fetch("hapus_user.php", {
            method: "POST",
            headers: {"Content-Type": "application/x-www-form-urlencoded"},
            body: "id=" + id
        })
        .then(response => response.json())
        .then(data => {
            if(data.status === 'success'){
                alert('User berhasil dihapus');
                loadUsers();
            }else{
                alert('Gagal menghapus user: ' + data.message);
            }
        });
    }
}

loadLokasi();
loadSOS();
loadLaporan();
loadZonaManagement();
loadUsers();

setInterval(loadLokasi,5000);
setInterval(loadSOS,5000);
setInterval(loadLaporan,5000);

</script>

</body>
</html>