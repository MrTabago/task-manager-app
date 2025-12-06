<?php
/**
 * Task Model
 * Handles task-related database operations
 */

class Task {
    private $conn;
    private $table_name = "tasks";

    // Task properties
    public $id;
    public $title;
    public $description;
    public $isCompleted;
    public $userId;
    public $createdAt;
    public $updatedAt;

    /**
     * Constructor
     */
    public function __construct($db) {
        $this->conn = $db;
    }

    /**
     * Create a new task
     */
    public function create() {
        $query = "INSERT INTO " . $this->table_name . "
                SET
                    title = :title,
                    description = :description,
                    isCompleted = :isCompleted,
                    userId = :userId,
                    createdAt = NOW(),
                    updatedAt = NOW()";

        $stmt = $this->conn->prepare($query);

        // Sanitize inputs
        $this->title = htmlspecialchars(strip_tags($this->title));
        $this->description = htmlspecialchars(strip_tags($this->description));

        // Bind parameters
        $stmt->bindParam(":title", $this->title);
        $stmt->bindParam(":description", $this->description);
        $stmt->bindParam(":isCompleted", $this->isCompleted);
        $stmt->bindParam(":userId", $this->userId);

        // Execute query
        if ($stmt->execute()) {
            $this->id = $this->conn->lastInsertId();
            return true;
        }

        return false;
    }

    /**
     * Get all tasks for a specific user
     */
    public function getUserTasks($userId) {
        $query = "SELECT id, title, description, isCompleted, userId, createdAt, updatedAt
                FROM " . $this->table_name . "
                WHERE userId = :userId
                ORDER BY createdAt DESC";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":userId", $userId);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Get a single task by ID and verify ownership
     */
    public function getByIdAndUser($taskId, $userId) {
        $query = "SELECT id, title, description, isCompleted, userId, createdAt, updatedAt
                FROM " . $this->table_name . "
                WHERE id = :id AND userId = :userId
                LIMIT 1";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id", $taskId);
        $stmt->bindParam(":userId", $userId);
        $stmt->execute();

        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($row) {
            $this->id = $row['id'];
            $this->title = $row['title'];
            $this->description = $row['description'];
            $this->isCompleted = $row['isCompleted'];
            $this->userId = $row['userId'];
            $this->createdAt = $row['createdAt'];
            $this->updatedAt = $row['updatedAt'];
            return true;
        }

        return false;
    }

    /**
     * Mark task as completed
     */
    public function complete() {
        $query = "UPDATE " . $this->table_name . "
                SET
                    isCompleted = 1,
                    updatedAt = NOW()
                WHERE id = :id AND userId = :userId";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id", $this->id);
        $stmt->bindParam(":userId", $this->userId);

        return $stmt->execute();
    }

    /**
     * Delete a task
     */
    public function delete() {
        $query = "DELETE FROM " . $this->table_name . "
                WHERE id = :id AND userId = :userId";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id", $this->id);
        $stmt->bindParam(":userId", $this->userId);

        return $stmt->execute();
    }
}
?>
