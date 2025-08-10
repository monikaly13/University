<?php
require 'db.php';
$host = "localhost";
$user = "root"; // default Wamp user
$pass = "unipassword";     // default Wamp password is empty
$db   = "mydb";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

include 'db.php';
$result = $conn->query("SELECT * FROM blog_posts ORDER BY date DESC");
$posts = [];

while ($row = $result->fetch_assoc()) {
    $posts[] = $row;
}

echo json_encode($posts);

$conn->close();
?>
