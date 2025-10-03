<?php
require_once __DIR__ . '/config/database.php';

header('Content-Type: application/json');

// Get POST data
$input = json_decode(file_get_contents('php://input'), true);

// Validate required fields
$required = ['passportNo', 'fullName', 'nationality', 'destination', 'medicalCenterId', 'paymentAmount'];
foreach ($required as $field) {
    if (!isset($input[$field]) || empty($input[$field])) {
        echo json_encode(['success' => false, 'message' => "Missing required field: $field"]);
        exit;
    }
}

try {
    $conn = getDBConnection();
    
    if (!$conn) {
        echo json_encode(['success' => false, 'message' => 'Database connection failed']);
        exit;
    }
    
    // Generate unique appointment number
    $appointmentNumber = 'WMC-' . date('Ymd') . '-' . strtoupper(substr(md5(uniqid()), 0, 6));
    
    // Generate unique share token
    $shareToken = bin2hex(random_bytes(16));
    
    // Set appointment date (next available date - for demo, 3 days from now)
    $appointmentDate = date('Y-m-d', strtotime('+3 days'));
    $appointmentTime = '10:00:00'; // Default time
    
    // Insert appointment
    $stmt = $conn->prepare("
        INSERT INTO appointments (
            appointment_number, passport_number, full_name, nationality, 
            destination_country, medical_center_id, appointment_date, appointment_time,
            payment_amount, payment_status, payment_date, stripe_payment_id, share_token
        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 'completed', NOW(), ?, ?)
    ");
    
    $stmt->execute([
        $appointmentNumber,
        $input['passportNo'],
        $input['fullName'],
        $input['nationality'],
        $input['destination'],
        $input['medicalCenterId'],
        $appointmentDate,
        $appointmentTime,
        $input['paymentAmount'],
        $input['stripePaymentId'] ?? null,
        $shareToken
    ]);
    
    $appointmentId = $conn->lastInsertId();
    
    // Get medical center details
    $stmt = $conn->prepare("SELECT name, city, country, address, phone FROM medical_centers WHERE id = ?");
    $stmt->execute([$input['medicalCenterId']]);
    $center = $stmt->fetch();
    
    // Generate shareable link
    $shareLink = 'http://' . $_SERVER['HTTP_HOST'] . '/appointment/view.php?token=' . $shareToken;
    
    echo json_encode([
        'success' => true,
        'appointmentId' => $appointmentId,
        'appointmentNumber' => $appointmentNumber,
        'appointmentDate' => $appointmentDate,
        'appointmentTime' => $appointmentTime,
        'shareToken' => $shareToken,
        'shareLink' => $shareLink,
        'medicalCenter' => $center
    ]);
    
} catch (Exception $e) {
    error_log("Error saving appointment: " . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'Failed to save appointment']);
}
