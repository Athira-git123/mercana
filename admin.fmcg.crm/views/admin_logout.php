<?php
session_start();
session_unset();
session_destroy();

// Clear the session cookie completely
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// Start a fresh session ONLY to flash the logout message
session_start();
$_SESSION['saved_success'] = "Logout successfully.";

header("Location: /");
exit();
?>