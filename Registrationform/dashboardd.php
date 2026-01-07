<?php
require_once "../auth.php";
requireLogin();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
</head>
<body>

<h2> Dashboard</h2>

<?php
if (isset($_SESSION['user_id'])) {
    echo "<p>Welcome, " . htmlspecialchars($_SESSION['username'], ENT_QUOTES, 'UTF-8') . "!</p>";
    echo "<p><a href='users.php'>Go to Users List</a> | <a href='logout.php'>Logout</a></p>";
} else {
    echo "<p><a href='register.php'>Register</a> | <a href='login.php'>Login</a></p>";
}
?>

<hr>

<p> registration or login</p>

</body>
</html>
