<?php
session_start(); // เริ่มการใช้งาน

echo  "ชื่อผู้ใช้" .$_session['username'] = "phimchanok";
echo   "สิทธิ์"  .$_SESSION['role'] = "admin";



?>