<?php
echo "Starting Database Check...\n";

$host = 'localhost';
$user = 'root';
$pass = '';
$dbname = 'coaching_db';

try {
    // 1. Connect to Server
    $pdo = new PDO("mysql:host=$host", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "Connected to MySQL server successfully.\n";

    // 2. Check Database
    $stmt = $pdo->query("SELECT COUNT(*) FROM INFORMATION_SCHEMA.SCHEMATA WHERE SCHEMA_NAME = '$dbname'");
    if ($stmt->fetchColumn()) {
        echo "Database '$dbname' exists.\n";
    } else {
        echo "Database '$dbname' does NOT exist. Attempting to create...\n";
        $pdo->exec("CREATE DATABASE `$dbname`");
        echo "Database created.\n";

        // Select DB
        $pdo->exec("USE `$dbname`");

        // Import SQL
        $sqlFile = 'database.sql';
        if (file_exists($sqlFile)) {
            echo "Importing schema from $sqlFile...\n";
            $sql = file_get_contents($sqlFile);
            // Split by semicolon for basic import (not robust for all SQL but good for this simple schema)
            // Actually, PDO::exec can run multiple statements usually if properly configured, but let's try basic single exec first or loop.
            // Better to just run it.
            try {
                $pdo->exec($sql);
                echo "Schema imported successfully.\n";
            } catch (Exception $e) {
                echo "Error importing schema: " . $e->getMessage() . "\n";
            }
        } else {
            echo "Error: database.sql not found!\n";
        }
    }

    // 3. Verify Tables
    $pdo->exec("USE `$dbname`");
    $tables = ['users', 'students', 'batches', 'student_batches', 'attendance', 'fees_payments'];
    $missing = [];
    foreach ($tables as $t) {
        try {
            $pdo->query("SELECT 1 FROM $t LIMIT 1");
            echo "Table '$t' OK.\n";
        } catch (Exception $e) {
            $missing[] = $t;
            echo "Table '$t' MISSING or Error: " . $e->getMessage() . "\n";
        }
    }

    if (empty($missing)) {
        echo "ALL CHECKS PASSED.\n";
    } else {
        echo "FAILURE: Missing tables: " . implode(', ', $missing) . "\n";
    }

} catch (PDOException $e) {
    echo "CONNECTION FAILED: " . $e->getMessage() . "\n";
    if (strpos($e->getMessage(), 'target machine actively refused') !== false) {
        echo "HINT: Is MySQL running in XAMPP?\n";
    }
}
?>