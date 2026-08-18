<?php require "navsiswa.php" ?>
    
<div class="container">
  

<div class="container text-center">
  <div class="row align-items-center">
    <div class="col-md-2">
      
    </div>
    <div class="col-md-8">
      <div class="card">
        <div class="card-header">
        
<h1>Data Profil Siswa</h1>
 <div class="card-body">
   <form action="" method="POST">

<input class="form-control form-control-lg" type="text" name="nis" placeholder="Nomor Induk" aria-label=".form-control-lg example"><br>
<input class="form-control" type="text" name="nama" placeholder="Nama" aria-label="default input example"><br>
<input class="form-control" type="text" name="kode" placeholder="Kode Siswa" aria-label=".form-control-sm example"></br>


<h5>Jenis Kemalin:</h5>
<div class="form-check">
  <input class="form-check-input" type="radio" name="jenis" value="Laki" id="radioDefault1">
  <label class="form-check-label" for="radioDefault1">
    Laki-Laki
  </label>
</div>
<div class="form-check">
  <input class="form-check-input" type="radio" name="jenis" value="Perempuan" id="radioDefault2">
  <label class="form-check-label" for="radioDefault2">
    Perempuan
  </label>
  
<br>
  
    </div>
    
    <h1 style="margin-top: 50px;">Data Kredensial Akun(Tabel Users)</h1>
    
    <form>
  <div class="mb-3">
    <input type="email" name="mail" class="form-control" id="exampleInputEmail1" placeholder="Email">
    <div id="emailHelp" class="form-text"></div>
  </div>
  <div class="mb-3">
    <input type="password" name="pass" class="form-control" id="exampleInputPassword1" placeholder="Password">
  </div>
  <div class="mb-3 form-check">
  </div>
  <button type="submit" name="kirim" class="btn btn-primary">Submit</button>
</form>
      
  </div>
</div>
      
      
  </div>
</div>

</div>
    

<?php if(isset($_POST['kirim'])): ?>
<h1>Output Dari Form</h1>
<?php

$nis =  $_POST['nis'];
$nama = $_POST['nama'];
$kode = $_POST['kode'];
$jenis = $_POST['jenis'];
$mail = $_POST['mail'];
$pass = $_POST['pass'];


echo "NIS = ".$nis."<br>";
echo "Nama = ".$nama."<br>";
echo "Kode = ".$kode."<br>";
echo "Jenis = ".$jenis."<br>";

?>
<?php endif; ?>
<?php require "footersiswa.php" ?>
