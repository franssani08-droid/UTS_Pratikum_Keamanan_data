<?php
// secure/comment.php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $comment = $_POST['comment'] ?? '';
    echo "Komentar Anda: " . htmlspecialchars($comment, ENT_QUOTES, 'UTF-8'); // Escape output untuk mencegah XSS
}
?>

<form method="post">
<textarea name="comment"></textarea>
<button type="submit">Kirim</button>
</form>
