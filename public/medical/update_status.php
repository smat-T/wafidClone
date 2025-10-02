<?php
session_start();
header('Content-Type: application/json');

// Check if user is logged in
if (!isset($_SESSION['medical_center_id'])) {
    echo json_encode(['success' => false, 'message' => 'Not authenticated']);
    exit;
}

// Get input data
$input = json_decode(file_get_contents('php://input'), true);
$appointmentId = isset($input['appointmentId']) ? (int)$input['appointmentId'] : 0;
$status = isset($input['status']) ? $input['status'] : '';

// Validate input
if (!$appointmentId || !in_array($status, ['scheduled', 'completed', 'cancelled', 'no-show'])) {
    echo json_encode(['success' => false, 'message' => 'Invalid input']);
    exit;
}

require_once '../../src/config/database.php';
$conn = getDBConnection();

if (!$conn) {
    echo json_encode(['success' => false, 'message' => 'Database connection failed']);
    exit;
}

try {
    // Verify the appointment belongs to this medical center
    $stmt = $conn->prepare("SELECT id FROM appointments WHERE id = ? AND medical_center_id = ?");
    $stmt->execute([$appointmentId, $_SESSION['medical_center_id']]);
    
    if (!$stmt->fetch()) {
        echo json_encode(['success' => false, 'message' => 'Appointment not found or access denied']);
        exit;
    }
    
    // Update the status
    $stmt = $conn->prepare("UPDATE appointments SET status = ? WHERE id = ?");
    $result = $stmt->execute([$status, $appointmentId]);
    
    if ($result) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to update status']);
    }
    
} catch (Exception $e) {
    error_log("Error updating appointment status: " . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'An error occurred']);
}
?>
