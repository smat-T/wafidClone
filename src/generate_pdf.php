<?php
require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/config/database.php';

$appointmentId = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if (!$appointmentId) {
    die('Invalid appointment ID');
}

try {
    $conn = getDBConnection();
    
    // Get appointment details with medical center info
    $stmt = $conn->prepare("
        SELECT a.*, m.name as center_name, m.city, m.country, m.address, m.phone, m.email
        FROM appointments a
        JOIN medical_centers m ON a.medical_center_id = m.id
        WHERE a.id = ?
    ");
    $stmt->execute([$appointmentId]);
    $appointment = $stmt->fetch();
    
    if (!$appointment) {
        die('Appointment not found');
    }
    
    // Create PDF
    $pdf = new TCPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);
    
    $pdf->SetCreator('Wafid Medical Center');
    $pdf->SetAuthor('Wafid Medical Center');
    $pdf->SetTitle('Appointment Confirmation');
    
    $pdf->setPrintHeader(false);
    $pdf->setPrintFooter(false);
    $pdf->AddPage();
    
    // HTML content
    $html = '
    <style>
        h1 { color: #2563eb; text-align: center; }
        .header { background-color: #eff6ff; padding: 15px; margin-bottom: 20px; }
        .info-row { margin: 10px 0; }
        .label { font-weight: bold; color: #374151; }
        .value { color: #1f2937; }
        .footer { margin-top: 30px; font-size: 10px; color: #6b7280; text-align: center; }
    </style>
    
    <div class="header">
        <h1>APPOINTMENT CONFIRMATION</h1>
        <p style="text-align: center; color: #059669; font-size: 14px;">✓ Your appointment has been confirmed</p>
    </div>
    
    <div class="info-row">
        <span class="label">Appointment Number:</span> 
        <span class="value" style="font-size: 16px; color: #dc2626;">' . htmlspecialchars($appointment['appointment_number']) . '</span>
    </div>
    
    <hr style="margin: 20px 0;">
    
    <h3 style="color: #1f2937;">Patient Information</h3>
    <div class="info-row"><span class="label">Full Name:</span> <span class="value">' . htmlspecialchars($appointment['full_name']) . '</span></div>
    <div class="info-row"><span class="label">Passport Number:</span> <span class="value">' . htmlspecialchars($appointment['passport_number']) . '</span></div>
    <div class="info-row"><span class="label">Nationality:</span> <span class="value">' . htmlspecialchars($appointment['nationality']) . '</span></div>
    <div class="info-row"><span class="label">Destination:</span> <span class="value">' . htmlspecialchars($appointment['destination_country']) . '</span></div>
    
    <hr style="margin: 20px 0;">
    
    <h3 style="color: #1f2937;">Appointment Details</h3>
    <div class="info-row"><span class="label">Medical Center:</span> <span class="value">' . htmlspecialchars($appointment['center_name']) . '</span></div>
    <div class="info-row"><span class="label">Location:</span> <span class="value">' . htmlspecialchars($appointment['city']) . ', ' . htmlspecialchars($appointment['country']) . '</span></div>
    <div class="info-row"><span class="label">Address:</span> <span class="value">' . htmlspecialchars($appointment['address']) . '</span></div>
    <div class="info-row"><span class="label">Contact:</span> <span class="value">' . htmlspecialchars($appointment['phone']) . '</span></div>
    <div class="info-row"><span class="label">Date:</span> <span class="value">' . date('l, F j, Y', strtotime($appointment['appointment_date'])) . '</span></div>
    <div class="info-row"><span class="label">Time:</span> <span class="value">' . date('h:i A', strtotime($appointment['appointment_time'])) . '</span></div>
    
    <hr style="margin: 20px 0;">
    
    <h3 style="color: #1f2937;">Payment Information</h3>
    <div class="info-row"><span class="label">Amount Paid:</span> <span class="value">$' . number_format($appointment['payment_amount'], 2) . '</span></div>
    <div class="info-row"><span class="label">Payment Date:</span> <span class="value">' . date('F j, Y h:i A', strtotime($appointment['payment_date'])) . '</span></div>
    <div class="info-row"><span class="label">Status:</span> <span class="value" style="color: #059669;">✓ PAID</span></div>
    
    <div class="footer">
        <p>Please bring this confirmation and your passport on the appointment date.</p>
        <p>For any queries, please contact the medical center directly.</p>
        <p style="margin-top: 10px;">Generated on ' . date('F j, Y h:i A') . '</p>
    </div>
    ';
    
    $pdf->writeHTML($html, true, false, true, false, '');
    $pdf->Output('Appointment_' . $appointment['appointment_number'] . '.pdf', 'I');
    
} catch (Exception $e) {
    error_log("PDF generation error: " . $e->getMessage());
    die('Error generating PDF');
}
