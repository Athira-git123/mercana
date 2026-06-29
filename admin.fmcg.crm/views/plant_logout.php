<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$_SESSION = array();
session_destroy();

session_start();
$_SESSION['saved_success'] = "Logout successfully.";

header("Location: /");
exit();
?>