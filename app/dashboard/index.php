<?php
session_start();

if(!isset($_SESSION['login'])){
    header("Location: ../auth/login.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>

<title>Dashboard Kasir</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<nav class="navbar navbar-dark bg-success">
<div class="container-fluid">

<span class="navbar-brand">
TO. BAROKAH MULYA
</span>

<span class="text-white">
<?= $_SESSION['nama']; ?>
</span>

</div>
</nav>
<div class="container-fluid mt-3">

<div class="row mb-3">

<div class="col">

<a href="../../modules/transaksi/index.php"
   class="btn btn-success">
   Kasir
</a>

<a href="../../modules/barang/index.php"
   class="btn btn-primary">
   Data Barang
</a>

<a href="../../modules/kategori/index.php"
   class="btn btn-warning">
   Kategori
</a>

<a href="../auth/logout.php"
   class="btn btn-danger">
   Logout
</a>

</div>

</div>
<div class="container-fluid mt-4">

<div class="row">

<div class="col-md-3">
<div class="card shadow">
<div class="card-body">
<h4>Rp 0</h4>
Omset Hari Ini
</div>
</div>
</div>

<div class="col-md-3">
<div class="card shadow">
<div class="card-body">
<h4>0</h4>
Transaksi
</div>
</div>
</div>

<div class="col-md-3">
<div class="card shadow">
<div class="card-body">
<h4>0</h4>
Barang
</div>
</div>
</div>

<div class="col-md-3">
<div class="card shadow">
<div class="card-body">
<h4>0</h4>
Stok Menipis
</div>
</div>
</div>

</div>

</div>

</body>
</html>