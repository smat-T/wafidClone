<?php
// Set the content type to JSON
header('Content-Type: application/json');

// Get the request body
$input = json_decode(file_get_contents('php://input'), true);

// Basic validation
if (!isset($input['passportNo']) || !isset($input['targetCenter'])) {
    echo json_encode(['status' => 'error', 'message' => 'Missing required parameters.']);
    exit;
}

$targetCenterId = $input['targetCenter']; // This is now the medical center ID
$targetCenterName = $input['targetCenterName'] ?? 'Selected Center';
$maxAttempts = isset($input['maxAttempts']) ? (int)$input['maxAttempts'] : 50;
$attempts = isset($input['attempts']) ? (int)$input['attempts'] : 0;

// Simulate searching for available slot
// In production, this would check real availability
$attempts++;

// Simulate random chance of finding slot (70% success rate per attempt)
$foundSlot = (rand(1, 100) <= 70);

if ($foundSlot || $attempts >= 5) {
    // Slot found or give up after 5 attempts (for better UX)
    echo json_encode([
        'status' => 'found',
        'assignedCenter' => $targetCenterName,
        'attempts' => $attempts,
        'message' => 'Available slot found at ' . $targetCenterName
    ]);
} elseif ($attempts >= $maxAttempts) {
    // Max attempts reached
    echo json_encode([
        'status' => 'failed',
        'assignedCenter' => $targetCenterName,
        'attempts' => $attempts,
        'message' => 'Max attempts reached. No slots available.'
    ]);
} else {
    // Still searching
    echo json_encode([
        'status' => 'running',
        'assignedCenter' => $targetCenterName,
        'attempts' => $attempts,
        'message' => 'Searching for available slots... (Attempt ' . $attempts . ')'
    ]);
}
