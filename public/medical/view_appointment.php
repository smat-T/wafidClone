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
    <title>Appointment #<?php echo htmlspecialchars($appointment['appointment_number']); ?> - Wafid Medical Center</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="bg-gray-100">
    <!-- Header -->
    <header class="bg-white shadow">
        <div class="max-w-7xl mx-auto px-4 py-4 sm:px-6 lg:px-8 flex justify-between items-center">
            <h1 class="text-2xl font-bold text-gray-900">
                <a href="dashboard.php" class="text-blue-600 hover:text-blue-800">Dashboard</a> 
                <span class="text-gray-400">/</span> 
                Appointment #<?php echo htmlspecialchars($appointment['appointment_number']); ?>
            </h1>
            <div class="flex items-center space-x-4">
                <span class="text-gray-700"><?php echo htmlspecialchars($_SESSION['medical_center_name']); ?></span>
                <a href="logout.php" class="text-blue-600 hover:text-blue-800">Logout</a>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="max-w-4xl mx-auto px-4 py-6 sm:px-6 lg:px-8">
        <div class="bg-white shadow overflow-hidden sm:rounded-lg">
            <div class="px-4 py-5 sm:px-6 border-b border-gray-200">
                <div class="flex justify-between items-center">
                    <div>
                        <h3 class="text-lg leading-6 font-medium text-gray-900">
                            Appointment Details
                        </h3>
                        <p class="mt-1 max-w-2xl text-sm text-gray-500">
                            Detailed information about the appointment
                        </p>
                    </div>
                    <div>
                        <?php
                        $statusClasses = [
                            'scheduled' => 'bg-yellow-100 text-yellow-800',
                            'completed' => 'bg-green-100 text-green-800',
                            'cancelled' => 'bg-red-100 text-red-800',
                            'no-show' => 'bg-gray-100 text-gray-800'
                        ];
                        $statusText = ucfirst(str_replace('-', ' ', $appointment['status']));
                        ?>
                        <span class="px-3 py-1 inline-flex text-sm leading-5 font-semibold rounded-full <?php echo $statusClasses[$appointment['status']]; ?>">
                            <?php echo $statusText; ?>
                        </span>
                    </div>
                </div>
            </div>
            <div class="border-t border-gray-200">
                <dl>
                    <div class="bg-gray-50 px-4 py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
                        <dt class="text-sm font-medium text-gray-500">Appointment Number</dt>
                        <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-span-2 font-mono">
                            <?php echo htmlspecialchars($appointment['appointment_number']); ?>
                        </dd>
                    </div>
                    <div class="bg-white px-4 py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
                        <dt class="text-sm font-medium text-gray-500">Patient Name</dt>
                        <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-span-2">
                            <?php echo htmlspecialchars($appointment['full_name']); ?>
                        </dd>
                    </div>
                    <div class="bg-gray-50 px-4 py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
                        <dt class="text-sm font-medium text-gray-500">Passport Number</dt>
                        <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-span-2">
                            <?php echo htmlspecialchars($appointment['passport_number']); ?>
                        </dd>
                    </div>
                    <div class="bg-white px-4 py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
                        <dt class="text-sm font-medium text-gray-500">Nationality</dt>
                        <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-span-2">
                            <?php echo htmlspecialchars($appointment['nationality']); ?>
                        </dd>
                    </div>
                    <div class="bg-gray-50 px-4 py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
                        <dt class="text-sm font-medium text-gray-500">Appointment Date & Time</dt>
                        <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-span-2">
                            <?php echo $appointmentDate->format('l, F j, Y \a\t h:i A'); ?>
                        </dd>
                    </div>
                    <div class="bg-white px-4 py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
                        <dt class="text-sm font-medium text-gray-500">Medical Center</dt>
                        <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-span-2">
                            <?php echo htmlspecialchars($appointment['center_name']); ?>
                            <p class="text-gray-500 text-sm mt-1">
                                <?php echo htmlspecialchars($appointment['address']); ?><br>
                                <?php echo htmlspecialchars($appointment['city'] . ', ' . $appointment['country']); ?><br>
                                Phone: <?php echo htmlspecialchars($appointment['phone']); ?>
                            </p>
                        </dd>
                    </div>
                    <div class="bg-gray-50 px-4 py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
                        <dt class="text-sm font-medium text-gray-500">Payment Information</dt>
                        <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-span-2">
                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <p class="text-gray-500">Amount</p>
                                    <p class="font-medium">$<?php echo number_format($appointment['payment_amount'], 2); ?></p>
                                </div>
                                <div>
                                    <p class="text-gray-500">Status</p>
                                    <p class="font-medium text-green-600">
                                        <?php echo $appointment['payment_status'] === 'completed' ? 'Paid' : ucfirst($appointment['payment_status']); ?>
                                    </p>
                                </div>
                                <div>
                                    <p class="text-gray-500">Payment Date</p>
                                    <p class="font-medium"><?php echo $paymentDate->format('M j, Y h:i A'); ?></p>
                                </div>
                                <div>
                                    <p class="text-gray-500">Payment ID</p>
                                    <p class="font-mono text-sm"><?php echo htmlspecialchars($appointment['stripe_payment_id']); ?></p>
                                </div>
                            </div>
                        </dd>
                    </div>
                    <?php if ($appointment['notes']): ?>
                    <div class="bg-white px-4 py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
                        <dt class="text-sm font-medium text-gray-500">Notes</dt>
                        <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-span-2">
                            <?php echo nl2br(htmlspecialchars($appointment['notes'])); ?>
                        </dd>
                    </div>
                    <?php endif; ?>
                </dl>
            </div>
            <div class="px-4 py-4 bg-gray-50 sm:px-6 flex justify-between">
                <a href="dashboard.php" class="inline-flex items-center px-4 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                    <i class="fas fa-arrow-left mr-2"></i> Back to Dashboard
                </a>
                <div class="space-x-3">
                    <?php if ($appointment['status'] === 'scheduled'): ?>
                        <button onclick="updateStatus('completed')" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-green-600 hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500">
                            <i class="fas fa-check-circle mr-2"></i> Mark as Completed
                        </button>
                        <button onclick="updateStatus('cancelled')" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-red-600 hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500">
                            <i class="fas fa-times-circle mr-2"></i> Cancel Appointment
                        </button>
                    <?php endif; ?>
                    <a href="print_appointment.php?id=<?php echo $appointmentId; ?>" target="_blank" class="inline-flex items-center px-4 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                        <i class="fas fa-print mr-2"></i> Print
                    </a>
                </div>
            </div>
        </div>
    </main>

    <script>
    function updateStatus(status) {
        if (confirm(`Are you sure you want to mark this appointment as ${status}?`)) {
            const formData = new FormData();
            formData.append('appointmentId', <?php echo $appointmentId; ?>);
            formData.append('status', status);
            
            fetch('update_status.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    window.location.reload();
                } else {
                    alert('Failed to update status: ' + (data.message || 'Unknown error'));
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('An error occurred while updating the status');
            });
        }
    }
    </script>
</body>
</html>
