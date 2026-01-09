<!DOCTYPE html>
<html>
<head><title>Register</title></head>
<body>
<h2>Register</h2>

<?php if ($error): ?>
    <p style="color:red;"><?= htmlspecialchars($error) ?></p>
<?php endif; ?>

<form method="POST">
    <label>Username:</label><br>
    <input type="text" name="username" required><br><br>
    
    <label>Email:</label><br>
    <input type="email" name="email" required><br><br>
    
    <label>Date of Birth:</label><br>
    <input type="date" name="dob" required><br><br>
    
    <label>Password:</label><br>
    <input type="password" name="password" minlength="8" required><br><br>
    
    <label>Confirm Password:</label><br>
    <input type="password" name="confirm_password" required><br><br>
    
    <button type="submit">Register</button>
</form>

<p><a href="login.php">Login</a></p>
</body>
</html>