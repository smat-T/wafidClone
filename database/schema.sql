-- Wafid Medical Center Database Schema

-- Create database
CREATE DATABASE IF NOT EXISTS wafid_appointments;
USE wafid_appointments;

-- Medical Centers Table
CREATE TABLE IF NOT EXISTS medical_centers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    country VARCHAR(100) NOT NULL,
    city VARCHAR(100) NOT NULL,
    address TEXT,
    phone VARCHAR(50),
    email VARCHAR(100),
    username VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_country (country),
    INDEX idx_city (city)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Appointments Table
CREATE TABLE IF NOT EXISTS appointments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    appointment_number VARCHAR(50) UNIQUE NOT NULL,
    passport_number VARCHAR(50) NOT NULL,
    full_name VARCHAR(255) NOT NULL,
    nationality VARCHAR(100) NOT NULL,
    destination_country VARCHAR(100) NOT NULL,
    medical_center_id INT NOT NULL,
    appointment_date DATE NOT NULL,
    appointment_time TIME NOT NULL,
    payment_amount DECIMAL(10, 2) NOT NULL,
    payment_status ENUM('pending', 'completed', 'failed') DEFAULT 'pending',
    payment_date TIMESTAMP NULL,
    stripe_payment_id VARCHAR(255),
    passport_image_path VARCHAR(255),
    status ENUM('scheduled', 'completed', 'cancelled', 'no-show') DEFAULT 'scheduled',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (medical_center_id) REFERENCES medical_centers(id),
    INDEX idx_passport (passport_number),
    INDEX idx_appointment_date (appointment_date),
    INDEX idx_medical_center (medical_center_id),
    INDEX idx_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Insert sample medical centers
INSERT INTO medical_centers (name, country, city, address, phone, email, username, password) VALUES
-- Bangladesh
('AL TAWAF MEDICAL CENTER', 'Bangladesh', 'Dhaka', 'House 12, Road 5, Dhanmondi, Dhaka', '+880-2-9661234', 'info@altawaf.com.bd', 'altawaf_dhaka', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi'),
('HEALTH CARE DIAGNOSTIC CENTER', 'Bangladesh', 'Dhaka', '23 Mohakhali C/A, Dhaka', '+880-2-9887766', 'contact@healthcare.bd', 'healthcare_dhaka', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi'),
('POPULAR DIAGNOSTIC CENTRE', 'Bangladesh', 'Chittagong', '2 English Road, Chittagong', '+880-31-2511234', 'info@populardiagnostic.com', 'popular_chittagong', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi'),

-- UAE
('Al Arouba Medical Center', 'UAE', 'Dubai', 'Al Rigga Road, Deira, Dubai', '+971-4-2223344', 'info@alarouba.ae', 'alarouba_dubai', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi'),
('Al Zahra Medical Center', 'UAE', 'Dubai', 'Sheikh Zayed Road, Dubai', '+971-4-3785555', 'contact@alzahra.ae', 'alzahra_dubai', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi'),
('Dubai London Clinic', 'UAE', 'Dubai', 'Jumeirah Beach Road, Dubai', '+971-4-3449663', 'info@dubailondonclinic.com', 'dlc_dubai', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi'),
('Emirates Hospital', 'UAE', 'Abu Dhabi', 'Airport Road, Abu Dhabi', '+971-2-6140000', 'info@emirateshospital.ae', 'emirates_abudhabi', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi'),

-- Saudi Arabia
('Saudi German Hospital', 'Saudi Arabia', 'Riyadh', 'Al Hamra District, Riyadh', '+966-11-8340000', 'info@sghgroup.com', 'sgh_riyadh', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi'),
('International Modern Hospital', 'Saudi Arabia', 'Jeddah', 'Al Andalus Street, Jeddah', '+966-12-6608000', 'contact@imh.com.sa', 'imh_jeddah', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi'),
('Rashid Hospital', 'Saudi Arabia', 'Riyadh', 'King Fahd Road, Riyadh', '+966-11-2750000', 'info@rashidhospital.sa', 'rashid_riyadh', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi'),

-- Qatar
('Mediclinic City Hospital', 'Qatar', 'Doha', 'Al Sadd Street, Doha', '+974-4444-5555', 'info@mediclinic.qa', 'mediclinic_doha', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi'),
('American Hospital Qatar', 'Qatar', 'Doha', 'Bin Omran Street, Doha', '+974-4444-9999', 'contact@ahq.qa', 'american_doha', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi'),

-- Kuwait
('Prime Medical Center', 'Kuwait', 'Kuwait City', 'Salmiya, Block 10, Kuwait City', '+965-2575-0000', 'info@primemedical.kw', 'prime_kuwait', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi'),
('Al Seef Hospital', 'Kuwait', 'Kuwait City', 'Al Seef Area, Kuwait City', '+965-2222-3333', 'contact@alseef.kw', 'alseef_kuwait', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi'),

-- India
('Apollo Hospital', 'India', 'Mumbai', 'Parsik Hill Road, Mumbai', '+91-22-2763-8800', 'info@apollohospitals.com', 'apollo_mumbai', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi'),
('Fortis Hospital', 'India', 'Delhi', 'Sector 62, Noida, Delhi NCR', '+91-120-4788888', 'contact@fortishealthcare.com', 'fortis_delhi', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi'),
('Max Hospital', 'India', 'Bangalore', 'Nagarbhavi, Bangalore', '+91-80-4090-4090', 'info@maxhealthcare.com', 'max_bangalore', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');

-- Note: Default password for all medical centers is 'password123'
-- Password hash generated with: password_hash('password123', PASSWORD_DEFAULT)
