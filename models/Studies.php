<?php
class Studies
{
    private $koneksi;
    public function __construct()
    {
        global $dbh;
        $this->koneksi = $dbh;
    }

    public function index()
    {
        $sql = "SELECT Studies.*, Level.Level_Name AS Level FROM Studies
                INNER JOIN Level ON Level.ID_Level = Studies.ID_Level
                ORDER BY ID_Studies DESC";
        $rs = $this->koneksi->query($sql);
        return $rs;
    }

    public function save($data)
    {
        $sql = "INSERT INTO Studies (Studies_Name, ID_Level, Information, Graduation_Year, School_Image)
                VALUES (?,?,?,?,?)";

        $ps = $this->koneksi->prepare($sql);
        $ps->execute($data);
    }

    public function getStudies($id)
    {
        $sql = "SELECT Studies.*, Level.Level_Name AS Level FROM Studies
                INNER JOIN Level ON Level.ID_Level = Studies.ID_Level
                WHERE Studies.ID_Studies = ?";
        $ps = $this->koneksi->prepare($sql);
        $ps->execute([$id]);
        $rs = $ps->fetch();
        return $rs;
    }

    public function update($data)
    {
        $sql = "UPDATE Studies SET ID_Studies=?, Studies_Name=?, ID_Level=?, Information=?, Graduation_Year=?, School_Image=?
                WHERE ID_Studies = ?";
        $ps = $this->koneksi->prepare($sql);
        $ps->execute($data);
    }

    public function delete($id)
    {
        $sql = "DELETE FROM Studies WHERE ID_Studies = ?";
        $ps = $this->koneksi->prepare($sql);
        $ps->execute([$id]);
    }

    public function search($keyword)
    {
        $sql = "SELECT Studies.*, Level.Level_Name AS Level 
                FROM Studies INNER JOIN Level 
                ON Level.ID_Level = Studies.ID_Level
                WHERE Studies.Studies_Name LIKE '%$keyword%'
                OR Level.Level_Name LIKE '%$keyword%'";

        $rs = $this->koneksi->query($sql);
        return $rs;
    }
}
