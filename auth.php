<?php
function requireLogin() {
    session_start();
    if (!isset($_SESSION['user_id'])) {
        header("Location: login.php");
        exit;
    }
}

function requireGuest() {
    session_start();
    if (isset($_SESSION['user_id'])) {
        header("Location: user.php");
        exit;
    }
}
?>