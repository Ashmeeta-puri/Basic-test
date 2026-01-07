<?php
require_once "../auth.php";
requireLogin();
require_once "db.php";

// Fetch user details
$stmt = $conn->prepare("SELECT username, email, dob, created_at FROM users WHERE id = ?");
$stmt->bind_param("i", $_SESSION['user_id']);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
$stmt->close();
?>

<!DOCTYPE html>
<html>
<head>
    <title>User Profile</title>
</head>
<body>

<h2>User Profile</h2>

<div>
    <h3>Welcome, <?php echo htmlspecialchars($user['username'], ENT_QUOTES, 'UTF-8'); ?>!</h3>
    
    <p><strong>Username:</strong> <?php echo htmlspecialchars($user['username'], ENT_QUOTES, 'UTF-8'); ?></p>
    <p><strong>Email:</strong> <?php echo htmlspecialchars($user['email'], ENT_QUOTES, 'UTF-8'); ?></p>
    <p><strong>Date of Birth:</strong> <?php echo htmlspecialchars($user['dob'], ENT_QUOTES, 'UTF-8'); ?></p>
    <p><strong>Member Since:</strong> <?php echo date('F j, Y', strtotime($user['created_at'])); ?></p>
</div>

<p>
    <a href="dashboardd.php">Dashboard</a> | 
    <a href="logout.php">Logout</a>
</p>

</body>
</html>