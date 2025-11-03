<?php
session_start();
if(isset($_SESSION['user'])) {
    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - User Management System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="style.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>
    <div class="container">
        <div class="row justify-content-center align-items-center min-vh-100">
            <div class="col-md-6 col-lg-5">
                <div class="card fade-in">
                    <div class="card-header">
                        <h2 class="mb-0">Welcome Back</h2>
                    </div>
                    <div class="card-body">
                        <form id="loginForm">
                            <div class="mb-4">
                                <label for="username" class="form-label">Username</label>
                                <input type="text" class="form-control" id="username" name="username" required 
                                       placeholder="Enter your username">
                            </div>
                            <div class="mb-4">
                                <label for="password" class="form-label">Password</label>
                                <input type="password" class="form-control" id="password" name="password" required 
                                       placeholder="Enter your password">
                            </div>
                            <button type="submit" class="btn btn-primary w-100 py-3 mb-3">
                                <span class="login-text">Sign In</span>
                                <span class="loading-spinner d-none"></span>
                            </button>
                        </form>
                        <div class="text-center">
                                <a href="register.php" class="fw-bold">Create Account here</a>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.getElementById('loginForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const submitBtn = this.querySelector('button[type="submit"]');
            const loginText = submitBtn.querySelector('.login-text');
            const spinner = submitBtn.querySelector('.loading-spinner');
            
            // Show loading state
            loginText.classList.add('d-none');
            spinner.classList.remove('d-none');
            submitBtn.disabled = true;

            const formData = {
                action: 'login',
                username: document.getElementById('username').value,
                password: document.getElementById('password').value
            };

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
                        title: 'Welcome!',
                        text: data.message,
                        timer: 1500,
                        showConfirmButton: false,
                        background: 'var(--light)',
                        color: 'var(--dark)'
                    }).then(() => {
                        window.location.href = 'index.php';
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Login Failed',
                        text: data.message,
                        background: 'var(--light)',
                        color: 'var(--dark)'
                    });
                }
            })
            .catch(error => {
                Swal.fire({
                    icon: 'error',
                    title: 'Error!',
                    text: 'An error occurred during login',
                    background: 'var(--light)',
                    color: 'var(--dark)'
                });
            })
            .finally(() => {
                // Reset loading state
                loginText.classList.remove('d-none');
                spinner.classList.add('d-none');
                submitBtn.disabled = false;
            });
        });
    </script>
</body>
</html>