<?php
include "koneksi.php";

$query = mysqli_query($conn,"
SELECT users.nama, lokasi_patroli.latitude, lokasi_patroli.longitude
FROM lokasi_patroli
JOIN users ON users.id = lokasi_patroli.id_petugas
WHERE lokasi_patroli.id IN (
    SELECT MAX(id) FROM lokasi_patroli GROUP BY id_petugas
)
");

$data = [];

while($row = mysqli_fetch_assoc($query)){
    $data[] = $row;
}

echo json_encode($data);
?>