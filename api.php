<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE');
header('Access-Control-Allow-Headers: Content-Type');

require_once 'config.php';

$response = ['success' => false, 'message' => ''];

try {
    $pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME, DB_USER, DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $method = $_SERVER['REQUEST_METHOD'];

    switch($method) {
        case 'GET':
            if(isset($_GET['action'])) {
                switch($_GET['action']) {
                    case 'get_users':
                        $stmt = $pdo->prepare("SELECT id, username, firstname, lastname, is_admin, date_added FROM users");
                        $stmt->execute();
                        $users = $stmt->fetchAll(PDO::FETCH_ASSOC);
                        $response = ['success' => true, 'users' => $users];
                        break;
                    
                    case 'check_username':
                        if(isset($_GET['username'])) {
                            $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ?");
                            $stmt->execute([$_GET['username']]);
                            $response = ['success' => true, 'exists' => $stmt->rowCount() > 0];
                        }
                        break;
                }
            }
            break;

        case 'POST':
            $input = json_decode(file_get_contents('php://input'), true);
            
            if(isset($input['action'])) {
                switch($input['action']) {
                    case 'register':
                        if(empty($input['username']) || empty($input['firstname']) || empty($input['lastname']) || empty($input['password'])) {
                            $response['message'] = 'All fields are required';
                            break;
                        }
                        
                        if(strlen($input['password']) < 8) {
                            $response['message'] = 'Password must be at least 8 characters';
                            break;
                        }
                        
                        if($input['password'] !== $input['confirm_password']) {
                            $response['message'] = 'Passwords do not match';
                            break;
                        }
                        
                        $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ?");
                        $stmt->execute([$input['username']]);
                        if($stmt->rowCount() > 0) {
                            $response['message'] = 'Username already exists';
                            break;
                        }
                        
                        $hashedPassword = password_hash($input['password'], PASSWORD_DEFAULT);
                        
                        // FORCE all new users to be regular users (is_admin = 0)
                        // Remove any is_admin field from the input to prevent privilege escalation
                        $isAdmin = 0;
                        
                        $stmt = $pdo->prepare("INSERT INTO users (username, firstname, lastname, password, is_admin) VALUES (?, ?, ?, ?, ?)");
                        $stmt->execute([$input['username'], $input['firstname'], $input['lastname'], $hashedPassword, $isAdmin]);
                        
                        $response = ['success' => true, 'message' => 'User registered successfully'];
                        break;
                    
                    case 'login':
                        if(empty($input['username']) || empty($input['password'])) {
                            $response['message'] = 'Username and password are required';
                            break;
                        }
                        
                        $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
                        $stmt->execute([$input['username']]);
                        $user = $stmt->fetch(PDO::FETCH_ASSOC);
                        
                        if($user && password_verify($input['password'], $user['password'])) {
                            session_start();
                            $_SESSION['user'] = [
                                'id' => $user['id'],
                                'username' => $user['username'],
                                'firstname' => $user['firstname'],
                                'lastname' => $user['lastname'],
                                'is_admin' => (bool)$user['is_admin']
                            ];
                            $response = ['success' => true, 'message' => 'Login successful'];
                        } else {
                            $response['message'] = 'Invalid username or password';
                        }
                        break;
                }
            }
            break;
    }
} catch(PDOException $e) {
    $response['message'] = 'Database error: ' . $e->getMessage();
}

echo json_encode($response);
?>