<?php
header("Content-Type: application/json");
include "koneksi.php";

$query = "
    SELECT 
        area_patroli.*,
        COUNT(checkpoint.id) as jumlah_checkpoint
    FROM area_patroli
    LEFT JOIN checkpoint ON area_patroli.id = checkpoint.id_area
    GROUP BY area_patroli.id
    ORDER BY area_patroli.nama ASC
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
