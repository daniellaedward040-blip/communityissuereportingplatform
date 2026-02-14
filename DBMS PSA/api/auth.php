<?php
// api/auth.php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST, GET, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization");

// Handle preflight requests
if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
    http_response_code(200);
    exit();
}

require_once '../config/database.php';

class Auth {
    private $conn;
    private $table_name = "users";

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    public function register($data) {
        try {
            // Validate required fields
            if(empty($data['full_name']) || empty($data['email']) || empty($data['password'])) {
                return json_encode([
                    "success" => false,
                    "message" => "All fields are required"
                ]);
            }

            // Check if email already exists
            $query = "SELECT id FROM " . $this->table_name . " WHERE email = :email";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(":email", $data['email']);
            $stmt->execute();

            if ($stmt->rowCount() > 0) {
                return json_encode([
                    "success" => false,
                    "message" => "Email already exists"
                ]);
            }

            // Hash password
            $hashed_password = password_hash($data['password'], PASSWORD_DEFAULT);

            // Insert user
            $query = "INSERT INTO " . $this->table_name . "
                    (full_name, email, password, role)
                    VALUES (:full_name, :email, :password, :role)";

            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(":full_name", $data['full_name']);
            $stmt->bindParam(":email", $data['email']);
            $stmt->bindParam(":password", $hashed_password);
            
            $role = isset($data['role']) ? $data['role'] : 'user';
            $stmt->bindParam(":role", $role);

            if ($stmt->execute()) {
                $user_id = $this->conn->lastInsertId();
                
                // Start session
                if (session_status() == PHP_SESSION_NONE) {
                    session_start();
                }
                $_SESSION['user_id'] = $user_id;
                $_SESSION['user_name'] = $data['full_name'];
                $_SESSION['user_role'] = $role;

                return json_encode([
                    "success" => true,
                    "message" => "Registration successful",
                    "user" => [
                        "id" => $user_id,
                        "full_name" => $data['full_name'],
                        "email" => $data['email'],
                        "role" => $role
                    ]
                ]);
            }

            return json_encode([
                "success" => false,
                "message" => "Registration failed"
            ]);

        } catch(PDOException $e) {
            error_log("Registration error: " . $e->getMessage());
            return json_encode([
                "success" => false,
                "message" => "Database error occurred"
            ]);
        }
    }

    public function login($data) {
        try {
            // Validate required fields
            if(empty($data['email']) || empty($data['password'])) {
                return json_encode([
                    "success" => false,
                    "message" => "Email and password are required"
                ]);
            }

            $query = "SELECT id, full_name, email, password, role, created_at 
                     FROM " . $this->table_name . " 
                     WHERE email = :email";

            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(":email", $data['email']);
            $stmt->execute();

            if ($stmt->rowCount() > 0) {
                $row = $stmt->fetch(PDO::FETCH_ASSOC);
                
                if (password_verify($data['password'], $row['password'])) {
                    // Start session
                    if (session_status() == PHP_SESSION_NONE) {
                        session_start();
                    }
                    $_SESSION['user_id'] = $row['id'];
                    $_SESSION['user_name'] = $row['full_name'];
                    $_SESSION['user_role'] = $row['role'];

                    return json_encode([
                        "success" => true,
                        "message" => "Login successful",
                        "user" => [
                            "id" => $row['id'],
                            "full_name" => $row['full_name'],
                            "email" => $row['email'],
                            "role" => $row['role'],
                            "created_at" => $row['created_at']
                        ]
                    ]);
                }
            }

            return json_encode([
                "success" => false,
                "message" => "Invalid email or password"
            ]);

        } catch(PDOException $e) {
            error_log("Login error: " . $e->getMessage());
            return json_encode([
                "success" => false,
                "message" => "Database error occurred"
            ]);
        }
    }

    public function logout() {
        if (session_status() == PHP_SESSION_NONE) {
            session_start();
        }
        session_destroy();
        
        return json_encode([
            "success" => true,
            "message" => "Logout successful"
        ]);
    }

    public function checkAuth() {
        if (session_status() == PHP_SESSION_NONE) {
            session_start();
        }
        
        if (isset($_SESSION['user_id'])) {
            return json_encode([
                "authenticated" => true,
                "user" => [
                    "id" => $_SESSION['user_id'],
                    "name" => $_SESSION['user_name'],
                    "role" => $_SESSION['user_role']
                ]
            ]);
        }

        return json_encode([
            "authenticated" => false
        ]);
    }
}

// Handle requests
$auth = new Auth();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input = file_get_contents("php://input");
    error_log("Auth POST input: " . $input); // Log input for debugging
    
    $data = json_decode($input, true);
    
    if (isset($_GET['action'])) {
        switch($_GET['action']) {
            case 'register':
                echo $auth->register($data);
                break;
            case 'login':
                echo $auth->login($data);
                break;
            case 'logout':
                echo $auth->logout();
                break;
            default:
                echo json_encode(["success" => false, "message" => "Invalid action"]);
        }
    }
} elseif ($_SERVER['REQUEST_METHOD'] === 'GET') {
    if (isset($_GET['action']) && $_GET['action'] === 'check') {
        echo $auth->checkAuth();
    }
}
?>