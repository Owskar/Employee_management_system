<?php
require_once 'config.php';
require_once 'Employee.php';

$employee = new Employee();

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        if (isset($_POST['action'])) {
            switch ($_POST['action']) {
                case 'create':
                    // Validate input
                    $errors = [];
                    
                    if (empty($_POST['name'])) {
                        $errors[] = "Name is required";
                    }
                    
                    if (empty($_POST['email']) || !validateEmail($_POST['email'])) {
                        $errors[] = "Valid email is required";
                    } elseif ($employee->emailExists($_POST['email'])) {
                        $errors[] = "Email already exists";
                    }
                    
                    if (empty($_POST['phone']) || !validatePhone($_POST['phone'])) {
                        $errors[] = "Valid phone number is required";
                    }
                    
                    if (empty($_POST['department'])) {
                        $errors[] = "Department is required";
                    }
                    
                    if (empty($_POST['joining_date'])) {
                        $errors[] = "Joining date is required";
                    }
                    
                    if (empty($errors)) {
                        if ($employee->create($_POST)) {
                            setMessage('success', 'Employee added successfully!');
                        } else {
                            setMessage('error', 'Error adding employee');
                        }
                    } else {
                        setMessage('error', implode('<br>', $errors));
                    }
                    break;
                    
                case 'update':
                    $errors = [];
                    $id = $_POST['id'];
                    
                    if (empty($_POST['name'])) {
                        $errors[] = "Name is required";
                    }
                    
                    if (empty($_POST['email']) || !validateEmail($_POST['email'])) {
                        $errors[] = "Valid email is required";
                    } elseif ($employee->emailExists($_POST['email'], $id)) {
                        $errors[] = "Email already exists";
                    }
                    
                    if (empty($_POST['phone']) || !validatePhone($_POST['phone'])) {
                        $errors[] = "Valid phone number is required";
                    }
                    
                    if (empty($_POST['department'])) {
                        $errors[] = "Department is required";
                    }
                    
                    if (empty($_POST['joining_date'])) {
                        $errors[] = "Joining date is required";
                    }
                    
                    if (empty($errors)) {
                        if ($employee->update($id, $_POST)) {
                            setMessage('success', 'Employee updated successfully!');
                        } else {
                            setMessage('error', 'Error updating employee');
                        }
                    } else {
                        setMessage('error', implode('<br>', $errors));
                    }
                    break;
                    
                case 'delete':
                    $id = $_POST['id'];
                    if ($employee->delete($id)) {
                        setMessage('success', 'Employee deleted successfully!');
                    } else {
                        setMessage('error', 'Error deleting employee');
                    }
                    break;
            }
        }
        
        header('Location: index.php');
        exit();
    } catch (Exception $e) {
        setMessage('error', $e->getMessage());
    }
}

// Get search and pagination parameters
$search = $_GET['search'] ?? '';
$page = max(1, intval($_GET['page'] ?? 1));
$limit = 10;
$offset = ($page - 1) * $limit;

// Get employees and pagination info
$employees = $employee->getAll($search, $limit, $offset);
$totalEmployees = $employee->getTotalCount($search);
$totalPages = ceil($totalEmployees / $limit);

// Get statistics
$stats = $employee->getStatistics();
$departments = $employee->getDepartments();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employee Management System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="style.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <i class="fas fa-users me-2"></i>
                Employee Management System
            </a>
        </div>
    </nav>

    <div class="container mt-4">
        <?php displayMessage(); ?>

        <!-- Statistics Dashboard -->
        <?php if ($stats): ?>
        <div class="row mb-4">
            <div class="col-md-3">
                <div class="card bg-primary text-white">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h4><?php echo $stats['total']; ?></h4>
                                <p class="card-text">Total Employees</p>
                            </div>
                            <i class="fas fa-users fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card bg-success text-white">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h4><?php echo count($stats['departments']); ?></h4>
                                <p class="card-text">Departments</p>
                            </div>
                            <i class="fas fa-building fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card bg-info text-white">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h4><?php echo $stats['recent_joinings']; ?></h4>
                                <p class="card-text">Recent Joinings</p>
                            </div>
                            <i class="fas fa-user-plus fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card bg-warning text-white">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h4><?php echo $totalPages; ?></h4>
                                <p class="card-text">Total Pages</p>
                            </div>
                            <i class="fas fa-file-alt fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php endif; ?>

        <!-- Search and Add Employee -->
        <div class="row mb-4">
            <div class="col-md-8">
                <form method="GET" class="d-flex">
                    <input type="text" name="search" class="form-control" 
                           placeholder="Search by name, email, phone or department..." 
                           value="<?php echo htmlspecialchars($search); ?>">
                    <button class="btn btn-outline-primary ms-2" type="submit">
                        <i class="fas fa-search"></i>
                    </button>
                </form>
            </div>
            <div class="col-md-4 text-end">
                <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#addEmployeeModal">
                    <i class="fas fa-plus"></i> Add Employee
                </button>
            </div>
        </div>

        <!-- Employees Table -->
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-list"></i> Employees List
                    <?php if ($search): ?>
                        <span class="badge bg-secondary">Search: "<?php echo htmlspecialchars($search); ?>"</span>
                    <?php endif; ?>
                </h5>
            </div>
            <div class="card-body">
                <?php if (count($employees) > 0): ?>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead class="table-dark">
                            <tr>
                                <th>#</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Phone</th>
                                <th>Department</th>
                                <th>Joining Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($employees as $emp): ?>
                            <tr>
                                <td><?php echo $emp['id']; ?></td>
                                <td>
                                    <i class="fas fa-user-circle me-2 text-primary"></i>
                                    <?php echo htmlspecialchars($emp['name']); ?>
                                </td>
                                <td>
                                    <i class="fas fa-envelope me-2 text-info"></i>
                                    <?php echo htmlspecialchars($emp['email']); ?>
                                </td>
                                <td>
                                    <i class="fas fa-phone me-2 text-success"></i>
                                    <?php echo htmlspecialchars($emp['phone']); ?>
                                </td>
                                <td>
                                    <span class="badge bg-secondary">
                                        <?php echo htmlspecialchars($emp['department']); ?>
                                    </span>
                                </td>
                                <td>
                                    <i class="fas fa-calendar me-2 text-warning"></i>
                                    <?php echo displayDate($emp['joining_date']); ?>
                                </td>
                                <td>
                                    <button class="btn btn-sm btn-outline-primary me-1" 
                                            onclick="editEmployee(<?php echo htmlspecialchars(json_encode($emp)); ?>)">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button class="btn btn-sm btn-outline-danger" 
                                            onclick="deleteEmployee(<?php echo $emp['id']; ?>, '<?php echo htmlspecialchars($emp['name']); ?>')">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <?php if ($totalPages > 1): ?>
                <nav>
                    <ul class="pagination justify-content-center">
                        <li class="page-item <?php echo ($page <= 1) ? 'disabled' : ''; ?>">
                            <a class="page-link" href="?page=<?php echo $page-1; ?>&search=<?php echo urlencode($search); ?>">Previous</a>
                        </li>
                        
                        <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                        <li class="page-item <?php echo ($i == $page) ? 'active' : ''; ?>">
                            <a class="page-link" href="?page=<?php echo $i; ?>&search=<?php echo urlencode($search); ?>"><?php echo $i; ?></a>
                        </li>
                        <?php endfor; ?>
                        
                        <li class="page-item <?php echo ($page >= $totalPages) ? 'disabled' : ''; ?>">
                            <a class="page-link" href="?page=<?php echo $page+1; ?>&search=<?php echo urlencode($search); ?>">Next</a>
                        </li>
                    </ul>
                </nav>
                <?php endif; ?>

                <?php else: ?>
                <div class="text-center py-4">
                    <i class="fas fa-users fa-3x text-muted mb-3"></i>
                    <h5 class="text-muted">No employees found</h5>
                    <?php if ($search): ?>
                        <p>Try adjusting your search criteria or <a href="index.php">view all employees</a></p>
                    <?php endif; ?>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Add Employee Modal -->
    <div class="modal fade" id="addEmployeeModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="fas fa-user-plus me-2"></i>Add New Employee
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST">
                    <div class="modal-body">
                        <input type="hidden" name="action" value="create">
                        
                        <div class="mb-3">
                            <label for="name" class="form-label">Name *</label>
                            <input type="text" class="form-control" id="name" name="name" required>
                        </div>
                        
                        <div class="mb-3">
                            <label for="email" class="form-label">Email *</label>
                            <input type="email" class="form-control" id="email" name="email" required>
                        </div>
                        
                        <div class="mb-3">
                            <label for="phone" class="form-label">Phone *</label>
                            <input type="tel" class="form-control" id="phone" name="phone" required>
                        </div>
                        
                        <div class="mb-3">
                            <label for="department" class="form-label">Department *</label>
                            <input type="text" class="form-control" id="department" name="department" list="departments" required>
                            <datalist id="departments">
                                <?php foreach ($departments as $dept): ?>
                                <option value="<?php echo htmlspecialchars($dept); ?>">
                                <?php endforeach; ?>
                            </datalist>
                        </div>
                        
                        <div class="mb-3">
                            <label for="joining_date" class="form-label">Joining Date *</label>
                            <input type="date" class="form-control" id="joining_date" name="joining_date" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-success">Add Employee</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Edit Employee Modal -->
    <div class="modal fade" id="editEmployeeModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="fas fa-user-edit me-2"></i>Edit Employee
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST">
                    <div class="modal-body">
                        <input type="hidden" name="action" value="update">
                        <input type="hidden" name="id" id="edit_id">
                        
                        <div class="mb-3">
                            <label for="edit_name" class="form-label">Name *</label>
                            <input type="text" class="form-control" id="edit_name" name="name" required>
                        </div>
                        
                        <div class="mb-3">
                            <label for="edit_email" class="form-label">Email *</label>
                            <input type="email" class="form-control" id="edit_email" name="email" required>
                        </div>
                        
                        <div class="mb-3">
                            <label for="edit_phone" class="form-label">Phone *</label>
                            <input type="tel" class="form-control" id="edit_phone" name="phone" required>
                        </div>
                        
                        <div class="mb-3">
                            <label for="edit_department" class="form-label">Department *</label>
                            <input type="text" class="form-control" id="edit_department" name="department" list="departments" required>
                        </div>
                        
                        <div class="mb-3">
                            <label for="edit_joining_date" class="form-label">Joining Date *</label>
                            <input type="date" class="form-control" id="edit_joining_date" name="joining_date" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Update Employee</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <div class="modal fade" id="deleteModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title text-danger">
                        <i class="fas fa-exclamation-triangle me-2"></i>Confirm Delete
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p>Are you sure you want to delete employee <strong id="delete_name"></strong>?</p>
                    <p class="text-muted">This action cannot be undone.</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <form method="POST" style="display: inline;">
                        <input type="hidden" name="action" value="delete">
                        <input type="hidden" name="id" id="delete_id">
                        <button type="submit" class="btn btn-danger">Delete</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="script.js"></script>
</body>
</html>