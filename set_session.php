<?php
session_start(); // เริ่มการใช้งาน

$_SESSION['username'] = "phimchanok";
$_SESSION['role'] = "admin";

echo "สร้าง Session เรียบร้อย";

?>