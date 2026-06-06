<?php

namespace classes;

class Task {
    private $conn;
    private $table = 'tasks';
    public $id;
    public $task;
    public $is_completed;
    public function __construct($conn) {
        $this->conn = $conn;
    }
    public function create() {
        $stmt = $this->conn->prepare("INSERT INTO ".$this->table." (task) VALUES (?)");
        $stmt->bind_param("s", $this->task);
        return $stmt->execute();
    }
    public function read() {
        $stmt = $this->conn->prepare("SELECT * FROM ".$this->table." ORDER BY created_at DESC");
        $stmt->execute();
        return $stmt->get_result();
    }
    public function setStatus($status) {
        $stmt = $this->conn->prepare("UPDATE ".$this->table." SET is_completed = ? WHERE id = ?");
        $stmt->bind_param("ii", $status, $this->id);
        $stmt->execute();
        return $stmt->affected_rows;
    }
    public function delete() {
        $stmt = $this->conn->prepare("DELETE FROM ".$this->table." WHERE id = ?");
        $stmt->bind_param("i", $this->id);
        $stmt->execute();
        return $stmt->affected_rows;
    }
}