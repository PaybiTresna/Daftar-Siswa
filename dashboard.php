<?php
session_start();
include 'config/koneksi.php';

$total=mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as total FROM siswa"));
$menunggu=mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as total FROM siswa WHERE status='Menunggu'"));
$diterima=mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as total FROM siswa WHERE status='Diterima'"));
$ditolak=mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as total FROM siswa WHERE status='Tidak Diterima'"));
?>

<!DOCTYPE html>
<html>
<head>
<title>Dashboard</title>
<link rel="stylesheet" href="asset/style.css">
</head>

<body>

<div class="container">

<h2>Dashboard Admin</h2>

<div class="statistik">

<div class="card">
<h3>Total Siswa</h3>
<p><?php echo $total['total']; ?></p>
</div>

<div class="card menunggu">
<h3>Menunggu</h3>
<p><?php echo $menunggu['total']; ?></p>
</div>

<div class="card diterima">
<h3>Diterima</h3>
<p><?php echo $diterima['total']; ?></p>
</div>

<div class="card ditolak">
<h3>Ditolak</h3>
<p><?php echo $ditolak['total']; ?></p>
</div>

</div>

<table>

<tr>
<th>Nama</th>
<th>NIS</th>
<th>Jurusan</th>
<th>Status</th>
<th>Aksi</th>
</tr>

<?php

$data=mysqli_query($conn,"SELECT * FROM siswa");

while($row=mysqli_fetch_array($data)){
?>

<tr>

<td><?php echo $row['nama']; ?></td>
<td><?php echo $row['nis']; ?></td>
<td><?php echo $row['jurusan']; ?></td>
<td><?php echo $row['status']; ?></td>

<td>

<a href="terima.php?nis=<?php echo $row['nis']; ?>">
<button class="terima">Terima</button>
</a>

<a href="tolak.php?nis=<?php echo $row['nis']; ?>">
<button class="tolak">Tolak</button>
</a>

<a href="view/edit.php?nis=<?php echo $row['nis']; ?>">
<button>Edit</button>
</a>

<a href="hapus.php?nis=<?php echo $row['nis']; ?>">
<button class="hapus">Hapus</button>
</a>

</td>

</tr>

<?php } ?>

</table>

</div>

</body>
</html>