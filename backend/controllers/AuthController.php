<?php
/**
 * Authentication Controller
 * Handles user authentication operations
 */

require_once 'models/User.php';

class AuthController {
    private $db;
    private $user;

    /**
     * Constructor
     */
    public function __construct($db) {
        $this->db = $db;
        $this->user = new User($db);
    }

    /**
     * Handle user signup
     */
    public function signup() {
        // Get posted data
        $data = json_decode(file_get_contents("php://input"));

        // Validate input
        if (empty($data->name) || empty($data->email) || empty($data->password)) {
            http_response_code(400);
            echo json_encode([
                'success' => false,
                'message' => 'Please provide name, email, and password'
            ]);
            return;
        }

        // Validate email format
        if (!filter_var($data->email, FILTER_VALIDATE_EMAIL)) {
            http_response_code(400);
            echo json_encode([
                'success' => false,
                'message' => 'Must be a valid email address'
            ]);
            return;
        }

        // Validate password length
        if (strlen($data->password) < 6) {
            http_response_code(400);
            echo json_encode([
                'success' => false,
                'message' => 'Password must be at least 6 characters'
            ]);
            return;
        }

        // Set user properties
        $this->user->name = $data->name;
        $this->user->email = $data->email;
        $this->user->password = $data->password; // Note: In production, hash this password

        // Check if email already exists
        if ($this->user->emailExists()) {
            http_response_code(400);
            echo json_encode([
                'success' => false,
                'message' => 'Email already registered'
            ]);
            return;
        }

        // Create user
        try {
            if ($this->user->create()) {
                http_response_code(201);
                echo json_encode([
                    'success' => true,
                    'message' => 'User created successfully',
                    'data' => [
                        'id' => $this->user->id,
                        'name' => $this->user->name,
                        'email' => $this->user->email,
                        'createdAt' => date('Y-m-d H:i:s')
                    ]
                ]);
            } else {
                http_response_code(500);
                echo json_encode([
                    'success' => false,
                    'message' => 'Failed to create user'
                ]);
            }
        } catch (PDOException $e) {
            http_response_code(500);
            
            // Check for duplicate entry error
            if ($e->getCode() == 23000) {
                echo json_encode([
                    'success' => false,
                    'message' => 'Email already exists'
                ]);
            } else {
                echo json_encode([
                    'success' => false,
                    'message' => 'Server error during signup'
                ]);
            }
        }
    }

    /**
     * Handle user login
     */
    public function login() {
        // Get posted data
        $data = json_decode(file_get_contents("php://input"));

        // Validate input
        if (empty($data->email) || empty($data->password)) {
            http_response_code(400);
            echo json_encode([
                'success' => false,
                'message' => 'Please provide email and password'
            ]);
            return;
        }

        // Validate email format
        if (!filter_var($data->email, FILTER_VALIDATE_EMAIL)) {
            http_response_code(400);
            echo json_encode([
                'success' => false,
                'message' => 'Must be a valid email address'
            ]);
            return;
        }

        // Set email for lookup
        $this->user->email = $data->email;

        // Check if user exists
        if (!$this->user->emailExists()) {
            http_response_code(401);
            echo json_encode([
                'success' => false,
                'message' => 'Invalid email or password'
            ]);
            return;
        }

        // Get full user details including password
        $query = "SELECT id, name, email, password FROM users WHERE email = :email LIMIT 1";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(":email", $data->email);
        $stmt->execute();
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        // Verify password (plain text comparison for this exam)
        if ($user['password'] !== $data->password) {
            http_response_code(401);
            echo json_encode([
                'success' => false,
                'message' => 'Invalid email or password'
            ]);
            return;
        }

        // Login successful
        http_response_code(200);
        echo json_encode([
            'success' => true,
            'message' => 'Login successful',
            'data' => [
                'id' => $user['id'],
                'name' => $user['name'],
                'email' => $user['email']
            ]
        ]);
    }
}
