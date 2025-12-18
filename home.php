<?php 
//home.php
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}
echo " ยินต้อนรับ " . $_SESSION['username'];
?>
<br>
<a href="logout.php">Lgout</a>