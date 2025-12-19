<?php
$db = new PDO('sqlite:database.db');
$id = $_GET['id'];
$stmt = $db->prepare("SELECT * FROM posts WHERE id = ?");
$stmt->execute([$id]);
$post = $stmt->fetch();
if (!$post) {
    echo "<h1>Post not found</h1>";
    echo "<a href='index.php'>Return to Board</a>";
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Post #<?php echo htmlspecialchars($post['id']); ?></title>
<style>
body {
font-family: sans-serif;
max-width: 600px;
margin: 2rem auto;
padding: 0 1rem;
background-color: #f4f4f9;
}
.post {
background: white;
border: 1px solid #ddd;
padding: 15px;
margin-bottom: 15px;
border-radius: 8px;
box-shadow: 0 2px 4px rgba(0,0,0,0.05);
}
.post h3 { margin-top: 0; color: #4285F4; }
</style>
</head>
<body>
<h1>Post #<?php echo htmlspecialchars($post['id']); ?></h1>
<div class="post">
<h3><?php echo htmlspecialchars($post['username']); ?></h3>
<p><?php echo htmlspecialchars($post['message']); ?></p>
</div>
<a href="index.php">Return to Board</a>
</body>
</html>