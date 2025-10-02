<?php
/**
 * Medical Centers Management Script
 * Manage medical centers in the database
 */

require_once __DIR__ . '/src/config/database.php';

// Command line arguments
$command = $argv[1] ?? 'help';

function showHelp() {
    echo "=== Medical Centers Management Tool ===\n\n";
    echo "Usage: php manage_centers.php [command] [options]\n\n";
    echo "Commands:\n";
    echo "  list [country]          List all medical centers (optionally filter by country)\n";
    echo "  countries               List all countries with center counts\n";
    echo "  add                     Add a new medical center (interactive)\n";
    echo "  delete [username]       Delete a medical center by username\n";
    echo "  update [username]       Update a medical center (interactive)\n";
    echo "  reset-password [user]   Reset password for a medical center\n";
    echo "  stats                   Show detailed statistics\n";
    echo "  export                  Export all centers to JSON\n";
    echo "  help                    Show this help message\n\n";
    echo "Examples:\n";
    echo "  php manage_centers.php list\n";
    echo "  php manage_centers.php list UAE\n";
    echo "  php manage_centers.php countries\n";
    echo "  php manage_centers.php delete old_center\n";
    echo "  php manage_centers.php reset-password altawaf_dhaka\n\n";
}

function listCenters($country = null) {
    $conn = getDBConnection();
    if (!$conn) {
        die("✗ Database connection failed\n");
    }
    
    if ($country) {
        $stmt = $conn->prepare("SELECT * FROM medical_centers WHERE country = ? ORDER BY city, name");
        $stmt->execute([$country]);
        echo "=== Medical Centers in $country ===\n\n";
    } else {
        $stmt = $conn->query("SELECT * FROM medical_centers ORDER BY country, city, name");
        echo "=== All Medical Centers ===\n\n";
    }
    
    $centers = $stmt->fetchAll();
    
    if (empty($centers)) {
        echo "No medical centers found.\n";
        return;
    }
    
    $currentCountry = '';
    foreach ($centers as $center) {
        if ($center['country'] !== $currentCountry) {
            $currentCountry = $center['country'];
            echo "\n--- {$currentCountry} ---\n";
        }
        echo sprintf(
            "  [%d] %s\n      City: %s | Username: %s\n      Phone: %s | Email: %s\n",
            $center['id'],
            $center['name'],
            $center['city'],
            $center['username'],
            $center['phone'],
            $center['email']
        );
    }
    
    echo "\nTotal: " . count($centers) . " centers\n";
}

function listCountries() {
    $conn = getDBConnection();
    if (!$conn) {
        die("✗ Database connection failed\n");
    }
    
    $stmt = $conn->query("
        SELECT country, COUNT(*) as count, GROUP_CONCAT(DISTINCT city ORDER BY city) as cities
        FROM medical_centers 
        GROUP BY country 
        ORDER BY count DESC, country
    ");
    
    echo "=== Countries and Medical Centers ===\n\n";
    echo sprintf("%-25s %-10s %s\n", "Country", "Centers", "Cities");
    echo str_repeat("-", 80) . "\n";
    
    $total = 0;
    while ($row = $stmt->fetch()) {
        echo sprintf(
            "%-25s %-10d %s\n",
            $row['country'],
            $row['count'],
            $row['cities']
        );
        $total += $row['count'];
    }
    
    echo str_repeat("-", 80) . "\n";
    echo "Total: $total centers\n";
}

function addCenter() {
    echo "=== Add New Medical Center ===\n\n";
    
    $center = [];
    
    echo "Enter medical center details:\n";
    $center['name'] = readline("Name: ");
    $center['country'] = readline("Country: ");
    $center['city'] = readline("City: ");
    $center['address'] = readline("Address: ");
    $center['phone'] = readline("Phone: ");
    $center['email'] = readline("Email: ");
    $center['username'] = readline("Username: ");
    $center['password'] = readline("Password (default: password123): ") ?: 'password123';
    
    echo "\nConfirm details:\n";
    foreach ($center as $key => $value) {
        if ($key !== 'password') {
            echo "  $key: $value\n";
        }
    }
    
    $confirm = readline("\nAdd this center? (yes/no): ");
    if (strtolower($confirm) !== 'yes') {
        echo "Cancelled.\n";
        return;
    }
    
    $conn = getDBConnection();
    if (!$conn) {
        die("✗ Database connection failed\n");
    }
    
    try {
        $stmt = $conn->prepare("
            INSERT INTO medical_centers (name, country, city, address, phone, email, username, password) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)
        ");
        
        $hashedPassword = password_hash($center['password'], PASSWORD_DEFAULT);
        
        $stmt->execute([
            $center['name'],
            $center['country'],
            $center['city'],
            $center['address'],
            $center['phone'],
            $center['email'],
            $center['username'],
            $hashedPassword
        ]);
        
        echo "\n✓ Medical center added successfully!\n";
        echo "ID: " . $conn->lastInsertId() . "\n";
        
    } catch (PDOException $e) {
        echo "\n✗ Error: " . $e->getMessage() . "\n";
    }
}

function deleteCenter($username) {
    if (!$username) {
        echo "✗ Error: Username required\n";
        echo "Usage: php manage_centers.php delete [username]\n";
        return;
    }
    
    $conn = getDBConnection();
    if (!$conn) {
        die("✗ Database connection failed\n");
    }
    
    // Get center details
    $stmt = $conn->prepare("SELECT * FROM medical_centers WHERE username = ?");
    $stmt->execute([$username]);
    $center = $stmt->fetch();
    
    if (!$center) {
        echo "✗ Medical center with username '$username' not found\n";
        return;
    }
    
    echo "=== Delete Medical Center ===\n\n";
    echo "Name: {$center['name']}\n";
    echo "Location: {$center['city']}, {$center['country']}\n";
    echo "Username: {$center['username']}\n\n";
    
    // Check for appointments
    $stmt = $conn->prepare("SELECT COUNT(*) FROM appointments WHERE medical_center_id = ?");
    $stmt->execute([$center['id']]);
    $appointmentCount = $stmt->fetchColumn();
    
    if ($appointmentCount > 0) {
        echo "⚠ Warning: This center has $appointmentCount appointment(s) in the database.\n";
        echo "Deleting the center will also delete all associated appointments!\n\n";
    }
    
    $confirm = readline("Are you sure you want to delete this center? Type 'DELETE' to confirm: ");
    
    if ($confirm !== 'DELETE') {
        echo "Cancelled.\n";
        return;
    }
    
    try {
        // Delete appointments first (if any)
        if ($appointmentCount > 0) {
            $stmt = $conn->prepare("DELETE FROM appointments WHERE medical_center_id = ?");
            $stmt->execute([$center['id']]);
            echo "✓ Deleted $appointmentCount appointment(s)\n";
        }
        
        // Delete the center
        $stmt = $conn->prepare("DELETE FROM medical_centers WHERE id = ?");
        $stmt->execute([$center['id']]);
        
        echo "✓ Medical center deleted successfully\n";
        
    } catch (PDOException $e) {
        echo "✗ Error: " . $e->getMessage() . "\n";
    }
}

function resetPassword($username) {
    if (!$username) {
        echo "✗ Error: Username required\n";
        echo "Usage: php manage_centers.php reset-password [username]\n";
        return;
    }
    
    $conn = getDBConnection();
    if (!$conn) {
        die("✗ Database connection failed\n");
    }
    
    $stmt = $conn->prepare("SELECT id, name FROM medical_centers WHERE username = ?");
    $stmt->execute([$username]);
    $center = $stmt->fetch();
    
    if (!$center) {
        echo "✗ Medical center with username '$username' not found\n";
        return;
    }
    
    echo "=== Reset Password ===\n\n";
    echo "Center: {$center['name']}\n";
    echo "Username: $username\n\n";
    
    $newPassword = readline("Enter new password (or press Enter for 'password123'): ");
    $newPassword = $newPassword ?: 'password123';
    
    $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
    
    $stmt = $conn->prepare("UPDATE medical_centers SET password = ? WHERE id = ?");
    $stmt->execute([$hashedPassword, $center['id']]);
    
    echo "\n✓ Password reset successfully!\n";
    echo "New password: $newPassword\n";
}

function showStats() {
    $conn = getDBConnection();
    if (!$conn) {
        die("✗ Database connection failed\n");
    }
    
    echo "=== Medical Centers Statistics ===\n\n";
    
    // Total centers
    $total = $conn->query("SELECT COUNT(*) FROM medical_centers")->fetchColumn();
    echo "Total Medical Centers: $total\n\n";
    
    // By country
    echo "--- Centers by Country ---\n";
    $stmt = $conn->query("
        SELECT country, COUNT(*) as count 
        FROM medical_centers 
        GROUP BY country 
        ORDER BY count DESC
    ");
    while ($row = $stmt->fetch()) {
        echo sprintf("  %-25s : %d\n", $row['country'], $row['count']);
    }
    
    // By city
    echo "\n--- Top 10 Cities ---\n";
    $stmt = $conn->query("
        SELECT city, country, COUNT(*) as count 
        FROM medical_centers 
        GROUP BY city, country 
        ORDER BY count DESC 
        LIMIT 10
    ");
    while ($row = $stmt->fetch()) {
        echo sprintf("  %-20s (%-15s) : %d\n", $row['city'], $row['country'], $row['count']);
    }
    
    // Appointments statistics
    echo "\n--- Appointment Statistics ---\n";
    $totalAppts = $conn->query("SELECT COUNT(*) FROM appointments")->fetchColumn();
    echo "Total Appointments: $totalAppts\n";
    
    if ($totalAppts > 0) {
        $stmt = $conn->query("
            SELECT m.name, m.country, COUNT(a.id) as count
            FROM medical_centers m
            LEFT JOIN appointments a ON m.id = a.medical_center_id
            GROUP BY m.id
            HAVING count > 0
            ORDER BY count DESC
            LIMIT 5
        ");
        
        echo "\nTop 5 Centers by Appointments:\n";
        while ($row = $stmt->fetch()) {
            echo sprintf("  %-40s : %d appointments\n", $row['name'], $row['count']);
        }
    }
}

function exportCenters() {
    $conn = getDBConnection();
    if (!$conn) {
        die("✗ Database connection failed\n");
    }
    
    $stmt = $conn->query("SELECT * FROM medical_centers ORDER BY country, city, name");
    $centers = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Remove password hashes from export
    foreach ($centers as &$center) {
        unset($center['password']);
    }
    
    $filename = 'medical_centers_export_' . date('Y-m-d_His') . '.json';
    file_put_contents($filename, json_encode($centers, JSON_PRETTY_PRINT));
    
    echo "✓ Exported " . count($centers) . " medical centers to: $filename\n";
}

// Main execution
try {
    switch ($command) {
        case 'list':
            $country = $argv[2] ?? null;
            listCenters($country);
            break;
            
        case 'countries':
            listCountries();
            break;
            
        case 'add':
            addCenter();
            break;
            
        case 'delete':
            $username = $argv[2] ?? null;
            deleteCenter($username);
            break;
            
        case 'reset-password':
            $username = $argv[2] ?? null;
            resetPassword($username);
            break;
            
        case 'stats':
            showStats();
            break;
            
        case 'export':
            exportCenters();
            break;
            
        case 'help':
        default:
            showHelp();
            break;
    }
} catch (Exception $e) {
    echo "✗ Error: " . $e->getMessage() . "\n";
    exit(1);
}
