<?php
echo "<h1>Web Security Labs</h1>";
echo "<h2>Modul Rentan</h2>";
echo "<ul>
<li><a href='vulnerable/login.php'>Login (SQL Injection Rentan)</a></li>
<li><a href='vulnerable/comment.php'>Form Komentar (XSS Rentan)</a></li>
<li><a href='vulnerable/upload.php'>Upload File (Rentan Upload Injection)</a></li>
<li><a href='vulnerable/profile.php?id=1'>Profil User (Broken Access Control Rentan)</a></li>
</ul>";

echo "<h2>Modul Aman</h2>";
echo "<ul>
<li><a href='secure/login.php'>Login (SQL Injection Aman)</a></li>
<li><a href='secure/comment.php'>Form Komentar (Aman)</a></li>
<li><a href='secure/upload.php'>Upload File (Aman)</a></li>
<li><a href='secure/profile.php?id=1'>Profil User (Aman)</a></li>
</ul>";
?>
