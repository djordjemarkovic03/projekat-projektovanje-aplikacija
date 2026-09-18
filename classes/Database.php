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

        $this->conn = new mysqli(
            $host,
            $username,
            $password,
            $dbname
        );

        if($this->conn->connect_error)
        {
            die("Greška pri povezivanju: " . $this->conn->connect_error);
        }

        $this->conn->set_charset("utf8");
    }
}