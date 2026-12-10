<?php

namespace App;

use Inc\Koneksi;
use PDO;

class Matakuliah extends Koneksi
{
    public function index()
    {
        $stmt = $this->koneksi->prepare("SELECT * FROM tb_matakuliah");
        $stmt->execute();

        $data = [];
        while ($rows = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $data[] = $rows;
        }
        return $data;
    }

    public function store()
    {
        $matkul_kode     = $_POST['matkul_kode'];
        $matkul_nama     = $_POST['matkul_nama'];
        $matkul_sks      = $_POST['matkul_sks'];
        $matkul_semester = $_POST['matkul_semester'];

        $sql = "INSERT INTO tb_matakuliah SET matkul_kode=:matkul_kode, matkul_nama=:matkul_nama, matkul_sks=:matkul_sks, matkul_semester=:matkul_semester";
        $stmt = $this->koneksi->prepare($sql);

        $stmt->bindParam(":matkul_kode", $matkul_kode);
        $stmt->bindParam(":matkul_nama", $matkul_nama);
        $stmt->bindParam(":matkul_sks", $matkul_sks);
        $stmt->bindParam(":matkul_semester", $matkul_semester);

        $stmt->execute();
    }

    public function edit($id)
    {
        $stmt = $this->koneksi->prepare("SELECT * FROM tb_matakuliah WHERE matkul_id=:id");
        $stmt->bindParam(":id", $id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function update()
    {
        $matkul_id       = $_POST['matkul_id'];
        $matkul_kode     = $_POST['matkul_kode'];
        $matkul_nama     = $_POST['matkul_nama'];
        $matkul_sks      = $_POST['matkul_sks'];
        $matkul_semester = $_POST['matkul_semester'];

        $sql = "UPDATE tb_matakuliah SET matkul_kode=:matkul_kode, matkul_nama=:matkul_nama, matkul_sks=:matkul_sks, matkul_semester=:matkul_semester WHERE matkul_id=:matkul_id";
        $stmt = $this->koneksi->prepare($sql);

        $stmt->bindParam(":matkul_kode", $matkul_kode);
        $stmt->bindParam(":matkul_nama", $matkul_nama);
        $stmt->bindParam(":matkul_sks", $matkul_sks);
        $stmt->bindParam(":matkul_semester", $matkul_semester);
        $stmt->bindParam(":matkul_id", $matkul_id);

        $stmt->execute();
    }

    public function delete($id)
    {
        $stmt = $this->koneksi->prepare("DELETE FROM tb_matakuliah WHERE matkul_id=:id");
        $stmt->bindParam(":id", $id);
        $stmt->execute();
    }
}