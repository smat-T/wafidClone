<?php
/**
 * Add Medical Centers Script
 * Use this script to easily add multiple medical centers to the database
 */

require_once __DIR__ . '/src/config/database.php';

echo "=== Add Medical Centers to Database ===\n\n";

// Medical centers data - Add your centers here
$medicalCenters = [
    // Nigeria
    [
        'name' => 'Lagos Medical Center',
        'country' => 'Nigeria',
        'city' => 'Lagos',
        'address' => 'Victoria Island, Lagos',
        'phone' => '+234-1-2345678',
        'email' => 'info@lagosmedical.ng',
        'username' => 'lagos_medical',
        'password' => 'password123'
    ],
    [
        'name' => 'Abuja Health Clinic',
        'country' => 'Nigeria',
        'city' => 'Abuja',
        'address' => 'Central Business District, Abuja',
        'phone' => '+234-9-8765432',
        'email' => 'contact@abujahealth.ng',
        'username' => 'abuja_health',
        'password' => 'password123'
    ],
    
    // Pakistan
    [
        'name' => 'Karachi Medical Complex',
        'country' => 'Pakistan',
        'city' => 'Karachi',
        'address' => 'Clifton Block 5, Karachi',
        'phone' => '+92-21-35123456',
        'email' => 'info@karachimedical.pk',
        'username' => 'karachi_medical',
        'password' => 'password123'
    ],
    [
        'name' => 'Islamabad Health Center',
        'country' => 'Pakistan',
        'city' => 'Islamabad',
        'address' => 'F-7 Markaz, Islamabad',
        'phone' => '+92-51-2345678',
        'email' => 'contact@islamabadhealth.pk',
        'username' => 'islamabad_health',
        'password' => 'password123'
    ],
    [
        'name' => 'Lahore Diagnostic Center',
        'country' => 'Pakistan',
        'city' => 'Lahore',
        'address' => 'Gulberg III, Lahore',
        'phone' => '+92-42-35678901',
        'email' => 'info@lahorediagnostic.pk',
        'username' => 'lahore_diagnostic',
        'password' => 'password123'
    ],
    
    // Philippines
    [
        'name' => 'Manila Medical Center',
        'country' => 'Philippines',
        'city' => 'Manila',
        'address' => 'Ermita, Manila',
        'phone' => '+63-2-8123-4567',
        'email' => 'info@manilamedical.ph',
        'username' => 'manila_medical',
        'password' => 'password123'
    ],
    [
        'name' => 'Cebu Health Clinic',
        'country' => 'Philippines',
        'city' => 'Cebu',
        'address' => 'Cebu Business Park, Cebu City',
        'phone' => '+63-32-234-5678',
        'email' => 'contact@cebuhealth.ph',
        'username' => 'cebu_health',
        'password' => 'password123'
    ],
    
    // Egypt
    [
        'name' => 'Cairo Medical Center',
        'country' => 'Egypt',
        'city' => 'Cairo',
        'address' => 'Zamalek, Cairo',
        'phone' => '+20-2-2735-1234',
        'email' => 'info@cairomedical.eg',
        'username' => 'cairo_medical',
        'password' => 'password123'
    ],
    [
        'name' => 'Alexandria Health Center',
        'country' => 'Egypt',
        'city' => 'Alexandria',
        'address' => 'Smouha, Alexandria',
        'phone' => '+20-3-4567-890',
        'email' => 'contact@alexhealth.eg',
        'username' => 'alex_health',
        'password' => 'password123'
    ],
    
    // Indonesia
    [
        'name' => 'Jakarta Medical Center',
        'country' => 'Indonesia',
        'city' => 'Jakarta',
        'address' => 'Sudirman, Jakarta',
        'phone' => '+62-21-5789-1234',
        'email' => 'info@jakartamedical.id',
        'username' => 'jakarta_medical',
        'password' => 'password123'
    ],
    [
        'name' => 'Surabaya Health Clinic',
        'country' => 'Indonesia',
        'city' => 'Surabaya',
        'address' => 'Tunjungan, Surabaya',
        'phone' => '+62-31-5678-9012',
        'email' => 'contact@surabayahealth.id',
        'username' => 'surabaya_health',
        'password' => 'password123'
    ],
    
    // Malaysia
    [
        'name' => 'Kuala Lumpur Medical Center',
        'country' => 'Malaysia',
        'city' => 'Kuala Lumpur',
        'address' => 'KLCC, Kuala Lumpur',
        'phone' => '+60-3-2161-1234',
        'email' => 'info@klmedical.my',
        'username' => 'kl_medical',
        'password' => 'password123'
    ],
    [
        'name' => 'Penang Health Center',
        'country' => 'Malaysia',
        'city' => 'Penang',
        'address' => 'Georgetown, Penang',
        'phone' => '+60-4-226-1234',
        'email' => 'contact@penanghealth.my',
        'username' => 'penang_health',
        'password' => 'password123'
    ],
    
    // Turkey
    [
        'name' => 'Istanbul Medical Center',
        'country' => 'Turkey',
        'city' => 'Istanbul',
        'address' => 'Sisli, Istanbul',
        'phone' => '+90-212-234-5678',
        'email' => 'info@istanbulmedical.tr',
        'username' => 'istanbul_medical',
        'password' => 'password123'
    ],
    [
        'name' => 'Ankara Health Clinic',
        'country' => 'Turkey',
        'city' => 'Ankara',
        'address' => 'Cankaya, Ankara',
        'phone' => '+90-312-456-7890',
        'email' => 'contact@ankarahealth.tr',
        'username' => 'ankara_health',
        'password' => 'password123'
    ],
    
    // Morocco
    [
        'name' => 'Casablanca Medical Center',
        'country' => 'Morocco',
        'city' => 'Casablanca',
        'address' => 'Maarif, Casablanca',
        'phone' => '+212-522-234567',
        'email' => 'info@casamedical.ma',
        'username' => 'casa_medical',
        'password' => 'password123'
    ],
    [
        'name' => 'Rabat Health Center',
        'country' => 'Morocco',
        'city' => 'Rabat',
        'address' => 'Agdal, Rabat',
        'phone' => '+212-537-678901',
        'email' => 'contact@rabathealth.ma',
        'username' => 'rabat_health',
        'password' => 'password123'
    ],
    
    // Jordan
    [
        'name' => 'Amman Medical Center',
        'country' => 'Jordan',
        'city' => 'Amman',
        'address' => 'Abdoun, Amman',
        'phone' => '+962-6-592-1234',
        'email' => 'info@ammanmedical.jo',
        'username' => 'amman_medical',
        'password' => 'password123'
    ],
    
    // Lebanon
    [
        'name' => 'Beirut Medical Center',
        'country' => 'Lebanon',
        'city' => 'Beirut',
        'address' => 'Hamra, Beirut',
        'phone' => '+961-1-345678',
        'email' => 'info@beirutmedical.lb',
        'username' => 'beirut_medical',
        'password' => 'password123'
    ],
    
    // Oman
    [
        'name' => 'Muscat Medical Center',
        'country' => 'Oman',
        'city' => 'Muscat',
        'address' => 'Al Khuwair, Muscat',
        'phone' => '+968-24-567890',
        'email' => 'info@muscatmedical.om',
        'username' => 'muscat_medical',
        'password' => 'password123'
    ],
    
    // Bahrain
    [
        'name' => 'Manama Medical Center',
        'country' => 'Bahrain',
        'city' => 'Manama',
        'address' => 'Seef District, Manama',
        'phone' => '+973-1723-4567',
        'email' => 'info@manamamedical.bh',
        'username' => 'manama_medical',
        'password' => 'password123'
    ],
    
    // Singapore
    [
        'name' => 'Singapore Medical Center',
        'country' => 'Singapore',
        'city' => 'Singapore',
        'address' => 'Orchard Road, Singapore',
        'phone' => '+65-6234-5678',
        'email' => 'info@singaporemedical.sg',
        'username' => 'singapore_medical',
        'password' => 'password123'
    ],
    
    // Thailand
    [
        'name' => 'Bangkok Medical Center',
        'country' => 'Thailand',
        'city' => 'Bangkok',
        'address' => 'Sukhumvit, Bangkok',
        'phone' => '+66-2-234-5678',
        'email' => 'info@bangkokmedical.th',
        'username' => 'bangkok_medical',
        'password' => 'password123'
    ],
    
    // Vietnam
    [
        'name' => 'Ho Chi Minh Medical Center',
        'country' => 'Vietnam',
        'city' => 'Ho Chi Minh City',
        'address' => 'District 1, Ho Chi Minh City',
        'phone' => '+84-28-3823-4567',
        'email' => 'info@hcmmedical.vn',
        'username' => 'hcm_medical',
        'password' => 'password123'
    ],
    [
        'name' => 'Hanoi Health Center',
        'country' => 'Vietnam',
        'city' => 'Hanoi',
        'address' => 'Ba Dinh, Hanoi',
        'phone' => '+84-24-3734-5678',
        'email' => 'contact@hanoihealth.vn',
        'username' => 'hanoi_health',
        'password' => 'password123'
    ],
];

try {
    $conn = getDBConnection();
    
    if (!$conn) {
        die("✗ Error: Database connection failed\n");
    }
    
    echo "✓ Connected to database\n\n";
    
    $successCount = 0;
    $skipCount = 0;
    $errorCount = 0;
    
    $stmt = $conn->prepare("
        INSERT INTO medical_centers (name, country, city, address, phone, email, username, password) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?)
    ");
    
    foreach ($medicalCenters as $center) {
        // Hash the password
        $hashedPassword = password_hash($center['password'], PASSWORD_DEFAULT);
        
        try {
            // Check if username already exists
            $checkStmt = $conn->prepare("SELECT id FROM medical_centers WHERE username = ?");
            $checkStmt->execute([$center['username']]);
            
            if ($checkStmt->fetch()) {
                echo "⊘ Skipped: {$center['name']} (username '{$center['username']}' already exists)\n";
                $skipCount++;
                continue;
            }
            
            // Insert the medical center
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
            
            echo "✓ Added: {$center['name']} - {$center['city']}, {$center['country']}\n";
            $successCount++;
            
        } catch (PDOException $e) {
            echo "✗ Error adding {$center['name']}: " . $e->getMessage() . "\n";
            $errorCount++;
        }
    }
    
    echo "\n=== Summary ===\n";
    echo "Successfully added: $successCount\n";
    echo "Skipped (already exists): $skipCount\n";
    echo "Errors: $errorCount\n";
    echo "Total processed: " . count($medicalCenters) . "\n\n";
    
    // Show statistics by country
    echo "=== Medical Centers by Country ===\n";
    $statsStmt = $conn->query("
        SELECT country, COUNT(*) as count 
        FROM medical_centers 
        GROUP BY country 
        ORDER BY count DESC, country
    ");
    
    while ($row = $statsStmt->fetch()) {
        echo sprintf("%-20s : %d centers\n", $row['country'], $row['count']);
    }
    
    echo "\n✓ All medical centers have been processed!\n";
    echo "Default password for all centers: password123\n\n";
    
} catch (Exception $e) {
    echo "✗ Error: " . $e->getMessage() . "\n";
    exit(1);
}
