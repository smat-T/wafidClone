# Wafid Medical Center Automation

A production-ready web application for automating medical center appointments with integrated passport verification, payment processing, and comprehensive appointment management.

## Features

### Patient Portal
- ✅ **Passport Verification**: Upload and verify passport images with OCR simulation
- ✅ **Name Matching**: Compares passport name with user input
- ✅ **Country-Based Medical Centers**: Dynamic loading of medical centers based on destination country
- ✅ **Medical Center Automation**: Automatically finds your desired medical center
- ✅ **Stripe Payment Integration**: Secure payment processing with real Stripe API
- ✅ **Appointment Booking**: Save appointments to MySQL database
- ✅ **PDF Receipt Generation**: Download appointment confirmation as PDF
- ✅ **Modern UI**: Beautiful, responsive interface built with Tailwind CSS

### Medical Center Dashboard
- ✅ **Secure Login**: Session-based authentication for medical centers
- ✅ **Appointment Management**: View and manage center-specific appointments
- ✅ **Status Updates**: Mark appointments as completed, cancelled, or no-show
- ✅ **Statistics Dashboard**: Real-time appointment statistics
- ✅ **Print Functionality**: Print-friendly appointment details
- ✅ **Multi-Country Support**: Medical centers across Bangladesh, UAE, Saudi Arabia, Qatar, Kuwait, and India

## Project Structure

```
wafidClone/
├── public/                      # Web-accessible files
│   ├── api/                     # API endpoints
│   │   ├── automation.php
│   │   ├── verify_passport.php
│   │   ├── create_payment_intent.php
│   │   ├── get_medical_centers.php
│   │   ├── save_appointment.php
│   │   └── generate_pdf.php
│   ├── medical/                 # Medical center dashboard
│   │   ├── login.php
│   │   ├── dashboard.php
│   │   ├── view_appointment.php
│   │   ├── update_status.php
│   │   ├── print_appointment.php
│   │   └── logout.php
│   ├── css/
│   │   └── style.css
│   ├── js/
│   │   └── main.js
│   └── index.php
├── src/                         # Backend logic
│   ├── config/
│   │   └── database.php         # Database configuration
│   ├── automation.php
│   ├── verify_passport.php
│   ├── create_payment_intent.php
│   ├── get_medical_centers.php
│   ├── save_appointment.php
│   └── generate_pdf.php
├── database/
│   └── schema.sql               # Database schema
├── vendor/                      # Composer dependencies
├── composer.json
└── setup_database.php           # Database setup script
```

## Setup Instructions

### 1. Prerequisites

- PHP 7.4 or higher
- MySQL 5.7 or higher
- Composer (for managing PHP dependencies)
- A Stripe account (free test mode)

### 2. Install Dependencies

Install required PHP libraries (Stripe and TCPDF):

```bash
composer install
```

### 3. Setup Database

**Option A: Automated Setup (Recommended)**

Run the setup script:

```bash
php setup_database.php
```

**Option B: Manual Setup**

1. Create a MySQL database named `wafid_appointments`
2. Import the schema:
```bash
mysql -u root -p wafid_appointments < database/schema.sql
```

3. Update database credentials in `src/config/database.php`:
```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');      // Your MySQL username
define('DB_PASS', '');          // Your MySQL password
define('DB_NAME', 'wafid_appointments');
```

### 4. Configure Stripe

You need to add your Stripe API keys:

#### Get Your Stripe Keys:
1. Go to [Stripe Dashboard](https://dashboard.stripe.com/test/apikeys)
2. Copy your **Publishable key** (starts with `pk_test_`)
3. Copy your **Secret key** (starts with `sk_test_`)

#### Update the Keys:

**Frontend** (`public/js/main.js` - Line 9):
```javascript
var stripe = Stripe('pk_test_YOUR_PUBLISHABLE_KEY'); // Replace with your actual key
```

**Backend** (`src/create_payment_intent.php` - Line 6):
```php
$stripeSecretKey = 'sk_test_YOUR_SECRET_KEY'; // Replace with your actual key
```

### 6. Run the Application

Start the PHP development server:

```bash
php -S localhost:8000 -t public
```

Then open your browser and navigate to:
- **Patient Portal**: `http://localhost:8000`
- **Medical Center Dashboard**: `http://localhost:8000/medical/login.php`

## How to Use

### Patient Portal

#### Step 1: Fill in Your Details
1. Enter **Passport Number**: `AB0384848` (for testing)
2. Enter **Full Name**: `John Doe` (for testing)
3. Upload any image as your **Passport Image**
4. Enter your **Nationality** (e.g., Nigerian)
5. Select your **Destination Country** (e.g., UAE, Bangladesh, Saudi Arabia)
6. Select your **Target Medical Center** (loads automatically based on country)

#### Step 2: Verify Passport
- The system will automatically verify your passport when you upload the image
- You'll see a green checkmark (✓) if verification succeeds
- You cannot proceed without successful verification

#### Step 3: Start Automation
- Click **Start Automation**
- The system will search for your desired medical center
- Watch the progress in the Activity Log
- When found, a **Pay $10** button will appear

#### Step 4: Complete Payment
- Click **Pay $10**
- A Stripe payment modal will appear with real payment form
- Use Stripe test card: `4242 4242 4242 4242`
  - Any future expiry date (e.g., 12/25)
  - Any 3-digit CVC (e.g., 123)
  - Any ZIP code
- Click **Pay Now**
- Payment will be processed through Stripe

#### Step 5: Download Appointment Receipt
- After successful payment, appointment is saved to database
- You'll see appointment details including:
  - Appointment Number
  - Scheduled Date & Time
  - Medical Center Location
- Click **📄 Download Appointment PDF** to get your receipt
- The PDF includes all appointment and payment details

### Medical Center Dashboard

#### Login
1. Navigate to `http://localhost:8000/medical/login.php`
2. Use test credentials:
   - **Username**: `altawaf_dhaka` (or any medical center username from database)
   - **Password**: `password123`

#### Dashboard Features
- **View Statistics**: See total, scheduled, completed, and cancelled appointments
- **Appointment List**: View all appointments for your medical center
- **Update Status**: Mark appointments as completed, cancelled, or no-show
- **View Details**: Click "View" to see full appointment information
- **Print**: Generate print-friendly appointment details

#### Available Medical Centers
The database includes medical centers in:
- **Bangladesh**: Dhaka, Chittagong
- **UAE**: Dubai, Abu Dhabi
- **Saudi Arabia**: Riyadh, Jeddah
- **Qatar**: Doha
- **Kuwait**: Kuwait City
- **India**: Mumbai, Delhi, Bangalore

All medical centers use password: `password123`

## Stripe Test Cards

For testing payments, use these cards:

| Card Number | Description |
|-------------|-------------|
| 4242 4242 4242 4242 | Successful payment |
| 4000 0000 0000 0002 | Card declined |
| 4000 0025 0000 3155 | Requires authentication |

All test cards:
- Use any future expiry date
- Use any 3-digit CVC
- Use any ZIP code

## Security Notes

⚠️ **Important for Production:**

1. **Never commit API keys** to version control
2. Use environment variables for sensitive data:
   ```php
   $stripeSecretKey = getenv('STRIPE_SECRET_KEY');
   ```
3. Implement proper file upload validation
4. Add CSRF protection
5. Use HTTPS in production
6. Implement rate limiting
7. Add proper error logging

## Database Schema

The application uses two main tables:

### `medical_centers`
- Stores medical center information
- Includes login credentials (username/password)
- Organized by country and city

### `appointments`
- Stores all appointment bookings
- Links to medical centers via foreign key
- Tracks payment status and appointment status
- Includes patient information and passport details

## Customization

### Change Payment Amount

Edit `src/create_payment_intent.php` (Line 14):
```php
'amount' => 1000, // Amount in cents ($10.00)
```

### Add More Medical Centers

Add entries to the `medical_centers` table in `database/schema.sql` or via SQL:
```sql
INSERT INTO medical_centers (name, country, city, address, phone, email, username, password) 
VALUES ('Center Name', 'Country', 'City', 'Address', 'Phone', 'Email', 'username', 'hashed_password');
```

### Customize Verification Logic

Edit `src/verify_passport.php` to integrate real OCR services like:
- Google Cloud Vision API
- AWS Textract
- Azure Computer Vision

## Troubleshooting

### Database Connection Issues
- Verify MySQL is running: `sudo service mysql status`
- Check database credentials in `src/config/database.php`
- Ensure database exists: `mysql -u root -p -e "SHOW DATABASES;"`
- Run setup script again: `php setup_database.php`

### Payment Modal Not Appearing
- Check browser console for errors
- Verify Stripe publishable key is correct in `public/js/main.js`
- Ensure Stripe.js is loaded (check network tab)
- Verify backend Stripe secret key is set in `src/create_payment_intent.php`

### Medical Centers Not Loading
- Check browser console for errors
- Verify database connection is working
- Ensure medical centers exist in database: `SELECT * FROM medical_centers;`
- Check API endpoint: `http://localhost:8000/api/get_medical_centers.php?country=UAE`

### Passport Verification Failing
- Ensure you're using test data: `AB0384848` and `John Doe`
- Check that the file upload is working
- Verify the backend script path is correct
- Check PHP error logs for detailed errors

### PDF Generation Not Working
- Ensure TCPDF is installed: `composer require tecnickcom/tcpdf`
- Check PHP memory limit (increase if needed in php.ini)
- Verify appointment exists in database
- Check file permissions on vendor directory

### Medical Center Login Issues
- Verify credentials: username `altawaf_dhaka`, password `password123`
- Check if medical center exists in database
- Ensure session is enabled in PHP configuration
- Clear browser cookies and try again

### Automation Not Starting
- Make sure passport is verified first (green checkmark)
- Check all required fields are filled
- Ensure destination country and medical center are selected
- Look for errors in the Activity Log and browser console

## Quick Start Guide

1. **Install dependencies**: `composer install`
2. **Setup database**: `php setup_database.php`
3. **Configure Stripe keys** in `public/js/main.js` and `src/create_payment_intent.php`
4. **Start server**: `php -S localhost:8000 -t public`
5. **Access application**:
   - Patient Portal: `http://localhost:8000`
   - Medical Center Dashboard: `http://localhost:8000/medical/login.php`

## Technology Stack

- **Frontend**: HTML5, Tailwind CSS, JavaScript (ES6+)
- **Backend**: PHP 7.4+
- **Database**: MySQL 5.7+
- **Payment**: Stripe API
- **PDF Generation**: TCPDF
- **Dependencies**: Composer

## Key Features Summary

✅ **Complete Appointment System**
- Country-based medical center selection
- Real-time availability checking (simulated)
- Secure payment processing via Stripe
- Automatic appointment scheduling
- PDF receipt generation

✅ **Medical Center Management**
- Secure login system
- Dashboard with statistics
- Appointment status management
- Print-friendly views
- Center-specific appointment filtering

✅ **Security Features**
- Session-based authentication
- Password hashing (bcrypt)
- SQL injection protection (PDO prepared statements)
- XSS protection
- Secure payment handling

## License

This is a demonstration project. Use at your own discretion.

## Support

For issues or questions, check the browser console and PHP error logs for detailed error messages.

## Contributing

This is a demonstration project. Feel free to fork and modify for your own use.

---

**Built with ❤️ for medical appointment automation**
