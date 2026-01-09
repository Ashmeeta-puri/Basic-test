<?php
require_once __DIR__ . '/../models/User.php';

class UserController {
    private $user;
    
    public function __construct() {
        $this->user = new User();
    }
    
    public function register() {
        $error = '';
        
        if ($_POST) {
            $username = htmlspecialchars(trim($_POST['username']), ENT_QUOTES, 'UTF-8');
            $email = filter_var(trim($_POST['email']), FILTER_SANITIZE_EMAIL);
            $dob = $_POST['dob'];
            $password = $_POST['password'];
            $confirm = $_POST['confirm_password'];
            
            if (empty($username) || empty($email) || empty($dob) || empty($password)) {
                $error = "All fields required";
            } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $error = "Invalid email";
            } elseif (strlen($password) < 8) {
                $error = "Password must be 8+ characters";
            } elseif ($password !== $confirm) {
                $error = "Passwords don't match";
            } elseif ($this->user->emailExists($email)) {
                $error = "Email already exists";
            } elseif ($this->user->usernameExists($username)) {
                $error = "Username already exists";
            } else {
                if ($this->user->create($username, $email, $dob, $password)) {
                    header("Location: login.php?registered=1");
                    exit;
                }
                $error = "Registration failed";
            }
        }
        
        include __DIR__ . '/../views/register.php';
    }
    
    public function login() {
        session_start();
        $error = '';
        
        if ($_POST) {
            $email = filter_var(trim($_POST['email']), FILTER_SANITIZE_EMAIL);
            $password = $_POST['password'];
            
            if (empty($email) || empty($password)) {
                $error = "All fields required";
            } else {
                $user = $this->user->findByEmail($email);
                if ($user && password_verify($password, $user['password'])) {
                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['username'] = $user['username'];
                    header("Location: profile.php");
                    exit;
                }
                $error = "Invalid credentials";
            }
        }
        
        include __DIR__ . '/../views/login.php';
    }
    
    public function profile() {
        session_start();
        if (!isset($_SESSION['user_id'])) {
            header("Location: login.php");
            exit;
        }
        
        $userData = $this->user->findById($_SESSION['user_id']);
        include __DIR__ . '/../views/profile.php';
    }
}
?>