<?php
require_once __DIR__ . '/../config/db.php';
session_start();

function isLoggedin()
{
    return isset($_SESSION['user_id']);
}

function requireLogin()
{
    if (!isLoggedin()) {
        echo "is logged in  , redirect to the front";
        exit();
    }
}

function register(PDO $pdo)
{
    // echo '0000000000000000000000000';
    try {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = $_POST['name'];
            $email = $_POST['email'];
            $password = $_POST['password'];
            $role = $_POST['role'];


            $stmt = $pdo->prepare("SELECT id  FROM users where name = :name or email = :email");
            $stmt->execute([
                ':name' => $name,
                ':email' => $email
            ]);
            if ($stmt->fetch()) {
                return [
                    'success' => false,
                    'messg' => 'user already exist',
                ];
            }

            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

            $stmt = $pdo->prepare("INSERT INTO users(name , email , password , role) VALUES (:name , :email, :password , :role)");
            $result = $stmt->execute([
                ':name' => $name,
                ':email' => $email,
                ':password' => $hashedPassword,
                ':role' => $role
            ]);

            if ($result) {
                return [
                    'success' => true,
                    'messg' => 'Registration successful'
                ];
            } else {
                return [
                    'success' => false,
                    'messg' => 'Registration failed'
                ];
            }

        }
    } catch (Exception $e) {
        return ['success' => false, 'message' => 'Error: ' . $e->getMessage()];
    }
     return null; 
}

function Login(PDO $pdo)
{

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $email = $_POST['email'];
        $password = $_POST['password'];
        $sql = $pdo->prepare('SELECT id , name , email , password , role FROM users where email = :email');
        $sql->execute([
            ':email' => $email,
        ]);
        $user = $sql->fetch();

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['name'] = $user['name'];
            $_SESSION['email'] = $user['email'];
            $_SESSION['role'] = $user['role'];      
            return [
                'success' => true,
                'message' => 'Login successful'
            ];
        }
        return ['success' => false, 'message' => 'Invalid username or password'];
    }
     return null; 
}


function logout()
{
    if (isset($_GET['action']) && $_GET['action'] === 'logout') {
        session_destroy();
        header('location: chi blassa');
        exit();
    }
}