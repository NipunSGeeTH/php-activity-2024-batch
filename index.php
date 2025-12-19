<?php
$db = new PDO('sqlite:database.db');
$db->exec("CREATE TABLE IF NOT EXISTS posts (
id INTEGER PRIMARY KEY,
username TEXT,
message TEXT
)");
?>



<!DOCTYPE html>
<html>
<head>
<title>My Bulletin Board</title>

<style>
body {
font-family: sans-serif;
max-width: 600px;
margin: 2rem auto;
padding: 0 1rem;
background-color: #f4f4f9;
}
/* Form Styling */
input, textarea {
width: 100%;
padding: 10px;
margin-top: 5px;
border: 1px solid #ddd;
border-radius: 5px;
box-sizing: border-box;
}
button {
background-color: #4285F4;
color: white;
padding: 10px 20px;
border: none;
border-radius: 5px;
cursor: pointer;
font-size: 16px;
}
button:hover { background-color: #3367D6; }
/* Post Card Styling */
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
<h1>Welcome to My Bulletin Board</h1>
<h3>Write a Message</h3>


<form action="./submit.php" method="POST">
<label>Name:</label><br>
<input type="text" name="username" required><br><br>
<label>Message:</label><br>
<textarea name="message" required></textarea><br><br>
<button type="submit">Post Message</button>
</form>


<hr>
<h2>Recent Posts</h2>


<?php
// Get all posts from the DB
$stmt = $db->query("SELECT * FROM posts ORDER BY id DESC");
$posts = $stmt->fetchAll();
foreach ($posts as $post) {
echo "<a href='post.php?id=" . htmlspecialchars($post['id']) . "'><div class='post'>";
echo" ".htmlspecialchars($post['id'])." ";
echo "<h3>" . htmlspecialchars($post['username']) . "</h3>";
echo "<p>" . htmlspecialchars($post['message']) . "</p>";
echo "</div></a>";
}
?>
</body>
</html>
