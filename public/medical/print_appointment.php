<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['medical_center_id'])) {
    header('Location: login.php');
    exit;
}

if (!isset($_GET['id'])) {
    header('Location: dashboard.php');
    exit;
}

$appointmentId = (int)$_GET['id'];
require_once '../../src/config/database.php';
$conn = getDBConnection();

if (!$conn) {
    die('Database connection failed');
}

// Get appointment details
$stmt = $conn->prepare("
    SELECT a.*, m.name as center_name, m.city, m.country, m.address, m.phone, m.email
    FROM appointments a
    JOIN medical_centers m ON a.medical_center_id = m.id
    WHERE a.id = ? AND a.medical_center_id = ?
");
$stmt->execute([$appointmentId, $_SESSION['medical_center_id']]);
$appointment = $stmt->fetch();

if (!$appointment) {
    header('Location: dashboard.php');
    exit;
}

// Format dates
$appointmentDate = new DateTime($appointment['appointment_date']);
$paymentDate = new DateTime($appointment['payment_date']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Appointment #<?php echo htmlspecialchars($appointment['appointment_number']); ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        // Print the page when loaded
        window.onload = function() {
            window.print();
            // Close the window after printing
            setTimeout(function() {
                window.close();
            }, 500);
        };
    </script>
    <style>
        @media print {
            @page {
                size: A4;
                margin: 1cm;
            }
            body {
                font-size: 12pt;
                line-height: 1.4;
            }
            .no-print {
                display: none !important;
            }
            .print-border {
                border: 1px solid #000;
                padding: 15px;
                margin-bottom: 20px;
            }
        }
        .header-logo {
            max-width: 200px;
            height: auto;
        }
        .watermark {
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%) rotate(-45deg);
            font-size: 80px;
            color: rgba(0, 0, 0, 0.1);
            pointer-events: none;
            z-index: -1;
            white-space: nowrap;
        }
    </style>
</head>
<body class="bg-white p-8 max-w-4xl mx-auto">
    <!-- Watermark -->
    <div class="watermark no-print">
        Wafid Medical Center
    </div>

    <!-- Header -->
    <div class="text-center mb-8">
        <h1 class="text-3xl font-bold text-blue-800">Wafid Medical Center</h1>
        <p class="text-gray-600">Appointment Confirmation</p>
        <div class="mt-4 text-sm text-gray-500">
            <?php echo htmlspecialchars($appointment['center_name']); ?><br>
            <?php echo htmlspecialchars($appointment['address']); ?><br>
            <?php echo htmlspecialchars($appointment['city'] . ', ' . $appointment['country']); ?> | 
            Phone: <?php echo htmlspecialchars($appointment['phone']); ?>
        </div>
    </div>

    <!-- Appointment Info -->
    <div class="print-border mb-8">
        <div class="flex justify-between items-center mb-6 pb-4 border-b border-gray-200">
            <div>
                <h2 class="text-xl font-bold">Appointment Details</h2>
                <p class="text-sm text-gray-600">#<?php echo htmlspecialchars($appointment['appointment_number']); ?></p>
            </div>
            <div class="text-right">
                <div class="text-sm text-gray-500">Issued on</div>
                <div class="font-medium"><?php echo date('M j, Y'); ?></div>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <h3 class="text-lg font-medium text-gray-900 border-b border-gray-200 pb-2 mb-3">Patient Information</h3>
                <div class="space-y-2">
                    <div class="flex">
                        <div class="w-1/3 text-gray-600">Name:</div>
                        <div class="w-2/3 font-medium"><?php echo htmlspecialchars($appointment['full_name']); ?></div>
                    </div>
                    <div class="flex">
                        <div class="w-1/3 text-gray-600">Passport No:</div>
                        <div class="w-2/3"><?php echo htmlspecialchars($appointment['passport_number']); ?></div>
                    </div>
                    <div class="flex">
                        <div class="w-1/3 text-gray-600">Nationality:</div>
                        <div class="w-2/3"><?php echo htmlspecialchars($appointment['nationality']); ?></div>
                    </div>
                    <div class="flex">
                        <div class="w-1/3 text-gray-600">Destination:</div>
                        <div class="w-2/3"><?php echo htmlspecialchars($appointment['destination_country']); ?></div>
                    </div>
                </div>
            </div>

            <div>
                <h3 class="text-lg font-medium text-gray-900 border-b border-gray-200 pb-2 mb-3">Appointment Details</h3>
                <div class="space-y-2">
                    <div class="flex">
                        <div class="w-1/3 text-gray-600">Date:</div>
                        <div class="w-2/3 font-medium"><?php echo $appointmentDate->format('l, F j, Y'); ?></div>
                    </div>
                    <div class="flex">
                        <div class="w-1/3 text-gray-600">Time:</div>
                        <div class="w-2/3"><?php echo date('h:i A', strtotime($appointment['appointment_time'])); ?></div>
                    </div>
                    <div class="flex">
                        <div class="w-1/3 text-gray-600">Status:</div>
                        <div class="w-2/3">
                            <?php
                            $statusClasses = [
                                'scheduled' => 'text-yellow-600',
                                'completed' => 'text-green-600',
                                'cancelled' => 'text-red-600',
                                'no-show' => 'text-gray-600'
                            ];
                            $statusText = ucfirst(str_replace('-', ' ', $appointment['status']));
                            ?>
                            <span class="font-medium <?php echo $statusClasses[$appointment['status']]; ?>">
                                <?php echo $statusText; ?>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="mt-6 pt-4 border-t border-gray-200">
            <h3 class="text-lg font-medium text-gray-900 border-b border-gray-200 pb-2 mb-3">Payment Information</h3>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <div class="text-gray-600">Amount Paid</div>
                    <div class="text-xl font-bold text-green-600">$<?php echo number_format($appointment['payment_amount'], 2); ?></div>
                </div>
                <div>
                    <div class="text-gray-600">Payment Status</div>
                    <div class="font-medium">
                        <span class="text-green-600">
                            <?php echo ucfirst($appointment['payment_status']); ?>
                        </span>
                    </div>
                </div>
                <div class="col-span-2">
                    <div class="text-gray-600">Payment Date</div>
                    <div><?php echo $paymentDate->format('M j, Y h:i A'); ?></div>
                </div>
                <div class="col-span-2">
                    <div class="text-gray-600">Transaction ID</div>
                    <div class="font-mono text-sm"><?php echo htmlspecialchars($appointment['stripe_payment_id']); ?></div>
                </div>
            </div>
        </div>
    </div>

    <!-- Instructions -->
    <div class="bg-blue-50 p-4 rounded-lg border border-blue-200 mb-8">
        <h3 class="font-medium text-blue-800 mb-2">Important Instructions</h3>
        <ul class="list-disc list-inside text-sm text-gray-700 space-y-1">
            <li>Please arrive 15 minutes before your scheduled appointment time.</li>
            <li>Bring your original passport and any previous medical reports.</li>
            <li>Fasting is not required unless specified otherwise.</li>
            <li>Wear loose-fitting clothing for the medical examination.</li>
            <li>Contact the medical center immediately if you need to reschedule.</li>
        </ul>
    </div>

    <!-- Footer -->
    <div class="text-center text-xs text-gray-500 mt-8 pt-4 border-t border-gray-200">
        <p>This is an official document from Wafid Medical Center. Please present this at the reception.</p>
        <p class="mt-2">For any inquiries, please contact: <?php echo htmlspecialchars($appointment['email']); ?> | <?php echo htmlspecialchars($appointment['phone']); ?></p>
    </div>

    <!-- Print Button -->
    <div class="no-print mt-8 text-center">
        <button onclick="window.print()" class="bg-blue-600 text-white px-6 py-2 rounded-md hover:bg-blue-700">
            Print this page
        </button>
        <button onclick="window.close()" class="ml-4 bg-gray-200 text-gray-800 px-6 py-2 rounded-md hover:bg-gray-300">
            Close
        </button>
    </div>
</body>
</html>
