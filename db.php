
<?php

// Read database settings from Render environment variables.
// The fallback values allow your local XAMPP database to keep working.
$host = getenv("DB_HOST") ?: "localhost";
$port = (int)(getenv("DB_PORT") ?: 3306);
$username = getenv("DB_USER") ?: "root";
$password = getenv("DB_PASSWORD") ?: "";
$database = getenv("DB_NAME") ?: "explore_grenada";

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

$conn = mysqli_init();

try {
    if ($host !== "localhost" && $host !== "127.0.0.1") {
        // Secure connection to Aiven using its CA certificate.
        $conn->ssl_set(
            null,
            null,
            __DIR__ . "/ca.pem",
            null,
            null
        );

        $conn->real_connect(
            $host,
            $username,
            $password,
            $database,
            $port,
            null,
            MYSQLI_CLIENT_SSL
        );
    } else {
        // Local XAMPP connection.
        $conn->real_connect(
            $host,
            $username,
            $password,
            $database,
            $port
        );
    }

    $conn->set_charset("utf8mb4");

} catch (mysqli_sql_exception $e) {
    error_log("Database connection failed: " . $e->getMessage());
    die("Database connection failed. Please try again later.");
}
