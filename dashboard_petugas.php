<?php
session_start();
include "koneksi.php";

if(!isset($_SESSION['id'])){
    header("location:login.php");
    exit();
}

$nama = $_SESSION['nama'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard Petugas - BUMI PAKUBUWONO</title>

<!-- Bootstrap 5 -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<!-- Font Awesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
<!-- Leaflet -->
<link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css"/>

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
    min-height: 100vh;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    color: white;
}

/* Header */
.header {
    background: rgba(0, 0, 0, 0.3);
    backdrop-filter: blur(10px);
    padding: 20px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    border-bottom: 1px solid rgba(255, 255, 255, 0.1);
}

.header .user-info {
    display: flex;
    align-items: center;
    gap: 15px;
}

.header .user-info .avatar {
    width: 50px;
    height: 50px;
    background: linear-gradient(135deg, #4CAF50, #45a049);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 24px;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.3);
}

.header .user-info .details h5 {
    margin: 0;
    font-size: 16px;
    font-weight: 600;
}

.header .user-info .details p {
    margin: 0;
    font-size: 12px;
    opacity: 0.8;
}

.header .status {
    display: flex;
    align-items: center;
    gap: 8px;
    background: rgba(76, 175, 80, 0.2);
    padding: 8px 15px;
    border-radius: 20px;
    font-size: 14px;
}

.header .status .dot {
    width: 10px;
    height: 10px;
    background: #4CAF50;
    border-radius: 50%;
    animation: pulse 2s ease-in-out infinite;
}

@keyframes pulse {
    0%, 100% { opacity: 1; }
    50% { opacity: 0.5; }
}

/* Search Box */
.search-container {
    padding: 20px;
    background: rgba(0, 0, 0, 0.2);
}

.search-box {
    display: flex;
    gap: 10px;
    max-width: 600px;
    margin: 0 auto;
}

.search-box input {
    flex: 1;
    padding: 12px 20px;
    border: none;
    border-radius: 25px;
    font-size: 15px;
    background: rgba(255, 255, 255, 0.95);
    color: #333;
}

.search-box input:focus {
    outline: none;
    box-shadow: 0 0 0 3px rgba(255, 255, 255, 0.3);
}

.search-box button {
    padding: 12px 25px;
    border: none;
    background: linear-gradient(135deg, #4CAF50, #45a049);
    color: white;
    border-radius: 25px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
}

.search-box button:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(76, 175, 80, 0.4);
}

/* Map */
.map-container {
    padding: 0 20px 20px 20px;
}

#map {
    height: 400px;
    border-radius: 15px;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
    border: 3px solid rgba(255, 255, 255, 0.2);
}

/* Action Buttons */
.actions-container {
    padding: 0 20px 20px 20px;
}

.actions-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
    gap: 15px;
}

.action-btn {
    padding: 20px;
    border-radius: 15px;
    text-align: center;
    color: white;
    font-weight: 600;
    text-decoration: none;
    transition: all 0.3s ease;
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 10px;
}

.action-btn i {
    font-size: 28px;
}

.action-btn:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.3);
}

.action-btn:active {
    transform: translateY(-2px);
}

.green { background: linear-gradient(135deg, #4CAF50, #45a049); }
.yellow { background: linear-gradient(135deg, #FFC107, #FFB300); color: #333; }
.orange { background: linear-gradient(135deg, #FF9800, #F57C00); }
.red { background: linear-gradient(135deg, #F44336, #D32F2F); }
.blue { background: linear-gradient(135deg, #2196F3, #1976D2); }
.purple { background: linear-gradient(135deg, #9C27B0, #7B1FA2); }

/* Responsive */
@media (max-width: 768px) {
    #map {
        height: 300px;
    }
    
    .actions-grid {
        grid-template-columns: repeat(2, 1fr);
    }
    
    .header {
        flex-direction: column;
        gap: 15px;
        text-align: center;
    }
    
    .header .user-info {
        flex-direction: column;
    }
}

/* Toast Notification */
.toast {
    position: fixed;
    top: 20px;
    right: 20px;
    background: white;
    color: #333;
    padding: 15px 25px;
    border-radius: 10px;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
    z-index: 1000;
    display: none;
    animation: slideIn 0.3s ease;
}

@keyframes slideIn {
    from {
        transform: translateX(100%);
        opacity: 0;
    }
    to {
        transform: translateX(0);
        opacity: 1;
    }
}

.toast.success {
    border-left: 5px solid #4CAF50;
}

.toast.error {
    border-left: 5px solid #F44336;
}

.toast.warning {
    border-left: 5px solid #FFC107;
}
</style>
</head>

<body>

<!-- Header -->
<div class="header">
    <div class="user-info">
        <div class="avatar">
            <i class="fas fa-user-shield"></i>
        </div>
        <div class="details">
            <h5><?php echo $nama; ?></h5>
            <p>BUMI PAKUBUWONO</p>
        </div>
    </div>
    <div class="status">
        <div class="dot"></div>
        <span id="zoneStatus">Zona Aman</span>
    </div>
</div>

<!-- Search -->
<div class="search-container">
    <div class="search-box">
        <input type="text" id="searchBox" placeholder="Cari lokasi..." list="lokasiSuggestion">
        <datalist id="lokasiSuggestion">
            <option value="kantor">
            <option value="Bumi Pakubuwono">
            <option value="Jakarta">
            <option value="Bandung">
            <option value="Surabaya">
        </datalist>
        <button onclick="cariLokasi()">
            <i class="fas fa-search"></i> Cari
        </button>
        <button onclick="cariLokasiKantor()" style="background: linear-gradient(135deg, #1e3c72, #2a5298);">
            <i class="fas fa-building"></i> Kantor
        </button>
    </div>
</div>

<!-- Map -->
<div class="map-container">
    <div id="map"></div>
</div>

<!-- Action Buttons -->
<div class="actions-container">
    <div class="actions-grid">
        <a href="#" onclick="mulaiPatroli()" class="action-btn green">
            <i class="fas fa-play"></i>
            <span>Mulai Patroli</span>
        </a>
        <a href="#" onclick="selesaiPatroli()" class="action-btn yellow">
            <i class="fas fa-stop"></i>
            <span>Selesai Patroli</span>
        </a>
        <a href="#" onclick="checkin()" class="action-btn blue">
            <i class="fas fa-check-circle"></i>
            <span>Check-in</span>
        </a>
        <a href="#" onclick="checkout()" class="action-btn purple">
            <i class="fas fa-sign-out-alt"></i>
            <span>Check-out</span>
        </a>
        <a href="#" onclick="kirimLaporan()" class="action-btn green">
            <i class="fas fa-clipboard-list"></i>
            <span>Kirim Laporan</span>
        </a>
        <a href="#" onclick="kirimSOS()" class="action-btn red">
            <i class="fas fa-exclamation-triangle"></i>
            <span>SOS Darurat</span>
        </a>
        <a href="logout.php" class="action-btn blue">
            <i class="fas fa-sign-out-alt"></i>
            <span>Logout</span>
        </a>
    </div>
</div>

<!-- Toast Notification -->
<div id="toast" class="toast"></div>

<!-- Scripts -->
<script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>

<script>

// INIT MAP
var map = L.map('map').setView([-6.260000,106.770000],15);

// Get current location
var currentLat = -6.260000;
var currentLng = 106.770000;

if (navigator.geolocation) {
    navigator.geolocation.getCurrentPosition(function(position) {
        currentLat = position.coords.latitude;
        currentLng = position.coords.longitude;
        map.setView([currentLat, currentLng], 16);
    });
}

// Mulai Patroli
function mulaiPatroli(){
    navigator.geolocation.getCurrentPosition(function(position) {
        var lat = position.coords.latitude;
        var lng = position.coords.longitude;
        
        var formData = new FormData();
        formData.append("latitude", lat);
        formData.append("longitude", lng);
        formData.append("catatan", "Mulai patroli");
        
        fetch("mulai_patroli.php", {
            method: "POST",
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if(data.status === "success"){
                showToast(data.message, "success");
            }else{
                showToast(data.message, "error");
            }
        });
    });
}

// Selesai Patroli
function selesaiPatroli(){
    navigator.geolocation.getCurrentPosition(function(position) {
        var lat = position.coords.latitude;
        var lng = position.coords.longitude;
        
        var formData = new FormData();
        formData.append("latitude", lat);
        formData.append("longitude", lng);
        formData.append("catatan", "Selesai patroli");
        
        fetch("selesai_patroli.php", {
            method: "POST",
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if(data.status === "success"){
                showToast(data.message, "success");
            }else{
                showToast(data.message, "error");
            }
        });
    });
}

// Check-in
function checkin(){
    navigator.geolocation.getCurrentPosition(function(position) {
        var lat = position.coords.latitude;
        var lng = position.coords.longitude;
        
        // Load checkpoints for selection
        fetch("ambil_checkpoint.php")
        .then(response => response.json())
        .then(data => {
            if(data.length === 0){
                showToast("Tidak ada checkpoint tersedia", "warning");
                return;
            }
            
            // Simple prompt for checkpoint selection (can be improved with modal)
            var checkpointOptions = data.map((cp, index) => `${index + 1}. ${cp.nama}`).join('\n');
            var selection = prompt("Pilih checkpoint:\n" + checkpointOptions + "\n\nMasukkan nomor checkpoint:");
            
            if(selection && data[selection - 1]){
                var selectedCheckpoint = data[selection - 1];
                
                var formData = new FormData();
                formData.append("id_checkpoint", selectedCheckpoint.id);
                formData.append("latitude", lat);
                formData.append("longitude", lng);
                formData.append("catatan", "Check-in di " + selectedCheckpoint.nama);
                
                fetch("checkin.php", {
                    method: "POST",
                    body: formData
                })
                .then(response => response.json())
                .then(data => {
                    if(data.status === "success"){
                        showToast(data.message, "success");
                    }else{
                        showToast(data.message, "error");
                    }
                });
            }
        });
    });
}

// Check-out
function checkout(){
    navigator.geolocation.getCurrentPosition(function(position) {
        var lat = position.coords.latitude;
        var lng = position.coords.longitude;
        
        // Load checkpoints for selection
        fetch("ambil_checkpoint.php")
        .then(response => response.json())
        .then(data => {
            if(data.length === 0){
                showToast("Tidak ada checkpoint tersedia", "warning");
                return;
            }
            
            var checkpointOptions = data.map((cp, index) => `${index + 1}. ${cp.nama}`).join('\n');
            var selection = prompt("Pilih checkpoint:\n" + checkpointOptions + "\n\nMasukkan nomor checkpoint:");
            
            if(selection && data[selection - 1]){
                var selectedCheckpoint = data[selection - 1];
                
                var formData = new FormData();
                formData.append("id_checkpoint", selectedCheckpoint.id);
                formData.append("latitude", lat);
                formData.append("longitude", lng);
                formData.append("catatan", "Check-out dari " + selectedCheckpoint.nama);
                
                fetch("checkout.php", {
                    method: "POST",
                    body: formData
                })
                .then(response => response.json())
                .then(data => {
                    if(data.status === "success"){
                        showToast(data.message, "success");
                    }else{
                        showToast(data.message, "error");
                    }
                });
            }
        });
    });
}

// Kirim GPS secara berkala
var gpsInterval;

function startGPSTracking(){
    // Kirim GPS setiap 30 detik
    gpsInterval = setInterval(function(){
        if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition(function(position) {
                var lat = position.coords.latitude;
                var lng = position.coords.longitude;
                
                var formData = new FormData();
                formData.append("latitude", lat);
                formData.append("longitude", lng);
                formData.append("aktivitas", "patroli");
                
                fetch("kirim_gps.php", {
                    method: "POST",
                    body: formData
                })
                .then(response => response.json())
                .then(data => {
                    console.log("GPS terkirim:", data);
                });
            }, function(error){
                console.error("GPS Error:", error);
            });
        }
    }, 30000); // 30 detik
}

function stopGPSTracking(){
    if(gpsInterval){
        clearInterval(gpsInterval);
    }
}

// Mulai tracking GPS saat halaman dimuat
startGPSTracking();

// Kirim Laporan (updated to use new API)
function kirimLaporan(){
    navigator.geolocation.getCurrentPosition(function(position) {
        var lat = position.coords.latitude;
        var lng = position.coords.longitude;
        
        var judul = prompt("Judul Laporan:");
        var deskripsi = prompt("Deskripsi Kegiatan:");
        var status_area = prompt("Status Area (aman/tidak aman):", "aman");
        var jenis_laporan = prompt("Jenis Laporan (rutin/insiden/darurat):", "rutin");
        
        if(judul && deskripsi){
            var formData = new FormData();
            formData.append("judul", judul);
            formData.append("deskripsi", deskripsi);
            formData.append("latitude", lat);
            formData.append("longitude", lng);
            formData.append("status_area", status_area);
            formData.append("jenis_laporan", jenis_laporan);
            
            fetch("kirim_laporan_patroli.php", {
                method: "POST",
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if(data.status === "success"){
                    showToast(data.message, "success");
                }else{
                    showToast(data.message, "error");
                }
            });
        }
    });
}

// TILE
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

// SKALA (fitur GIS)
L.control.scale().addTo(map);

// Add Security Zones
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
                fillOpacity: 0.15,
                radius: zone.radius
            }).addTo(map).bindPopup("<strong>" + zone.nama + "</strong><br><small>" + zone.deskripsi + "</small>");
            
            window.zoneCircles.push(circle);
        });
    });
}

loadZones();

// MARKER KANTOR
L.marker([-6.245,106.807],{
    icon: L.divIcon({
        className: 'custom-marker',
        html: '<div style="background: #1e3c72; color: white; padding: 8px 15px; border-radius: 20px; font-size: 12px; font-weight: bold; box-shadow: 0 2px 10px rgba(0,0,0,0.3);"><i class="fas fa-building"></i> Kantor</div>',
        iconSize: [80, 30]
    })
})
.addTo(map)
.bindPopup("<div style='padding: 10px; text-align: center;'><h6 style='margin: 0; color: #1e3c72;'>📍 Bumi Pakubuwono</h6><p style='margin: 5px 0 0 0; font-size: 12px;'>Kantor Keamanan</p></div>")
.openPopup();

// MARKER PETUGAS
var marker;
var markerCari;

// Toast Notification
function showToast(message, type = 'success') {
    const toast = document.getElementById('toast');
    toast.textContent = message;
    toast.className = 'toast ' + type;
    toast.style.display = 'block';
    
    setTimeout(() => {
        toast.style.display = 'none';
    }, 3000);
}

// AMBIL GPS
function getLokasi(callback){
    navigator.geolocation.getCurrentPosition(function(pos){
        callback(pos.coords.latitude, pos.coords.longitude);
    }, function(error) {
        showToast('Gagal mendapatkan lokasi GPS', 'error');
    });
}

// AUTO TRACKING (tanpa alert)
function kirimLokasiAuto(){
    getLokasi(function(lat,lng){

        if(marker) map.removeLayer(marker);

        marker = L.marker([lat,lng],{
            icon: L.divIcon({
                className: 'custom-marker',
                html: '<div style="background: #4CAF50; color: white; padding: 8px 15px; border-radius: 20px; font-size: 12px; font-weight: bold; box-shadow: 0 2px 10px rgba(0,0,0,0.3);"><i class="fas fa-user"></i> Saya</div>',
                iconSize: [70, 30]
            })
        }).addTo(map)
        .bindPopup("<div style='padding: 10px;'><h6 style='margin: 0; color: #4CAF50;'>📍 Posisi Saya</h6><p style='margin: 5px 0 0 0; font-size: 12px;'>Lat: " + lat + "<br>Lng: " + lng + "</p></div>");

        // Check which zone the officer is in
        checkZone(lat, lng);

        fetch("kirim_lokasi.php",{
            method:"POST",
            headers:{"Content-Type":"application/x-www-form-urlencoded"},
            body:"lat="+lat+"&lng="+lng
        });

    });
}

// Check which zone the officer is in (Geofencing)
function checkZone(lat, lng) {
    let currentZone = "Zona Aman";
    let zoneColor = "#4CAF50";
    
    securityZones.forEach(function(zone) {
        const distance = getDistanceFromLatLonInM(lat, lng, zone.latitude, zone.longitude);
        if (distance <= zone.radius) {
            currentZone = zone.nama;
            zoneColor = zone.warna;
            
            // Show alert if entering danger zone
            if (zone.status === "bahaya") {
                showToast("⚠️ Memasuki Zona Bahaya!", "warning");
            } else if (zone.status === "waspada") {
                showToast("⚡ Memasuki Zona Waspada", "warning");
            }
        }
    });
    
    // Update zone status in header
    const zoneStatus = document.getElementById('zoneStatus');
    zoneStatus.textContent = currentZone.split(' - ')[0];
    zoneStatus.style.color = zoneColor === "#FFC107" ? "#333" : "white";
}

// Calculate distance between two coordinates (Haversine formula)
function getDistanceFromLatLonInM(lat1, lon1, lat2, lon2) {
    const R = 6371000; // Radius of earth in meters
    const dLat = deg2rad(lat2 - lat1);
    const dLon = deg2rad(lon2 - lon1);
    const a = 
        Math.sin(dLat/2) * Math.sin(dLat/2) +
        Math.cos(deg2rad(lat1)) * Math.cos(deg2rad(lat2)) * 
        Math.sin(dLon/2) * Math.sin(dLon/2); 
    const c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1-a)); 
    const d = R * c;
    return d;
}

function deg2rad(deg) {
    return deg * (Math.PI/180);
}

// MANUAL (pakai tombol)
function kirimLokasiManual(){
    getLokasi(function(lat,lng){
        showToast('Lokasi berhasil dikirim!', 'success');
    });
}

// KIRIM LAPORAN
function kirimLaporan(){

    let aktivitas = prompt("Masukkan aktivitas patroli:");

    if(!aktivitas) return;

    getLokasi(function(lat,lng){

        fetch("kirim_laporan.php",{
            method:"POST",
            headers:{"Content-Type":"application/x-www-form-urlencoded"},
            body:"lat="+lat+"&lng="+lng+"&aktivitas="+aktivitas
        });

        showToast('Laporan berhasil dikirim!', 'success');
    });
}

// SOS
function kirimSOS(){
    if(confirm('Apakah Anda yakin ingin mengirim sinyal SOS?')) {
        getLokasi(function(lat,lng){

            fetch("sos.php",{
                method:"POST",
                headers:{"Content-Type":"application/x-www-form-urlencoded"},
                body:"lat="+lat+"&lng="+lng
            });

            showToast('🚨 SOS terkirim ke admin!', 'warning');
        });
    }
}

// SEARCH LOKASI (GIS)
function cariLokasi(){

    let lokasi = document.getElementById("searchBox").value;

    if(lokasi === ""){
        showToast('Masukkan lokasi!', 'error');
        return;
    }

    fetch("https://nominatim.openstreetmap.org/search?format=json&q="+lokasi)
    .then(res => res.json())
    .then(data => {

        if(data.length > 0){

            let lat = data[0].lat;
            let lon = data[0].lon;

            if(markerCari){
                map.removeLayer(markerCari);
            }

            markerCari = L.marker([lat,lon],{
                icon: L.divIcon({
                    className: 'custom-marker',
                    html: '<div style="background: #FF9800; color: white; padding: 8px 15px; border-radius: 20px; font-size: 12px; font-weight: bold; box-shadow: 0 2px 10px rgba(0,0,0,0.3);"><i class="fas fa-search"></i> Hasil</div>',
                    iconSize: [70, 30]
                })
            }).addTo(map)
            .bindPopup("<div style='padding: 10px;'><h6 style='margin: 0; color: #FF9800;'>📍 " + lokasi + "</h6><p style='margin: 5px 0 0 0; font-size: 12px;'>Lat: " + lat + "<br>Lng: " + lon + "</p></div>")
            .openPopup();

            map.setView([lat,lon], 17);

        }else{
            showToast('Lokasi tidak ditemukan!', 'error');
        }

    });
}

// Cari Lokasi Kantor (Quick Search)
function cariLokasiKantor(){
    // Directly pan to office coordinates instead of searching
    const kantorLat = -6.245;
    const kantorLng = 106.807;
    
    if(markerCari){
        map.removeLayer(markerCari);
    }
    
    markerCari = L.marker([kantorLat, kantorLng],{
        icon: L.divIcon({
            className: 'custom-marker',
            html: '<div style="background: #1e3c72; color: white; padding: 8px 15px; border-radius: 20px; font-size: 12px; font-weight: bold; box-shadow: 0 2px 10px rgba(0,0,0,0.3);"><i class="fas fa-building"></i> Kantor</div>',
            iconSize: [80, 30]
        })
    }).addTo(map)
    .bindPopup("<div style='padding: 10px;'><h6 style='margin: 0; color: #1e3c72;'>📍 Bumi Pakubuwono</h6><p style='margin: 5px 0 0 0; font-size: 12px;'>Kantor Keamanan</p></div>")
    .openPopup();
    
    map.setView([kantorLat, kantorLng], 17);
    document.getElementById("searchBox").value = "Bumi Pakubuwono";
}

// AUTO TRACKING TIAP 5 DETIK
setInterval(kirimLokasiAuto, 5000);

// Initial load
kirimLokasiAuto();

</script>

</body>
</html>