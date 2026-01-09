<!DOCTYPE html>
<html>
<head><title>Profile</title></head>
<body>
<h2>User Profile</h2>

<p><strong>Username:</strong> <?= htmlspecialchars($userData['username']) ?></p>
<p><strong>Email:</strong> <?= htmlspecialchars($userData['email']) ?></p>
<p><strong>Date of Birth:</strong> <?= $userData['dob'] ?></p>
<p><strong>Member Since:</strong> <?= date('M j, Y', strtotime($userData['created_at'])) ?></p>

<p><a href="logout.php">Logout</a></p>
</body>
</html>