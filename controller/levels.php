<?php
include_once '../koneksi.php';

$process = $_POST['process'];

if ($process == 'simpan') {
    $nama = $_POST['nama'];

    $sql = "INSERT INTO Level (Level_Name) VALUES (?)";
    $ps = $dbh->prepare($sql);
    $ps->execute([$nama]);

    header("Location: ../index.php?hal=levels_list");
    exit;
}
