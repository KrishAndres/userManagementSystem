<?php
session_start();
if(!isset($_SESSION['user']) || !$_SESSION['user']['is_admin']) {
    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Users - User Management System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="style.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>
    <!-- Top Navigation Bar -->
    <nav class="navbar navbar-expand-lg navbar-custom fixed-top">
        <div class="container">
            <!-- System Title -->
            <a class="navbar-brand-custom" href="index.php">
                <i class=""></i>UserManagement
            </a>
            
            <!-- Mobile Toggle Button -->
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMain">
                <span class="navbar-toggler-icon">
                    <i class="fas fa-bars"></i>
                </span>
            </button>
            
            <!-- Navigation Links -->
            <div class="collapse navbar-collapse" id="navbarMain">
                <ul class="navbar-nav ms-auto align-items-center">
                    <!-- Welcome Message -->
                    <li class="nav-item">
                        <span class="welcome-text">
                            <i class=""></i>
                            Welcome, <?php echo htmlspecialchars($_SESSION['user']['username']); ?>
                        </span>
                    </li>
                    
                    <!-- Dashboard Link -->
                    <li class="nav-item">
                        <a class="nav-link" href="index.php">
                            <i class=""></i>Dashboard
                        </a>
                    </li>
                    
                    <!-- Manage Users Link (Active) -->
                    <li class="nav-item">
                        <a class="nav-link active" href="all_users.php">
                            <i class=""></i>Manage Users
                        </a>
                    </li>
                    
                    <!-- Logout Button -->
                    <li class="nav-item">
                        <a class="nav-link btn btn-outline-primary btn-sm" href="logout.php">
                            <i class="fas fa-sign-out-alt me-1"></i>LOGOUT
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="main-content">
        <div class="container mt-4">
            <div class="row">
                <div class="col-12">
                    <!-- Page Header -->
                    <div class="d-flex justify-content-between align-items-center mb-4 fade-in">
                        <div>
                            <h2 class="mb-1">User Management</h2>
                        </div>
                        <button class="btn btn-primary btn-lg" data-bs-toggle="modal" data-bs-target="#addUserModal">
                            <i class="fas fa-plus me-2"></i>Add New User
                        </button>
                    </div>

                    <!-- Users Table Card -->
                    <div class="card fade-in">
                        <div class="card-body">
                            <!-- Search Box -->
                            <div class="search-container mb-4">
                                <input type="text" class="form-control" id="searchInput" placeholder="Search users by name, username, or role...">
                            </div>

                            <!-- Users Table -->
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead>
                                        <tr>
                                            <th>ID</th>
                                            <th>Username</th>
                                            <th>Full Name</th>
                                            <th>Role</th>
                                            <th>Date Added</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                    <tbody id="usersTable">
                                        <tr>
                                            <td colspan="6" class="text-center py-4">
                                                <div class="loading-spinner mx-auto mb-2"></div>
                                                <p class="text-muted mb-0">Loading users...</p>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Add User Modal -->
    <div class="modal fade" id="addUserModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Add New User</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form id="addUserForm">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="newUsername" class="form-label">Username *</label>
                                <input type="text" class="form-control" id="newUsername" name="username" required 
                                       placeholder="Enter unique username">
                                <div class="form-text">Username must be unique</div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="newFirstname" class="form-label">First Name *</label>
                                <input type="text" class="form-control" id="newFirstname" name="firstname" required 
                                       placeholder="Enter first name">
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="newLastname" class="form-label">Last Name *</label>
                                <input type="text" class="form-control" id="newLastname" name="lastname" required 
                                       placeholder="Enter last name">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="newPassword" class="form-label">Password *</label>
                                <input type="password" class="form-control" id="newPassword" name="password" required 
                                       placeholder="At least 8 characters">
                                <div class="form-text">Minimum 8 characters required</div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="newConfirmPassword" class="form-label">Confirm Password *</label>
                                <input type="password" class="form-control" id="newConfirmPassword" name="confirm_password" required 
                                       placeholder="Re-enter password">
                            </div>
                            <div class="col-md-6 mb-3">
                                <div class="alert alert-info mt-4">
                                    <small>
                                        <i class="fas fa-info-circle me-1"></i>
                                        <strong>Note:</strong> All new users will be created as regular users. 
                                        Only one administrator account is allowed in the system.
                                    </small>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-primary" onclick="addUser()">
                        <span class="add-user-text">Add User</span>
                        <span class="loading-spinner d-none"></span>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Load users on page load
        document.addEventListener('DOMContentLoaded', function() {
            loadUsers();
            
            // Add search functionality
            document.getElementById('searchInput').addEventListener('input', function() {
                const searchTerm = this.value.toLowerCase();
                const rows = document.querySelectorAll('#usersTable tr');
                let hasResults = false;
                
                rows.forEach(row => {
                    if (row.querySelector('td')) { // Skip loading row
                        const text = row.textContent.toLowerCase();
                        const isVisible = text.includes(searchTerm);
                        row.style.display = isVisible ? '' : 'none';
                        if (isVisible) hasResults = true;
                    }
                });

                // Show no results message
                const noResultsRow = document.getElementById('noResults');
                if (noResultsRow) noResultsRow.remove();

                if (!hasResults && searchTerm) {
                    const tbody = document.getElementById('usersTable');
                    const row = document.createElement('tr');
                    row.id = 'noResults';
                    row.innerHTML = `
                        <td colspan="6" class="text-center py-4">
                            <i class="fas fa-search fa-2x text-muted mb-3"></i>
                            <p class="text-muted mb-0">No users found matching "${searchTerm}"</p>
                        </td>
                    `;
                    tbody.appendChild(row);
                }
            });
        });

        function loadUsers() {
            fetch('api.php?action=get_users')
                .then(response => response.json())
                .then(data => {
                    const tableBody = document.getElementById('usersTable');
                    tableBody.innerHTML = '';
                    
                    if(data.success && data.users.length > 0) {
                        data.users.forEach(user => {
                            const row = document.createElement('tr');
                            row.className = 'fade-in';
                            row.innerHTML = `
                                <td>${user.id}</td>
                                <td><strong>${user.username}</strong></td>
                                <td>${user.firstname} ${user.lastname}</td>
                                <td>
                                    ${user.is_admin ? 
                                        '<span class="badge-admin"><i class="fas fa-crown me-1"></i>Administrator</span>' : 
                                        '<span class="badge-user"><i class="fas fa-user me-1"></i>Standard User</span>'
                                    }
                                </td>
                                <td>${new Date(user.date_added).toLocaleDateString('en-US', {
                                    year: 'numeric',
                                    month: 'long',
                                    day: 'numeric',
                                    hour: '2-digit',
                                    minute: '2-digit'
                                })}</td>
                                <td>
                                    <span class="status-indicator status-active"></span>
                                    Active
                                </td>
                            `;
                            tableBody.appendChild(row);
                        });
                    } else {
                        tableBody.innerHTML = `
                            <tr>
                                <td colspan="6" class="text-center py-4">
                                    <i class="fas fa-users fa-2x text-muted mb-3"></i>
                                    <p class="text-muted mb-0">No users found in the system</p>
                                </td>
                            </tr>
                        `;
                    }
                })
                .catch(error => {
                    const tableBody = document.getElementById('usersTable');
                    tableBody.innerHTML = `
                        <tr>
                            <td colspan="6" class="text-center py-4 text-danger">
                                <i class="fas fa-exclamation-triangle fa-2x mb-3"></i>
                                <p class="mb-0">Error loading users. Please try again.</p>
                            </td>
                        </tr>
                    `;
                });
        }

        function addUser() {
            const submitBtn = document.querySelector('#addUserModal .btn-primary');
            const addUserText = submitBtn.querySelector('.add-user-text');
            const spinner = submitBtn.querySelector('.loading-spinner');

            // Show loading state
            addUserText.classList.add('d-none');
            spinner.classList.remove('d-none');
            submitBtn.disabled = true;

            const formData = {
                action: 'register',
                username: document.getElementById('newUsername').value,
                firstname: document.getElementById('newFirstname').value,
                lastname: document.getElementById('newLastname').value,
                password: document.getElementById('newPassword').value,
                confirm_password: document.getElementById('newConfirmPassword').value
                // Removed is_admin field - all new users will be regular users
            };

            // Validation
            if(!formData.username || !formData.firstname || !formData.lastname || !formData.password || !formData.confirm_password) {
                Swal.fire({
                    icon: 'error',
                    title: 'Missing Information',
                    text: 'All fields are required',
                    background: 'var(--light)',
                    color: 'var(--dark)'
                });
                resetButtonState();
                return;
            }

            if(formData.password.length < 8) {
                Swal.fire({
                    icon: 'error',
                    title: 'Weak Password',
                    text: 'Password must be at least 8 characters',
                    background: 'var(--light)',
                    color: 'var(--dark)'
                });
                resetButtonState();
                return;
            }

            if(formData.password !== formData.confirm_password) {
                Swal.fire({
                    icon: 'error',
                    title: 'Password Mismatch',
                    text: 'Passwords do not match',
                    background: 'var(--light)',
                    color: 'var(--dark)'
                });
                resetButtonState();
                return;
            }

            fetch('api.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify(formData)
            })
            .then(response => response.json())
            .then(data => {
                if(data.success) {
                    Swal.fire({
                        icon: 'success',
                        title: 'User Added!',
                        text: data.message,
                        timer: 1500,
                        showConfirmButton: false,
                        background: 'var(--light)',
                        color: 'var(--dark)'
                    }).then(() => {
                        // Close modal and reset form
                        const modal = bootstrap.Modal.getInstance(document.getElementById('addUserModal'));
                        modal.hide();
                        document.getElementById('addUserForm').reset();
                        loadUsers(); // Refresh the user list
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Failed to Add User',
                        text: data.message,
                        background: 'var(--light)',
                        color: 'var(--dark)'
                    });
                }
            })
            .catch(error => {
                Swal.fire({
                    icon: 'error',
                    title: 'Network Error',
                    text: 'An error occurred while adding user',
                    background: 'var(--light)',
                    color: 'var(--dark)'
                });
            })
            .finally(() => {
                resetButtonState();
            });

            function resetButtonState() {
                addUserText.classList.remove('d-none');
                spinner.classList.add('d-none');
                submitBtn.disabled = false;
            }
        }

        // Reset form when modal is closed
        document.getElementById('addUserModal').addEventListener('hidden.bs.modal', function () {
            document.getElementById('addUserForm').reset();
            const submitBtn = this.querySelector('.btn-primary');
            const addUserText = submitBtn.querySelector('.add-user-text');
            const spinner = submitBtn.querySelector('.loading-spinner');
            
            addUserText.classList.remove('d-none');
            spinner.classList.add('d-none');
            submitBtn.disabled = false;
        });
    </script>
</body>
</html>