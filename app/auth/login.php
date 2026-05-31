<?php
session_start();

if(isset($_SESSION['login'])){
    header("Location: ../dashboard/");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Login Kasir</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
    background:#f4f6f9;
}

.login-box{
    max-width:400px;
    margin:100px auto;
}
</style>

</head>
<body>

<div class="login-box">

<div class="card shadow">

<div class="card-body">

<h3 class="text-center mb-4">
TO. BAROKAH MULYA
</h3>

<form method="POST" action="proses_login.php">

<div class="mb-3">
<input type="text"
       name="username"
       class="form-control"
       placeholder="Username"
       required>
</div>

<div class="mb-3">
<input type="password"
       name="password"
       class="form-control"
       placeholder="Password"
       required>
</div>

<button class="btn btn-success w-100">
Login
</button>

</form>

</div>

</div>

</div>

</body>
</html>