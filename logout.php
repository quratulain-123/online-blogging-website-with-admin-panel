<?php
session_start();

$type = $_GET['type'] ?? ''; // Check if type=update is sent

// Prepare message
if ($type === 'update') {
   session_destroy();
    header("Location: login.php?message= Profile updated successfully...!&color=green");
} else {
   session_destroy();
    header("Location: login.php?message=Account Logged out successfully...!&color=green");
}

?>
