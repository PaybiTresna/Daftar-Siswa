<?php
include '../config/koneksi.php';

$nis = $_GET['nis'];

$data = mysqli_query($conn,"SELECT * FROM siswa WHERE nis='$nis'");
$d = mysqli_fetch_assoc($data);
?>

<!DOCTYPE html>
<html>
<head>

<title>Edit Data Siswa</title>
<link rel="stylesheet" href="../asset/style.css">

</head>

<body>

<div class="container">

<h2>Edit Data Siswa</h2>

<form action="../update.php" method="POST">

<input type="hidden" name="nis" value="<?php echo $d['nis']; ?>">

<label>Nama</label>
<input type="text" name="nama" value="<?php echo $d['nama']; ?>">

<label>NISN</label>
<input type="text" name="nisn" value="<?php echo $d['nisn']; ?>">

<label>Alamat</label>
<textarea name="alamat"><?php echo $d['alamat']; ?></textarea>

<label>Jurusan</label>
<select name="jurusan">

<option <?php if($d['jurusan']=="IPA") echo "selected"; ?>>IPA</option>
<option <?php if($d['jurusan']=="IPS") echo "selected"; ?>>IPS</option>

</select>

<br><br>

<button type="submit">Update</button>

</form>

</div>

</body>
</html>