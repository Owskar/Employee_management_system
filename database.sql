-- Employee Management System Database Setup
-- Run this SQL file to create the database and table structure

-- Create database if it doesn't exist
CREATE DATABASE IF NOT EXISTS employee_db CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;

-- Use the database
USE employee_db;

-- Drop table if exists (for fresh installation)
DROP TABLE IF EXISTS employees;

-- Create employees table with optimized structure
CREATE TABLE employees (
    id INT(11) NOT NULL AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    phone VARCHAR(15) NOT NULL,
    department VARCHAR(50) NOT NULL,
    joining_date DATE NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    INDEX idx_name (name),
    INDEX idx_email (email),
    INDEX idx_department (department),
    INDEX idx_joining_date (joining_date)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Insert sample data for testing
INSERT INTO employees (name, email, phone, department, joining_date) VALUES
('John Smith', 'john.smith@company.com', '+1-555-0101', 'IT', '2023-01-15'),
('Sarah Johnson', 'sarah.johnson@company.com', '+1-555-0102', 'HR', '2023-02-20'),
('Michael Brown', 'michael.brown@company.com', '+1-555-0103', 'Finance', '2023-03-10'),
('Emily Davis', 'emily.davis@company.com', '+1-555-0104', 'Marketing', '2023-04-05'),
('Robert Wilson', 'robert.wilson@company.com', '+1-555-0105', 'IT', '2023-05-12'),
('Lisa Anderson', 'lisa.anderson@company.com', '+1-555-0106', 'Sales', '2023-06-18'),
('David Thompson', 'david.thompson@company.com', '+1-555-0107', 'Operations', '2023-07-22'),
('Jennifer Garcia', 'jennifer.garcia@company.com', '+1-555-0108', 'HR', '2023-08-30'),
('Christopher Lee', 'christopher.lee@company.com', '+1-555-0109', 'Finance', '2023-09-14'),
('Amanda Martinez', 'amanda.martinez@company.com', '+1-555-0110', 'Marketing', '2023-10-08');

-- Create a view for employee statistics (optional)
CREATE OR REPLACE VIEW employee_statistics AS
SELECT 
    COUNT(*) as total_employees,
    COUNT(DISTINCT department) as total_departments,
    COUNT(CASE WHEN joining_date >= DATE_SUB(NOW(), INTERVAL 30 DAY) THEN 1 END) as recent_joinings,
    COUNT(CASE WHEN joining_date >= DATE_SUB(NOW(), INTERVAL 365 DAY) THEN 1 END) as yearly_joinings
FROM employees;

-- Create a view for department-wise employee count
CREATE OR REPLACE VIEW department_summary AS
SELECT 
    department,
    COUNT(*) as employee_count,
    MIN(joining_date) as first_joining,
    MAX(joining_date) as latest_joining
FROM employees 
GROUP BY department 
ORDER BY employee_count DESC;

-- Display success message
SELECT 'Database and tables created successfully!' as Status;