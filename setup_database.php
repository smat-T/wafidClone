<?php
/**
 * Database Setup Script
 * Run this file once to create the database and tables
 */

// Database configuration
$host = 'localhost';
$username = 'root';  // Change this to your MySQL username
$password = 'localpass';      // Change this to your MySQL password

echo "=== Wafid Medical Center - Database Setup ===\n\n";

try {
    // Connect to MySQL server (without selecting a database)
    $conn = new PDO("mysql:host=$host", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "✓ Connected to MySQL server\n";
    
    // Read and execute the schema file
    $schemaFile = __DIR__ . '/database/schema.sql';
    
    if (!file_exists($schemaFile)) {
        die("✗ Error: Schema file not found at $schemaFile\n");
    }
    
    $sql = file_get_contents($schemaFile);
    
    // Split the SQL file into individual statements
    $statements = array_filter(
        array_map('trim', explode(';', $sql)),
        function($statement) {
            return !empty($statement) && !preg_match('/^--/', $statement);
        }
    );
    
    echo "✓ Schema file loaded\n";
    echo "✓ Executing SQL statements...\n\n";
    
    foreach ($statements as $statement) {
        if (trim($statement)) {
            try {
                $conn->exec($statement);
            } catch (PDOException $e) {
                // Ignore errors for statements that might already exist
                if (strpos($e->getMessage(), 'already exists') === false) {
                    echo "Warning: " . $e->getMessage() . "\n";
                }
            }
        }
    }
    
    echo "\n✓ Database 'wafid_appointments' created successfully\n";
    echo "✓ Tables created successfully\n";
    echo "✓ Sample medical centers inserted\n\n";
    
    // Verify the setup
    $conn = new PDO("mysql:host=$host;dbname=wafid_appointments", $username, $password);
    $stmt = $conn->query("SELECT COUNT(*) FROM medical_centers");
    $count = $stmt->fetchColumn();
    
    echo "✓ Verification: Found $count medical centers in the database\n\n";
    
    echo "=== Setup Complete! ===\n\n";
    echo "Medical Center Login Credentials:\n";
    echo "--------------------------------\n";
    echo "Username: altawaf_dhaka\n";
    echo "Password: password123\n";
    echo "URL: http://localhost/wafidClone/public/medical/login.php\n\n";
    echo "You can now:\n";
    echo "1. Access the main application at: http://localhost/wafidClone/public/\n";
    echo "2. Login to medical center dashboard at: http://localhost/wafidClone/public/medical/login.php\n";
    echo "3. Use any of the medical center usernames from the database with password: password123\n\n";
    
} catch (PDOException $e) {
    echo "✗ Error: " . $e->getMessage() . "\n";
    exit(1);
}
