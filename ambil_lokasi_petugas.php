<?php
header("Content-Type: application/json");
include "koneksi.php";

// Ambil lokasi terakhir semua petugas
$query = "
    SELECT 
        lokasi_patroli.*,
        users.nama,
        users.username,
        users.nim,
        users.pangkat,
        users.foto,
        users.status_online
    FROM lokasi_patroli
    JOIN users ON users.id = lokasi_patroli.id_petugas
    WHERE users.role = 'petugas'
    AND lokasi_patroli.waktu >= DATE_SUB(NOW(), INTERVAL 1 HOUR)
    ORDER BY lokasi_patroli.waktu DESC
";

$result = mysqli_query($conn, $query);

$data = [];

if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        // Cek status online/offline berdasarkan waktu terakhir update
        $lastUpdate = strtotime($row['waktu']);
        $currentTime = time();
        $timeDiff = $currentTime - $lastUpdate;
        
        // Jika update terakhir kurang dari 5 menit, dianggap online
        $row['is_online'] = ($timeDiff < 300);
        $row['last_update_minutes'] = floor($timeDiff / 60);
        
        // Hapus duplikat petugas (ambil yang paling baru)
        if (!isset($data[$row['id_petugas']])) {
            $data[$row['id_petugas']] = $row;
        }
    }
    
    // Re-index array
    $data = array_values($data);
}

echo json_encode($data, JSON_PRETTY_PRINT);
?>
