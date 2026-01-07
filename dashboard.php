<?php
session_start();

if (isset($_POST['username']) && isset($_POST['password'])) {

    $username = $_POST['username'];
    $password = $_POST['password'];

    if ($username == "aastha" && $password == "aastha123") {
        $_SESSION['username'] = $username;
    } else {
        echo "Login Failed!";
        exit;
    }
}


if (!isset($_SESSION['username'])) {
    echo "Please login first!";
    exit;
}


if (isset($_POST['upload'])) {

    $fileName = $_FILES['file']['name'];
    $fileTmp  = $_FILES['file']['tmp_name'];
    $fileSize = $_FILES['file']['size'];
    $newfilename = session_id().("_").$fileName;

    $ext = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
    $allowed = ["jpg", "jpeg", "png", "pdf"];

    if ($fileSize > 2 * 1024 * 1024) {
        echo "File size must be less than 2 MB!";
        exit;
    }

    if (!in_array($ext, $allowed)) {
        echo "Only image or PDF allowed!";
        exit;
    }

    if (!is_dir("uploads")) {
        mkdir("uploads");
    }

    move_uploaded_file($fileTmp, "uploads/" . $newfilename);
    echo "File uploaded successfully!";
}
?>



<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
</head>
<body>

<h2>Dashboard</h2>

Welcome, <b><?php echo $_SESSION['username']; ?></b>
<h3>Upload File</h3>
<form method="POST" enctype="multipart/form-data">
    <input type="file" name="file" required><br><br>
    <input type="submit" name="upload" value="Upload">
</form>

<br>
<a href="logout.php">Logout</a>

</body>
</html>
