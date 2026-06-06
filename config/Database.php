<?php

class Database {
    private $host = "localhost";
    private $user = "root";
    private $pass = "";
    private $dbname = "todo_app";
    private $conn;

    public function connect() {
        $this->conn = null;
        try {
            $this->conn = mysqli_connect($this->host, $this->user, $this->pass, $this->dbname);
            if ($this->conn->connect_error) {
                die("Connection Failed: " . $this->conn->connect_error);
            }
        } catch (Exception $error) {
            die("Connection Failed: " . $error->getMessage());
        }
        return $this->conn;
    }

    public function insert_task($task) {
        $task = mysqli_real_escape_string($this->conn, $task);
        $stmt = mysqli_prepare($this->conn, "INSERT INTO tasks (task) VALUE (?)");
        $stmt->bind_param("s", $task);
        $stmt->execute();
        $result = $stmt->get_result();
        $stmt->close();
        if ($result->num_rows === 0) {
            return false;
        }
        return true;
    }
}