
<?php

require_once __DIR__ . "/config/session.php";

// Make sure the session is active
if (session_status() === PHP_SESSION_ACTIVE) {

    // Clear all session variables
    $_SESSION = [];

    // Remove the session cookie
    if (ini_get("session.use_cookies")) {

        $params = session_get_cookie_params();

        setcookie(
            session_name(),
            '',
            time() - 42000,
            $params["path"],
            $params["domain"],
            $params["secure"],
            $params["httponly"]
        );
    }

    // Destroy the session
    session_destroy();
}

// Redirect to home page
header("Location: index.php");
exit();

?>
