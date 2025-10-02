# Testing Checklist - Wafid Medical Center

## Pre-Testing Setup

### ✅ Prerequisites
- [ ] PHP 7.4+ installed (`php -v`)
- [ ] MySQL 5.7+ installed and running (`sudo service mysql status`)
- [ ] Composer installed (`composer --version`)
- [ ] All dependencies installed (`composer install`)
- [ ] Database setup completed (`php setup_database.php`)
- [ ] Stripe API keys configured
- [ ] PHP server running (`php -S localhost:8000 -t public`)

---

## 1. Database Testing

### Verify Database Setup
```bash
mysql -u root -p
```

```sql
USE wafid_appointments;

-- Check medical centers
SELECT COUNT(*) FROM medical_centers;
-- Expected: 15

-- Check medical centers by country
SELECT country, COUNT(*) as count FROM medical_centers GROUP BY country;
-- Expected: Bangladesh(3), UAE(4), Saudi Arabia(3), Qatar(2), Kuwait(2), India(3)

-- Verify a sample medical center
SELECT * FROM medical_centers WHERE username = 'altawaf_dhaka';
-- Expected: AL TAWAF MEDICAL CENTER, Bangladesh, Dhaka

-- Check appointments table structure
DESCRIBE appointments;
-- Expected: All columns present

EXIT;
```

**Result:** [ ] PASS / [ ] FAIL

---

## 2. Patient Portal Testing

### Test 1: Homepage Load
- [ ] Navigate to `http://localhost:8000`
- [ ] Page loads without errors
- [ ] All form fields visible
- [ ] Tailwind CSS styles applied
- [ ] No console errors (F12 → Console)

### Test 2: Passport Verification
- [ ] Enter Passport Number: `AB0384848`
- [ ] Enter Full Name: `John Doe`
- [ ] Upload any image file
- [ ] Green checkmark appears: "✓ Passport verified successfully"
- [ ] No errors in console

### Test 3: Country Selection & Medical Centers
- [ ] Enter Nationality: `Nigerian`
- [ ] Select Destination Country: `UAE`
- [ ] Medical centers dropdown enables
- [ ] Medical centers load (should see 4 UAE centers)
- [ ] Each center shows format: "Center Name - City"
- [ ] Console shows: "Loaded 4 medical centers for UAE"

**Test with different countries:**
- [ ] Bangladesh → 3 centers
- [ ] Saudi Arabia → 3 centers
- [ ] Qatar → 2 centers
- [ ] Kuwait → 2 centers
- [ ] India → 3 centers

### Test 4: Automation
- [ ] Select a medical center
- [ ] Click "Start Automation"
- [ ] Activity log shows progress
- [ ] "Searching for available slots..." appears
- [ ] "Center found!" message appears
- [ ] "Pay $10" button becomes visible
- [ ] "Stop" button works if clicked

### Test 5: Payment Processing
- [ ] Click "Pay $10"
- [ ] Stripe payment modal appears
- [ ] Payment form loads (Stripe Elements)
- [ ] Enter card: `4242 4242 4242 4242`
- [ ] Enter expiry: `12/25`
- [ ] Enter CVC: `123`
- [ ] Enter ZIP: `12345`
- [ ] Click "Pay Now"
- [ ] "Processing..." appears
- [ ] Payment succeeds
- [ ] Modal closes

### Test 6: Appointment Confirmation
- [ ] Confirmation page appears
- [ ] Appointment number displayed (format: WMC-YYYYMMDD-XXXXXX)
- [ ] Appointment date displayed (3 days from now)
- [ ] Appointment time displayed (10:00 AM)
- [ ] Medical center details shown
- [ ] "📄 Download Appointment PDF" button visible

### Test 7: PDF Generation
- [ ] Click "Download Appointment PDF"
- [ ] PDF opens in new tab
- [ ] PDF contains:
  - [ ] Appointment number
  - [ ] Patient information
  - [ ] Medical center details
  - [ ] Payment information
  - [ ] Appointment date/time
- [ ] PDF is properly formatted
- [ ] No errors in console

### Test 8: Database Verification
```sql
-- Check if appointment was saved
SELECT * FROM appointments ORDER BY created_at DESC LIMIT 1;
-- Expected: Your recent appointment with all details

-- Verify payment status
SELECT appointment_number, payment_status, payment_amount 
FROM appointments 
WHERE payment_status = 'completed' 
ORDER BY created_at DESC LIMIT 1;
-- Expected: completed, 10.00
```

**Patient Portal Result:** [ ] ALL TESTS PASS / [ ] SOME FAILED

---

## 3. Medical Center Dashboard Testing

### Test 1: Login Page
- [ ] Navigate to `http://localhost:8000/medical/login.php`
- [ ] Login form displays
- [ ] Username field present
- [ ] Password field present
- [ ] "Sign In" button present

### Test 2: Authentication
**Test with correct credentials:**
- [ ] Username: `altawaf_dhaka`
- [ ] Password: `password123`
- [ ] Click "Sign In"
- [ ] Redirects to dashboard
- [ ] No error messages

**Test with incorrect credentials:**
- [ ] Username: `wrong_user`
- [ ] Password: `wrong_pass`
- [ ] Click "Sign In"
- [ ] Error message: "Invalid username or password"
- [ ] Stays on login page

### Test 3: Dashboard Display
- [ ] Dashboard loads successfully
- [ ] Medical center name displayed in header
- [ ] "Logout" link visible
- [ ] Four statistics cards visible:
  - [ ] Total Appointments
  - [ ] Completed
  - [ ] Scheduled
  - [ ] Cancelled/No Show
- [ ] Appointments table visible
- [ ] Table columns present:
  - [ ] Appointment Number
  - [ ] Patient
  - [ ] Passport
  - [ ] Date & Time
  - [ ] Status
  - [ ] Actions

### Test 4: Appointment Filtering
- [ ] Only appointments for logged-in center are shown
- [ ] No appointments from other centers visible

**Verify with SQL:**
```sql
-- Get center ID
SELECT id FROM medical_centers WHERE username = 'altawaf_dhaka';
-- Note the ID (e.g., 1)

-- Check appointments
SELECT COUNT(*) FROM appointments WHERE medical_center_id = 1;
-- Should match dashboard count
```

### Test 5: View Appointment Details
- [ ] Click "View" on any appointment
- [ ] Redirects to view_appointment.php
- [ ] All appointment details displayed:
  - [ ] Appointment number
  - [ ] Patient name
  - [ ] Passport number
  - [ ] Nationality
  - [ ] Appointment date & time
  - [ ] Medical center details
  - [ ] Payment information
- [ ] Status badge shows correct status
- [ ] "Back to Dashboard" button works

### Test 6: Update Appointment Status
**For scheduled appointments:**
- [ ] "Mark as Completed" button visible
- [ ] "Cancel Appointment" button visible
- [ ] Click "Mark as Completed"
- [ ] Confirmation dialog appears
- [ ] Click "OK"
- [ ] Page reloads
- [ ] Status updated to "Completed"
- [ ] Status badge color changes to green

**Test cancellation:**
- [ ] Find another scheduled appointment
- [ ] Click "Cancel Appointment"
- [ ] Confirmation dialog appears
- [ ] Click "OK"
- [ ] Status updated to "Cancelled"
- [ ] Status badge color changes to red

### Test 7: Print Functionality
- [ ] Click "Print" button on appointment details
- [ ] New tab opens with print-friendly view
- [ ] Print dialog appears automatically
- [ ] Document is properly formatted for printing
- [ ] All details visible
- [ ] Close button works

### Test 8: Statistics Accuracy
- [ ] Note statistics on dashboard
- [ ] Verify with SQL:
```sql
SELECT 
    COUNT(*) as total,
    SUM(CASE WHEN status = 'scheduled' THEN 1 ELSE 0 END) as scheduled,
    SUM(CASE WHEN status = 'completed' THEN 1 ELSE 0 END) as completed,
    SUM(CASE WHEN status = 'cancelled' THEN 1 ELSE 0 END) as cancelled,
    SUM(CASE WHEN status = 'no-show' THEN 1 ELSE 0 END) as no_show
FROM appointments 
WHERE medical_center_id = (SELECT id FROM medical_centers WHERE username = 'altawaf_dhaka');
```
- [ ] Numbers match dashboard

### Test 9: Logout
- [ ] Click "Logout" link
- [ ] Redirects to login page
- [ ] Session destroyed
- [ ] Try accessing dashboard directly: `http://localhost:8000/medical/dashboard.php`
- [ ] Should redirect back to login page

### Test 10: Multiple Medical Centers
**Login as different center:**
- [ ] Logout from current session
- [ ] Login with: `alarouba_dubai` / `password123`
- [ ] Dashboard shows different appointments
- [ ] Only appointments for Al Arouba Medical Center visible
- [ ] Statistics are different from previous center

**Medical Center Dashboard Result:** [ ] ALL TESTS PASS / [ ] SOME FAILED

---

## 4. API Endpoint Testing

### Test API Endpoints Directly

**Get Medical Centers:**
```bash
curl "http://localhost:8000/api/get_medical_centers.php?country=UAE"
```
Expected: JSON with 4 UAE medical centers

**Verify Passport (requires multipart form):**
```bash
curl -X POST http://localhost:8000/api/verify_passport.php \
  -F "passportNo=AB0384848" \
  -F "fullName=John Doe" \
  -F "passportImage=@/path/to/image.jpg"
```
Expected: `{"success": true, "message": "Passport verified successfully"}`

**Create Payment Intent:**
```bash
curl -X POST http://localhost:8000/api/create_payment_intent.php \
  -H "Content-Type: application/json" \
  -d '{"amount": 1000}'
```
Expected: JSON with `clientSecret`

**API Testing Result:** [ ] ALL TESTS PASS / [ ] SOME FAILED

---

## 5. Error Handling Testing

### Test Error Scenarios

**Database Connection Error:**
- [ ] Stop MySQL: `sudo service mysql stop`
- [ ] Try to access patient portal
- [ ] Try to access medical dashboard
- [ ] Appropriate error messages shown
- [ ] Start MySQL: `sudo service mysql start`

**Invalid Stripe Keys:**
- [ ] Set invalid Stripe key in config
- [ ] Try to make payment
- [ ] Error message displayed
- [ ] Restore correct keys

**Invalid Passport:**
- [ ] Enter wrong passport number
- [ ] Try to verify
- [ ] Error message: "Passport verification failed"

**Empty Form Submission:**
- [ ] Try to submit without filling fields
- [ ] HTML5 validation prevents submission
- [ ] Required field messages appear

**Error Handling Result:** [ ] ALL TESTS PASS / [ ] SOME FAILED

---

## 6. Security Testing

### Authentication Security
- [ ] Cannot access dashboard without login
- [ ] Session expires after logout
- [ ] Password is hashed in database (not plain text)
- [ ] SQL injection attempts fail (try: `' OR '1'='1`)

### Data Isolation
- [ ] Medical center A cannot see appointments of center B
- [ ] Direct URL manipulation doesn't bypass security
- [ ] Try: `http://localhost:8000/medical/view_appointment.php?id=999`
- [ ] Should redirect or show error

### XSS Prevention
- [ ] Try entering `<script>alert('XSS')</script>` in form fields
- [ ] Script should not execute
- [ ] Data should be escaped in output

**Security Testing Result:** [ ] ALL TESTS PASS / [ ] SOME FAILED

---

## 7. Browser Compatibility Testing

Test in multiple browsers:
- [ ] Google Chrome
- [ ] Mozilla Firefox
- [ ] Safari (if on Mac)
- [ ] Microsoft Edge

**All features work in all browsers:** [ ] YES / [ ] NO

---

## 8. Performance Testing

### Load Time
- [ ] Homepage loads in < 2 seconds
- [ ] Dashboard loads in < 3 seconds
- [ ] PDF generates in < 5 seconds

### Database Queries
- [ ] No N+1 query problems
- [ ] Queries use indexes
- [ ] Response times acceptable

**Performance Result:** [ ] ACCEPTABLE / [ ] NEEDS IMPROVEMENT

---

## Final Checklist

### Core Features
- [ ] Patient can book appointments
- [ ] Payments process successfully
- [ ] Appointments save to database
- [ ] PDFs generate correctly
- [ ] Medical centers can login
- [ ] Medical centers see only their appointments
- [ ] Appointment status can be updated
- [ ] All data persists correctly

### Documentation
- [ ] README.md is complete
- [ ] SETUP_GUIDE.md is clear
- [ ] IMPLEMENTATION_SUMMARY.md is accurate
- [ ] APPLICATION_FLOW.md is helpful

### Code Quality
- [ ] No PHP errors in logs
- [ ] No JavaScript console errors
- [ ] Code is well-organized
- [ ] Security best practices followed

---

## Test Results Summary

| Category | Status | Notes |
|----------|--------|-------|
| Database | [ ] PASS / [ ] FAIL | |
| Patient Portal | [ ] PASS / [ ] FAIL | |
| Medical Dashboard | [ ] PASS / [ ] FAIL | |
| API Endpoints | [ ] PASS / [ ] FAIL | |
| Error Handling | [ ] PASS / [ ] FAIL | |
| Security | [ ] PASS / [ ] FAIL | |
| Browser Compatibility | [ ] PASS / [ ] FAIL | |
| Performance | [ ] PASS / [ ] FAIL | |

**Overall Status:** [ ] READY FOR USE / [ ] NEEDS FIXES

---

## Issues Found

Document any issues discovered during testing:

1. Issue:
   - Description:
   - Steps to reproduce:
   - Expected behavior:
   - Actual behavior:
   - Priority: [ ] High / [ ] Medium / [ ] Low

2. Issue:
   - Description:
   - Steps to reproduce:
   - Expected behavior:
   - Actual behavior:
   - Priority: [ ] High / [ ] Medium / [ ] Low

---

**Testing completed by:** _______________
**Date:** _______________
**Time spent:** _______________

