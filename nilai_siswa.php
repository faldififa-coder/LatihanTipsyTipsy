<?php
session_start();

// Cek apakah user sudah login dan rolenya adalah siswa
if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'siswa') {
    echo "<script>alert('Akses khusus Siswa!'); window.location.href='usersss.php';</script>";
    exit;
}

require_once "koneksi.php";

$username_aktif = $_SESSION['username'];

// 1. Ambil data profil siswa yang sedang login
$sql_profil = "SELECT s.id AS siswa_id, s.nama, s.nis, s.kelas 
               FROM siswa s
               JOIN users u ON s.user_id = u.id
               WHERE u.username = '$username_aktif'";
$query_profil = mysqli_query($koneksi, $sql_profil);
$profil = mysqli_fetch_assoc($query_profil);

$siswa_id = $profil['siswa_id'] ?? 0;

// 2. Ambil seluruh data nilai rapor siswa tersebut
$sql_nilai = "SELECT mp.nama_mapel, mp.kode_mapel, g.nama AS nama_guru, 
                     nr.nilai_kkm, nr.nilai_pengetahuan, nr.nilai_keterampilan, nr.keterangan
              FROM nilai_rapor nr
              JOIN mapel mp ON nr.mapel_id = mp.id
              LEFT JOIN guru g ON mp.guru_id = g.id
              WHERE nr.siswa_id = $siswa_id
              ORDER BY mp.nama_mapel ASC";
$query_nilai = mysqli_query($koneksi, $sql_nilai);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Hasil Nilai Rapor Siswa - Siakad</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <div class="container mt-5 mb-5">
        
        <!-- Header Profil Siswa -->
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-body bg-primary text-white rounded p-4">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h2 class="fw-bold mb-1"><?php echo htmlspecialchars($profil['nama'] ?? 'Siswa'); ?></h2>
                        <p class="mb-0">NIS: <strong><?php echo htmlspecialchars($profil['nis'] ?? '-'); ?></strong> | Kelas: <strong><?php echo htmlspecialchars($profil['kelas'] ?? '-'); ?></strong></p>
                    </div>
                    <a href="usersss.php" class="btn btn-light fw-bold">Kembali ke Dashboard</a>
                </div>
            </div>
        </div>

        <!-- Tabel Hasil Nilai -->
        <div class="card shadow-sm border-0">
            <div class="card-header bg-dark text-white py-3">
                <h4 class="m-0 fw-bold">Daftar Hasil Nilai Rapor</h4>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-striped table-hover align-middle">
                        <thead class="table-secondary text-center">
                            <tr>
                                <th width="5%">No</th>
                                <th width="25%">Mata Pelajaran</th>
                                <th width="20%">Guru Pengampu</th>
                                <th width="10%">KKM</th>
                                <th width="10%">Pengetahuan</th>
                                <th width="10%">Keterampilan</th>
                                <th width="10%">Rata-Rata</th>
                                <th width="10%">Keterangan</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $no = 1;
                            $total_rata_rata = 0;
                            $jumlah_mapel = 0;

                            if ($query_nilai && mysqli_num_rows($query_nilai) > 0) {
                                while ($data = mysqli_fetch_assoc($query_nilai)) {
                                    // Hitung nilai rata-rata pengetahuan & keterampilan
                                    $pengetahuan = $data['nilai_pengetahuan'];
                                    $keterampilan = $data['nilai_keterampilan'];
                                    $rata_rata = ($pengetahuan + $keterampilan) / 2;

                                    $total_rata_rata += $rata_rata;
                                    $jumlah_mapel++;

                                    // Badge keterangan
                                    $keterangan = strtoupper($data['keterangan']);
                                    $badge_ket = ($keterangan === 'LULUS') ? 'bg-success' : 'bg-danger';
                            ?>
                            <tr>
                                <td class="text-center"><?php echo $no++; ?></td>
                                <td>
                                    <strong><?php echo htmlspecialchars($data['nama_mapel']); ?></strong>
                                    <br><small class="text-muted">Kode: <?php echo htmlspecialchars($data['kode_mapel']); ?></small>
                                </td>
                                <td><?php echo htmlspecialchars($data['nama_guru'] ?? 'Belum ditentukan'); ?></td>
                                <td class="text-center fw-bold"><?php echo $data['nilai_kkm']; ?></td>
                                <td class="text-center"><?php echo $pengetahuan; ?></td>
                                <td class="text-center"><?php echo $keterampilan; ?></td>
                                <td class="text-center fw-bold text-primary"><?php echo number_format($rata_rata, 2); ?></td>
                                <td class="text-center">
                                    <span class="badge <?php echo $badge_ket; ?> px-3 py-2"><?php echo $keterangan; ?></span>
                                </td>
                            </tr>
                            <?php 
                                }
                                
                                // Hitung Nilai Rata-Rata Keseluruhan Mapel
                                $rata_rata_keseluruhan = $jumlah_mapel > 0 ? ($total_rata_rata / $jumlah_mapel) : 0;
                            ?>
                            
                            <!-- Baris Total Rata-Rata Keseluruhan -->
                            <tr class="table-info fw-bold">
                                <td colspan="6" class="text-end">RATA-RATA KESELURUHAN (ALL MAPEL):</td>
                                <td class="text-center text-primary fs-5"><?php echo number_format($rata_rata_keseluruhan, 2); ?></td>
                                <td class="text-center">
                                    <?php if ($rata_rata_keseluruhan >= 65): ?>
                                        <span class="badge bg-success">TUNTAS</span>
                                    <?php else: ?>
                                        <span class="badge bg-warning text-dark">PERLU REMIDI</span>
                                    <?php endif; ?>
                                </td>
                            </tr>

                            <?php
                            } else {
                                echo "<tr><td colspan='8' class='text-center text-muted py-4'>Belum ada nilai yang diinput oleh guru untuk Anda.</td></tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
