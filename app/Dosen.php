<?php

namespace App;

use Inc\Koneksi;
use PDO;

class Dosen extends Koneksi
{
    public function index()
    {
        $stmt = $this->koneksi->prepare("SELECT * FROM tb_dosen");
        $stmt->execute();

        $data = [];
        while ($rows = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $data[] = $rows;
        }
        return $data;
    }

    public function store()
    {
        $dosen_nip      = $_POST['dosen_nip'];
        $dosen_nama     = $_POST['dosen_nama'];
        $dosen_golongan = $_POST['dosen_golongan'];

        $sql = "INSERT INTO tb_dosen SET dosen_nip=:dosen_nip, dosen_nama=:dosen_nama, dosen_golongan=:dosen_golongan";
        $stmt = $this->koneksi->prepare($sql);

        $stmt->bindParam(":dosen_nip", $dosen_nip);
        $stmt->bindParam(":dosen_nama", $dosen_nama);
        $stmt->bindParam(":dosen_golongan", $dosen_golongan);

        $stmt->execute();
    }

    public function edit($id)
    {
        $stmt = $this->koneksi->prepare("SELECT * FROM tb_dosen WHERE dosen_id=:id");
        $stmt->bindParam(":id", $id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function update()
    {
        $dosen_id       = $_POST['dosen_id'];
        $dosen_nip      = $_POST['dosen_nip'];
        $dosen_nama     = $_POST['dosen_nama'];
        $dosen_golongan = $_POST['dosen_golongan'];

        $sql = "UPDATE tb_dosen SET dosen_nip=:dosen_nip, dosen_nama=:dosen_nama, dosen_golongan=:dosen_golongan WHERE dosen_id=:dosen_id";
        $stmt = $this->koneksi->prepare($sql);

        $stmt->bindParam(":dosen_nip", $dosen_nip);
        $stmt->bindParam(":dosen_nama", $dosen_nama);
        $stmt->bindParam(":dosen_golongan", $dosen_golongan);
        $stmt->bindParam(":dosen_id", $dosen_id);

        $stmt->execute();
    }

    public function delete($id)
    {
        $stmt = $this->koneksi->prepare("DELETE FROM tb_dosen WHERE dosen_id=:id");
        $stmt->bindParam(":id", $id);
        $stmt->execute();
    }
}