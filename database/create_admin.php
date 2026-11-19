<?php

declare(strict_types=1);

// This script must only run from the command line.
if (PHP_SAPI !== 'cli') {
    exit("This script can only run from the command line.\n");
}

define('BASE_PATH', dirname(__DIR__));

// Register the application autoloader.
spl_autoload_register(function (string $class): void {
    $prefix = 'App\\';

    if (strncmp($prefix, $class, strlen($prefix)) !== 0) {
        return;
    }

    $relativeClass = substr($class, strlen($prefix));

    $file = BASE_PATH . '/app/'
        . str_replace('\\', '/', $relativeClass)
        . '.php';

    if (is_file($file)) {
        require_once $file;
    }
});

// Load configuration and database connection.
$config = require BASE_PATH . '/config/config.php';

$database = new App\Core\Database($config['database']);
$pdo = $database->getConnection();

$adminModel = new App\Models\Admin($pdo);

// Check whether an administrator already exists.
$count = (int) $pdo->query(
    "SELECT COUNT(*) FROM admins"
)->fetchColumn();

if ($count > 0) {
    exit("An administrator already exists. Setup stopped.\n");
}

echo "Create your first administrator\n";

echo "Name: ";
$name = trim(fgets(STDIN));

echo "Email: ";
$email = trim(fgets(STDIN));

echo "Password: ";
$password = trim(fgets(STDIN));

if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    exit("Invalid name or email address.\n");
}

if (strlen($password) < 12) {
    exit("Password must contain at least 12 characters.\n");
}

// Hash the password before storing it.
$passwordHash = password_hash($password, PASSWORD_DEFAULT);

if ($passwordHash === false) {
    exit("Password hashing failed.\n");
}

try {
    $adminModel->create($name, $email, $passwordHash);

    echo "Administrator created successfully.\n";
} catch (PDOException $exception) {
    exit("Could not create administrator. Check whether the email already exists.\n");
}
