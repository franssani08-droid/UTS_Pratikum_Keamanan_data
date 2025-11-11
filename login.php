<?php
// secure/login.php
$conn = new mysqli('localhost', 'root', '', 'testdb');

$username = $_POST['username'] ?? '';
$password = $_POST['password'] ?? '';

$stmt = $conn->prepare("SELECT * FROM users WHERE username=? AND password=?");
$stmt->bind_param("ss", $username, $password);
$stmt->execute();
$result = $stmt->get_result();

if ($result && $result->num_rows > 0) {
    echo "Login berhasil (versi aman)";
} else {
    echo "Login gagal";
}
?>
