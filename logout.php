<?php
session_start();
session_unset();  // Remove all stored session database entries
session_destroy(); // Destroy the active user session token completely

// Automatically throw them straight back to your homepage as a guest visitor
header("Location: index.php");
exit();
?>