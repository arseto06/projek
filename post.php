<?php include 'config.php'; ?>
<?php include 'struktur.html'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail Post</title>
    <style> body { font-family: Arial; margin: 20px; } .comment { border: 1px solid #303030ff; padding: 10px; margin: 10px 0; } </style>
</head>
<body>
    <a href="index.php">Kembali ke Daftar Posts</a>
    <?php
    if (isset($_GET['id'])) {
        $id = $_GET['id'];
        $post = $conn->query("SELECT posts.title, posts.content, users.nama FROM posts JOIN users ON posts.user_id = users.id WHERE posts.id = $id")->fetch_assoc();
        echo "<h1>" . $post['title'] . "</h1>";
        echo "<p>Oleh: " . $post['nama'] . "</p>";
        echo "<p>" . $post['content'] . "</p>";
        
        echo "<h2>Komentar</h2>";
        $comments = $conn->query("SELECT comments.comment_text, users.nama FROM comments JOIN users ON comments.user_id = users.id WHERE comments.post_id = $id");
        while ($comment = $comments->fetch_assoc()) {
            echo "<div class='comment'><strong>" . $comment['nama'] . ":</strong> " . $comment['comment_text'] . "</div>";
        }
    }
    ?>
</body>
</html>
