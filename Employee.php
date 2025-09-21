<?php
require_once 'config.php';

class Employee {
    private $pdo;
    
    public function __construct() {
        $this->pdo = getConnection();
    }
    
    // Create new employee
    public function create($data) {
        try {
            $sql = "INSERT INTO employees (name, email, phone, department, joining_date) 
                    VALUES (:name, :email, :phone, :department, :joining_date)";
            
            $stmt = $this->pdo->prepare($sql);
            
            return $stmt->execute([
                ':name' => sanitizeInput($data['name']),
                ':email' => sanitizeInput($data['email']),
                ':phone' => sanitizeInput($data['phone']),
                ':department' => sanitizeInput($data['department']),
                ':joining_date' => formatDate($data['joining_date'])
            ]);
        } catch (PDOException $e) {
            throw new Exception("Error creating employee: " . $e->getMessage());
        }
    }
    
    // Get all employees with optional search and pagination
    public function getAll($search = '', $limit = 10, $offset = 0) {
        try {
            $sql = "SELECT * FROM employees WHERE 
                    name LIKE :search OR 
                    email LIKE :search OR 
                    department LIKE :search OR 
                    phone LIKE :search 
                    ORDER BY id DESC 
                    LIMIT :limit OFFSET :offset";
            
            $stmt = $this->pdo->prepare($sql);
            $stmt->bindValue(':search', "%$search%", PDO::PARAM_STR);
            $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
            $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
            $stmt->execute();
            
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            throw new Exception("Error fetching employees: " . $e->getMessage());
        }
    }
    
    // Get employee by ID
    public function getById($id) {
        try {
            $sql = "SELECT * FROM employees WHERE id = :id";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([':id' => $id]);
            
            return $stmt->fetch();
        } catch (PDOException $e) {
            throw new Exception("Error fetching employee: " . $e->getMessage());
        }
    }
    
    // Update employee
    public function update($id, $data) {
        try {
            $sql = "UPDATE employees SET 
                    name = :name, 
                    email = :email, 
                    phone = :phone, 
                    department = :department, 
                    joining_date = :joining_date 
                    WHERE id = :id";
            
            $stmt = $this->pdo->prepare($sql);
            
            return $stmt->execute([
                ':id' => $id,
                ':name' => sanitizeInput($data['name']),
                ':email' => sanitizeInput($data['email']),
                ':phone' => sanitizeInput($data['phone']),
                ':department' => sanitizeInput($data['department']),
                ':joining_date' => formatDate($data['joining_date'])
            ]);
        } catch (PDOException $e) {
            throw new Exception("Error updating employee: " . $e->getMessage());
        }
    }
    
    // Delete employee
    public function delete($id) {
        try {
            $sql = "DELETE FROM employees WHERE id = :id";
            $stmt = $this->pdo->prepare($sql);
            
            return $stmt->execute([':id' => $id]);
        } catch (PDOException $e) {
            throw new Exception("Error deleting employee: " . $e->getMessage());
        }
    }
    
    // Get total count for pagination
    public function getTotalCount($search = '') {
        try {
            $sql = "SELECT COUNT(*) as total FROM employees WHERE 
                    name LIKE :search OR 
                    email LIKE :search OR 
                    department LIKE :search OR 
                    phone LIKE :search";
            
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([':search' => "%$search%"]);
            
            $result = $stmt->fetch();
            return $result['total'];
        } catch (PDOException $e) {
            throw new Exception("Error getting count: " . $e->getMessage());
        }
    }
    
    // Get departments for dropdown
    public function getDepartments() {
        try {
            $sql = "SELECT DISTINCT department FROM employees WHERE department != '' ORDER BY department";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute();
            
            return $stmt->fetchAll(PDO::FETCH_COLUMN);
        } catch (PDOException $e) {
            return [];
        }
    }
    
    // Check if email exists (for validation)
    public function emailExists($email, $excludeId = null) {
        try {
            $sql = "SELECT COUNT(*) FROM employees WHERE email = :email";
            if ($excludeId) {
                $sql .= " AND id != :id";
            }
            
            $stmt = $this->pdo->prepare($sql);
            $params = [':email' => $email];
            
            if ($excludeId) {
                $params[':id'] = $excludeId;
            }
            
            $stmt->execute($params);
            return $stmt->fetchColumn() > 0;
        } catch (PDOException $e) {
            return false;
        }
    }
    
    // Get employee statistics
    public function getStatistics() {
        try {
            $stats = [];
            
            // Total employees
            $stmt = $this->pdo->query("SELECT COUNT(*) as total FROM employees");
            $stats['total'] = $stmt->fetchColumn();
            
            // Department wise count
            $stmt = $this->pdo->query("SELECT department, COUNT(*) as count FROM employees GROUP BY department ORDER BY count DESC");
            $stats['departments'] = $stmt->fetchAll();
            
            // Recent joinings (last 30 days)
            $stmt = $this->pdo->query("SELECT COUNT(*) as recent FROM employees WHERE joining_date >= DATE_SUB(NOW(), INTERVAL 30 DAY)");
            $stats['recent_joinings'] = $stmt->fetchColumn();
            
            return $stats;
        } catch (PDOException $e) {
            return null;
        }
    }
}
?>