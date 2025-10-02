<?php
require_once __DIR__ . '/config/database.php';

header('Content-Type: application/json');

$country = isset($_GET['country']) ? $_GET['country'] : '';

if (empty($country)) {
    echo json_encode(['success' => false, 'message' => 'Country parameter is required']);
    exit;
}

try {
    $conn = getDBConnection();
    
    if (!$conn) {
        echo json_encode(['success' => false, 'message' => 'Database connection failed']);
        exit;
    }
    
    $stmt = $conn->prepare("SELECT id, name, city FROM medical_centers WHERE country = ? ORDER BY city, name");
    $stmt->execute([$country]);
    $centers = $stmt->fetchAll();
    
    echo json_encode(['success' => true, 'centers' => $centers]);
    
} catch (Exception $e) {
    error_log("Error fetching medical centers: " . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'Failed to fetch medical centers']);
}
