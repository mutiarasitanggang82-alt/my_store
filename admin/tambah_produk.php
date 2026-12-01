<?php
session_start();
if(!isset($_SESSION['admin'])){ header("Location: ../login.php"); exit; }
include '../config/koneksi.php';
if(isset($_POST['simpan'])){
  $nama = $_POST['nama']; $harga = $_POST['harga']; $stok = $_POST['stok']; $desk = $_POST['deskripsi'];
  $gambar = $_FILES['gambar']['name'];
  move_uploaded_file($_FILES['gambar']['tmp_name'], "../uploads/".$gambar);
  mysqli_query($conn, "INSERT INTO produk (nama,harga,stok,deskripsi,gambar) VALUES ('$nama','$harga','$stok','$desk','$gambar')");
  header("Location: produk.php");
}
?>
<!DOCTYPE html>
<html><head><title>Tambah Produk</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head><body>
<div class="container mt-4" style="max-width:600px">
<h3>Tambah Produk</h3>
<form method="POST" enctype="multipart/form-data">
<input name="nama" class="form-control mb-2" placeholder="Nama Produk" required>
<input name="harga" type="number" class="form-control mb-2" placeholder="Harga" required>
<input name="stok" type="number" class="form-control mb-2" placeholder="Stok" required>
<textarea name="deskripsi" class="form-control mb-2" placeholder="Deskripsi"></textarea>
<input name="gambar" type="file" class="form-control mb-3" required>
<button name="simpan" class="btn btn-success">Simpan</button>
<a href="produk.php" class="btn btn-secondary">Kembali</a>
</form></div></body></html>