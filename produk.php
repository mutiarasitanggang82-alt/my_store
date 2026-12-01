<?php
session_start();
if(!isset($_SESSION['admin'])){ header("Location: ../login.php"); exit; }
include '../config/koneksi.php';
$data = mysqli_query($conn, "SELECT * FROM produk ORDER BY id DESC");
?>
<!DOCTYPE html>
<html><head><title>Kelola Produk</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head><body>
<nav class="navbar navbar-dark bg-dark px-3"><a href="dashboard.php" class="navbar-brand">← Dashboard</a><a href="../logout.php" class="btn btn-danger btn-sm">Logout</a></nav>
<div class="container mt-4">
<div class="d-flex justify-content-between"><h3>Daftar Produk</h3><a href="tambah_produk.php" class="btn btn-success">+ Tambah Produk</a></div>
<table class="table table-bordered mt-3"><tr><th>Nama</th><th>Harga</th><th>Stok</th><th>Gambar</th><th>Aksi</th></tr>
<?php while($r = mysqli_fetch_assoc($data)){ ?>
<tr><td><?php echo $r['nama']; ?></td><td>Rp <?php echo number_format($r['harga']); ?></td><td><?php echo $r['stok']; ?></td><td><img src="../uploads/<?php echo $r['gambar']; ?>" width="60"></td>
<td><a href="edit_produk.php?id=<?php echo $r['id']; ?>" class="btn btn-warning btn-sm">Edit</a>
<a href="hapus_produk.php?id=<?php echo $r['id']; ?>" onclick="return confirm('Yakin hapus?')" class="btn btn-danger btn-sm">Hapus</a></td></tr>
<?php } ?></table></div></body></html>