<?php
require_once __DIR__ . '/src/config/database.php';

$conn = getDBConnection();
$username = 'altawaf_dhaka';
$password = 'password123';
$hash = password_hash($password, PASSWORD_DEFAULT);

$stmt = $conn->prepare("UPDATE medical_centers SET password = ? WHERE username = ?");
$stmt->execute([$hash, $username]);

echo "✓ Password reset for $username\n";
echo "Username: $username\n";
echo "Password: $password\n";
