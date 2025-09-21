# Employee Management System

A modern, responsive web-based Employee Management System built with PHP, MySQL, Bootstrap 5, and JavaScript. This system provides a complete solution for managing employee records with a clean, intuitive interface.

## Features

### Core Functionality
- **Employee CRUD Operations**: Create, Read, Update, Delete employee records
- **Advanced Search**: Search employees by name, email, phone, or department
- **Pagination**: Efficient navigation through large employee datasets
- **Data Validation**: Both client-side and server-side validation
- **Responsive Design**: Works seamlessly on desktop, tablet, and mobile devices

### Dashboard & Analytics
- **Statistics Overview**: Total employees, departments, recent joinings
- **Department Summary**: Visual representation of employee distribution
- **Recent Activity Tracking**: Monitor new employee additions

### User Experience
- **Modern UI/UX**: Clean, professional interface with Bootstrap 5
- **Interactive Modals**: Smooth modal dialogs for adding/editing employees
- **Real-time Feedback**: Instant validation and success/error messages
- **Keyboard Shortcuts**: Quick actions with keyboard shortcuts
- **Print Support**: Print-friendly employee lists

### Security & Performance
- **SQL Injection Protection**: PDO prepared statements
- **Input Sanitization**: XSS prevention through proper data sanitization
- **Database Optimization**: Indexed fields for fast queries
- **Session Management**: Secure session handling
- **Error Handling**: Comprehensive error management

## Technology Stack

- **Backend**: PHP 7.4+ with PDO
- **Database**: MySQL 5.7+ / MariaDB 10.2+
- **Frontend**: HTML5, CSS3, JavaScript (ES6+)
- **Framework**: Bootstrap 5.3.0
- **Icons**: Font Awesome 6.4.0
- **Architecture**: MVC-inspired structure

## File Structure

```
employee_management/
├── config.php           # Database configuration & helper functions
├── Employee.php         # Employee model class with all operations
├── index.php            # Main application interface
├── style.css            # Custom CSS styles
├── script.js            # JavaScript functionality
├── database.sql         # Database schema & sample data
├── INSTALLATION.md      # Detailed setup instructions
└── README.md           # Project documentation (this file)
```

## Quick Start

### Prerequisites
- Web server (Apache/Nginx)
- PHP 7.4+
- MySQL 5.7+ or MariaDB 10.2+

### Installation
1. **Clone/Download** the project files to your web directory
2. **Import Database**: Run `database.sql` in phpMyAdmin or MySQL client
3. **Configure**: Update database credentials in `config.php` if needed
4. **Access**: Open `http://localhost/employee_management/` in your browser

### Sample Login
The system comes with 10 pre-loaded sample employees for immediate testing.

## Database