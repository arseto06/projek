<?php include 'config.php'; ?>
<?php include 'struktur.html'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Postingan</title>
</head>
<body>
    <h1>Tambah Postingan Baru</h1>
    <form method="POST">
        <label>Judul: <input type="text" name="title" required></label><br>
        <label>Isi: <textarea name="content" required></textarea></label><br>
        <label>User: <input type="number" name="user_id" required></label><br>
        <button type="submit">Tambah</button>
    </form>
    <a href="index.php">Kembali</a>
    <?php
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $title = $_POST['title'];
        $content = $_POST['content'];
        $user_id = $_POST['user_id'];
        $conn->query("INSERT INTO posts (title, content, user_id) VALUES ('$title', '$content', $user_id)");
        echo "Post berhasil ditambahkan!";
    }
    ?>
</body>
</html>