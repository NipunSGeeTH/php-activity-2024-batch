<?php
$db = new PDO('sqlite:database.db');
$name = $_POST['username'];
$msg = $_POST['message'];
// Prepare an INSERT statement to save data safely
$stmt = $db->prepare("INSERT INTO posts (username, message) VALUES (?, ?)");
$stmt->execute([$name, $msg]);
?>
<h1>Message Saved!</h1>
<a href="index.php">Return to Board</a>

