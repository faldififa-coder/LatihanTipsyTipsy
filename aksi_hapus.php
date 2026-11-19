<?php
require_once "koneksi.php";

$id = $_GET['id'];

$cek = mysqli_query($koneksi, "SELECT role FROM users WHERE id = '$id'");
$data = mysqli_fetch_assoc($cek);

if ($data) {
    $role = $data['role'];

    if ($role == 'siswa') {
        $sql = "DELETE users, siswa FROM users JOIN siswa ON siswa.user_id = users.id WHERE users.id = '$id'";
    } elseif ($role == 'guru') {
        $sql = "DELETE users, guru FROM users JOIN guru ON guru.user_id = users.id WHERE users.id = '$id'";
    } else {
        $sql = "DELETE FROM users WHERE id = '$id'";
    }

    if (mysqli_query($koneksi, $sql)) {
        echo "<script>alert('Udah'); window.location.href='Usersss.php';</script>";
    } else {
        echo "<script>alert('Ngga Ah'); window.location.href='Usersss.php';</script>";
    }
} else {
    echo "<script>alert('Data tidak ditemukan'); window.location.href='Usersss.php';</script>";
}
?>
