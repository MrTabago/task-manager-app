<?php
/**
 * Task Controller
 * Handles task CRUD operations
 */

require_once 'models/Task.php';

class TaskController {
    private $db;
    private $task;

    /**
     * Constructor
     */
    public function __construct($db) {
        $this->db = $db;
        $this->task = new Task($db);
    }

    /**
     * Get user ID from request headers
     */
    private function getUserId() {
        $headers = getallheaders();
        
        // Check for user-id header (case-insensitive)
        foreach ($headers as $key => $value) {
            if (strtolower($key) === 'user-id') {
                return $value;
            }
        }
        
        return null;
    }

    /**
     * Create a new task
     */
    public function createTask() {
        // Get user ID from headers
        $userId = $this->getUserId();

        if (!$userId) {
            http_response_code(401);
            echo json_encode([
                'success' => false,
                'message' => 'User ID is required in headers'
            ]);
            return;
        }

        // Get posted data
        $data = json_decode(file_get_contents("php://input"));

        // Validate title
        if (empty($data->title)) {
            http_response_code(400);
            echo json_encode([
                'success' => false,
                'message' => 'Title is required'
            ]);
            return;
        }

        // Set task properties
        $this->task->title = $data->title;
        $this->task->description = isset($data->description) ? $data->description : '';
        $this->task->isCompleted = 0;
        $this->task->userId = $userId;

        // Create task
        try {
            if ($this->task->create()) {
                http_response_code(201);
                echo json_encode([
                    'success' => true,
                    'message' => 'Task created successfully',
                    'data' => [
                        'id' => (int)$this->task->id,
                        'title' => $this->task->title,
                        'description' => $this->task->description,
                        'isCompleted' => (bool)$this->task->isCompleted,
                        'userId' => (int)$this->task->userId,
                        'createdAt' => date('Y-m-d H:i:s'),
                        'updatedAt' => date('Y-m-d H:i:s')
                    ]
                ]);
            } else {
                http_response_code(500);
                echo json_encode([
                    'success' => false,
                    'message' => 'Failed to create task'
                ]);
            }
        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode([
                'success' => false,
                'message' => 'Server error while creating task'
            ]);
        }
    }

    /**
     * Get all tasks for the logged-in user
     */
    public function getUserTasks() {
        // Get user ID from headers
        $userId = $this->getUserId();

        if (!$userId) {
            http_response_code(401);
            echo json_encode([
                'success' => false,
                'message' => 'User ID is required in headers'
            ]);
            return;
        }

        try {
            $tasks = $this->task->getUserTasks($userId);

            // Convert isCompleted to boolean and userId to integer
            $tasks = array_map(function($task) {
                $task['isCompleted'] = (bool)$task['isCompleted'];
                $task['userId'] = (int)$task['userId'];
                $task['id'] = (int)$task['id'];
                return $task;
            }, $tasks);

            http_response_code(200);
            echo json_encode([
                'success' => true,
                'count' => count($tasks),
                'data' => $tasks
            ]);
        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode([
                'success' => false,
                'message' => 'Server error while fetching tasks'
            ]);
        }
    }

    /**
     * Mark a task as completed
     */
    public function completeTask($taskId) {
        // Get user ID from headers
        $userId = $this->getUserId();

        if (!$userId) {
            http_response_code(401);
            echo json_encode([
                'success' => false,
                'message' => 'User ID is required in headers'
            ]);
            return;
        }

        try {
            // Check if task exists and belongs to user
            if (!$this->task->getByIdAndUser($taskId, $userId)) {
                http_response_code(404);
                echo json_encode([
                    'success' => false,
                    'message' => 'Task not found or you do not have permission'
                ]);
                return;
            }

            // Mark as completed
            if ($this->task->complete()) {
                // Refresh task data
                $this->task->getByIdAndUser($taskId, $userId);

                http_response_code(200);
                echo json_encode([
                    'success' => true,
                    'message' => 'Task marked as completed',
                    'data' => [
                        'id' => (int)$this->task->id,
                        'title' => $this->task->title,
                        'description' => $this->task->description,
                        'isCompleted' => true,
                        'userId' => (int)$this->task->userId,
                        'createdAt' => $this->task->createdAt,
                        'updatedAt' => $this->task->updatedAt
                    ]
                ]);
            } else {
                http_response_code(500);
                echo json_encode([
                    'success' => false,
                    'message' => 'Failed to complete task'
                ]);
            }
        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode([
                'success' => false,
                'message' => 'Server error while completing task'
            ]);
        }
    }

    /**
     * Delete a task
     */
    public function deleteTask($taskId) {
        // Get user ID from headers
        $userId = $this->getUserId();

        if (!$userId) {
            http_response_code(401);
            echo json_encode([
                'success' => false,
                'message' => 'User ID is required in headers'
            ]);
            return;
        }

        try {
            // Check if task exists and belongs to user
            if (!$this->task->getByIdAndUser($taskId, $userId)) {
                http_response_code(404);
                echo json_encode([
                    'success' => false,
                    'message' => 'Task not found or you do not have permission'
                ]);
                return;
            }

            // Delete task
            if ($this->task->delete()) {
                http_response_code(200);
                echo json_encode([
                    'success' => true,
                    'message' => 'Task deleted successfully'
                ]);
            } else {
                http_response_code(500);
                echo json_encode([
                    'success' => false,
                    'message' => 'Failed to delete task'
                ]);
            }
        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode([
                'success' => false,
                'message' => 'Server error while deleting task'
            ]);
        }
    }
}
?>
