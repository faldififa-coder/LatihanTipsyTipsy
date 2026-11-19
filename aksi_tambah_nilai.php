<?php
session_start();
require_once 'koneksi.php';

if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'guru') {
    echo "<script>alert('Akses ditolak!'); window.location.href='dashboard.php';</script>";
    exit;
}

if (isset($_POST['simpan'])) {
    $siswa_id = intval($_POST['siswa_id']);
    $mapel_id = intval($_POST['mapel_id']);
    $nilai_kkm = intval($_POST['nilai_kkm']); // Bernilai 65
    $nilai_pengetahuan = floatval($_POST['nilai_pengetahuan']);
    $nilai_keterampilan = floatval($_POST['nilai_keterampilan']);

    // Validasi input
    if (empty($siswa_id) || empty($mapel_id)) {
        echo "<script>alert('Siswa dan Mapel wajib dipilih!'); window.location.href='form_tambah_nilai.php';</script>";
        exit;
    }

    // Hitung Nilai Rata-Rata dari Pengetahuan dan Keterampilan
    $rata_rata = ($nilai_pengetahuan + $nilai_keterampilan) / 2;

    // Tentukan Keterangan (Lulur / Gagal berdasarkan KKM 65)
    // Jika rata-rata mencapai atau melebihi KKM (65), maka LULUS, jika di bawahnya GAGAL.
    $keterangan = ($rata_rata >= $nilai_kkm) ? 'LULUS' : 'GAGAL';

    // Cek apakah data nilai untuk siswa & mapel tersebut sudah pernah diinput sebelumnya
    $cek = mysqli_query($koneksi, "SELECT id FROM nilai_rapor WHERE siswa_id = $siswa_id AND mapel_id = $mapel_id");
    
    if (mysqli_num_rows($cek) > 0) {
        // Jika sudah ada, lakukan UPDATE
        $sql = "UPDATE nilai_rapor 
                SET nilai_kkm = $nilai_kkm, 
                    nilai_pengetahuan = $nilai_pengetahuan, 
                    nilai_keterampilan = $nilai_keterampilan, 
                    keterangan = '$keterangan' 
                WHERE siswa_id = $siswa_id AND mapel_id = $mapel_id";
    } else {
        // Jika belum ada, lakukan INSERT baru ke tabel nilai_rapor
        $sql = "INSERT INTO nilai_rapor (siswa_id, mapel_id, nilai_kkm, nilai_pengetahuan, nilai_keterampilan, keterangan) 
                VALUES ($siswa_id, $mapel_id, $nilai_kkm, $nilai_pengetahuan, $nilai_keterampilan, '$keterangan')";
    }

    $query = mysqli_query($koneksi, $sql);

    if ($query) {
        echo "<script>alert('Nilai berhasil disimpan! Rata-rata: $rata_rata (Status: $keterangan)'); window.location.href='form_tambah_nilai.php';</script>";
    } else {
        echo "<script>alert('Gagal menyimpan nilai: " . mysqli_error($koneksi) . "'); window.location.href='form_tambah_nilai.php';</script>";
    }
} else {
    header("Location: form_tambah_nilai.php");
    exit;
}
?>
