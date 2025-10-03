<?php
require_once __DIR__ . '/../../src/config/database.php';

// Get appointment by unique token or ID
$token = $_GET['token'] ?? '';
$id = $_GET['id'] ?? 0;

if (empty($token) && empty($id)) {
    die('Invalid appointment link');
}

try {
    $conn = getDBConnection();
    
    if ($token) {
        // Get appointment by token
        $stmt = $conn->prepare("
            SELECT a.*, m.name as center_name, m.city, m.country, m.address, m.phone, m.email
            FROM appointments a
            JOIN medical_centers m ON a.medical_center_id = m.id
            WHERE a.share_token = ?
        ");
        $stmt->execute([$token]);
    } else {
        // Get appointment by ID (for backward compatibility)
        $stmt = $conn->prepare("
            SELECT a.*, m.name as center_name, m.city, m.country, m.address, m.phone, m.email
            FROM appointments a
            JOIN medical_centers m ON a.medical_center_id = m.id
            WHERE a.id = ?
        ");
        $stmt->execute([$id]);
    }
    
    $appointment = $stmt->fetch();
    
    if (!$appointment) {
        die('Appointment not found');
    }
    
    // Generate GCC Slip Number
    $gccSlipNo = date('ymd', strtotime($appointment['created_at'])) . str_pad($appointment['id'], 8, '0', STR_PAD_LEFT);
    $merchantRef = 'Appointment-' . $gccSlipNo . '-' . substr(md5($appointment['appointment_number']), 0, 8);
    
    // Split name
    $nameParts = explode(' ', $appointment['full_name'], 2);
    $firstName = $nameParts[0];
    $lastName = $nameParts[1] ?? '';
    
    // Calculate dates
    $validityDate = date('d/M/Y', strtotime($appointment['created_at'] . ' +30 days'));
    $generatedDate = date('d/M/Y', strtotime($appointment['created_at']));
    
    // Generate shareable link
    $shareToken = $appointment['share_token'] ?? bin2hex(random_bytes(16));
    $shareLink = 'http://' . $_SERVER['HTTP_HOST'] . '/appointment/view.php?token=' . $shareToken;
    
} catch (Exception $e) {
    error_log("Error loading appointment: " . $e->getMessage());
    die('Error loading appointment');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Medical Examination Appointment Slip</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        @media print {
            .no-print { display: none !important; }
            body { background: white; }
            .container { max-width: 100%; margin: 0; padding: 20px; }
        }
        .barcode {
            font-family: 'Libre Barcode 128', monospace;
            font-size: 48px;
            letter-spacing: 2px;
        }
    </style>
</head>
<body class="bg-gray-100">
    <!-- Action Buttons (No Print) -->
    <div class="no-print fixed top-4 right-4 flex gap-3 z-50">
        <button onclick="window.print()" class="bg-gray-800 text-white px-6 py-3 rounded-lg shadow-lg hover:bg-gray-700 transition flex items-center gap-2">
            <i class="fas fa-print"></i> Print
        </button>
        <a href="../api/generate_pdf.php?id=<?php echo $appointment['id']; ?>" target="_blank" class="bg-blue-600 text-white px-6 py-3 rounded-lg shadow-lg hover:bg-blue-700 transition flex items-center gap-2">
            <i class="fas fa-download"></i> Download PDF
        </a>
        <button onclick="copyShareLink()" class="bg-green-600 text-white px-6 py-3 rounded-lg shadow-lg hover:bg-green-700 transition flex items-center gap-2">
            <i class="fas fa-share-alt"></i> Share
        </button>
    </div>

    <!-- Appointment Slip -->
    <div class="container mx-auto max-w-4xl my-8">
        <div class="bg-white shadow-2xl rounded-lg overflow-hidden">
            <!-- Header -->
            <div class="bg-gray-800 text-white py-6 px-8">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-4">
                        <div class="text-3xl">🏥</div>
                        <div>
                            <h1 class="text-2xl font-bold">Wafid</h1>
                            <p class="text-sm text-gray-300">Medical Examination System</p>
                        </div>
                    </div>
                    <div class="text-right">
                        <div class="text-sm text-gray-300">Gulf Health Council</div>
                        <div class="flex items-center gap-2 mt-1">
                            <span class="text-2xl">🌍</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="p-8">
                <!-- Title -->
                <div class="bg-gray-100 py-4 px-6 rounded-lg mb-6 text-center">
                    <h2 class="text-xl font-bold text-gray-800">Medical Examination Appointment Slip</h2>
                </div>

                <!-- Patient Information -->
                <div class="grid grid-cols-2 gap-6 mb-6">
                    <div>
                        <div class="text-xs text-gray-500 mb-1">Merchant reference №</div>
                        <div class="font-semibold text-gray-800"><?php echo htmlspecialchars($merchantRef); ?></div>
                    </div>
                    <div></div>
                    
                    <div>
                        <div class="text-xs text-gray-500 mb-1">GCC Slip №</div>
                        <div class="font-semibold text-gray-800"><?php echo $gccSlipNo; ?></div>
                    </div>
                    <div></div>
                    
                    <div>
                        <div class="text-xs text-gray-500 mb-1">First name</div>
                        <div class="font-semibold text-gray-800"><?php echo htmlspecialchars(strtoupper($firstName)); ?></div>
                    </div>
                    <div>
                        <div class="text-xs text-gray-500 mb-1">Nationality</div>
                        <div class="font-semibold text-gray-800"><?php echo htmlspecialchars($appointment['nationality']); ?></div>
                    </div>
                    
                    <div>
                        <div class="text-xs text-gray-500 mb-1">Last name</div>
                        <div class="font-semibold text-gray-800"><?php echo htmlspecialchars(strtoupper($lastName)); ?></div>
                    </div>
                    <div>
                        <div class="text-xs text-gray-500 mb-1">National ID</div>
                        <div class="font-semibold text-gray-800">-</div>
                    </div>
                    
                    <div>
                        <div class="text-xs text-gray-500 mb-1">Gender</div>
                        <div class="font-semibold text-gray-800">Male</div>
                    </div>
                    <div>
                        <div class="text-xs text-gray-500 mb-1">Marital status</div>
                        <div class="font-semibold text-gray-800">-</div>
                    </div>
                    
                    <div>
                        <div class="text-xs text-gray-500 mb-1">Country travelling to</div>
                        <div class="font-semibold text-gray-800"><?php echo htmlspecialchars($appointment['destination_country']); ?></div>
                    </div>
                    <div>
                        <div class="text-xs text-gray-500 mb-1">Date of Birth</div>
                        <div class="font-semibold text-gray-800">-</div>
                    </div>
                    
                    <div>
                        <div class="text-xs text-gray-500 mb-1">Passport №</div>
                        <div class="font-semibold text-gray-800"><?php echo htmlspecialchars($appointment['passport_number']); ?></div>
                    </div>
                    <div>
                        <div class="text-xs text-gray-500 mb-1">Passport expiry date</div>
                        <div class="font-semibold text-gray-800">-</div>
                    </div>
                    
                    <div>
                        <div class="text-xs text-gray-500 mb-1">Passport issues place</div>
                        <div class="font-semibold text-gray-800"><?php echo htmlspecialchars(strtoupper($appointment['city'])); ?></div>
                    </div>
                    <div>
                        <div class="text-xs text-gray-500 mb-1">Passport issue date</div>
                        <div class="font-semibold text-gray-800">-</div>
                    </div>
                    
                    <div>
                        <div class="text-xs text-gray-500 mb-1">Applied position</div>
                        <div class="font-semibold text-gray-800">Labour</div>
                    </div>
                    <div>
                        <div class="text-xs text-gray-500 mb-1">Payment status</div>
                        <div class="font-semibold text-green-600">✓ PAID</div>
                    </div>
                    
                    <div>
                        <div class="text-xs text-gray-500 mb-1">Amount</div>
                        <div class="font-semibold text-gray-800"><?php echo number_format($appointment['payment_amount'], 0); ?> USD</div>
                    </div>
                    <div>
                        <div class="text-xs text-gray-500 mb-1">Appointment Type</div>
                        <div class="font-semibold text-gray-800">Standard</div>
                    </div>
                </div>

                <!-- Medical Center Information -->
                <div class="bg-gray-100 py-3 px-6 rounded-lg mb-4">
                    <h3 class="font-bold text-gray-800 mb-3">Medical center information</h3>
                </div>
                
                <div class="mb-6 pl-4">
                    <div class="font-bold text-lg mb-3"><?php echo htmlspecialchars(strtoupper($appointment['center_name'])); ?></div>
                    <div class="space-y-2 text-gray-700">
                        <div class="flex items-start gap-2">
                            <i class="fas fa-map-marker-alt text-gray-400 mt-1"></i>
                            <span><?php echo htmlspecialchars($appointment['address']); ?></span>
                        </div>
                        <div class="flex items-center gap-2">
                            <i class="fas fa-phone text-gray-400"></i>
                            <span><?php echo htmlspecialchars($appointment['phone']); ?></span>
                        </div>
                        <div class="flex items-center gap-2">
                            <i class="fas fa-envelope text-gray-400"></i>
                            <span><?php echo htmlspecialchars($appointment['email']); ?></span>
                        </div>
                    </div>
                </div>

                <!-- Barcode -->
                <div class="text-center my-8">
                    <svg id="barcode"></svg>
                </div>

                <!-- Footer Information -->
                <div class="grid grid-cols-2 gap-4 mt-6 pt-6 border-t border-gray-200">
                    <div>
                        <div class="text-xs text-gray-500 mb-1">Generated data</div>
                        <div class="font-semibold text-gray-800"><?php echo $generatedDate; ?></div>
                    </div>
                    <div class="text-right">
                        <div class="bg-blue-100 text-blue-800 px-4 py-2 rounded-lg inline-block">
                            <i class="fas fa-info-circle"></i> Slip is valid only till <?php echo $validityDate; ?>
                        </div>
                    </div>
                </div>

                <!-- Appointment Date -->
                <div class="mt-6 p-4 bg-green-50 border border-green-200 rounded-lg text-center">
                    <div class="text-sm text-gray-600 mb-1">Appointment Date & Time</div>
                    <div class="text-lg font-bold text-gray-800">
                        <?php echo date('l, F j, Y', strtotime($appointment['appointment_date'])); ?> 
                        at <?php echo date('h:i A', strtotime($appointment['appointment_time'])); ?>
                    </div>
                </div>

                <!-- Instructions -->
                <div class="mt-6 text-center text-sm text-gray-600">
                    <p>Please bring this slip and your original passport to the medical center on your appointment date.</p>
                </div>
            </div>
        </div>

        <!-- Share Link Section (No Print) -->
        <div class="no-print mt-6 bg-white rounded-lg shadow-lg p-6">
            <h3 class="font-bold text-gray-800 mb-3 flex items-center gap-2">
                <i class="fas fa-share-alt text-blue-600"></i>
                Share this appointment slip
            </h3>
            <div class="flex gap-3">
                <input type="text" id="shareLink" value="<?php echo $shareLink; ?>" readonly 
                       class="flex-1 px-4 py-2 border border-gray-300 rounded-lg bg-gray-50 text-sm">
                <button onclick="copyShareLink()" class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 transition">
                    <i class="fas fa-copy"></i> Copy Link
                </button>
            </div>
            <p class="text-xs text-gray-500 mt-2">Anyone with this link can view and download this appointment slip</p>
        </div>
    </div>

    <!-- Barcode Generation Script -->
    <script src="https://cdn.jsdelivr.net/npm/jsbarcode@3.11.5/dist/JsBarcode.all.min.js"></script>
    <script>
        // Generate barcode
        JsBarcode("#barcode", "<?php echo $gccSlipNo; ?>", {
            format: "CODE128",
            width: 2,
            height: 60,
            displayValue: true,
            fontSize: 14,
            margin: 10
        });

        // Copy share link function
        function copyShareLink() {
            const input = document.getElementById('shareLink');
            input.select();
            input.setSelectionRange(0, 99999);
            document.execCommand('copy');
            
            // Show feedback
            const btn = event.target.closest('button');
            const originalText = btn.innerHTML;
            btn.innerHTML = '<i class="fas fa-check"></i> Copied!';
            btn.classList.remove('bg-blue-600', 'hover:bg-blue-700');
            btn.classList.add('bg-green-600');
            
            setTimeout(() => {
                btn.innerHTML = originalText;
                btn.classList.remove('bg-green-600');
                btn.classList.add('bg-blue-600', 'hover:bg-blue-700');
            }, 2000);
        }

        // Print function
        window.onafterprint = function() {
            console.log('Print completed');
        };
    </script>
</body>
</html>
