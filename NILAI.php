<?php
include "koneksi.php"; 
include "navbar.php";
include "footersiswa.php";
  

$result = mysqli_query($koneksi, "SELECT * FROM nilai_rapor");
?>

<table border="1" cellpadding="10" cellspacing="0">
    <tr>
        <th>ID</th>
        <th>Siswa ID</th>
        <th>Mapel ID</th>
        <th>Nilai KKM</th>
        <th>Nilai Pengetahuan</th>
        <th>Nilai Keterampilan</th>
        <th>Keterangan</th>
    </tr>

    <?php while ($row = mysqli_fetch_assoc($result)) { ?>
    <tr>
        <td><?php echo $row['id']; ?></td>
        <td><?php echo $row['siswa_id']; ?></td>
        <td><?php echo $row['mapel_id']; ?></td>
        <td><?php echo $row['nilai_kkm']; ?></td>
        <td><?php echo $row['nilai_pengetahuan']; ?></td>
        <td><?php echo $row['nilai_keterampilan']; ?></td>
        <td><?php echo $row['keterangan']; ?></td>
    </tr>
    <?php } ?>
</table>
