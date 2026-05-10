<?php 

    class DatabaseConnection {

        private $username = "root";
        private $password = "";
        private $dbName = "student_db";
        private $host = "localhost";
        public $conn;

        public function connect() {
            $this->conn = null;

            try {
                $this->conn = new PDO("mysql:host=$this->host;port=3307;dbname=$this->dbName", $this->username, $this->password);
                $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            } catch (PDOException $e) {
                echo "Connection Error: " .$e->getMessage();
                
            }
            
            return $this->conn;
        }
    }

?>