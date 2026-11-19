<?php
session_start();
if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'guru') {
    echo "<script>alert('Akses khusus Guru!'); window.location.href='dashboard.php';</script>";
    exit;
}
require_once "koneksi.php";

$username_aktif = $_SESSION['username'];
$selected_siswa_id = isset($_GET['siswa_id']) ? intval($_GET['siswa_id']) : 0;

// Ambil daftar siswa yang diajar oleh guru yang sedang login
$sql_siswa = "SELECT DISTINCT s.id, s.nama, s.kelas 
              FROM mengajar m
              JOIN mapel mp ON m.mapel_id = mp.id
              JOIN guru g ON mp.guru_id = g.id
              JOIN users ug ON g.user_id = ug.id
              JOIN siswa s ON m.siswa_id = s.id
              WHERE ug.username = '$username_aktif'
              ORDER BY s.kelas ASC, s.nama ASC";
$query_siswa = mysqli_query($koneksi, $sql_siswa);

// Ambil daftar mapel yang diampu oleh guru yang sedang login
$sql_mapel = "SELECT mp.id, mp.nama_mapel, mp.kode_mapel 
              FROM mapel mp
              JOIN guru g ON mp.guru_id = g.id
              JOIN users ug ON g.user_id = ug.id
              WHERE ug.username = '$username_aktif'
              ORDER BY mp.nama_mapel ASC";
$query_mapel = mysqli_query($koneksi, $sql_mapel);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Form Input Nilai Rapor - Siakad</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5 mb-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-dark text-white text-center py-3">
                        <h3 class="m-0">Form Input Nilai Siswa</h3>
                    </div>
                    <div class="card-body p-4">
                        <form action="aksi_tambah_nilai.php" method="POST">
                            
                            <!-- Pilih Siswa -->
                            <div class="mb-3">
                                <label class="form-label fw-bold">Pilih Siswa</label>
                                <select name="siswa_id" class="form-select form-select-lg" required>
                                    <option value="" disabled>-- Pilih Siswa --</option>
                                    <?php
                                    if ($query_siswa && mysqli_num_rows($query_siswa) > 0) {
                                        while ($s = mysqli_fetch_assoc($query_siswa)) {
                                            $selected = ($s['id'] == $selected_siswa_id) ? 'selected' : '';
                                            echo "<option value='{$s['id']}' {$selected}>{$s['nama']} (Kelas: {$s['kelas']})</option>";
                                        }
                                    } else {
                                        echo "<option value='' disabled>Belum ada siswa di kelas ajar Anda</option>";
                                    }
                                    ?>
                                </select>
                            </div>

                            <!-- Pilih Mata Pelajaran -->
                            <div class="mb-3">
                                <label class="form-label fw-bold">Mata Pelajaran</label>
                                <select name="mapel_id" class="form-select form-select-lg" required>
                                    <option value="" disabled selected>-- Pilih Mata Pelajaran --</option>
                                    <?php
                                    if ($query_mapel && mysqli_num_rows($query_mapel) > 0) {
                                        while ($m = mysqli_fetch_assoc($query_mapel)) {
                                            echo "<option value='{$m['id']}'>{$m['nama_mapel']} ({$m['kode_mapel']})</option>";
                                        }
                                    } else {
                                        echo "<option value='' disabled>Anda belum memiliki mapel</option>";
                                    }
                                    ?>
                                </select>
                            </div>

                            <!-- Nilai KKM (Default 65) -->
                            <div class="mb-3">
                                <label class="form-label fw-bold">Nilai KKM</label>
                                <input type="number" name="nilai_kkm" class="form-control form-control-lg" value="65" readonly required>
                                <div class="form-text text-muted">KKM standar ditetapkan sebesar 65.</div>
                            </div>

                            <!-- Nilai Pengetahuan -->
                            <div class="mb-3">
                                <label class="form-label fw-bold">Nilai Pengetahuan (0 - 100)</label>
                                <input type="number" name="nilai_pengetahuan" class="form-control form-control-lg" min="0" max="100" placeholder="Masukkan nilai pengetahuan" required>
                            </div>

                            <!-- Nilai Keterampilan -->
                            <div class="mb-4">
                                <label class="form-label fw-bold">Nilai Keterampilan (0 - 100)</label>
                                <input type="number" name="nilai_keterampilan" class="form-control form-control-lg" min="0" max="100" placeholder="Masukkan nilai keterampilan" required>
                            </div>

                            <div class="d-flex gap-2">
                                <button type="submit" name="simpan" class="btn btn-primary btn-lg w-50 fw-bold">Simpan Nilai</button>
                                <a href="data_siswa.php" class="btn btn-secondary btn-lg w-50 fw-bold text-center text-decoration-none pt-2">Kembali</a>
                            </div>

                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
