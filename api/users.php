<?php
header('Content-Type: application/json');
require_once '../Registrationform/db.php';

$method = $_SERVER['REQUEST_METHOD'];
$id = $_GET['id'] ?? null;

switch($method) {
    case 'GET':
        if ($id) {
            // Get single user
            $stmt = $conn->prepare("SELECT id, username, email, dob FROM users WHERE id = ?");
            $stmt->bind_param("i", $id);
            $stmt->execute();
            $user = $stmt->get_result()->fetch_assoc();
            echo json_encode($user ? ['user' => $user] : ['error' => 'Not found']);
        } else {
            // Get all users
            $result = $conn->query("SELECT id, username, email, dob FROM users");
            $users = $result->fetch_all(MYSQLI_ASSOC);
            echo json_encode(['users' => $users]);
        }
        break;
        
    case 'POST':
        $input = json_decode(file_get_contents('php://input'), true);
        $stmt = $conn->prepare("INSERT INTO users (username, email, dob, password) VALUES (?, ?, ?, ?)");
        $password = password_hash($input['password'], PASSWORD_DEFAULT);
        $stmt->bind_param("ssss", $input['username'], $input['email'], $input['dob'], $password);
        echo json_encode($stmt->execute() ? ['message' => 'Created'] : ['error' => 'Failed']);
        break;
        
    case 'PUT':
        $input = json_decode(file_get_contents('php://input'), true);
        $stmt = $conn->prepare("UPDATE users SET username = ?, email = ?, dob = ? WHERE id = ?");
        $stmt->bind_param("sssi", $input['username'], $input['email'], $input['dob'], $id);
        echo json_encode($stmt->execute() ? ['message' => 'Updated'] : ['error' => 'Failed']);
        break;
        
    case 'DELETE':
        $stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
        $stmt->bind_param("i", $id);
        echo json_encode($stmt->execute() ? ['message' => 'Deleted'] : ['error' => 'Failed']);
        break;
}
?>