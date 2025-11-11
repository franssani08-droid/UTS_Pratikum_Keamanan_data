<?php
// secure/upload.php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $allowed_types = ['image/jpeg', 'image/png', 'application/pdf'];
    $filetype = $_FILES['file']['type'];
    if (!in_array($filetype, $allowed_types)) {
        echo "Tipe file tidak diizinkan.";
        exit;
    }
    $filename = basename($_FILES['file']['name']); // Menghindari directory traversal
    $tempfile = $_FILES['file']['tmp_name'];
    $target_dir = "uploads_secure/";
    if (!is_dir($target_dir)) {
        mkdir($target_dir);
    }
    move_uploaded_file($tempfile, $target_dir . $filename);
    echo "File berhasil diupload (versi aman): $filename";
}
?>

<form method="post" enctype="multipart/form-data">
<input type="file" name="file" />
<button type="submit">Upload</button>
</form>
