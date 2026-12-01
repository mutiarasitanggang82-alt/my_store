<?php
session_start();
include 'config/koneksi.php';
if(isset($_POST['login'])){
  $u = $_POST['username']; $pw = $_POST['password'];
  $q = mysqli_query($conn, "SELECT * FROM admin WHERE username='$u' AND password='$pw'");
  if(mysqli_num_rows($q) > 0){
    $_SESSION['admin'] = $u;
    header("Location: admin/dashboard.php");
  } else { $error = "Username / Password salah!"; }
}
?>
<!DOCTYPE html>
<html><head><title>Login Admin</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head><body class="bg-light">
<div class="container mt-5" style="max-width:400px">
  <div class="card p-4"><h4 class="text-center">Login Admin</h4>
  <?php if(isset($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>
  <form method="POST">
    <input name="username" class="form-control mb-2" placeholder="Username" required>
    <input name="password" type="password" class="form-control mb-3" placeholder="Password" required>
    <button name="login" class="btn btn-dark w-100">Login</button>
  </form></div>
</div></body></html>