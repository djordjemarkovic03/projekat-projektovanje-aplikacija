<?php

class Database
{
    protected $conn;

    public function __construct()
    {
        $host = "localhost";
        $dbname = "product_review_system";
        $username = "root";
        $password = "";

        try {
            $this->conn = new PDO(
                "mysql:host=$host;dbname=$dbname;charset=utf8",
                $username,
                $password
            );

            $this->conn->setAttribute(
                PDO::ATTR_ERRMODE,
                PDO::ERRMODE_EXCEPTION
            );

        } catch(PDOException $e) {
            die("Greška: " . $e->getMessage());
        }
    }
}