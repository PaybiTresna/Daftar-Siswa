<?php include 'config/koneksi.php'; ?>

<!DOCTYPE html>
<html>
<head>
<title>Pengumuman</title>
<link rel="stylesheet" href="asset/style.css">
</head>

<body>

<div class="container">

<h2>Cek Pengumuman</h2>

<form method="GET">

<input type="text" name="nis" placeholder="Masukkan NIS">
<button type="submit">Cek</button>

</form>

<?php

if(isset($_GET['nis'])){

$nis=$_GET['nis'];

$data=mysqli_query($conn,"SELECT * FROM siswa WHERE nis='$nis'");
$d=mysqli_fetch_array($data);

if($d){

echo "<h3>Nama : ".$d['nama']."</h3>";
echo "<h3>Status : ".$d['status']."</h3>";

}else{

echo "Data tidak ditemukan";

}

}

?>

</div>

</body>
</html>