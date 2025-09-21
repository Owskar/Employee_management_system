<?php
// Database configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'employee_db');

// Create database connection
function getConnection() {
    try {
        $pdo = new PDO(
            "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4",
            DB_USER,
            DB_PASS,
            [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ]
        );
        return $pdo;
    } catch(PDOException $e) {
        die("Database connection failed: " . $e->getMessage());
    }
}

// Test database connection
function testConnection() {
    try {
        $pdo = getConnection();
        echo "<div class='alert alert-success'>Database connected successfully!</div>";
        
        // Check if table exists
        $stmt = $pdo->query("SHOW TABLES LIKE 'employees'");
        if ($stmt->rowCount() > 0) {
            echo "<div class='alert alert-info'>Employee table exists.</div>";
        } else {
            echo "<div class='alert alert-warning'>Employee table does not exist. Creating it now...</div>";
            createEmployeeTable($pdo);
        }
        return true;
    } catch(PDOException $e) {
        echo "<div class='alert alert-danger'>Database connection failed: " . $e->getMessage() . "</div>";
        return false;
    }
}

// Create employee table if it doesn't exist
function createEmployeeTable($pdo) {
    try {
        $sql = "CREATE TABLE IF NOT EXISTS employees (
            id INT AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(100) NOT NULL,
            email VARCHAR(100) UNIQUE NOT NULL,
            phone VARCHAR(20) NOT NULL,
            department VARCHAR(50) NOT NULL,
            joining_date DATE NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
        )";
        
        $pdo->exec($sql);
        echo "<div class='alert alert-success'>Employee table created successfully!</div>";
        
        // Insert sample data
        $sampleData = "INSERT IGNORE INTO employees (name, email, phone, department, joining_date) VALUES
            ('John Doe', 'john@example.com', '1234567890', 'IT', '2024-01-15'),
            ('Jane Smith', 'jane@example.com', '0987654321', 'HR', '2024-02-20'),
            ('Mike Johnson', 'mike@example.com', '5551234567', 'Finance', '2024-03-10')";
        
        $pdo->exec($sampleData);
        echo "<div class='alert alert-info'>Sample data inserted successfully!</div>";
        
    } catch(PDOException $e) {
        echo "<div class='alert alert-danger'>Error creating table: " . $e->getMessage() . "</div>";
    }
}

// Helper functions
function sanitizeInput($data) {
    return htmlspecialchars(strip_tags(trim($data)));
}

function validateEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

function validatePhone($phone) {
    return preg_match('/^[0-9+\-\s\(\)]{10,15}$/', $phone);
}

function formatDate($date) {
    return date('Y-m-d', strtotime($date));
}

function displayDate($date) {
    return date('M d, Y', strtotime($date));
}

// Error and success message handling
function setMessage($type, $message) {
    $_SESSION['message_type'] = $type;
    $_SESSION['message'] = $message;
}

function displayMessage() {
    if (isset($_SESSION['message'])) {
        $type = $_SESSION['message_type'];
        $message = $_SESSION['message'];
        $alertClass = ($type === 'success') ? 'alert-success' : 'alert-danger';
        
        echo "<div class='alert $alertClass alert-dismissible fade show' role='alert'>
                $message
                <button type='button' class='btn-close' data-bs-dismiss='alert'></button>
              </div>";
        
        unset($_SESSION['message']);
        unset($_SESSION['message_type']);
    }
}

// Start session
session_start();
?>