<?php
// admin/logout.php
session_start();

// Hancurkan semua session admin
$_SESSION = array();
session_destroy();

// Tendang kembali ke halaman login utama
header("Location: login.php");
exit();
?>