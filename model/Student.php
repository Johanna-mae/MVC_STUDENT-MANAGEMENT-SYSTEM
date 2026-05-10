<?php
    class Student {
        private $conn;
        private $table = "students";

        public function __construct($dbConn) {
            $this->conn = $dbConn;
        }

        public function getAllStudents() {
            $query = "SELECT * FROM " . $this->table . " ORDER BY id ";
            $stmt = $this->conn->prepare($query);
            $stmt->execute();
            return $stmt;
        }

        public function addStudent($name, $course, $year_level) {
            $query = "INSERT INTO " . $this->table . " (name, course, year_level)
                    VALUES (:name, :course, :year_level)";
            $stmt = $this->conn->prepare($query);

            $stmt->bindParam(':name', $name);
            $stmt->bindParam(':course', $course);
            $stmt->bindParam(':year_level', $year_level);

            return $stmt->execute();
        }

        public function updateStudent($id, $name, $course, $year_level) {
            $query = "UPDATE " . $this->table . "
                    SET name = :name, course = :course, year_level = :year_level
                    WHERE id = :id";
            $stmt = $this->conn->prepare($query);

            $stmt->bindParam(':id', $id);
            $stmt->bindParam(':name', $name);
            $stmt->bindParam(':course', $course);
            $stmt->bindParam(':year_level', $year_level);

            return $stmt->execute();
        }

        public function deleteStudent($id) {
            $query = "DELETE FROM " . $this->table . " WHERE id = :id";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':id', $id);

            return $stmt->execute();
        }
    }
?>