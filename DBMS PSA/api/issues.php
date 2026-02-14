<?php
// api/issues.php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST, GET, PUT, DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization");

require_once '../config/database.php';

class Issues {
    private $conn;
    private $table_name = "issues";
    private $upload_dir = "../uploads/";

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
        
        // Create upload directory if not exists
        if (!file_exists($this->upload_dir)) {
            mkdir($this->upload_dir, 0777, true);
        }
    }

    public function create($data, $file = null) {
        session_start();
        if (!isset($_SESSION['user_id'])) {
            return json_encode([
                "success" => false,
                "message" => "Please login to report an issue"
            ]);
        }

        try {
            $image_path = null;
            
            // Handle image upload
            if ($file && $file['error'] === 0) {
                $allowed_types = ['image/jpeg', 'image/png', 'image/jpg'];
                $max_size = 5 * 1024 * 1024; // 5MB

                if (!in_array($file['type'], $allowed_types)) {
                    return json_encode([
                        "success" => false,
                        "message" => "Only JPG and PNG files are allowed"
                    ]);
                }

                if ($file['size'] > $max_size) {
                    return json_encode([
                        "success" => false,
                        "message" => "File size should be less than 5MB"
                    ]);
                }

                $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
                $filename = uniqid() . '_' . time() . '.' . $extension;
                $upload_path = $this->upload_dir . $filename;

                if (move_uploaded_file($file['tmp_name'], $upload_path)) {
                    $image_path = 'uploads/' . $filename;
                }
            }

            // Insert issue
            $query = "INSERT INTO " . $this->table_name . "
                    (user_id, title, category, location, description, image_path, status)
                    VALUES (:user_id, :title, :category, :location, :description, :image_path, 'pending')";

            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(":user_id", $_SESSION['user_id']);
            $stmt->bindParam(":title", $data['title']);
            $stmt->bindParam(":category", $data['category']);
            $stmt->bindParam(":location", $data['location']);
            $stmt->bindParam(":description", $data['description']);
            $stmt->bindParam(":image_path", $image_path);

            if ($stmt->execute()) {
                $issue_id = $this->conn->lastInsertId();
                
                // Add to status history
                $this->addStatusHistory($issue_id, null, 'pending', $_SESSION['user_id']);

                return json_encode([
                    "success" => true,
                    "message" => "Issue reported successfully",
                    "issue_id" => $issue_id
                ]);
            }

            return json_encode([
                "success" => false,
                "message" => "Failed to report issue"
            ]);

        } catch(PDOException $e) {
            return json_encode([
                "success" => false,
                "message" => "Database error: " . $e->getMessage()
            ]);
        }
    }

    public function getAll($filters = []) {
        try {
            $query = "SELECT i.*, u.full_name as reporter_name 
                     FROM " . $this->table_name . " i
                     JOIN users u ON i.user_id = u.id
                     WHERE 1=1";
            
            $params = [];

            if (!empty($filters['status'])) {
                $query .= " AND i.status = :status";
                $params[':status'] = $filters['status'];
            }

            if (!empty($filters['category'])) {
                $query .= " AND i.category = :category";
                $params[':category'] = $filters['category'];
            }

            if (!empty($filters['user_id'])) {
                $query .= " AND i.user_id = :user_id";
                $params[':user_id'] = $filters['user_id'];
            }

            $query .= " ORDER BY i.created_at DESC";

            $stmt = $this->conn->prepare($query);
            
            foreach ($params as $key => &$val) {
                $stmt->bindParam($key, $val);
            }
            
            $stmt->execute();
            $issues = $stmt->fetchAll(PDO::FETCH_ASSOC);

            return json_encode([
                "success" => true,
                "issues" => $issues
            ]);

        } catch(PDOException $e) {
            return json_encode([
                "success" => false,
                "message" => "Database error: " . $e->getMessage()
            ]);
        }
    }

    public function getById($id) {
        try {
            $query = "SELECT i.*, u.full_name as reporter_name,
                     (SELECT COUNT(*) FROM comments WHERE issue_id = i.id) as comment_count
                     FROM " . $this->table_name . " i
                     JOIN users u ON i.user_id = u.id
                     WHERE i.id = :id";

            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(":id", $id);
            $stmt->execute();

            if ($stmt->rowCount() > 0) {
                $issue = $stmt->fetch(PDO::FETCH_ASSOC);
                
                // Get comments
                $issue['comments'] = $this->getComments($id);
                
                // Get status history
                $issue['status_history'] = $this->getStatusHistory($id);

                return json_encode([
                    "success" => true,
                    "issue" => $issue
                ]);
            }

            return json_encode([
                "success" => false,
                "message" => "Issue not found"
            ]);

        } catch(PDOException $e) {
            return json_encode([
                "success" => false,
                "message" => "Database error: " . $e->getMessage()
            ]);
        }
    }

    public function updateStatus($id, $status) {
        session_start();
        if (!isset($_SESSION['user_id'])) {
            return json_encode([
                "success" => false,
                "message" => "Authentication required"
            ]);
        }

        try {
            // Get current status
            $query = "SELECT status FROM " . $this->table_name . " WHERE id = :id";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(":id", $id);
            $stmt->execute();
            $current = $stmt->fetch(PDO::FETCH_ASSOC);

            // Update status
            $resolved_at = $status === 'resolved' ? date('Y-m-d H:i:s') : null;
            
            $query = "UPDATE " . $this->table_name . " 
                     SET status = :status, resolved_at = :resolved_at 
                     WHERE id = :id";
            
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(":status", $status);
            $stmt->bindParam(":resolved_at", $resolved_at);
            $stmt->bindParam(":id", $id);

            if ($stmt->execute()) {
                // Add to status history
                $this->addStatusHistory($id, $current['status'], $status, $_SESSION['user_id']);

                return json_encode([
                    "success" => true,
                    "message" => "Issue status updated successfully"
                ]);
            }

            return json_encode([
                "success" => false,
                "message" => "Failed to update status"
            ]);

        } catch(PDOException $e) {
            return json_encode([
                "success" => false,
                "message" => "Database error: " . $e->getMessage()
            ]);
        }
    }

    private function addStatusHistory($issue_id, $old_status, $new_status, $changed_by) {
        $query = "INSERT INTO issue_status_history (issue_id, old_status, new_status, changed_by)
                 VALUES (:issue_id, :old_status, :new_status, :changed_by)";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":issue_id", $issue_id);
        $stmt->bindParam(":old_status", $old_status);
        $stmt->bindParam(":new_status", $new_status);
        $stmt->bindParam(":changed_by", $changed_by);
        $stmt->execute();
    }

    private function getStatusHistory($issue_id) {
        $query = "SELECT h.*, u.full_name as changed_by_name 
                 FROM issue_status_history h
                 JOIN users u ON h.changed_by = u.id
                 WHERE h.issue_id = :issue_id
                 ORDER BY h.changed_at DESC";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":issue_id", $issue_id);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function addComment($issue_id, $comment) {
        session_start();
        if (!isset($_SESSION['user_id'])) {
            return json_encode([
                "success" => false,
                "message" => "Please login to comment"
            ]);
        }

        try {
            $query = "INSERT INTO comments (issue_id, user_id, comment)
                     VALUES (:issue_id, :user_id, :comment)";
            
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(":issue_id", $issue_id);
            $stmt->bindParam(":user_id", $_SESSION['user_id']);
            $stmt->bindParam(":comment", $comment);

            if ($stmt->execute()) {
                return json_encode([
                    "success" => true,
                    "message" => "Comment added successfully"
                ]);
            }

            return json_encode([
                "success" => false,
                "message" => "Failed to add comment"
            ]);

        } catch(PDOException $e) {
            return json_encode([
                "success" => false,
                "message" => "Database error: " . $e->getMessage()
            ]);
        }
    }

    private function getComments($issue_id) {
        $query = "SELECT c.*, u.full_name as user_name 
                 FROM comments c
                 JOIN users u ON c.user_id = u.id
                 WHERE c.issue_id = :issue_id
                 ORDER BY c.created_at DESC";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":issue_id", $issue_id);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getUserIssues() {
        session_start();
        if (!isset($_SESSION['user_id'])) {
            return json_encode([
                "success" => false,
                "message" => "Authentication required"
            ]);
        }

        return $this->getAll(['user_id' => $_SESSION['user_id']]);
    }

    public function getStats() {
        try {
            $stats = [];
            
            // Total issues
            $query = "SELECT COUNT(*) as total FROM " . $this->table_name;
            $stmt = $this->conn->query($query);
            $stats['total'] = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
            
            // Issues by status
            $query = "SELECT status, COUNT(*) as count 
                     FROM " . $this->table_name . " 
                     GROUP BY status";
            $stmt = $this->conn->query($query);
            $stats['by_status'] = [];
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                $stats['by_status'][$row['status']] = $row['count'];
            }
            
            // Issues by category
            $query = "SELECT category, COUNT(*) as count 
                     FROM " . $this->table_name . " 
                     GROUP BY category";
            $stmt = $this->conn->query($query);
            $stats['by_category'] = [];
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                $stats['by_category'][$row['category']] = $row['count'];
            }
            
            return json_encode([
                "success" => true,
                "stats" => $stats
            ]);

        } catch(PDOException $e) {
            return json_encode([
                "success" => false,
                "message" => "Database error: " . $e->getMessage()
            ]);
        }
    }
}

// Handle requests
$issues = new Issues();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_GET['action'])) {
        switch($_GET['action']) {
            case 'create':
                echo $issues->create($_POST, $_FILES['image'] ?? null);
                break;
            case 'comment':
                $data = json_decode(file_get_contents("php://input"), true);
                echo $issues->addComment($_GET['id'], $data['comment']);
                break;
            case 'update_status':
                $data = json_decode(file_get_contents("php://input"), true);
                echo $issues->updateStatus($_GET['id'], $data['status']);
                break;
        }
    }
} elseif ($_SERVER['REQUEST_METHOD'] === 'GET') {
    if (isset($_GET['action'])) {
        switch($_GET['action']) {
            case 'all':
                $filters = [];
                if (isset($_GET['status'])) $filters['status'] = $_GET['status'];
                if (isset($_GET['category'])) $filters['category'] = $_GET['category'];
                echo $issues->getAll($filters);
                break;
            case 'my':
                echo $issues->getUserIssues();
                break;
            case 'single':
                echo $issues->getById($_GET['id']);
                break;
            case 'stats':
                echo $issues->getStats();
                break;
        }
    }
}
?>