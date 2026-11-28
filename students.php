<?php
header('Content-Type: application/json');

$db = new mysqli('localhost', 'root', '', 'ipt2');

if ($db->connect_error) {
    http_response_code(500);
    exit(json_encode(['error' => 'Database connection failed']));
}

$result = $db->query('SELECT id, name, course, year FROM students');

if (!$result) {
    http_response_code(500);
    exit(json_encode(['error' => 'Could not retrieve students']));
}

$students = $result->fetch_all(MYSQLI_ASSOC);

echo json_encode([
    'count' => count($students),
    'students' => $students
], JSON_PRETTY_PRINT);

$db->close();
?>
