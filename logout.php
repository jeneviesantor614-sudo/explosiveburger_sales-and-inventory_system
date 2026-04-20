<?php
// ========================================
// admin/logout.php - Logout Handler
// ========================================

session_start();
session_destroy();

// Redirect to login
header('Location: ../login.html');
exit();
?>