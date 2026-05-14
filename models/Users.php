<?php
class Users{
    private $koneksi;

    public function __construct()
    {
        global $dbh;
        $this->koneksi = $dbh;
    }

    public function checkLogin($data)
    {
        $sql = "SELECT * FROM Users WHERE Username=? AND Password=SHA1(MD5(?)) ";
        $ps = $this->koneksi->prepare($sql);
        $ps->execute($data);
        $rs = $ps->fetch();
        return $rs;
    }

    public function getUsers($id)
    {
        $sql = "SELECT * FROM Users WHERE ID_User = ?";
        $ps = $this->koneksi->prepare($sql);
        $ps->execute([$id]);
        $rs = $ps->fetch();
        return $rs;
    }
}