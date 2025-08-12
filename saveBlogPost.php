<?php
require 'db.php';
$data = json_decode(file_get_contents("php://input"), true);

$host = "localhost";
$user = "root";
$pass = "unipassword";
$db   = "mydb;

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$stmt = $conn->prepare("INSERT INTO blog_posts (author, content, image, date) VALUES (?, ?, ?, ?)");
$stmt->bind_param("ssss", $data['author'], $data['content'], $data['image'], $data['date']);
$stmt->execute();

echo json_encode(["status" => "success"]);

$stmt->close();
$conn->close();
?>
