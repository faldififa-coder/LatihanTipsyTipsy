<?php 
require "navsiswa.php"; 
require_once "koneksi.php"; // Panggil koneksi database

// Logika pemrosesan data (tanpa mengeluarkan output tulisan di layar)
if(isset($_POST['kirim'])){
    $username = $_POST['username'];
    // Enkripsi password supaya aman dan formatnya sama dengan data lain
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = $_POST['role']; // Isinya otomatis "admin"

    // Query untuk memasukkan ke tabel users
    $sql = "INSERT INTO users (username, password, role, created_at) VALUES ('$username', '$password', '$role', now())";
    $query = mysqli_query($koneksi, $sql);

    if($query){
        // Jika berhasil, langsung pindah ke halaman tabel
        echo "<script>alert('Data Admin berhasil ditambahkan!'); window.location.href='Usersss.php';</script>";
        exit;
    } else {
        // Jika gagal, munculkan pesan error
        echo "<script>alert('Gagal menyimpan data: " . mysqli_error($koneksi) . "');</script>";
    }
}
?>
    
<div class="container mt-5">
  <div class="row justify-content-center">
    <div class="col-md-6">
      <div class="card shadow-sm">
        <div class="card-body p-4">
          
          <h2 class="text-center mb-4">Data Kredensial Akun</h2>
          <hr class="mb-4">
          
          <form action="" method="POST">
            
            <input type="hidden" name="role" value="admin">
            
            <div class="mb-3 text-start">
              <input type="text" name="username" class="form-control form-control-lg" placeholder="Username / Email" required>
            </div>
            
            <div class="mb-4 text-start">
              <input type="password" name="password" class="form-control form-control-lg" placeholder="Password" required>
            </div>
            
            <button type="submit" name="kirim" class="btn btn-primary btn-lg w-100">Submit Data</button>
          </form>
          
        </div>
      </div>
    </div>
  </div>
</div>

<?php require "footersiswa.php" ?>
