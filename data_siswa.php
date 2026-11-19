<?php
session_start();

if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'guru') {
    echo "<script>alert('Akses khusus Guru!'); window.location.href='dashboard.php';</script>";
    exit;
}

include "koneksi.php";
include "navguru.php"; 

$username_aktif = $_SESSION['username'];

// Ambil s.id AS siswa_id agar bisa dilempar ke form nilai
$sql = "SELECT DISTINCT s.id AS siswa_id, s.nis, s.nama, s.kelas, s.jenis_kelamin, u_siswa.username 
        FROM mengajar m
        JOIN mapel mp ON m.mapel_id = mp.id
        JOIN guru g ON mp.guru_id = g.id
        JOIN users u_guru ON g.user_id = u_guru.id
        JOIN siswa s ON m.siswa_id = s.id
        LEFT JOIN users u_siswa ON s.user_id = u_siswa.id
        WHERE u_guru.username = '$username_aktif' 
        ORDER BY s.kelas ASC, s.nama ASC"; 

$query = mysqli_query($koneksi, $sql);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <title>Data Murid Berdasarkan Kelas Ajar - Siakad</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="styls.css">
</head>
<body>
    
    <div class="container mt-5 mb-5">
        
        <!-- Bagian Header -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="m-0">Daftar Murid & Beri Nilai</h1>
            <div class="d-flex gap-2">
                <button onclick="history.back()" class="btn btn-secondary">Kembali</button>
            </div>
        </div>

        <!-- Tabel Data -->
        <table class="table table-bordered table-striped table-hover align-middle">
            <thead class="table-dark text-center">
                <tr>
                    <th width="5%">No</th>
                    <th width="12%">NIS</th>
                    <th width="28%">Nama Lengkap</th>
                    <th width="12%">Kelas</th>
                    <th width="13%">Jenis Kelamin</th>
                    <th width="15%">Username (Akun)</th>
                    <th width="15%">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $no = 1;
                if ($query && mysqli_num_rows($query) > 0) {
                    while ($data = mysqli_fetch_assoc($query)) {
                        
                        $nis = !empty($data['nis']) ? htmlspecialchars($data['nis']) : '<span class="text-muted fst-italic">Belum diisi</span>';
                        $nama = !empty($data['nama']) ? htmlspecialchars($data['nama']) : '<span class="text-muted fst-italic">Belum diisi</span>';
                        $kelas = !empty($data['kelas']) ? htmlspecialchars($data['kelas']) : '<span class="text-muted fst-italic">Belum diisi</span>';
                        $username_akun = !empty($data['username']) ? htmlspecialchars($data['username']) : '<span class="text-muted fst-italic">Tanpa Akun</span>';
                        
                        $jk = '<span class="text-muted fst-italic">Belum diisi</span>';
                        if ($data['jenis_kelamin'] == 'L') {
                            $jk = 'Laki-Laki';
                        } elseif ($data['jenis_kelamin'] == 'P') {
                            $jk = 'Perempuan';
                        }
                ?>
                <tr>
                    <td class="text-center"><?php echo $no++; ?></td>
                    <td><?php echo $nis; ?></td>
                    <td><?php echo $nama; ?></td>
                    <td class="text-center"><span class="badge bg-primary"><?php echo $kelas; ?></span></td>
                    <td class="text-center"><?php echo $jk; ?></td>
                    <td class="text-center"><span class="badge bg-secondary"><?php echo $username_akun; ?></span></td>
                    <td class="text-center">
                        <a href="form_tambah_nilai.php?siswa_id=<?php echo $data['siswa_id']; ?>" class="btn btn-sm btn-success fw-bold">
                            ✏️ Beri Nilai
                        </a>
                    </td>
                </tr>
                <?php 
                    }
                } else {
                    echo "<tr><td colspan='7' class='text-center text-muted py-4'>Belum ada data murid yang kelasnya di-plot untuk Anda.</td></tr>";
                }
                ?>
            </tbody>
        </table>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
