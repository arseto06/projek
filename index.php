<?php
include 'config.php';

// mulai tampung konten halaman
ob_start();
?>

<h1></h1>
<a href="add_post.php" class="btn">Tambah Postingan Baru</a>

<?php
$result = $conn->query("
    SELECT posts.id, posts.title, posts.content, users.nama 
    FROM posts 
    JOIN users ON posts.user_id = users.id 
    ORDER BY posts.created_at DESC
");

while ($row = $result->fetch_assoc()) {
    echo "<div class='post'>";
    echo "<h2><a href='post.php?id=" . $row['id'] . "'>" . $row['title'] . "</a></h2>";
    echo "<p>Oleh: " . $row['nama'] . "</p>";
    echo "<p>" . substr($row['content'], 0, 150) . "...</p>";
    echo "</div><br>";
}

$konten = ob_get_clean(); // ambil konten hasil echo

// ambil template struktur
$template = file_get_contents('struktur.html');

// ganti {{CONTENT}} dengan konten halaman
echo str_replace('{{CONTENT}}', $konten, $template);
?>

