<?php include '../config/koneksi.php'; ?>

<!DOCTYPE html>
<html>
<head>
<title>Form Pendaftaran</title>
<link rel="stylesheet" href="../asset/style.css">
</head>

<body>

<div class="container">

<h2>Form Pendaftaran</h2>

<form method="POST">

<input type="text" name="nis" placeholder="NIS" required><br><br>
<input type="text" name="nama" placeholder="Nama" required><br><br>
<input type="text" name="nisn" placeholder="NISN"><br><br>

<textarea name="alamat" placeholder="Alamat"></textarea><br><br>

<select name="jurusan">
<option>IPA</option>
<option>IPS</option>
</select><br><br>

<button type="submit">Daftar</button>

</form>

</div>

</body>
</html>

<?php

if(isset($_POST['nis'])){

$nis=$_POST['nis'];
$nama=$_POST['nama'];
$nisn=$_POST['nisn'];
$alamat=$_POST['alamat'];
$jurusan=$_POST['jurusan'];

mysqli_query($conn,"INSERT INTO siswa
(nis,nama,nisn,alamat,jurusan,status)
VALUES
('$nis','$nama','$nisn','$alamat','$jurusan','Menunggu')");

echo "<script>alert('Pendaftaran berhasil')</script>";

}

?>