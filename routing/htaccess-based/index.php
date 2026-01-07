<?php
$route = $_GET['route'] ?? '';
$route = trim($route, '/');

switch($route) {
    case '':
    case 'home':
        echo "<h2>Home</h2>";
        break;
    case 'about':
        echo "<h2>About</h2>";
        break;
    default:
        echo "404";
}

echo "<a href='home'>Home</a> | <a href='about'>About</a>";
?>