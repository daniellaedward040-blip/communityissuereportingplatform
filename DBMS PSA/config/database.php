<?php
// config/database.php
class Database {
    private $host = "localhost";
    private $db_name = "community_care";
    private $username = "root";
    private $password = "";
    private $conn;

    public function getConnection() {
        $this->conn = null;

        try {
            $this->conn = new PDO(
                "mysql:host=" . $this->host . ";dbname=" . $this->db_name,
                $this->username,
                $this->password
            );
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $this->conn->exec("set names utf8");
            
            // Test connection
            $test = $this->conn->query("SELECT 1");
            if($test) {
                error_log("Database connected successfully");
            }
            
        } catch(PDOException $exception) {
            error_log("Connection error: " . $exception->getMessage());
            // Don't output error in production
            if($_SERVER['SERVER_NAME'] == 'localhost') {
                die("Connection error: " . $exception->getMessage());
            }
        }

        return $this->conn;
    }
}
?>