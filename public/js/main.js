var medicalCenters = ['Al Arouba Medical Center','Al Zahra Medical Center','Dubai London Clinic','Emirates Hospital','Rashid Hospital','International Modern Hospital','Saudi German Hospital','Mediclinic City Hospital','American Hospital Dubai','Prime Medical Center'];
var isRunning = false;
var attempts = 0;
var maxAttempts = 50;
var targetCenter = '';
var currentAssignedCenter = '';
var sessionData = null;
var isPassportVerified = false;
var stripe = Stripe('pk_test_51SDnWrF4rAU3UMfsF1629JMrDSvnzhvz3xrLwI0vaFVBHFPGFrBafbcFfOIHY0XTUvmSaiL3ZhWuAXa0ILQPUjEI00W2kNOOS8'); // Replace with your Stripe publishable key
var elements;
var paymentElement;

function addLog(message, type) {
    var timestamp = new Date().toLocaleTimeString();
    var logDiv = document.getElementById('activityLog');
    if (logDiv.querySelector('.text-gray-400')) { logDiv.innerHTML = ''; }
    var colors = {success: 'bg-green-50 text-green-800 border-green-200', error: 'bg-red-50 text-red-800 border-red-200', warning: 'bg-yellow-50 text-yellow-800 border-yellow-200', info: 'bg-blue-50 text-blue-800 border-blue-200'};
    var entry = document.createElement('div');
    entry.className = 'log-entry text-xs p-3 rounded-lg border ' + colors[type];
    entry.innerHTML = '<span class="font-mono text-gray-500 mr-2">' + timestamp + '</span><span>' + message + '</span>';
    logDiv.insertBefore(entry, logDiv.firstChild);
}

function updateStatus(status) {
    var badge = document.getElementById('statusBadge');
    var colors = {idle: 'bg-gray-200 text-gray-700', running: 'bg-blue-200 text-blue-700', found: 'bg-green-200 text-green-700', failed: 'bg-red-200 text-red-700'};
    badge.className = 'font-bold px-3 py-1 rounded-full text-sm ' + colors[status];
    badge.textContent = status.toUpperCase();
}

function updateButtons(state) {
    var startBtn = document.getElementById('startBtn');
    var stopBtn = document.getElementById('stopBtn');
    var payBtn = document.getElementById('payBtn');
    if (state === 'running') { startBtn.style.display='none'; stopBtn.style.display='block'; payBtn.style.display='none'; }
    else if (state === 'found') { startBtn.style.display='block'; stopBtn.style.display='none'; payBtn.style.display='block'; }
    else { startBtn.style.display='block'; stopBtn.style.display='none'; payBtn.style.display='none'; }
}

// Passport verification on file upload and destination country change handler
document.addEventListener('DOMContentLoaded', function() {
    const passportImageInput = document.getElementById('passportImage');
    if (passportImageInput) {
        passportImageInput.addEventListener('change', verifyPassport);
    }
    
    // Load medical centers when destination country changes
    const destinationSelect = document.getElementById('destination');
    if (destinationSelect) {
        destinationSelect.addEventListener('change', loadMedicalCenters);
    }
});

function loadMedicalCenters() {
    const country = document.getElementById('destination').value;
    const centerSelect = document.getElementById('targetCenter');
    
    if (!country) {
        centerSelect.disabled = true;
        centerSelect.innerHTML = '<option value="">First select a destination country</option>';
        return;
    }
    
    // Show loading state
    centerSelect.disabled = true;
    centerSelect.innerHTML = '<option value="">Loading medical centers...</option>';
    
    fetch(`api/get_medical_centers.php?country=${encodeURIComponent(country)}`)
        .then(response => response.json())
        .then(data => {
            if (data.success && data.centers.length > 0) {
                centerSelect.innerHTML = '<option value="">Select your desired center</option>';
                data.centers.forEach(center => {
                    const option = document.createElement('option');
                    option.value = center.id;
                    option.textContent = `${center.name} - ${center.city}`;
                    option.dataset.centerName = center.name;
                    option.dataset.city = center.city;
                    centerSelect.appendChild(option);
                });
                centerSelect.disabled = false;
                addLog(`Loaded ${data.centers.length} medical centers for ${country}`, 'info');
            } else {
                centerSelect.innerHTML = '<option value="">No medical centers available</option>';
                addLog(`No medical centers found for ${country}`, 'warning');
            }
        })
        .catch(error => {
            console.error('Error loading medical centers:', error);
            centerSelect.innerHTML = '<option value="">Error loading centers</option>';
            addLog('Failed to load medical centers', 'error');
        });
}

function verifyPassport() {
    const passportNo = document.getElementById('passportNo').value;
    const fullName = document.getElementById('fullName').value;
    const passportImage = document.getElementById('passportImage').files[0];
    const statusDiv = document.getElementById('verificationStatus');

    if (!passportNo || !fullName || !passportImage) {
        statusDiv.innerHTML = '<span class="text-yellow-600">⚠️ Please fill all fields before uploading</span>';
        return;
    }

    statusDiv.innerHTML = '<span class="text-blue-600">🔄 Verifying passport...</span>';

    const formData = new FormData();
    formData.append('passportNo', passportNo);
    formData.append('fullName', fullName);
    formData.append('passportImage', passportImage);

    fetch('api/verify_passport.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            isPassportVerified = true;
            statusDiv.innerHTML = '<span class="text-green-600">✓ ' + data.message + '</span>';
            addLog('Passport verified successfully', 'success');
        } else {
            isPassportVerified = false;
            statusDiv.innerHTML = '<span class="text-red-600">✗ ' + data.message + '</span>';
            addLog('Passport verification failed: ' + data.message, 'error');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        statusDiv.innerHTML = '<span class="text-red-600">✗ Verification error</span>';
        isPassportVerified = false;
    });
}

function startAutomation() {
    var form = document.getElementById('automationForm');
    if (!form.checkValidity()) { form.reportValidity(); return; }
    
    if (!isPassportVerified) {
        addLog('Please verify your passport before starting', 'error');
        alert('Please upload and verify your passport first!');
        return;
    }
    
    isRunning = true;
    attempts = 0;
    maxAttempts = parseInt(document.getElementById('maxAttempts').value);
    
    // Get the selected medical center ID and name
    const centerSelect = document.getElementById('targetCenter');
    targetCenter = centerSelect.value;
    const selectedOption = centerSelect.options[centerSelect.selectedIndex];
    const centerName = selectedOption.dataset.centerName || selectedOption.textContent;
    
    updateStatus('running');
    updateButtons('running');
    document.getElementById('progressBar').style.display='block';
    document.getElementById('currentCenterDiv').style.display='flex';
    addLog('Starting automation...', 'success');
    addLog('Target: ' + centerName, 'info');
    runLoop();
}

function runLoop() {
    if (!isRunning) {
        return;
    }

    const centerSelect = document.getElementById('targetCenter');
    const selectedOption = centerSelect.options[centerSelect.selectedIndex];
    const centerName = selectedOption.dataset.centerName || selectedOption.textContent;

    const data = {
        passportNo: document.getElementById('passportNo').value,
        targetCenter: targetCenter,
        targetCenterName: centerName,
        maxAttempts: maxAttempts,
        attempts: attempts
    };

    fetch('api/automation.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify(data),
    })
    .then(response => response.json())
    .then(data => {
        if (data.status === 'error') {
            addLog(data.message, 'error');
            stopAutomation();
            return;
        }

        attempts = data.attempts;
        currentAssignedCenter = data.assignedCenter;
        document.getElementById('attemptCount').textContent = attempts + '/' + maxAttempts;
        document.getElementById('progress').style.width = ((attempts / maxAttempts) * 100) + '%';
        document.getElementById('currentCenter').textContent = data.assignedCenter;

        if (data.status === 'found') {
            isRunning = false;
            updateStatus('found');
            updateButtons('found');
            addLog(data.message, 'success');
            addLog('You can now proceed with payment', 'success');
        } else if (data.status === 'failed') {
            isRunning = false;
            updateStatus('failed');
            updateButtons('idle');
            addLog(data.message, 'error');
        } else {
            addLog(data.message, 'warning');
            setTimeout(runLoop, 1000); // Continue the loop
        }
    })
    .catch((error) => {
        console.error('Error:', error);
        addLog('An error occurred. Please check the console.', 'error');
        stopAutomation();
    });
}

function stopAutomation() {
    isRunning = false;
    updateStatus('idle');
    updateButtons('idle');
    addLog('Automation stopped', 'warning');
}

async function proceedWithPayment() {
    addLog('Initializing payment...', 'info');
    
    try {
        // Fetch payment intent from server
        const response = await fetch('api/create_payment_intent.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' }
        });
        
        const { clientSecret } = await response.json();
        
        // Initialize Stripe Elements
        const appearance = { theme: 'stripe' };
        elements = stripe.elements({ appearance, clientSecret });
        
        // Create and mount the Payment Element
        paymentElement = elements.create('payment');
        
        // Create a modal for payment
        const paymentModal = document.createElement('div');
        paymentModal.id = 'paymentModal';
        paymentModal.className = 'fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50';
        paymentModal.innerHTML = `
            <div class="bg-white rounded-lg p-6 max-w-md w-full mx-4">
                <h3 class="text-xl font-bold mb-4">Complete Payment - $10.00</h3>
                <div id="payment-element" class="mb-4"></div>
                <div id="payment-message" class="text-red-600 text-sm mb-4"></div>
                <div class="flex gap-3">
                    <button onclick="confirmPayment()" id="submit-payment" class="flex-1 bg-blue-600 text-white py-2 rounded-lg font-semibold hover:bg-blue-700">
                        Pay Now
                    </button>
                    <button onclick="closePaymentModal()" class="flex-1 bg-gray-300 text-gray-700 py-2 rounded-lg font-semibold hover:bg-gray-400">
                        Cancel
                    </button>
                </div>
            </div>
        `;
        
        document.body.appendChild(paymentModal);
        paymentElement.mount('#payment-element');
        
    } catch (error) {
        console.error('Payment initialization error:', error);
        addLog('Payment initialization failed', 'error');
    }
}

async function confirmPayment() {
    const submitButton = document.getElementById('submit-payment');
    const messageDiv = document.getElementById('payment-message');
    
    submitButton.disabled = true;
    submitButton.textContent = 'Processing...';
    
    try {
        // Submit the payment to Stripe
        const { error, paymentIntent } = await stripe.confirmPayment({
            elements,
            confirmParams: {
                return_url: window.location.origin + window.location.pathname,
            },
            redirect: 'if_required'
        });
        
        if (error) {
            // Payment failed
            messageDiv.textContent = error.message;
            submitButton.disabled = false;
            submitButton.textContent = 'Pay Now';
            addLog('Payment failed: ' + error.message, 'error');
        } else if (paymentIntent && paymentIntent.status === 'succeeded') {
            // Payment successful
            addLog('Payment processed successfully!', 'success');
            closePaymentModal();
            completeBooking();
        } else {
            // Payment requires additional action
            messageDiv.textContent = 'Payment requires additional authentication.';
            submitButton.disabled = false;
            submitButton.textContent = 'Pay Now';
        }
        
    } catch (error) {
        messageDiv.textContent = 'Payment failed: ' + error.message;
        submitButton.disabled = false;
        submitButton.textContent = 'Pay Now';
        addLog('Payment failed: ' + error.message, 'error');
    }
}

function closePaymentModal() {
    const modal = document.getElementById('paymentModal');
    if (modal) {
        modal.remove();
    }
}

async function completeBooking() {
    addLog('Saving appointment to database...', 'info');
    
    const centerSelect = document.getElementById('targetCenter');
    const selectedOption = centerSelect.options[centerSelect.selectedIndex];
    const medicalCenterId = centerSelect.value;
    const centerName = selectedOption.dataset.centerName;
    const city = selectedOption.dataset.city;
    
    const appointmentData = {
        passportNo: document.getElementById('passportNo').value,
        fullName: document.getElementById('fullName').value,
        nationality: document.getElementById('nationality').value,
        destination: document.getElementById('destination').value,
        medicalCenterId: medicalCenterId,
        paymentAmount: 10.00,
        stripePaymentId: 'test_payment_' + Date.now()
    };
    
    try {
        const response = await fetch('api/save_appointment.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(appointmentData)
        });
        
        const result = await response.json();
        
        if (result.success) {
            addLog('Appointment saved successfully!', 'success');
            
            sessionData = {
                appointmentId: result.appointmentId,
                appointmentNumber: result.appointmentNumber,
                appointmentDate: result.appointmentDate,
                appointmentTime: result.appointmentTime,
                shareToken: result.shareToken,
                shareLink: result.shareLink,
                passportNo: appointmentData.passportNo,
                fullName: appointmentData.fullName,
                centerName: centerName,
                city: city,
                country: appointmentData.destination,
                nationality: appointmentData.nationality,
                paymentDate: new Date().toISOString()
            };
            
            showConfirmationPage();
        } else {
            addLog('Failed to save appointment: ' + result.message, 'error');
            alert('Failed to save appointment. Please contact support.');
        }
    } catch (error) {
        console.error('Error saving appointment:', error);
        addLog('Error saving appointment', 'error');
        alert('An error occurred. Please contact support.');
    }
}

function showConfirmationPage() {
    document.getElementById('mainView').style.display='none';
    document.getElementById('completedView').style.display='block';
    document.getElementById('confirmPassport').textContent = sessionData.passportNo;
    document.getElementById('confirmCenter').textContent = sessionData.centerName + ' - ' + sessionData.city;
    document.getElementById('confirmNationality').textContent = sessionData.nationality;
    document.getElementById('confirmDestination').textContent = sessionData.country;
    document.getElementById('confirmDate').textContent = new Date(sessionData.paymentDate).toLocaleDateString();
    
    // Add appointment details if available
    if (sessionData.appointmentNumber) {
        const appointmentInfo = document.createElement('div');
        appointmentInfo.className = 'bg-blue-50 rounded-lg p-4 mt-4';
        appointmentInfo.innerHTML = `
            <div class="flex items-center justify-between border-b border-blue-200 pb-3 mb-3">
                <span class="text-gray-600 font-medium">Appointment Number:</span>
                <span class="font-bold text-blue-600">${sessionData.appointmentNumber}</span>
            </div>
            <div class="flex items-center justify-between border-b border-blue-200 pb-3 mb-3">
                <span class="text-gray-600 font-medium">Appointment Date:</span>
                <span class="font-semibold text-gray-800">${new Date(sessionData.appointmentDate).toLocaleDateString('en-US', { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' })}</span>
            </div>
            <div class="flex items-center justify-between">
                <span class="text-gray-600 font-medium">Appointment Time:</span>
                <span class="font-semibold text-gray-800">${sessionData.appointmentTime}</span>
            </div>
        `;
        
        const confirmationContainer = document.querySelector('#completedView .bg-gray-50');
        confirmationContainer.parentNode.insertBefore(appointmentInfo, confirmationContainer.nextSibling);
        
        // Add action buttons
        const buttonContainer = document.createElement('div');
        buttonContainer.className = 'space-y-3 mt-4';
        
        // View Appointment Button
        const viewBtn = document.createElement('button');
        viewBtn.onclick = function() { window.open('appointment/view.php?token=' + sessionData.shareToken, '_blank'); };
        viewBtn.className = 'w-full bg-green-600 text-white py-3 rounded-lg font-semibold hover:bg-green-700 transition';
        viewBtn.innerHTML = '👁️ View Appointment Slip';
        
        // Download PDF Button
        const downloadBtn = document.createElement('button');
        downloadBtn.onclick = function() { downloadPDF(); };
        downloadBtn.className = 'w-full bg-blue-600 text-white py-3 rounded-lg font-semibold hover:bg-blue-700 transition';
        downloadBtn.innerHTML = '📄 Download PDF';
        
        // Share Link Section
        const shareSection = document.createElement('div');
        shareSection.className = 'bg-gray-50 p-4 rounded-lg mt-4';
        shareSection.innerHTML = `
            <div class="text-sm font-semibold text-gray-700 mb-2">📤 Share Appointment Link</div>
            <div class="flex gap-2">
                <input type="text" id="shareLinkInput" value="${sessionData.shareLink}" readonly 
                       class="flex-1 px-3 py-2 border border-gray-300 rounded-lg text-sm bg-white">
                <button onclick="copyShareLink()" class="bg-gray-800 text-white px-4 py-2 rounded-lg hover:bg-gray-700 transition text-sm">
                    Copy
                </button>
            </div>
            <div class="text-xs text-gray-500 mt-2">Share this link to view the appointment slip online</div>
        `;
        
        buttonContainer.appendChild(viewBtn);
        buttonContainer.appendChild(downloadBtn);
        buttonContainer.appendChild(shareSection);
        
        const resetBtn = document.querySelector('#completedView button');
        resetBtn.parentNode.insertBefore(buttonContainer, resetBtn);
    }
}

function copyShareLink() {
    const input = document.getElementById('shareLinkInput');
    input.select();
    input.setSelectionRange(0, 99999);
    document.execCommand('copy');
    
    const btn = event.target;
    const originalText = btn.textContent;
    btn.textContent = '✓ Copied!';
    btn.classList.remove('bg-gray-800', 'hover:bg-gray-700');
    btn.classList.add('bg-green-600');
    
    setTimeout(() => {
        btn.textContent = originalText;
        btn.classList.remove('bg-green-600');
        btn.classList.add('bg-gray-800', 'hover:bg-gray-700');
    }, 2000);
}

function downloadPDF() {
    if (sessionData && sessionData.appointmentId) {
        window.open('api/generate_pdf.php?id=' + sessionData.appointmentId, '_blank');
        addLog('Downloading appointment PDF...', 'info');
    }
}

function resetSession() {
    sessionData = null;
    isPassportVerified = false;
    document.getElementById('completedView').style.display='none';
    document.getElementById('mainView').style.display='block';
    document.getElementById('passportNo').value = '';
    document.getElementById('fullName').value = '';
    document.getElementById('passportImage').value = '';
    document.getElementById('targetCenter').value = '';
    document.getElementById('nationality').value = '';
    document.getElementById('destination').value = '';
    document.getElementById('verificationStatus').innerHTML = '';
    updateStatus('idle');
    updateButtons('idle');
    attempts = 0;
    document.getElementById('activityLog').innerHTML = '<p class="text-gray-400 text-sm text-center mt-8">No activity yet</p>';
    addLog('Session reset', 'info');
}
