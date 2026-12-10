<?php

namespace Inc;

class Koneksi
{
    protected object $koneksi;

    public function __construct()
    {
        try {
            $this->koneksi = new \PDO("mysql:host=localhost;dbname=dbpbwl_3", "root", "");
        } catch (\PDOException $e) {
            echo "Koneksi gagal: " . $e->getMessage();
        }
    }
}
