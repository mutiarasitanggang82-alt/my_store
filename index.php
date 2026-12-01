<?php include 'config/koneksi.php'; ?>
<!DOCTYPE html>
<html>
<head>
<title>My Store</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<nav class="navbar bg-dark navbar-dark">
  <div class="container">
    <a class="navbar-brand" href="#">My Store</a>
    <a href="login.php" class="btn btn-light btn-sm">Login Admin</a>
  </div>
</nav>
<div class="container mt-4">
  <h3>Produk Kami</h3>
  <div class="row">
  <?php $q = mysqli_query($conn, "SELECT * FROM produk");
  while($p = mysqli_fetch_assoc($q)){ ?>
    <div class="col-md-4 mb-3">
      <div class="card shadow-sm h-100" style="border-radius:15px; overflow:hidden;">
        <img src="uploads/<?= $p['gambar'] ?>" onerror="this.src='https://picsum.photos/400/300?random=<?= $p['id'] ?>'" class="card-img-top" style="height:200px; object-fit:cover;">
        <div class="card-body">
          <h5><?= $p['nama'] ?></h5>
          <p><?= $p['deskripsi'] ?></p>
          <b style="color:#0d6efd; font-size:18px;">Rp <?= number_format($p['harga']) ?></b><br>
          <small>Stok: <?= $p['stok'] ?></small><br><br>
          <a href="#" class="btn btn-primary w-100">🛒 Beli Sekarang</a>
          <a href="#" class="btn btn-outline-secondary w-100 mt-2">Detail</a>
        </div>
      </div>
    </div>
  <?php } ?>
  </div>
</div>
</body>
</html>