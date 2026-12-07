
<?php

mysqli_report(MYSQLI_REPORT_OFF);

// Database settings
$host = getenv("DB_HOST") ?: "localhost";
$port = (int)(getenv("DB_PORT") ?: 3306);
$dbname = getenv("DB_NAME") ?: "car_rental_db";
$username = getenv("DB_USER") ?: "root";
$password = getenv("DB_PASSWORD") ?: "";

// SSL settings
$sslEnabled = filter_var(
    getenv("DB_SSL") ?: "false",
    FILTER_VALIDATE_BOOLEAN
);

// Initialize connection
$conn = mysqli_init();

if (!$conn) {
    error_log("MySQL initialization failed.");
    die("Database connection unavailable.");
}

// Connection timeout
mysqli_options($conn, MYSQLI_OPT_CONNECT_TIMEOUT, 10);

$flags = 0;

// Configure SSL for TiDB Cloud
if ($sslEnabled) {

    $caPath = getenv("DB_SSL_CA");

    if (!$caPath || !is_readable($caPath)) {
        error_log("Database CA certificate is missing or unreadable.");
        die("Database SSL configuration error.");
    }

    mysqli_ssl_set(
        $conn,
        null,
        null,
        $caPath,
        null,
        null
    );

    $flags = MYSQLI_CLIENT_SSL;
}

// Connect to database
$connected = mysqli_real_connect(
    $conn,
    $host,
    $username,
    $password,
    $dbname,
    $port,
    null,
    $flags
);

if (!$connected) {
    error_log("Database connection failed: " . mysqli_connect_error());
    die("Database connection failed. Please try again later.");
}

// Character encoding
if (!$conn->set_charset("utf8mb4")) {
    error_log("Database charset error: " . $conn->error);
    die("Database configuration error.");
}

?>
