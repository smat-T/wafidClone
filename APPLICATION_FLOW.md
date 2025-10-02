# Wafid Medical Center - Application Flow

## System Architecture

```
┌─────────────────────────────────────────────────────────────────┐
│                        WAFID MEDICAL CENTER                      │
│                    Appointment Booking System                    │
└─────────────────────────────────────────────────────────────────┘

┌──────────────────────┐              ┌──────────────────────┐
│   PATIENT PORTAL     │              │  MEDICAL CENTER      │
│   (Public Access)    │              │    DASHBOARD         │
│                      │              │  (Authenticated)     │
└──────────────────────┘              └──────────────────────┘
         │                                      │
         │                                      │
         ▼                                      ▼
┌──────────────────────┐              ┌──────────────────────┐
│  Frontend (HTML/JS)  │              │  Dashboard (PHP)     │
│  - Tailwind CSS      │              │  - Login System      │
│  - Stripe Elements   │              │  - Session Auth      │
│  - Form Validation   │              │  - Statistics        │
└──────────────────────┘              └──────────────────────┘
         │                                      │
         │                                      │
         ▼                                      ▼
┌─────────────────────────────────────────────────────────────────┐
│                         API LAYER (PHP)                          │
│  ┌──────────────┐  ┌──────────────┐  ┌──────────────┐          │
│  │  Passport    │  │   Medical    │  │  Appointment │          │
│  │ Verification │  │   Centers    │  │    Saving    │          │
│  └──────────────┘  └──────────────┘  └──────────────┘          │
│  ┌──────────────┐  ┌──────────────┐  ┌──────────────┐          │
│  │   Payment    │  │     PDF      │  │    Status    │          │
│  │  Processing  │  │  Generation  │  │    Update    │          │
│  └──────────────┘  └──────────────┘  └──────────────┘          │
└─────────────────────────────────────────────────────────────────┘
         │                                      │
         │                                      │
         ▼                                      ▼
┌──────────────────────┐              ┌──────────────────────┐
│   MySQL Database     │              │   Stripe API         │
│  - medical_centers   │              │  - PaymentIntent     │
│  - appointments      │              │  - Card Processing   │
└──────────────────────┘              └──────────────────────┘
```

## Patient Booking Flow

```
START
  │
  ▼
┌─────────────────────────────────────┐
│ 1. ENTER PASSPORT DETAILS           │
│    - Passport Number: AB0384848     │
│    - Full Name: John Doe            │
│    - Upload Passport Image          │
└─────────────────────────────────────┘
  │
  ▼
┌─────────────────────────────────────┐
│ 2. PASSPORT VERIFICATION            │
│    POST → /api/verify_passport.php  │
│    ✓ Simulated OCR                  │
│    ✓ Name matching                  │
└─────────────────────────────────────┘
  │
  ▼
┌─────────────────────────────────────┐
│ 3. SELECT DESTINATION               │
│    - Nationality: Nigerian          │
│    - Country: UAE                   │
└─────────────────────────────────────┘
  │
  ▼
┌─────────────────────────────────────┐
│ 4. LOAD MEDICAL CENTERS             │
│    GET → /api/get_medical_centers   │
│           .php?country=UAE          │
│    ✓ Dynamic dropdown population    │
└─────────────────────────────────────┘
  │
  ▼
┌─────────────────────────────────────┐
│ 5. SELECT MEDICAL CENTER            │
│    - Al Arouba Medical Center       │
│    - Dubai, UAE                     │
└─────────────────────────────────────┘
  │
  ▼
┌─────────────────────────────────────┐
│ 6. START AUTOMATION                 │
│    POST → /api/automation.php       │
│    ✓ Simulate center search         │
│    ✓ Find available slot            │
└─────────────────────────────────────┘
  │
  ▼
┌─────────────────────────────────────┐
│ 7. INITIATE PAYMENT                 │
│    POST → /api/create_payment       │
│           _intent.php               │
│    ✓ Create Stripe PaymentIntent    │
│    ✓ Return clientSecret            │
└─────────────────────────────────────┘
  │
  ▼
┌─────────────────────────────────────┐
│ 8. PROCESS PAYMENT                  │
│    - Stripe Elements UI             │
│    - Card: 4242 4242 4242 4242      │
│    - stripe.confirmPayment()        │
│    ✓ Real Stripe API call           │
└─────────────────────────────────────┘
  │
  ▼
┌─────────────────────────────────────┐
│ 9. SAVE APPOINTMENT                 │
│    POST → /api/save_appointment.php │
│    ✓ Generate appointment number    │
│    ✓ Schedule date/time             │
│    ✓ Save to database               │
└─────────────────────────────────────┘
  │
  ▼
┌─────────────────────────────────────┐
│ 10. SHOW CONFIRMATION               │
│     - Appointment Number            │
│     - Date & Time                   │
│     - Medical Center Details        │
│     - Download PDF Button           │
└─────────────────────────────────────┘
  │
  ▼
┌─────────────────────────────────────┐
│ 11. DOWNLOAD PDF RECEIPT            │
│     GET → /api/generate_pdf.php?id=1│
│     ✓ TCPDF library                 │
│     ✓ Professional layout           │
│     ✓ All appointment details       │
└─────────────────────────────────────┘
  │
  ▼
END
```

## Medical Center Dashboard Flow

```
START
  │
  ▼
┌─────────────────────────────────────┐
│ 1. LOGIN PAGE                       │
│    /medical/login.php               │
│    - Username: altawaf_dhaka        │
│    - Password: password123          │
└─────────────────────────────────────┘
  │
  ▼
┌─────────────────────────────────────┐
│ 2. AUTHENTICATE                     │
│    ✓ Verify credentials             │
│    ✓ Check password hash            │
│    ✓ Create session                 │
└─────────────────────────────────────┘
  │
  ▼
┌─────────────────────────────────────┐
│ 3. DASHBOARD                        │
│    /medical/dashboard.php           │
│    ┌─────────────────────────────┐ │
│    │ STATISTICS CARDS            │ │
│    │ - Total: 10                 │ │
│    │ - Scheduled: 5              │ │
│    │ - Completed: 3              │ │
│    │ - Cancelled: 2              │ │
│    └─────────────────────────────┘ │
│    ┌─────────────────────────────┐ │
│    │ APPOINTMENTS TABLE          │ │
│    │ - Appointment Number        │ │
│    │ - Patient Name              │ │
│    │ - Date & Time               │ │
│    │ - Status                    │ │
│    │ - Actions (View/Update)     │ │
│    └─────────────────────────────┘ │
└─────────────────────────────────────┘
  │
  ├─────────────────┬─────────────────┐
  ▼                 ▼                 ▼
┌──────────┐  ┌──────────┐  ┌──────────┐
│   VIEW   │  │  UPDATE  │  │  PRINT   │
│ DETAILS  │  │  STATUS  │  │          │
└──────────┘  └──────────┘  └──────────┘
  │                 │                 │
  ▼                 ▼                 ▼
┌──────────┐  ┌──────────┐  ┌──────────┐
│ Full     │  │ Mark as  │  │ Print-   │
│ Patient  │  │ Complete │  │ friendly │
│ Info     │  │ Cancel   │  │ View     │
│ Payment  │  │ No-show  │  │          │
│ Details  │  │          │  │          │
└──────────┘  └──────────┘  └──────────┘
```

## Database Relationships

```
┌─────────────────────────────────────┐
│      MEDICAL_CENTERS                │
├─────────────────────────────────────┤
│ PK: id                              │
│     name                            │
│     country                         │
│     city                            │
│     address                         │
│     phone                           │
│     email                           │
│     username                        │
│     password (hashed)               │
│     created_at                      │
└─────────────────────────────────────┘
              │
              │ 1:N
              │
              ▼
┌─────────────────────────────────────┐
│        APPOINTMENTS                 │
├─────────────────────────────────────┤
│ PK: id                              │
│     appointment_number (unique)     │
│     passport_number                 │
│     full_name                       │
│     nationality                     │
│     destination_country             │
│ FK: medical_center_id               │
│     appointment_date                │
│     appointment_time                │
│     payment_amount                  │
│     payment_status                  │
│     payment_date                    │
│     stripe_payment_id               │
│     status                          │
│     created_at                      │
│     updated_at                      │
└─────────────────────────────────────┘
```

## Data Flow Diagram

```
┌──────────┐
│ Patient  │
└────┬─────┘
     │
     │ 1. Fill Form
     ▼
┌──────────────┐
│   Browser    │
│  (Frontend)  │
└────┬─────────┘
     │
     │ 2. Submit Data
     ▼
┌──────────────┐      3. Verify      ┌──────────────┐
│  API Layer   │ ◄─────────────────► │   Stripe     │
│    (PHP)     │                     │     API      │
└────┬─────────┘                     └──────────────┘
     │
     │ 4. Save/Retrieve
     ▼
┌──────────────┐
│   MySQL      │
│  Database    │
└──────────────┘
     │
     │ 5. Generate
     ▼
┌──────────────┐
│     PDF      │
│  (TCPDF)     │
└──────────────┘
     │
     │ 6. Download
     ▼
┌──────────────┐
│   Patient    │
└──────────────┘
```

## Security Flow

```
┌─────────────────────────────────────┐
│         SECURITY LAYERS             │
└─────────────────────────────────────┘

1. INPUT VALIDATION
   ├─ Client-side validation (HTML5)
   ├─ Server-side validation (PHP)
   └─ Data sanitization

2. AUTHENTICATION
   ├─ Password hashing (bcrypt)
   ├─ Session management
   └─ Secure logout

3. DATABASE SECURITY
   ├─ PDO prepared statements
   ├─ SQL injection prevention
   └─ Data isolation (FK constraints)

4. PAYMENT SECURITY
   ├─ Stripe handles card data
   ├─ PCI compliance
   └─ Secure API keys

5. OUTPUT SECURITY
   ├─ HTML escaping (htmlspecialchars)
   ├─ XSS prevention
   └─ CSRF protection (recommended)

6. SESSION SECURITY
   ├─ Secure session handling
   ├─ Session timeout
   └─ Proper session destruction
```

## Technology Stack Flow

```
┌─────────────────────────────────────┐
│           FRONTEND                  │
│  ┌──────────────────────────────┐  │
│  │ HTML5 + Tailwind CSS         │  │
│  │ JavaScript (ES6+)            │  │
│  │ Stripe Elements              │  │
│  └──────────────────────────────┘  │
└─────────────────────────────────────┘
              │
              ▼
┌─────────────────────────────────────┐
│           BACKEND                   │
│  ┌──────────────────────────────┐  │
│  │ PHP 7.4+                     │  │
│  │ Composer (Dependency Mgmt)   │  │
│  │ Stripe PHP SDK               │  │
│  │ TCPDF Library                │  │
│  └──────────────────────────────┘  │
└─────────────────────────────────────┘
              │
              ▼
┌─────────────────────────────────────┐
│          DATABASE                   │
│  ┌──────────────────────────────┐  │
│  │ MySQL 5.7+                   │  │
│  │ PDO (PHP Data Objects)       │  │
│  │ Prepared Statements          │  │
│  └──────────────────────────────┘  │
└─────────────────────────────────────┘
              │
              ▼
┌─────────────────────────────────────┐
│       EXTERNAL SERVICES             │
│  ┌──────────────────────────────┐  │
│  │ Stripe Payment API           │  │
│  │ (Future: Email, SMS, OCR)    │  │
│  └──────────────────────────────┘  │
└─────────────────────────────────────┘
```

## File Request Flow

```
Patient Request:
http://localhost:8000/

1. Apache/Nginx → public/index.php
2. Load HTML/CSS/JS
3. User interacts → AJAX calls
4. public/api/*.php → src/*.php
5. Database queries
6. JSON response
7. Update UI

Medical Center Request:
http://localhost:8000/medical/login.php

1. Apache/Nginx → public/medical/login.php
2. POST credentials
3. Verify against database
4. Create session
5. Redirect to dashboard.php
6. Load appointments (filtered by center)
7. Display dashboard
```

---

**This diagram provides a complete overview of the application architecture and data flow!**
