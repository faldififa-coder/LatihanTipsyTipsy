<?php
session_start();
session_destroy(); // Menghapus semua memori login
echo "<script>alert('Anda telah berhasil Log Out!'); window.location.href='formlogin.php';</script>";
?>
