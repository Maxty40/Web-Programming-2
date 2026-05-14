<?php
session_start();
include_once '../koneksi.php';
include_once '../models/Users.php';

$username = $_POST['username'];
$password = $_POST['password'];

$data = [
    $username,
    $password
];

$obj_user = new Users();
$rs = $obj_user->checkLogin($data);
if (!empty($rs)) {
    $_SESSION['USER'] = $rs;
    header('Location: ../index.php?hal=home');
    exit;
} else {
    echo '<script>alert("Username/Password Anda Salah!!!");history.go(-1);</script>';
}