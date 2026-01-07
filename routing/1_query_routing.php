<?php
$page = $_GET['page'] ?? 'home';

switch($page) {
    case 'home':
        echo "<h2>Home</h2>";
        break;
    case 'about':
        echo "<h2>About</h2>";
        break;
    default:
        echo "<h2>404</h2>";
}

echo "<a href='?page=home'>Home</a> | <a href='?page=about'>About</a>";
?>