<?php
class Database {
    private $host = 'localhost';
    private $user = 'root';
    private $pass = '';
    private $db_name = 'lenta_stock';
    public $conn;

    public function __construct() {
        $this->conn = mysqli_connect($this->host, $this->user, $this->pass, $this->db_name);
        if (!$this->conn) {
            die('Ошибка подключения к базе данных: ' . mysqli_connect_error());
        }
        mysqli_set_charset($this->conn, 'utf8mb4');
    }

    public function getConnection() {
        return $this->conn;
    }
}
?>