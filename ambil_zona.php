<?php
header("Content-Type: application/json");
include "koneksi.php";

$query = "
    SELECT 
        id,
        nama,
        status,
        latitude,
        longitude,
        radius,
        warna,
        deskripsi
    FROM zona_keamanan
    ORDER BY 
        CASE status
            WHEN 'bahaya' THEN 1
            WHEN 'waspada' THEN 2
            WHEN 'aman' THEN 3
        END
";

$result = mysqli_query($conn, $query);

$data = [];

if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        $data[] = $row;
    }
}

echo json_encode($data, JSON_PRETTY_PRINT);
?>
