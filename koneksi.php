<?php
// Database connect
$dsn = 'mysql:dbname=dbPortofolio;host=localhost;port=3306';
$user = 'root';
$password = '';

try {
    $dbh = new PDO($dsn, $user, $password);
    $dbh->setAttribute(
        PDO::ATTR_ERRMODE,
        PDO::ERRMODE_EXCEPTION
    );

    // echo 'Koneksi ke database berhasil!';
} catch (PDOException $e) {
    echo 'Terjadi kesalahan koneksi dengan sebab ' . $e->getMessage();
}

?>