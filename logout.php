<?php
// Checking if the session has not been started yet, then start the session
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Clearing all session variables
$_SESSION = array();

// If it's desired to kill the session, also delete the session cookie.
// Note: This will destroy the session, and not just the session data!
if (ini_get("session.use_cookies")) {
    // Getting session cookie parameters
    $params = session_get_cookie_params();
    
    // Setting the session cookie to an expired time to delete it
    setcookie(
        session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// Destroying the session to clear all session data
session_destroy();

// Redirecting to the home page
header('Location: index.php');
exit();  // Ensuring the script stops executing after redirection
?>

