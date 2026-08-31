<?php
include "koneksi.php";

$data = []; 

$sql = "SELECT users.*, 
COALESCE(siswa.nama, guru.nama) AS nama
FROM users
LEFT JOIN siswa ON users.id = siswa.user_id
LEFT JOIN guru ON users.id = guru.user_id
ORDER BY users.id DESC;";

$hasil = mysqli_query($koneksi, $sql);

if (mysqli_num_rows($hasil) > 0) { 
    while($row = mysqli_fetch_assoc($hasil)) {
        $data[] = $row;
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <title>Data Users</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="styls.css">
</head>
<body>
    <nav class="navbar bg-body-tertiary shadow-sm">
        <div class="container-fluid">
            <a class="navbar-brand font-weight-bold">XYZ</a>
            <div class="d-flex align-items-center gap-3">
                <button id="btnSwitch" class="btn btn-primary">Switch</button>
                <form class="d-flex" role="search">
                    <input class="form-control me-2" type="search" placeholder="Search" aria-label="Search"/>
                    <button class="btn btn-outline-success" type="submit">Search</button>
                </form>
            </div>
        </div>
    </nav>

    <div class="container mt-5">
        <h1 class="mb-4">Daftar Users</h1>

        <table class="table table-bordered table-striped table-hover">
            <thead class="table-dark">
                <tr>
                    <th class="kolom-hide">No</th>
                    <th>Username</th>
                    <th class="kolom-hide">Password</th>
                    <th>Role</th>
                    <th>Nama</th>
                    <th class="kolom-hide">Created At</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $no = 1;
                foreach ($data as $user) {
                ?>
                <tr>
                    <td class="kolom-hide"><?php echo $no++; ?></td>
                    <td><?php echo $user['username']; ?></td>
                    <td class="kolom-hide"><?php echo $user['password']; ?></td>
                    <td><?php echo $user['role']; ?></td>
                    <td><?php echo $user['nama']; ?></td>
                    <td class="kolom-hide"><?php echo $user['created_at']; ?></td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const btnSwitch = document.getElementById('btnSwitch');
        const kolomHide = document.querySelectorAll('.kolom-hide');
        let isHidden = false;

        btnSwitch.addEventListener('click', () => {
            isHidden = !isHidden;
            kolomHide.forEach(kolom => {
                kolom.classList.toggle('d-none', isHidden);
            });
            
            btnSwitch.textContent = isHidden ? 'Switch' : 'Switch';
            btnSwitch.classList.toggle('btn-primary', !isHidden);
            btnSwitch.classList.toggle('btn-secondary', isHidden);
        });
    </script>
</body>
</html>
