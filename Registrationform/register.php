<?php
require_once "../auth.php";
requireGuest();
require_once "db.php";

function sanitizeInput($input) {
    return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
}

if (isset($_POST['register'])) {
    $username = sanitizeInput($_POST['username']);
    $email = filter_var(trim($_POST['email']), FILTER_SANITIZE_EMAIL);
    $dob = $_POST['dob'];
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    try {
        if (empty($username) || empty($email) || empty($dob) || empty($password) || empty($confirm_password)) {
            throw new Exception("All fields are required");
        }
        
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new Exception("Invalid email format");
        }
        
        if (strlen($password) < 8) {
            throw new Exception("Password must be at least 8 characters");
        }
        
        if ($password !== $confirm_password) {
            throw new Exception("Passwords do not match");
        }

        // Check if email already exists
        $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
        if (!$stmt) {
            error_log("Prepare failed: " . $conn->error);
            throw new Exception("Email check failed: " . $conn->error);
        }
        $stmt->bind_param("s", $email);
        $stmt->execute();
        
        if ($stmt->get_result()->num_rows > 0) {
            $stmt->close();
            throw new Exception("Email already registered");
        }
        $stmt->close();

        // Check if username already exists
        $stmt = $conn->prepare("SELECT id FROM users WHERE username = ?");
        if (!$stmt) {
            error_log("Prepare failed: " . $conn->error);
            throw new Exception("Username check failed: " . $conn->error);
        }
        $stmt->bind_param("s", $username);
        $stmt->execute();
        
        if ($stmt->get_result()->num_rows > 0) {
            $stmt->close();
            throw new Exception("Username already taken");
        }
        $stmt->close();

        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $conn->prepare("INSERT INTO users (username, email, dob, password) VALUES (?, ?, ?, ?)");
        if (!$stmt) {
            error_log("Insert prepare failed: " . $conn->error);
            throw new Exception("Registration failed: " . $conn->error);
        }
        $stmt->bind_param("ssss", $username, $email, $dob, $hashed_password);
        
        if ($stmt->execute()) {
            $stmt->close();
            header("Location: login.php?registered=1");
            exit;
        } else {
            throw new Exception("Registration failed");
        }
    } catch (Exception $e) {
        $error = $e->getMessage();
        error_log("Registration error: " . $error);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
</head>
<body>

<h2>Registration Form</h2>

<?php
if (isset($error)) {
    echo "<p style='color:red;'>" . htmlspecialchars($error, ENT_QUOTES, 'UTF-8') . "</p>";
}
if (isset($_GET['registered'])) {
    echo "<p style='color:green;'>Registration successful! Please login.</p>";
}
?>

<form method="POST">
    <label for="username">Username:</label><br>
    <input type="text" id="username" name="username" required><br><br>

    <label for="email">Email:</label><br>
    <input type="email" id="email" name="email" required><br><br>

    <label for="dob">Date of Birth:</label><br>
    <input type="date" id="dob" name="dob" required><br><br>

    <label for="password">Password:</label><br>
    <input type="password" id="password" name="password" minlength="8" required><br><br>

    <label for="confirm_password">Confirm Password:</label><br>
    <input type="password" id="confirm_password" name="confirm_password" minlength="8" required><br><br>

    <button type="submit" name="register">Register</button>
</form>

</body>
</html>
