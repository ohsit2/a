<?php
class Database
{
    private $host = "localhost";
    private $user = "root";
    private $pass = "";
    private $dbname = "homestay";

    public $conn;

    // KẾT NỐI DATABASE
    public function __construct()
    {
        $this->conn = new mysqli(
            $this->host,
            $this->user,
            $this->pass,
            $this->dbname
        );

        if ($this->conn->connect_error) {
            die("Kết nối thất bại: " . $this->conn->connect_error);
        }

        // Set UTF8
        $this->conn->set_charset("utf8");
    }

    // SELECT (trả về nhiều dòng)
    public function select($sql)
    {
        $result = $this->conn->query($sql);
        return $result;
    }

    // SELECT 1 dòng
    public function selectOne($sql)
    {
        $result = $this->conn->query($sql);
        return $result ? $result->fetch_assoc() : null;
    }

    // INSERT / UPDATE / DELETE
    public function execute($sql)
    {
        return $this->conn->query($sql);
    }

    // Prepared Statement
    public function prepare($sql)
    {
        return $this->conn->prepare($sql);
    }

    // Đóng kết nối
    public function close()
    {
        $this->conn->close();
    }
}
