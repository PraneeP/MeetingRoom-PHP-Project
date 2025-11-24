<?php
// Database configuration
$host = 'localhost';   // Replace with your database host
$db   = 'mrrms_db';    // Replace with your database name
$user = 'root';    // Replace with your database username
$pass = 'PichP@sSw0rD';    // Replace with your database password
$charset = 'utf8mb4';  // Charset (utf8mb4 is a good choice for Unicode support)

// Data Source Name (DSN)
$dsn = "mysql:host=$host;dbname=$db;charset=$charset";

// Options for PDO
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];


try {
    // Create a new PDO instance
    $pdo = new PDO($dsn, $user, $pass, $options);
    // echo "Database connection established successfully.";
} catch (PDOException $e) {
    // Handle any errors that occur during the connection
    echo "Database connection failed: " . $e->getMessage();
}
?>