<?php
//Start or join a session that already exists
session_start();

//Clear all variables in the session
$_SESSION = array();

// If you want to destroy the session completely (including the session cookie).
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

session_destroy();

// Redirect the user back to the Login or Index page
header("Location: index.php");
exit();
?>