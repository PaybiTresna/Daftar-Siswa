<?php
include 'config/koneksi.php';
$nis=$_GET['nis'];
mysqli_query($conn,"UPDATE siswa SET status='Tidak Diterima' WHERE nis='$nis'");
header("location:dashboard.php");
?>