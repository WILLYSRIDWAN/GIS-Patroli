<?php
header("Content-Type: application/json");
include "koneksi.php";

$query = "
    SELECT 
        checkpoint.*,
        area_patroli.nama as nama_area
    FROM checkpoint
    LEFT JOIN area_patroli ON checkpoint.id_area = area_patroli.id
    ORDER BY checkpoint.id_area ASC, checkpoint.urutan ASC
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
