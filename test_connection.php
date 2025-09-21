<?php
require_once 'config.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Database Connection Test</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">
                        <h3>Database Connection Test</h3>
                    </div>
                    <div class="card-body">
                        <?php
                        echo "<h4>Testing Database Connection...</h4>";
                        
                        // Test connection
                        $connectionSuccess = testConnection();
                        
                        if ($connectionSuccess) {
                            echo "<div class='mt-3'>";
                            echo "<a href='index.php' class='btn btn-success'>Go to Employee Management System</a>";
                            echo "</div>";
                        } else {
                            echo "<div class='mt-3'>";
                            echo "<h5>Steps to fix database issues:</h5>";
                            echo "<ol>";
                            echo "<li>Make sure XAMPP is running</li>";
                            echo "<li>Start Apache and MySQL services</li>";
                            echo "<li>Open phpMyAdmin (http://localhost/phpmyadmin)</li>";
                            echo "<li>Create a database named 'employee_db'</li>";
                            echo "<li>Refresh this page</li>";
                            echo "</ol>";
                            echo "</div>";
                        }
                        ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>