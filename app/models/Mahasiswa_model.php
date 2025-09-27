<?php

class Mahasiswa_model{
    private $dbh; //database handler
    private $stmt;

    public function __construct(){
        //data source name
        $dsn = 'mysql:host=localhost;dbname=phpmvc';

        try{
            $this->dbh = new PDO($dsn, 'root', '');
        } catch(PDOException $e){
            die($e->getMessage());
        }
    }
    // private $mhs = [
    //     [
    //         "Nama" => "I Gede Agus Ananda Wiguna Putra",
    //         "NIM" => "2415354067",
    //         "Jurusan" => "Teknologi Informasi"
    //     ],
    //             [
    //         "Nama" => "I Putu Gede Ananda Krisna Putra",
    //         "NIM" => "24032006",
    //         "Jurusan" => "Ekonomi dan Bisnis"
    //             ],
    //                [
    //         "Nama" => "I Putu Dede Ananta Putra",
    //         "NIM" => "11223344",
    //         "Jurusan" => "Ilmu Komunikasi"
    //     ]
    // ];

    public function getAllMahasiswa(){
        $this->stmt = $this->dbh->prepare('SELECT * FROM mahasiswa');
        $this->stmt->execute();
        return $this->stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}