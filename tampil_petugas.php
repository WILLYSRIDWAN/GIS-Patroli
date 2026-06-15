<?php

include "koneksi.php";

$data = mysqli_query($conn,"
SELECT * FROM users
WHERE role='petugas'
ORDER BY id DESC
");

while($row = mysqli_fetch_assoc($data)){
?>

<tr>
    <td>
        <img src="<?= $row['foto']; ?>"
             width="50">
    </td>

    <td><?= $row['nama']; ?></td>
    <td><?= $row['username']; ?></td>
    <td><?= $row['nim']; ?></td>
    <td><?= $row['area']; ?></td>
    <td><?= $row['pangkat']; ?></td>
</tr>

<?php } ?>