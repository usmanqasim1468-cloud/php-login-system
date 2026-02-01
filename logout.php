<?php
session_start();

// Unset all variables
session_unset();

// Destroy the session entirely
session_destroy();

// Redirect to home
header("Location: index.php");
exit();
?>