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
    
    // Generate GCC Slip Number (similar to real Wafid)
    $gccSlipNo = date('ymd') . str_pad($appointmentId, 8, '0', STR_PAD_LEFT);
    $merchantRef = 'Appointment-' . $gccSlipNo . '-' . substr(md5($appointment['appointment_number']), 0, 8);
    
    // Split name into first and last
    $nameParts = explode(' ', $appointment['full_name'], 2);
    $firstName = $nameParts[0];
    $lastName = $nameParts[1] ?? '';
    
    // Calculate validity date (30 days from generation)
    $validityDate = date('d/M/Y', strtotime('+30 days'));
    $generatedDate = date('d/M/Y');
    
    // HTML content matching real Wafid format
    $html = '
    <style>
        body { font-family: Arial, sans-serif; font-size: 11px; color: #333; }
        .header-bar { background-color: #2d3748; color: white; padding: 15px; text-align: center; }
        .header-bar h1 { margin: 0; font-size: 18px; font-weight: bold; }
        .slip-title { background-color: #e2e8f0; padding: 10px; text-align: center; font-size: 14px; font-weight: bold; margin: 15px 0; }
        .field-row { margin: 8px 0; }
        .field-label { color: #718096; font-size: 10px; display: inline-block; width: 180px; }
        .field-value { color: #2d3748; font-weight: 600; }
        .section-title { background-color: #e2e8f0; padding: 8px; font-weight: bold; margin: 15px 0 10px 0; }
        .two-column { width: 100%; }
        .two-column td { vertical-align: top; padding: 5px; }
        .paid-badge { color: #22c55e; font-weight: bold; }
        .barcode-section { text-align: center; margin: 20px 0; }
        .footer-info { text-align: center; margin: 15px 0; font-size: 10px; color: #718096; }
        .validity-notice { background-color: #dbeafe; padding: 8px; margin: 10px 0; text-align: center; color: #1e40af; font-size: 10px; }
    </style>
    
    <div class="header-bar">
        <h1>Medical Examination Registration Confirmation</h1>
    </div>
    
    <div class="slip-title">Medical Examination Appointment Slip</div>
    
    <table class="two-column" cellpadding="0" cellspacing="0">
        <tr>
            <td width="50%">
                <div class="field-row">
                    <span class="field-label">Merchant reference №</span><br>
                    <span class="field-value">' . htmlspecialchars($merchantRef) . '</span>
                </div>
            </td>
            <td width="50%"></td>
        </tr>
        <tr>
            <td>
                <div class="field-row">
                    <span class="field-label">GCC Slip №</span><br>
                    <span class="field-value">' . $gccSlipNo . '</span>
                </div>
            </td>
            <td></td>
        </tr>
        <tr>
            <td>
                <div class="field-row">
                    <span class="field-label">First name</span><br>
                    <span class="field-value">' . htmlspecialchars(strtoupper($firstName)) . '</span>
                </div>
            </td>
            <td>
                <div class="field-row">
                    <span class="field-label">Nationality</span><br>
                    <span class="field-value">' . htmlspecialchars($appointment['nationality']) . '</span>
                </div>
            </td>
        </tr>
        <tr>
            <td>
                <div class="field-row">
                    <span class="field-label">Last name</span><br>
                    <span class="field-value">' . htmlspecialchars(strtoupper($lastName)) . '</span>
                </div>
            </td>
            <td>
                <div class="field-row">
                    <span class="field-label">National ID</span><br>
                    <span class="field-value">-</span>
                </div>
            </td>
        </tr>
        <tr>
            <td>
                <div class="field-row">
                    <span class="field-label">Gender</span><br>
                    <span class="field-value">Male</span>
                </div>
            </td>
            <td>
                <div class="field-row">
                    <span class="field-label">Marital status</span><br>
                    <span class="field-value">-</span>
                </div>
            </td>
        </tr>
        <tr>
            <td>
                <div class="field-row">
                    <span class="field-label">Country travelling to</span><br>
                    <span class="field-value">' . htmlspecialchars($appointment['destination_country']) . '</span>
                </div>
            </td>
            <td>
                <div class="field-row">
                    <span class="field-label">Date of Birth</span><br>
                    <span class="field-value">-</span>
                </div>
            </td>
        </tr>
        <tr>
            <td>
                <div class="field-row">
                    <span class="field-label">Passport №</span><br>
                    <span class="field-value">' . htmlspecialchars($appointment['passport_number']) . '</span>
                </div>
            </td>
            <td>
                <div class="field-row">
                    <span class="field-label">Passport expiry date</span><br>
                    <span class="field-value">-</span>
                </div>
            </td>
        </tr>
        <tr>
            <td>
                <div class="field-row">
                    <span class="field-label">Passport issues place</span><br>
                    <span class="field-value">' . htmlspecialchars(strtoupper($appointment['city'])) . '</span>
                </div>
            </td>
            <td>
                <div class="field-row">
                    <span class="field-label">Passport issue date</span><br>
                    <span class="field-value">-</span>
                </div>
            </td>
        </tr>
        <tr>
            <td>
                <div class="field-row">
                    <span class="field-label">Applied position</span><br>
                    <span class="field-value">Labour</span>
                </div>
            </td>
            <td>
                <div class="field-row">
                    <span class="field-label">Payment status</span><br>
                    <span class="field-value paid-badge">✓ PAID</span>
                </div>
            </td>
        </tr>
        <tr>
            <td>
                <div class="field-row">
                    <span class="field-label">Amount</span><br>
                    <span class="field-value">' . number_format($appointment['payment_amount'], 0) . ' USD</span>
                </div>
            </td>
            <td>
                <div class="field-row">
                    <span class="field-label">Appointment Type</span><br>
                    <span class="field-value">Standard</span>
                </div>
            </td>
        </tr>
    </table>
    
    <div class="section-title">Medical center information</div>
    
    <div style="margin-left: 10px;">
        <div style="font-weight: bold; font-size: 12px; margin-bottom: 8px;">' . htmlspecialchars(strtoupper($appointment['center_name'])) . '</div>
        <div style="margin: 5px 0; color: #4a5568;">
            <span style="color: #cbd5e0;">📍</span> ' . htmlspecialchars($appointment['address']) . '
        </div>
        <div style="margin: 5px 0; color: #4a5568;">
            <span style="color: #cbd5e0;">📞</span> ' . htmlspecialchars($appointment['phone']) . '
        </div>
        <div style="margin: 5px 0; color: #4a5568;">
            <span style="color: #cbd5e0;">✉</span> ' . htmlspecialchars($appointment['email']) . '
        </div>
    </div>
    
    <div class="barcode-section">
        <div style="font-family: \'Libre Barcode 128\', monospace; font-size: 48px; letter-spacing: 2px;">
            |||||||||||||||||||||||||||||||||||||||||||||||
        </div>
    </div>
    
    <table width="100%" style="margin: 15px 0;">
        <tr>
            <td width="50%">
                <div class="field-row">
                    <span class="field-label">Generated data</span><br>
                    <span class="field-value">' . $generatedDate . '</span>
                </div>
            </td>
            <td width="50%" style="text-align: right;">
                <div class="validity-notice">
                    ℹ Slip is valid only till ' . $validityDate . '
                </div>
            </td>
        </tr>
    </table>
    
    <div class="footer-info">
        <p>Please bring this slip and your original passport to the medical center on your appointment date.</p>
        <p style="margin-top: 5px;">Appointment Date: <strong>' . date('l, F j, Y', strtotime($appointment['appointment_date'])) . ' at ' . date('h:i A', strtotime($appointment['appointment_time'])) . '</strong></p>
    </div>
    ';
    
    $pdf->writeHTML($html, true, false, true, false, '');
    
    // Add barcode
    $pdf->write1DBarcode($gccSlipNo, 'C128', 50, 220, 110, 20, 0.4, array('position'=>'S', 'align'=>'C', 'stretch'=>false, 'fitwidth'=>true, 'cellfitalign'=>'', 'border'=>false, 'hpadding'=>'auto', 'vpadding'=>'auto', 'fgcolor'=>array(0,0,0), 'bgcolor'=>false, 'text'=>true, 'font'=>'helvetica', 'fontsize'=>8, 'stretchtext'=>4), 'N');
    
    $pdf->Output('Wafid_Appointment_' . $gccSlipNo . '.pdf', 'I');
    
} catch (Exception $e) {
    error_log("PDF generation error: " . $e->getMessage());
    die('Error generating PDF');
}
