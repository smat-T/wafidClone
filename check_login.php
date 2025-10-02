<?php
/**
 * Check Login Credentials
 * This script helps diagnose login issues
 */

require_once __DIR__ . '/src/config/database.php';

echo "=== Login Credentials Checker ===\n\n";

$username = $argv[1] ?? 'altawaf_dhaka';
$password = $argv[2] ?? 'password123';

echo "Checking credentials for: $username\n";
echo "Password attempting: $password\n\n";

try {
    $conn = getDBConnection();
    
    if (!$conn) {
        die("✗ Error: Database connection failed\n");
    }
    
    echo "✓ Connected to database\n\n";
    
    // Check if user exists
    $stmt = $conn->prepare("SELECT id, name, username, password, country, city FROM medical_centers WHERE username = ?");
    $stmt->execute([$username]);
    $center = $stmt->fetch();
    
    if (!$center) {
        echo "✗ Error: Username '$username' not found in database\n\n";
        echo "Available usernames:\n";
        
        $stmt = $conn->query("SELECT username, name, city, country FROM medical_centers ORDER BY country, city LIMIT 20");
        while ($row = $stmt->fetch()) {
            echo "  - {$row['username']} ({$row['name']}, {$row['city']}, {$row['country']})\n";
        }
        
        echo "\nTo add this user, run:\n";
        echo "php setup_database.php\n";
        exit(1);
    }
    
    echo "✓ User found in database:\n";
    echo "  ID: {$center['id']}\n";
    echo "  Name: {$center['name']}\n";
    echo "  Location: {$center['city']}, {$center['country']}\n";
    echo "  Username: {$center['username']}\n\n";
    
    // Check password
    echo "Checking password...\n";
    
    if (password_verify($password, $center['password'])) {
        echo "✓ Password is CORRECT!\n\n";
        echo "Login should work with:\n";
        echo "  Username: $username\n";
        echo "  Password: $password\n\n";
        echo "If login still fails, check:\n";
        echo "1. Browser cookies (try clearing them)\n";
        echo "2. PHP session configuration\n";
        echo "3. File permissions on session directory\n";
    } else {
        echo "✗ Password is INCORRECT!\n\n";
        echo "The password hash in database doesn't match '$password'\n";
        echo "Current hash: {$center['password']}\n\n";
        
        echo "To reset the password, run:\n";
        echo "php manage_centers.php reset-password $username\n\n";
        
        echo "Or reset it manually:\n";
        $newHash = password_hash($password, PASSWORD_DEFAULT);
        echo "UPDATE medical_centers SET password = '$newHash' WHERE username = '$username';\n";
    }
    
} catch (Exception $e) {
    echo "✗ Error: " . $e->getMessage() . "\n";
    exit(1);
}
