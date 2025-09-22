<?php
include("connection.php");

// Mulai session
session_start();

// Hapus semua session
session_unset();
session_destroy();

// Redirect ke halaman register
header("Location: index.php");
exit();
?>
