
<?php

require_once __DIR__ . "/db.php";

/*
|--------------------------------------------------------------------------
| DATABASE SESSION HANDLER
|--------------------------------------------------------------------------
*/

class DatabaseSessionHandler implements SessionHandlerInterface
{
    private mysqli $conn;

    public function __construct(mysqli $conn)
    {
        $this->conn = $conn;
    }

    public function open(string $path, string $name): bool
    {
        return true;
    }

    public function close(): bool
    {
        return true;
    }

    public function read(string $id): string|false
    {
        $expiry = time() - (int)ini_get('session.gc_maxlifetime');

        $stmt = mysqli_prepare(
            $this->conn,
            "SELECT session_data
             FROM app_sessions
             WHERE session_id = ?
             AND last_activity >= ?
             LIMIT 1"
        );

        if (!$stmt) {
            error_log("Session read prepare failed: " . mysqli_error($this->conn));
            return false;
        }

        mysqli_stmt_bind_param($stmt, "si", $id, $expiry);

        if (!mysqli_stmt_execute($stmt)) {
            mysqli_stmt_close($stmt);
            return false;
        }

        mysqli_stmt_bind_result($stmt, $data);

        $found = mysqli_stmt_fetch($stmt);

        mysqli_stmt_close($stmt);

        return $found ? $data : "";
    }

    public function write(string $id, string $data): bool
    {
        $time = time();

        $stmt = mysqli_prepare(
            $this->conn,
            "INSERT INTO app_sessions
                (session_id, session_data, last_activity)
             VALUES (?, ?, ?)
             ON DUPLICATE KEY UPDATE
                session_data = VALUES(session_data),
                last_activity = VALUES(last_activity)"
        );

        if (!$stmt) {
            error_log("Session write prepare failed: " . mysqli_error($this->conn));
            return false;
        }

        mysqli_stmt_bind_param($stmt, "ssi", $id, $data, $time);

        $success = mysqli_stmt_execute($stmt);

        if (!$success) {
            error_log("Session write failed: " . mysqli_stmt_error($stmt));
        }

        mysqli_stmt_close($stmt);

        return $success;
    }

    public function destroy(string $id): bool
    {
        $stmt = mysqli_prepare(
            $this->conn,
            "DELETE FROM app_sessions WHERE session_id = ?"
        );

        if (!$stmt) {
            return false;
        }

        mysqli_stmt_bind_param($stmt, "s", $id);

        $success = mysqli_stmt_execute($stmt);

        mysqli_stmt_close($stmt);

        return $success;
    }

    public function gc(int $max_lifetime): int|false
    {
        $expiry = time() - $max_lifetime;

        $stmt = mysqli_prepare(
            $this->conn,
            "DELETE FROM app_sessions WHERE last_activity < ?"
        );

        if (!$stmt) {
            return false;
        }

        mysqli_stmt_bind_param($stmt, "i", $expiry);

        $success = mysqli_stmt_execute($stmt);
        $deleted = $success ? mysqli_stmt_affected_rows($stmt) : false;

        mysqli_stmt_close($stmt);

        return $deleted;
    }
}

/*
|--------------------------------------------------------------------------
| START SESSION
|--------------------------------------------------------------------------
*/

if (session_status() === PHP_SESSION_NONE) {

    // Use a different name for admin and client sessions.
    $sessionName = defined('APP_SESSION_NAME')
        ? APP_SESSION_NAME
        : 'CAR_RENTAL_SESSION';

    session_name($sessionName);

    $handler = new DatabaseSessionHandler($conn);

    if (!session_set_save_handler($handler, true)) {
        error_log("Unable to register database session handler.");
        die("Session configuration failed.");
    }

    // Detect HTTPS
    $isHttps =
        (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        ||
        (
            !empty($_SERVER['HTTP_X_FORWARDED_PROTO']) &&
            strtolower($_SERVER['HTTP_X_FORWARDED_PROTO']) === 'https'
        );

    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'secure' => $isHttps,
        'httponly' => true,
        'samesite' => 'Lax'
    ]);

    if (!session_start()) {
        error_log("Unable to start database session.");
        die("Unable to start session.");
    }
}

?>
