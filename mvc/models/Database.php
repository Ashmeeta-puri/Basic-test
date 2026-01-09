<?php
class Database {
    private $conn;
    
    public function __construct() {
        $this->conn = new mysqli('localhost', 'root', '', 'user_system');
        $this->conn->set_charset("utf8");
    }
    
    public function prepare($sql) {
        return $this->conn->prepare($sql);
    }
    
    public function query($sql) {
        return $this->conn->query($sql);
    }
}
?>