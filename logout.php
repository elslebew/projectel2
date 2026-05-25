<?php

session_start();

// hapus semua session
$_SESSION = [];

session_unset();
session_destroy();

// pindah ke login
header("Location: login.php");
exit;
?>