<?php

include 'config/koneksi.php';

$nis = $_POST['nis'];
$nama = $_POST['nama'];
$nisn = $_POST['nisn'];
$alamat = $_POST['alamat'];
$jurusan = $_POST['jurusan'];

mysqli_query($conn,"UPDATE siswa SET
nama='$nama',
nisn='$nisn',
alamat='$alamat',
jurusan='$jurusan'
WHERE nis='$nis'");

header("location:dashboard.php");

?>