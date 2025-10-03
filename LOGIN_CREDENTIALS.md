# Wafid Medical Center - Login Credentials

## 🔐 Database Credentials

**MySQL Database:**
- Host: `localhost`
- Username: `root`
- Password: `localpass`
- Database: `wafid_appointments`

**Connection String:**
```
mysql -u root -p
# Enter password: localpass
```

---

## 🏥 Medical Center Dashboard Login

**Access URL:** `http://localhost:8000/medical/login.php`

**Default Password for ALL Centers:** `password123`

### Bangladesh

| Medical Center | Username | City | Password |
|----------------|----------|------|----------|
| AL TAWAF MEDICAL CENTER | `altawaf_dhaka` | Dhaka | password123 |
| HEALTH CARE DIAGNOSTIC CENTER | `healthcare_dhaka` | Dhaka | password123 |
| POPULAR DIAGNOSTIC CENTRE | `popular_chittagong` | Chittagong | password123 |

### United Arab Emirates (UAE)

| Medical Center | Username | City | Password |
|----------------|----------|------|----------|
| Al Arouba Medical Center | `alarouba_dubai` | Dubai | password123 |
| Al Zahra Medical Center | `alzahra_dubai` | Dubai | password123 |
| Dubai London Clinic | `dlc_dubai` | Dubai | password123 |
| Emirates Hospital | `emirates_abudhabi` | Abu Dhabi | password123 |

### Saudi Arabia

| Medical Center | Username | City | Password |
|----------------|----------|------|----------|
| Saudi German Hospital | `sgh_riyadh` | Riyadh | password123 |
| International Modern Hospital | `imh_jeddah` | Jeddah | password123 |
| Rashid Hospital | `rashid_riyadh` | Riyadh | password123 |

### Qatar

| Medical Center | Username | City | Password |
|----------------|----------|------|----------|
| Mediclinic City Hospital | `mediclinic_doha` | Doha | password123 |
| American Hospital Qatar | `american_doha` | Doha | password123 |

### Kuwait

| Medical Center | Username | City | Password |
|----------------|----------|------|----------|
| Prime Medical Center | `prime_kuwait` | Kuwait City | password123 |
| Al Seef Hospital | `alseef_kuwait` | Kuwait City | password123 |

### India

| Medical Center | Username | City | Password |
|----------------|----------|------|----------|
| Apollo Hospital | `apollo_mumbai` | Mumbai | password123 |
| Fortis Hospital | `fortis_delhi` | Delhi | password123 |
| Max Hospital | `max_bangalore` | Bangalore | password123 |

---

## 🧪 Test Patient Credentials

**For Passport Verification:**
- ✅ **Any valid passport number** (6-15 alphanumeric characters)
  - Examples: `AB0384848`, `N12345678`, `P9876543`, `A1234567`
- ✅ **Any valid name** (letters, spaces, hyphens, apostrophes)
  - Examples: `John Doe`, `Mary Jane Smith`, `O'Brien`, `Jean-Pierre`
- ✅ **Passport Image:** Any image file (JPG, PNG, GIF, WebP - max 5MB)

**Sample Patient Data:**
- Passport Number: Any format like `AB0384848`, `N12345678`, etc.
- Full Name: Any name like `John Doe`, `Ahmed Ali`, `Maria Garcia`
- Nationality: Any nationality (e.g., Nigerian, Bangladeshi, Indian)
- Destination Country: Select from available countries
- Medical Center: Will load based on country selection

**Note:** The system now accepts ANY valid passport number and name. No need to use specific test credentials!

---

## 💳 Stripe Test Cards

**Access:** Use these cards in the payment modal

### Successful Payment
```
Card Number: 4242 4242 4242 4242
Expiry: 12/25 (any future date)
CVC: 123 (any 3 digits)
ZIP: 12345 (any ZIP code)
```

### Card Declined
```
Card Number: 4000 0000 0000 0002
Expiry: 12/25
CVC: 123
ZIP: 12345
```

### Requires Authentication (3D Secure)
```
Card Number: 4000 0025 0000 3155
Expiry: 12/25
CVC: 123
ZIP: 12345
```

### Insufficient Funds
```
Card Number: 4000 0000 0000 9995
Expiry: 12/25
CVC: 123
ZIP: 12345
```

---

## 🌍 Additional Medical Centers (If Added via add_medical_centers.php)

### Nigeria
| Medical Center | Username | City | Password |
|----------------|----------|------|----------|
| Lagos Medical Center | `lagos_medical` | Lagos | password123 |
| Abuja Health Clinic | `abuja_health` | Abuja | password123 |

### Pakistan
| Medical Center | Username | City | Password |
|----------------|----------|------|----------|
| Karachi Medical Complex | `karachi_medical` | Karachi | password123 |
| Islamabad Health Center | `islamabad_health` | Islamabad | password123 |
| Lahore Diagnostic Center | `lahore_diagnostic` | Lahore | password123 |

### Philippines
| Medical Center | Username | City | Password |
|----------------|----------|------|----------|
| Manila Medical Center | `manila_medical` | Manila | password123 |
| Cebu Health Clinic | `cebu_health` | Cebu | password123 |

### Egypt
| Medical Center | Username | City | Password |
|----------------|----------|------|----------|
| Cairo Medical Center | `cairo_medical` | Cairo | password123 |
| Alexandria Health Center | `alex_health` | Alexandria | password123 |

### Indonesia
| Medical Center | Username | City | Password |
|----------------|----------|------|----------|
| Jakarta Medical Center | `jakarta_medical` | Jakarta | password123 |
| Surabaya Health Clinic | `surabaya_health` | Surabaya | password123 |

### Malaysia
| Medical Center | Username | City | Password |
|----------------|----------|------|----------|
| Kuala Lumpur Medical Center | `kl_medical` | Kuala Lumpur | password123 |
| Penang Health Center | `penang_health` | Penang | password123 |

### Turkey
| Medical Center | Username | City | Password |
|----------------|----------|------|----------|
| Istanbul Medical Center | `istanbul_medical` | Istanbul | password123 |
| Ankara Health Clinic | `ankara_health` | Ankara | password123 |

### Morocco
| Medical Center | Username | City | Password |
|----------------|----------|------|----------|
| Casablanca Medical Center | `casa_medical` | Casablanca | password123 |
| Rabat Health Center | `rabat_health` | Rabat | password123 |

### Jordan
| Medical Center | Username | City | Password |
|----------------|----------|------|----------|
| Amman Medical Center | `amman_medical` | Amman | password123 |

### Lebanon
| Medical Center | Username | City | Password |
|----------------|----------|------|----------|
| Beirut Medical Center | `beirut_medical` | Beirut | password123 |

### Oman
| Medical Center | Username | City | Password |
|----------------|----------|------|----------|
| Muscat Medical Center | `muscat_medical` | Muscat | password123 |

### Bahrain
| Medical Center | Username | City | Password |
|----------------|----------|------|----------|
| Manama Medical Center | `manama_medical` | Manama | password123 |

### Singapore
| Medical Center | Username | City | Password |
|----------------|----------|------|----------|
| Singapore Medical Center | `singapore_medical` | Singapore | password123 |

### Thailand
| Medical Center | Username | City | Password |
|----------------|----------|------|----------|
| Bangkok Medical Center | `bangkok_medical` | Bangkok | password123 |

### Vietnam
| Medical Center | Username | City | Password |
|----------------|----------|------|----------|
| Ho Chi Minh Medical Center | `hcm_medical` | Ho Chi Minh City | password123 |
| Hanoi Health Center | `hanoi_health` | Hanoi | password123 |

---

## 🔧 API Keys Required

### Stripe API Keys

**Get your keys from:** https://dashboard.stripe.com/test/apikeys

**Frontend Configuration:**
- File: `public/js/main.js` (Line 9)
- Key Type: Publishable Key
- Format: `pk_test_xxxxxxxxxxxxx`

**Backend Configuration:**
- File: `src/create_payment_intent.php` (Line 6)
- Key Type: Secret Key
- Format: `sk_test_xxxxxxxxxxxxx`

---

## 📝 Quick Access URLs

| Service | URL |
|---------|-----|
| Patient Portal | http://localhost:8000 |
| Medical Dashboard | http://localhost:8000/medical/login.php |
| API - Get Centers | http://localhost:8000/api/get_medical_centers.php?country=UAE |
| API - Verify Passport | http://localhost:8000/api/verify_passport.php |
| API - Create Payment | http://localhost:8000/api/create_payment_intent.php |

---

## 🛠️ Management Commands

### View All Medical Centers
```bash
php manage_centers.php list
```

### View Centers by Country
```bash
php manage_centers.php list UAE
php manage_centers.php list Bangladesh
```

### View All Countries
```bash
php manage_centers.php countries
```

### Reset Password
```bash
php manage_centers.php reset-password altawaf_dhaka
```

### View Statistics
```bash
php manage_centers.php stats
```

### Add Bulk Centers
```bash
php add_medical_centers.php
```

---

## 🔒 Security Notes

⚠️ **IMPORTANT FOR PRODUCTION:**

1. **Change all default passwords** before deploying to production
2. **Never commit this file** to public repositories
3. **Use environment variables** for sensitive data
4. **Enable HTTPS** in production
5. **Implement rate limiting** on login attempts
6. **Add two-factor authentication** for medical centers
7. **Rotate API keys** regularly
8. **Use strong passwords** (minimum 12 characters, mixed case, numbers, symbols)

---

## 📞 Support

If you need to reset a password or have login issues:

1. Use the management script:
   ```bash
   php manage_centers.php reset-password [username]
   ```

2. Or directly in MySQL:
   ```sql
   USE wafid_appointments;
   UPDATE medical_centers 
   SET password = '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi' 
   WHERE username = 'altawaf_dhaka';
   -- This sets password to: password123
   ```

---

**Last Updated:** October 2, 2025  
**Total Medical Centers:** 15 (default) + 27 (optional bulk add) = 42 centers  
**Countries Covered:** 15+ countries  
**Default Password:** password123 (hashed with bcrypt)
