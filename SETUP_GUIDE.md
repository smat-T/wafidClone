# Wafid Medical Center - Complete Setup Guide

## Prerequisites Checklist

Before you begin, ensure you have:

- [ ] PHP 7.4 or higher installed
- [ ] MySQL 5.7 or higher installed and running
- [ ] Composer installed
- [ ] A Stripe account (free test mode)
- [ ] A web browser (Chrome, Firefox, Safari, or Edge)

## Step-by-Step Setup

### Step 1: Install PHP Dependencies

Open your terminal in the project directory and run:

```bash
composer install
```

This will install:
- Stripe PHP SDK
- TCPDF (for PDF generation)

### Step 2: Setup MySQL Database

**Option A: Automated Setup (Recommended)**

```bash
php setup_database.php
```

**Option B: Manual Setup**

1. Login to MySQL:
```bash
mysql -u root -p
```

2. Create database and import schema:
```sql
CREATE DATABASE wafid_appointments;
USE wafid_appointments;
SOURCE database/schema.sql;
```

3. Verify setup:
```sql
SELECT COUNT(*) FROM medical_centers;
-- Should return 15 (sample medical centers)
```

### Step 3: Configure Database Connection

Edit `src/config/database.php` and update your MySQL credentials:

```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');          // Your MySQL username
define('DB_PASS', 'your_password'); // Your MySQL password
define('DB_NAME', 'wafid_appointments');
```

### Step 4: Configure Stripe API Keys

#### Get Your Stripe Keys

1. Go to https://dashboard.stripe.com/register
2. Create a free account
3. Navigate to https://dashboard.stripe.com/test/apikeys
4. Copy both keys:
   - **Publishable key** (starts with `pk_test_`)
   - **Secret key** (starts with `sk_test_`)

#### Update Frontend

Edit `public/js/main.js` (around line 9):

```javascript
var stripe = Stripe('pk_test_YOUR_ACTUAL_PUBLISHABLE_KEY_HERE');
```

#### Update Backend

Edit `src/create_payment_intent.php` (around line 6):

```php
$stripeSecretKey = 'sk_test_YOUR_ACTUAL_SECRET_KEY_HERE';
```

### Step 5: Start the Application

Start PHP's built-in web server:

```bash
php -S localhost:8000 -t public
```

You should see:
```
PHP 7.4.x Development Server (http://localhost:8000) started
```

### Step 6: Access the Application

Open your browser and navigate to:

**Patient Portal:**
```
http://localhost:8000
```

**Medical Center Dashboard:**
```
http://localhost:8000/medical/login.php
```

## Testing the Application

### Test Patient Booking Flow

1. **Fill in passport details:**
   - Passport Number: `AB0384848`
   - Full Name: `John Doe`
   - Upload any image file

2. **Select destination:**
   - Nationality: `Nigerian` (or any nationality)
   - Destination Country: `UAE` (or any available country)
   - Medical Center: Will load automatically based on country

3. **Start automation:**
   - Click "Start Automation"
   - Wait for center to be found
   - Click "Pay $10" when it appears

4. **Complete payment:**
   - Card Number: `4242 4242 4242 4242`
   - Expiry: `12/25` (any future date)
   - CVC: `123` (any 3 digits)
   - ZIP: `12345` (any ZIP)
   - Click "Pay Now"

5. **Download receipt:**
   - After successful payment, click "📄 Download Appointment PDF"

### Test Medical Center Dashboard

1. **Login:**
   - URL: `http://localhost:8000/medical/login.php`
   - Username: `altawaf_dhaka`
   - Password: `password123`

2. **View appointments:**
   - See dashboard statistics
   - View appointment list
   - Click "View" on any appointment

3. **Update appointment status:**
   - Click "Complete" or "Cancel" on scheduled appointments
   - Verify status updates in the list

## Available Medical Centers

### Bangladesh
- **AL TAWAF MEDICAL CENTER** - Dhaka
  - Username: `altawaf_dhaka`
- **HEALTH CARE DIAGNOSTIC CENTER** - Dhaka
  - Username: `healthcare_dhaka`
- **POPULAR DIAGNOSTIC CENTRE** - Chittagong
  - Username: `popular_chittagong`

### UAE
- **Al Arouba Medical Center** - Dubai
  - Username: `alarouba_dubai`
- **Al Zahra Medical Center** - Dubai
  - Username: `alzahra_dubai`
- **Dubai London Clinic** - Dubai
  - Username: `dlc_dubai`
- **Emirates Hospital** - Abu Dhabi
  - Username: `emirates_abudhabi`

### Saudi Arabia
- **Saudi German Hospital** - Riyadh
  - Username: `sgh_riyadh`
- **International Modern Hospital** - Jeddah
  - Username: `imh_jeddah`
- **Rashid Hospital** - Riyadh
  - Username: `rashid_riyadh`

### Qatar
- **Mediclinic City Hospital** - Doha
  - Username: `mediclinic_doha`
- **American Hospital Qatar** - Doha
  - Username: `american_doha`

### Kuwait
- **Prime Medical Center** - Kuwait City
  - Username: `prime_kuwait`
- **Al Seef Hospital** - Kuwait City
  - Username: `alseef_kuwait`

### India
- **Apollo Hospital** - Mumbai
  - Username: `apollo_mumbai`
- **Fortis Hospital** - Delhi
  - Username: `fortis_delhi`
- **Max Hospital** - Bangalore
  - Username: `max_bangalore`

**All medical centers use password:** `password123`

## Common Issues and Solutions

### Issue: "Database connection failed"

**Solution:**
1. Check if MySQL is running: `sudo service mysql status`
2. Verify credentials in `src/config/database.php`
3. Test connection: `mysql -u root -p`

### Issue: "Medical centers not loading"

**Solution:**
1. Check browser console for errors (F12)
2. Verify database has data: `SELECT * FROM medical_centers;`
3. Test API endpoint directly: `http://localhost:8000/api/get_medical_centers.php?country=UAE`

### Issue: "Stripe payment not working"

**Solution:**
1. Verify both Stripe keys are set correctly
2. Check browser console for Stripe errors
3. Ensure you're using test card: `4242 4242 4242 4242`
4. Check Stripe dashboard for payment logs

### Issue: "PDF not generating"

**Solution:**
1. Verify TCPDF is installed: `composer show tecnickcom/tcpdf`
2. Check PHP error logs
3. Ensure appointment exists in database
4. Check file permissions on vendor directory

### Issue: "Cannot login to medical center dashboard"

**Solution:**
1. Verify username and password
2. Check if medical center exists: `SELECT * FROM medical_centers WHERE username='altawaf_dhaka';`
3. Clear browser cookies
4. Check PHP session configuration

## Next Steps

After successful setup:

1. **Customize the application:**
   - Add more medical centers
   - Modify payment amounts
   - Customize appointment scheduling logic

2. **Integrate real services:**
   - Replace simulated OCR with real service (Google Vision, AWS Textract)
   - Add email notifications
   - Implement SMS reminders

3. **Prepare for production:**
   - Use environment variables for sensitive data
   - Enable HTTPS
   - Add rate limiting
   - Implement proper logging
   - Add CSRF protection

## Support

If you encounter any issues:

1. Check the browser console (F12 → Console tab)
2. Check PHP error logs
3. Verify all prerequisites are installed
4. Review the troubleshooting section in README.md

---

**Happy coding! 🚀**
