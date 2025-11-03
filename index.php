<?php
session_start();
if(!isset($_SESSION['user'])) {
    header('Location: login.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - User Management System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="style.css" rel="stylesheet">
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
                    
                    <!-- Manage Users Link (Admin Only) -->
                    <?php if($_SESSION['user']['is_admin']): ?>
                    <li class="nav-item">
                        <a class="nav-link" href="all_users.php">
                            <i class=""></i>Manage Users
                        </a>
                    </li>
                    <?php endif; ?>
                    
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
        <div class="container mt-5">
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <div class="dashboard-card fade-in">
                        <h1 class="text-center">Hello there, <?php echo htmlspecialchars($_SESSION['user']['username']); ?>!</h1>                        
                        <!-- Profile Information - Landscape Layout -->
                        <div class="welcome-message mt-4">
                            <h4 class="text-center mb-4">
                                <i class="fas fa-user-circle me-2"></i>Profile Information
                            </h4>
                            
                            <div class="profile-landscape">
                                <!-- Left Column -->
                                <div class="profile-section">
                                    <div class="profile-info-grid">
                                        <div class="profile-item">
                                            <strong>Name:</strong>
                                            <span><?php echo htmlspecialchars($_SESSION['user']['firstname'] . ' ' . $_SESSION['user']['lastname']); ?></span>
                                        </div>
                                        <div class="profile-item">
                                            <strong>Username:</strong>
                                            <span><?php echo htmlspecialchars($_SESSION['user']['username']); ?></span>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- Right Column -->
                                <div class="profile-section">
                                    <div class="profile-info-grid">
                                        <div class="profile-item">
                                            <strong>Role:</strong>
                                            <span>
                                                <?php if($_SESSION['user']['is_admin']): ?>
                                                    <span class="badge-admin">Administrator</span>
                                                <?php else: ?>
                                                    <span class="badge-user">Standard User</span>
                                                <?php endif; ?>
                                            </span>
                                        </div>
                                        <div class="profile-item">
                                            <strong>Login Time:</strong>
                                            <span><?php echo date('F j, Y, g:i a'); ?></span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Action Buttons - Horizontal Layout -->
                        <div class="action-buttons-horizontal mt-5">
                            <?php if($_SESSION['user']['is_admin']): ?>
                                <a href="all_users.php" class="btn btn-success btn-lg">
                                    <i class=""></i>MANAGE USERS
                                </a>
                            <?php endif; ?>
                            <a href="logout.php" class="btn btn-outline-light btn-lg">
                                <i class="fas fa-sign-out-alt me-2"></i>LOGOUT
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>