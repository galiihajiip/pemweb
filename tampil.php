<?php
include "koneksi.php";

$query = mysqli_query($koneksi, "SELECT * FROM mahasiswa");
?>

<h2>Data Mahasiswa</h2>
<table border="1" cellpadding="10">
    <tr>
        <th>ID</th>
        <th>Nama</th>
        <th>NIM</th>
    </tr>

<?php while($data = mysqli_fetch_array($query)) { ?>
    <tr>
        <td><?= $data['id']; ?></td>
        <td><?= $data['nama']; ?></td>
        <td><?= $data['nim']; ?></td>
    </tr>
<?php } ?>

</table>