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
                ':name'        => sanitizeInput($data['name']),
                ':email'       => sanitizeInput($data['email']),
                ':phone'       => sanitizeInput($data['phone']),
                ':department'  => sanitizeInput($data['department']),
                ':joining_date'=> formatDate($data['joining_date'])
            ]);
        } catch (PDOException $e) {
            throw new Exception("Error creating employee: " . $e->getMessage());
        }
    }
    
    // Get all employees with optional search and pagination
    public function getAll($search = '', $limit = 10, $offset = 0) {
        try {
            if (empty($search)) {
                // No search - simple query
                $sql = "SELECT * FROM employees ORDER BY id DESC LIMIT :limit OFFSET :offset";
                $stmt = $this->pdo->prepare($sql);
                $stmt->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
                $stmt->bindValue(':offset', (int)$offset, PDO::PARAM_INT);
            } else {
                // With search
                $sql = "SELECT * FROM employees 
                        WHERE name LIKE :search1 
                           OR email LIKE :search2 
                           OR department LIKE :search3 
                           OR phone LIKE :search4
                        ORDER BY id DESC 
                        LIMIT :limit OFFSET :offset";
                
                $stmt = $this->pdo->prepare($sql);
                $searchParam = "%$search%";
                
                $stmt->bindValue(':search1', $searchParam, PDO::PARAM_STR);
                $stmt->bindValue(':search2', $searchParam, PDO::PARAM_STR);
                $stmt->bindValue(':search3', $searchParam, PDO::PARAM_STR);
                $stmt->bindValue(':search4', $searchParam, PDO::PARAM_STR);
                $stmt->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
                $stmt->bindValue(':offset', (int)$offset, PDO::PARAM_INT);
            }
            
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            throw new Exception("Error fetching employees: " . $e->getMessage());
        }
    }
    
    // Get employee by ID
    public function getById($id) {
        try {
            $sql = "SELECT * FROM employees WHERE id = :id";
            $stmt = $this->pdo->prepare($sql);
            $stmt->bindValue(':id', (int)$id, PDO::PARAM_INT);
            $stmt->execute();
            
            return $stmt->fetch(PDO::FETCH_ASSOC);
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
                ':name'        => sanitizeInput($data['name']),
                ':email'       => sanitizeInput($data['email']),
                ':phone'       => sanitizeInput($data['phone']),
                ':department'  => sanitizeInput($data['department']),
                ':joining_date'=> formatDate($data['joining_date']),
                ':id'          => (int)$id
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
            $stmt->bindValue(':id', (int)$id, PDO::PARAM_INT);
            return $stmt->execute();
        } catch (PDOException $e) {
            throw new Exception("Error deleting employee: " . $e->getMessage());
        }
    }
    
    // Get total count for pagination
    public function getTotalCount($search = '') {
        try {
            if (empty($search)) {
                $sql = "SELECT COUNT(*) as total FROM employees";
                $stmt = $this->pdo->prepare($sql);
            } else {
                $sql = "SELECT COUNT(*) as total 
                        FROM employees 
                        WHERE name LIKE :search1 
                           OR email LIKE :search2 
                           OR department LIKE :search3 
                           OR phone LIKE :search4";
                
                $stmt = $this->pdo->prepare($sql);
                $searchParam = "%$search%";
                $stmt->bindValue(':search1', $searchParam, PDO::PARAM_STR);
                $stmt->bindValue(':search2', $searchParam, PDO::PARAM_STR);
                $stmt->bindValue(':search3', $searchParam, PDO::PARAM_STR);
                $stmt->bindValue(':search4', $searchParam, PDO::PARAM_STR);
            }
            
            $stmt->execute();
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            return $result['total'];
        } catch (PDOException $e) {
            throw new Exception("Error getting count: " . $e->getMessage());
        }
    }
    
    // Get departments for dropdown
    public function getDepartments() {
        try {
            $sql = "SELECT DISTINCT department 
                    FROM employees 
                    WHERE department != '' 
                    ORDER BY department";
            
            $stmt = $this->pdo->query($sql);
            return $stmt->fetchAll(PDO::FETCH_COLUMN);
        } catch (PDOException $e) {
            return [];
        }
    }
    
    // Check if email exists (for validation)
    public function emailExists($email, $excludeId = null) {
        try {
            if ($excludeId) {
                $sql = "SELECT COUNT(*) FROM employees WHERE email = :email AND id != :id";
                $stmt = $this->pdo->prepare($sql);
                $stmt->execute([
                    ':email' => $email,
                    ':id'    => (int)$excludeId
                ]);
            } else {
                $sql = "SELECT COUNT(*) FROM employees WHERE email = :email";
                $stmt = $this->pdo->prepare($sql);
                $stmt->execute([':email' => $email]);
            }
            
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
            $stmt = $this->pdo->query("SELECT COUNT(*) FROM employees");
            $stats['total'] = $stmt->fetchColumn();
            
            // Department wise count
            $stmt = $this->pdo->query("SELECT department, COUNT(*) as count 
                                       FROM employees 
                                       GROUP BY department 
                                       ORDER BY count DESC");
            $stats['departments'] = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            // Recent joinings (last 30 days)
            $stmt = $this->pdo->query("SELECT COUNT(*) 
                                       FROM employees 
                                       WHERE joining_date >= DATE_SUB(NOW(), INTERVAL 30 DAY)");
            $stats['recent_joinings'] = $stmt->fetchColumn();
            
            return $stats;
        } catch (PDOException $e) {
            return null;
        }
    }
}
?>