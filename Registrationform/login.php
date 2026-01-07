<?php
require_once "../auth.php";
requireGuest();
require_once "db.php";

if (isset($_POST['login'])) {
    $email = filter_var(trim($_POST['email']), FILTER_SANITIZE_EMAIL);
    $password = $_POST['password'];

    try {
        if (empty($email) || empty($password)) {
            throw new Exception("All fields are required");
        }
        
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new Exception("Invalid email or password");
        }

        $stmt = $conn->prepare("SELECT id, username, password FROM users WHERE email = ?");
        if (!$stmt) {
            throw new Exception("Invalid email or password");
        }
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 1) {
            $user = $result->fetch_assoc();
            
            if (password_verify($password, $user['password'])) {
                session_regenerate_id(true);
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = htmlspecialchars($user['username'], ENT_QUOTES, 'UTF-8');
                $stmt->close();
                header("Location: user.php");
                exit;
            }
        }
        
        $stmt->close();
        throw new Exception("Invalid email or password");
        
    } catch (Exception $e) {
        $error = $e->getMessage();
        error_log("Login attempt failed for email: " . $email);
    }
}
?>



<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
</head>
<body>

<h2>Login</h2>

<?php
if (isset($error)) {
    echo "<p style='color:red;'>" . htmlspecialchars($error, ENT_QUOTES, 'UTF-8') . "</p>";
}
if (isset($_GET['registered'])) {
    echo "<p style='color:green;'>Registration successful! Please login.</p>";
}
if (isset($_GET['logout'])) {
    echo "<p style='color:green;'>You have been logged out successfully.</p>";
}
?>

<form method="POST">
    <label for="email">Email:</label><br>
    <input type="email" id="email" name="email" required><br><br>

    <label for="password">Password:</label><br>
    <input type="password" id="password" name="password" required><br><br>

    <button type="submit" name="login">Login</button>
</form>

</body>
</html>
