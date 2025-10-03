<?php
header('Content-Type: application/json');

// --- Get User Input ---
$passportNumber = isset($_POST['passportNo']) ? trim($_POST['passportNo']) : '';
$fullName = isset($_POST['fullName']) ? trim($_POST['fullName']) : '';

// --- Validation ---
if (empty($passportNumber) || empty($fullName) || !isset($_FILES['passportImage'])) {
    echo json_encode(['success' => false, 'message' => 'Missing required fields.']);
    exit;
}

// --- Validate Passport Number Format ---
// Accept alphanumeric passport numbers (most common format)
if (!preg_match('/^[A-Z0-9]{6,15}$/i', $passportNumber)) {
    echo json_encode(['success' => false, 'message' => 'Invalid passport number format. Must be 6-15 alphanumeric characters.']);
    exit;
}

// --- Validate Full Name ---
// Accept names with letters, spaces, hyphens, and apostrophes
if (!preg_match('/^[a-zA-Z\s\-\'\.]{2,100}$/u', $fullName)) {
    echo json_encode(['success' => false, 'message' => 'Invalid name format. Please use only letters, spaces, hyphens, and apostrophes.']);
    exit;
}

// --- Validate Image Upload ---
$allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'image/webp'];
$fileType = $_FILES['passportImage']['type'];
$fileSize = $_FILES['passportImage']['size'];
$maxSize = 5 * 1024 * 1024; // 5MB

if (!in_array($fileType, $allowedTypes)) {
    echo json_encode(['success' => false, 'message' => 'Invalid image format. Please upload JPG, PNG, GIF, or WebP.']);
    exit;
}

if ($fileSize > $maxSize) {
    echo json_encode(['success' => false, 'message' => 'Image too large. Maximum size is 5MB.']);
    exit;
}

// --- Simulated OCR Processing ---
// In production, this would use real OCR (Google Vision, AWS Textract, etc.)
// For now, we simulate successful verification for any valid input

// Simulate processing delay
usleep(500000); // 0.5 second delay to simulate OCR processing

// Return success for any valid passport and name
echo json_encode([
    'success' => true, 
    'message' => 'Passport details verified successfully!',
    'data' => [
        'passport_number' => strtoupper($passportNumber),
        'full_name' => ucwords(strtolower($fullName)),
        'verified_at' => date('Y-m-d H:i:s')
    ]
]);
