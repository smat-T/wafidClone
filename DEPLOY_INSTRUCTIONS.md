# Deployment Instructions - Wafid Medical Center

## 🚀 Deployment Options

Since **Vercel doesn't support PHP**, here are the best alternatives:

---

## Option 1: Railway.app (Easiest - Vercel Alternative)

### ✅ Why Railway?
- Similar to Vercel's ease of use
- Supports PHP + MySQL
- Free $5 credit monthly
- Deploy from GitHub in minutes
- Automatic HTTPS

### 📋 Steps:

1. **Create Railway Account**
   - Go to https://railway.app
   - Sign up with GitHub

2. **Push Code to GitHub**
   ```bash
   cd /home/h4k3r/webPro/wafidClone
   git init
   git add .
   git commit -m "Initial commit"
   git branch -M main
   git remote add origin https://github.com/YOUR_USERNAME/wafid-clone.git
   git push -u origin main
   ```

3. **Deploy on Railway**
   - Click "New Project"
   - Select "Deploy from GitHub repo"
   - Choose your repository
   - Railway will auto-detect PHP

4. **Add MySQL Database**
   - Click "+ New"
   - Select "Database" → "MySQL"
   - Railway will create and link it automatically

5. **Set Environment Variables**
   ```
   DB_HOST=mysql.railway.internal
   DB_USER=(auto-provided)
   DB_PASS=(auto-provided)
   DB_NAME=railway
   STRIPE_SECRET_KEY=sk_test_your_key
   STRIPE_PUBLISHABLE_KEY=pk_test_your_key
   ```

6. **Import Database**
   - Connect to Railway MySQL
   - Import `database/schema.sql`

7. **Access Your App**
   - Railway provides a URL: `https://your-app.railway.app`

**Cost:** $5/month (free $5 credit = FREE!)

---

## Option 2: Docker Deployment (Works Anywhere)

### ✅ Why Docker?
- Works on any platform
- Consistent environment
- Easy to scale
- Includes MySQL and phpMyAdmin

### 📋 Steps:

1. **Install Docker**
   ```bash
   # Ubuntu/Debian
   sudo apt-get update
   sudo apt-get install docker.io docker-compose
   
   # macOS
   # Download Docker Desktop from docker.com
   ```

2. **Build and Run**
   ```bash
   cd /home/h4k3r/webPro/wafidClone
   docker-compose up -d
   ```

3. **Access Services**
   - **Application:** http://localhost:8080
   - **phpMyAdmin:** http://localhost:8081
   - **MySQL:** localhost:3307

4. **Import Database**
   - Go to http://localhost:8081
   - Login: `root` / `root_password`
   - Import `database/schema.sql`

5. **Stop Services**
   ```bash
   docker-compose down
   ```

**Cost:** FREE (runs on your server)

---

## Option 3: Heroku (Platform as a Service)

### ✅ Why Heroku?
- Free tier available
- Easy deployment
- Add-ons for MySQL

### 📋 Steps:

1. **Install Heroku CLI**
   ```bash
   curl https://cli-assets.heroku.com/install.sh | sh
   ```

2. **Login and Create App**
   ```bash
   heroku login
   heroku create wafid-medical-center
   ```

3. **Add ClearDB MySQL**
   ```bash
   heroku addons:create cleardb:ignite
   ```

4. **Get Database Credentials**
   ```bash
   heroku config:get CLEARDB_DATABASE_URL
   # Parse the URL to get host, user, pass, database
   ```

5. **Update Database Config**
   - Edit `src/config/database.php` to use Heroku env vars

6. **Deploy**
   ```bash
   git push heroku main
   ```

7. **Import Database**
   ```bash
   heroku run php setup_database.php
   ```

**Cost:** FREE (with limitations) or $7/month

---

## Option 4: Traditional Shared Hosting (cPanel)

### ✅ Why Shared Hosting?
- Cheapest option ($2-5/month)
- No technical knowledge needed
- Includes everything (PHP, MySQL, SSL)

### 📋 Steps:

1. **Purchase Hosting**
   - Recommended: Hostinger, Namecheap, Bluehost
   - Ensure PHP 7.4+ and MySQL support

2. **Upload Files**
   - Via FTP (FileZilla) or cPanel File Manager
   - Upload all files to `public_html` or `www`

3. **Create MySQL Database**
   - In cPanel → MySQL Databases
   - Create database: `wafid_appointments`
   - Create user and grant all privileges

4. **Import Database**
   - In cPanel → phpMyAdmin
   - Select your database
   - Import `database/schema.sql`

5. **Update Configuration**
   - Edit `src/config/database.php`
   - Update DB credentials

6. **Install Composer Dependencies**
   - Via SSH or cPanel Terminal:
   ```bash
   cd public_html
   composer install
   ```

7. **Configure Stripe Keys**
   - Update in `public/js/main.js`
   - Update in `src/create_payment_intent.php`

**Cost:** $2-5/month

---

## Option 5: DigitalOcean/VPS (Full Control)

### ✅ Why VPS?
- Complete control
- Better performance
- Can host multiple apps

### 📋 Steps:

1. **Create Droplet**
   - Go to DigitalOcean.com
   - Create Ubuntu 22.04 droplet ($6/month)

2. **Install LAMP Stack**
   ```bash
   ssh root@your_server_ip
   
   # Update system
   apt update && apt upgrade -y
   
   # Install Apache
   apt install apache2 -y
   
   # Install MySQL
   apt install mysql-server -y
   mysql_secure_installation
   
   # Install PHP
   apt install php php-mysql php-mbstring php-xml php-curl -y
   
   # Install Composer
   curl -sS https://getcomposer.org/installer | php
   mv composer.phar /usr/local/bin/composer
   ```

3. **Upload Application**
   ```bash
   # On your local machine
   scp -r /home/h4k3r/webPro/wafidClone root@your_server_ip:/var/www/
   ```

4. **Configure Apache**
   ```bash
   nano /etc/apache2/sites-available/wafid.conf
   ```
   
   Add:
   ```apache
   <VirtualHost *:80>
       ServerName your-domain.com
       DocumentRoot /var/www/wafidClone/public
       
       <Directory /var/www/wafidClone/public>
           AllowOverride All
           Require all granted
       </Directory>
       
       ErrorLog ${APACHE_LOG_DIR}/error.log
       CustomLog ${APACHE_LOG_DIR}/access.log combined
   </VirtualHost>
   ```

5. **Enable Site**
   ```bash
   a2ensite wafid.conf
   a2enmod rewrite
   systemctl restart apache2
   ```

6. **Setup Database**
   ```bash
   mysql -u root -p
   CREATE DATABASE wafid_appointments;
   CREATE USER 'wafid_user'@'localhost' IDENTIFIED BY 'strong_password';
   GRANT ALL PRIVILEGES ON wafid_appointments.* TO 'wafid_user'@'localhost';
   FLUSH PRIVILEGES;
   EXIT;
   
   mysql -u root -p wafid_appointments < /var/www/wafidClone/database/schema.sql
   ```

7. **Install SSL (Free)**
   ```bash
   apt install certbot python3-certbot-apache -y
   certbot --apache -d your-domain.com
   ```

**Cost:** $6/month

---

## 🔑 Environment Variables Setup

Create `.env` file (for production):

```env
# Database
DB_HOST=localhost
DB_USER=your_db_user
DB_PASS=your_db_password
DB_NAME=wafid_appointments

# Stripe
STRIPE_SECRET_KEY=sk_live_your_key
STRIPE_PUBLISHABLE_KEY=pk_live_your_key

# App
APP_ENV=production
APP_DEBUG=false
```

---

## 📝 Pre-Deployment Checklist

- [ ] Update database credentials in `src/config/database.php`
- [ ] Add Stripe API keys (live keys for production)
- [ ] Import database schema
- [ ] Run `composer install --no-dev`
- [ ] Test all features locally
- [ ] Change all default passwords
- [ ] Enable HTTPS/SSL
- [ ] Set up backups
- [ ] Configure error logging
- [ ] Test payment processing
- [ ] Test medical center login
- [ ] Test PDF generation

---

## 🎯 Recommended Choice

**For beginners:** Railway.app or Shared Hosting  
**For developers:** Docker or VPS  
**For scalability:** DigitalOcean/AWS with Docker

---

## 🆘 Need Help?

1. Railway issues: https://railway.app/help
2. Docker issues: https://docs.docker.com
3. Heroku issues: https://devcenter.heroku.com

---

## 📊 Cost Comparison

| Platform | Monthly Cost | Difficulty | Best For |
|----------|-------------|------------|----------|
| Railway.app | $5 (free credit) | ⭐ Easy | Quick deployment |
| Shared Hosting | $2-5 | ⭐ Easy | Beginners |
| Heroku | Free-$7 | ⭐⭐ Medium | Developers |
| Docker (VPS) | $5-6 | ⭐⭐⭐ Hard | Full control |
| DigitalOcean | $6+ | ⭐⭐⭐ Hard | Production apps |

---

**Choose Railway.app for the easiest Vercel-like experience!** 🚀
