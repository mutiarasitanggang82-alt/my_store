<?php
session_start();
if(!isset($_SESSION['admin'])){ header("Location: ../login.php"); exit; }
include '../config/koneksi.php';
$id = $_GET['id'];
$q = mysqli_query($conn, "SELECT * FROM produk WHERE id='$id'");
$r = mysqli_fetch_assoc($q);
if(isset($_POST['update'])){
  $nama = $_POST['nama']; $harga = $_POST['harga']; $stok = $_POST['stok']; $desk = $_POST['deskripsi'];
  if($_FILES['gambar']['name'] != ""){
    $gambar = $_FILES['gambar']['name'];
    move_uploaded_file($_FILES['gambar']['tmp_name'], "../uploads/".$gambar);
    mysqli_query($conn, "UPDATE produk SET nama='$nama',harga='$harga',stok='$stok',deskripsi='$desk',gambar='$gambar' WHERE id='$id'");
  } else {
    mysqli_query($conn, "UPDATE produk SET nama='$nama',harga='$harga',stok='$stok',deskripsi='$desk' WHERE id='$id'");
  }
  header("Location: produk.php");
}
?>
<!DOCTYPE html>
<html><head><title>Edit Produk</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head><body>
<div class="container mt-4" style="max-width:600px">
<h3>Edit Produk</h3>
<form method="POST" enctype="multipart/form-data">
<input name="nama" value="<?php echo $r['nama']; ?>" class="form-control mb-2" required>
<input name="harga" type="number" value="<?php echo $r['harga']; ?>" class="form-control mb-2" required>
<input name="stok" type="number" value="<?php echo $r['stok']; ?>" class="form-control mb-2" required>
<textarea name="deskripsi" class="form-control mb-2"><?php echo $r['deskripsi']; ?></textarea>
<p>Gambar lama: <img src="../uploads/<?php echo $r['gambar']; ?>" width="80"></p>
<input name="gambar" type="file" class="form-control mb-3">
<button name="update" class="btn btn-warning">Update</button>
<a href="produk.php" class="btn btn-secondary">Kembali</a>
</form></div></body></html>