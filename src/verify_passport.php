<?php
header('Content-Type: application/json');

// --- Simulated OCR Data ---
// In a real application, you would use an OCR library to extract this from the image.
$simulatedData = [
    'passport_number' => 'AB0384848',
    'full_name' => 'John Doe'
];

// --- Get User Input ---
$passportNumber = isset($_POST['passportNo']) ? $_POST['passportNo'] : '';
$fullName = isset($_POST['fullName']) ? $_POST['fullName'] : '';

// --- Validation ---
if (empty($passportNumber) || empty($fullName) || !isset($_FILES['passportImage'])) {
    echo json_encode(['success' => false, 'message' => 'Missing required fields.']);
    exit;
}

// --- Comparison Logic ---
$isPassportNumberMatch = (strtolower($passportNumber) === strtolower($simulatedData['passport_number']));
$isFullNameMatch = (strtolower($fullName) === strtolower($simulatedData['full_name']));

if ($isPassportNumberMatch && $isFullNameMatch) {
    echo json_encode(['success' => true, 'message' => 'Passport details verified successfully!']);
} else {
    $errors = [];
    if (!$isPassportNumberMatch) {
        $errors[] = 'Passport number does not match.';
    }
    if (!$isFullNameMatch) {
        $errors[] = 'Full name does not match.';
    }
    echo json_encode(['success' => false, 'message' => implode(' ', $errors)]);
}
