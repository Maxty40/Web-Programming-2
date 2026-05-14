<?php
class Levels
{
    private $koneksi;
    public function __construct()
    {
     global $dbh;
     $this->koneksi = $dbh;   
    }

    public function index()
    {
        $sql = "SELECT * FROM Level ORDER BY ID_LEVEL DESC";
        $rs = $this->koneksi->query($sql);
        return $rs;
    }
}