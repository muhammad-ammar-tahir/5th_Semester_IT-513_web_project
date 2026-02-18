<?php 
//database.php

class Database {
    private $host = 'localhost';
    private $db_name = 'school_db';
    private $username = 'root';
    private $password = ''; 
    public $conn;

    public function getConnection() {
        $this->conn = null;

        // Full example with common options
        // $dsn = "mysql:host=localhost;dbname=mydatabase;charset=utf8mb4";

        // With port specification
        // $dsn = "mysql:host=localhost;port=3306;dbname=mydatabase";

        try {
            $this->conn = new PDO("mysql:host=" . $this->host . ";dbname=" . $this->db_name, $this->username, $this->password);
            $this->conn->exec("set names utf8");
        } 
        catch(PDOException $exception) {
            echo "Connection error: " . $exception->getMessage();
        }

        return $this->conn;
    }

}
?>