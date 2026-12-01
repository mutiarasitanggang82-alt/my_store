<?php
session_start();
if(!isset($_SESSION['admin'])){ header("Location: ../login.php"); exit; }
include '../config/koneksi.php';
$jml_produk = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM produk"));
$jml_pesanan = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM pesanan"));
?>
<!DOCTYPE html>
<html><head><title>Dashboard</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head><body>
<nav class="navbar navbar-dark bg-dark px-3"><span class="navbar-brand">Admin - My Store</span><a href="../logout.php" class="btn btn-danger btn-sm">Logout</a></nav>
<div class="container mt-4">
<h3>Halo, <?php echo $_SESSION['admin']; ?> 👋</h3>
<div class="row mt-3">
<div class="col"><div class="card p-3 bg-primary text-white"><h5>Total Produk</h5><h2><?php echo $jml_produk; ?></h2></div></div>
<div class="col"><div class="card p-3 bg-success text-white"><h5>Total Pesanan</h5><h2><?php echo $jml_pesanan; ?></h2></div></div>
</div>
<div class="mt-4">
<a href="produk.php" class="btn btn-dark">Kelola Produk</a>
<a href="pesanan.php" class="btn btn-outline-dark">Lihat Pesanan</a>
<a href="../index.php" class="btn btn-outline-secondary">Lihat Toko</a>
</div></div></body></html>