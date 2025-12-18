<?php
session_start();

if (!isset($_SESSION['username'])) {
    echo "กรุณาเข้าสู่ระบบ";
} else {
    echo "ยินต้อนรับ " . $_SESSION['username'];
}
?>
