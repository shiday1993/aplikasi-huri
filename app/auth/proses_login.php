<?php

session_start();

require '../config/database.php';

$username = trim($_POST['username']);
$password = trim($_POST['password']);

$stmt = mysqli_prepare(
    $koneksi,
    "SELECT * FROM user WHERE username=?"
);

mysqli_stmt_bind_param(
    $stmt,
    "s",
    $username
);

mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

$user = mysqli_fetch_assoc($result);

if($user && password_verify($password,$user['password']))
{
    $_SESSION['login'] = true;
    $_SESSION['id'] = $user['id'];
    $_SESSION['nama'] = $user['nama'];
    $_SESSION['level'] = $user['level'];

    header("Location: ../dashboard/");
    exit;
}

header("Location: login.php?error=1");