# Production Deployment Quick Start Guide
## HSC Occupational Health System

This is a condensed deployment guide for system administrators. For complete details, see `PRODUCTION_READINESS.md`.

---

## 🚀 Quick Deployment Steps

### 1. Server Requirements

**Minimum Specifications:**
- Ubuntu 20.04+ or Windows Server 2019+
- PHP 8.2 or higher
- MySQL 8.0+ or MariaDB 10.5+
- Nginx 1.18+ or Apache 2.4+
- Composer 2.x
- Node.js 18+ and NPM
- SSL Certificate (Let's Encrypt recommended)

**PHP Extensions Required:**
```bash
sudo apt install php8.2-cli php8.2-fpm php8.2-mysql php8.2-xml php8.2-mbstring \
php8.2-curl php8.2-zip php8.2-gd php8.2-bcmath php8.2-intl php8.2-redis
```

---

### 2. Environment Configuration

**Copy and configure .env file:**
```bash
cp .env.example .env
nano .env
```

**Critical Production Settings:**
```env
# Application
APP_NAME="HSC Occupational Health"
APP_ENV=production
APP_DEBUG=false
APP_URL=https://injury.hsc.org.zw
APP_KEY=  # Run: php artisan key:generate

# Security
FORCE_HTTPS=true
SESSION_SECURE_COOKIE=true
BCRYPT_ROUNDS=12

# Database
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=hsc_occupational_health
DB_USERNAME=hsc_user
DB_PASSWORD=STRONG_RANDOM_PASSWORD_HERE

# Session & Cache
SESSION_DRIVER=database
CACHE_STORE=database

# Email (Gmail example)
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=noreply@hsc.org.zw
MAIL_PASSWORD=your_app_password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=noreply@hsc.org.zw
MAIL_FROM_NAME="HSC Occupational Health"

# SMS (Econet)
SMS_ENABLED=true
ECONET_SMS_API_KEY=your_production_api_key
ECONET_SMS_BASE_URL=https://mobilemessaging.econet.co.zw
ECONET_SMS_SENDER_ID="HSC SMS"
```

---

### 3. Installation Commands

```bash
# Navigate to application directory
cd /var/www/hsc-ohs

# Install PHP dependencies
composer install --optimize-autoloader --no-dev

# Generate application key
php artisan key:generate

# Run database migrations
php artisan migrate --force

# Install Node dependencies and build assets
npm install
npm run build

# Cache configuration for performance
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan event:cache

# Set proper permissions
sudo chown -R www-data:www-data storage bootstrap/cache
sudo chmod -R 755 storage bootstrap/cache
```

---

### 4. SSL Certificate Setup (Let's Encrypt)

```bash
# Install Certbot
sudo apt update
sudo apt install certbot python3-certbot-nginx

# Obtain certificate
sudo certbot --nginx -d injury.hsc.org.zw

# Verify auto-renewal
sudo systemctl status certbot.timer

# Test renewal
sudo certbot renew --dry-run
```

---

### 5. Web Server Configuration

**Nginx Configuration** (`/etc/nginx/sites-available/hsc-ohs`):
```nginx
server {
    listen 443 ssl http2;
    server_name injury.hsc.org.zw;
    root /var/www/hsc-ohs/public;

    ssl_certificate /etc/letsencrypt/live/injury.hsc.org.zw/fullchain.pem;
    ssl_certificate_key /etc/letsencrypt/live/injury.hsc.org.zw/privkey.pem;
    ssl_protocols TLSv1.2 TLSv1.3;
    ssl_ciphers HIGH:!aNULL:!MD5;
    ssl_prefer_server_ciphers on;

    # Security Headers
    add_header Strict-Transport-Security "max-age=31536000; includeSubDomains; preload" always;
    add_header X-Frame-Options "SAMEORIGIN" always;
    add_header X-Content-Type-Options "nosniff" always;
    add_header X-XSS-Protection "1; mode=block" always;

    index index.php index.html;
    charset utf-8;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location = /favicon.ico { access_log off; log_not_found off; }
    location = /robots.txt  { access_log off; log_not_found off; }

    error_page 404 /index.php;

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.2-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
        fastcgi_hide_header X-Powered-By;
    }

    location ~ /\.(?!well-known).* {
        deny all;
    }

    client_max_body_size 50M;
    client_body_timeout 300s;
}

# HTTP to HTTPS redirect
server {
    listen 80;
    server_name injury.hsc.org.zw;
    return 301 https://$server_name$request_uri;
}
```

**Enable site and restart:**
```bash
sudo ln -s /etc/nginx/sites-available/hsc-ohs /etc/nginx/sites-enabled/
sudo nginx -t
sudo systemctl restart nginx
```

---

### 6. Database Setup

```bash
# Login to MySQL
sudo mysql -u root -p

# Create database and user
CREATE DATABASE hsc_occupational_health CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER 'hsc_user'@'localhost' IDENTIFIED BY 'STRONG_PASSWORD_HERE';
GRANT ALL PRIVILEGES ON hsc_occupational_health.* TO 'hsc_user'@'localhost';
FLUSH PRIVILEGES;
EXIT;
```

---

### 7. Queue Worker Setup (Optional but Recommended)

**Create systemd service** (`/etc/systemd/system/hsc-queue-worker.service`):
```ini
[Unit]
Description=HSC Queue Worker
After=network.target

[Service]
Type=simple
User=www-data
Group=www-data
WorkingDirectory=/var/www/hsc-ohs
ExecStart=/usr/bin/php /var/www/hsc-ohs/artisan queue:work --sleep=3 --tries=3 --max-time=3600
Restart=always
RestartSec=5

[Install]
WantedBy=multi-user.target
```

**Enable and start:**
```bash
sudo systemctl enable hsc-queue-worker
sudo systemctl start hsc-queue-worker
sudo systemctl status hsc-queue-worker
```

---

### 8. Cron Jobs (Scheduled Tasks)

**Edit crontab:**
```bash
sudo crontab -e -u www-data
```

**Add Laravel scheduler:**
```cron
* * * * * cd /var/www/hsc-ohs && php artisan schedule:run >> /dev/null 2>&1
```

---

### 9. Firewall Configuration

```bash
# Allow HTTP, HTTPS, and SSH
sudo ufw allow 22/tcp
sudo ufw allow 80/tcp
sudo ufw allow 443/tcp
sudo ufw enable
sudo ufw status
```

---

### 10. Post-Deployment Verification

**Check services:**
```bash
# PHP-FPM
sudo systemctl status php8.2-fpm

# Nginx
sudo systemctl status nginx

# MySQL
sudo systemctl status mysql

# Queue Worker (if enabled)
sudo systemctl status hsc-queue-worker
```

**Test application:**
```bash
# Test homepage
curl -I https://injury.hsc.org.zw

# Check SSL
curl -vI https://injury.hsc.org.zw 2>&1 | grep "SSL"

# View logs
tail -f /var/www/hsc-ohs/storage/logs/laravel.log
```

**Browser tests:**
1. Visit https://injury.hsc.org.zw (should load without warnings)
2. Try http://injury.hsc.org.zw (should redirect to HTTPS)
3. Check /privacy-policy page loads
4. Check /terms page loads
5. Check /sitemap.xml generates
6. Test 404 by visiting /non-existent-page
7. Try submitting incident form 6 times rapidly (should trigger rate limit)

---

## 🔧 Maintenance Commands

**Update application:**
```bash
cd /var/www/hsc-ohs
git pull origin main
composer install --optimize-autoloader --no-dev
php artisan migrate --force
npm install && npm run build
php artisan config:cache
php artisan route:cache
php artisan view:cache
sudo systemctl restart nginx
php artisan queue:restart
```

**Clear caches:**
```bash
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear
```

**Database backup:**
```bash
php artisan system:backup-database
# Or manual:
mysqldump -u hsc_user -p hsc_occupational_health > backup_$(date +%Y%m%d_%H%M%S).sql
```

**View logs:**
```bash
# Application logs
tail -f storage/logs/laravel.log

# Nginx logs
sudo tail -f /var/log/nginx/error.log
sudo tail -f /var/log/nginx/access.log

# PHP-FPM logs
sudo tail -f /var/log/php8.2-fpm.log
```

---

## 🔐 Security Checklist

- [ ] `.env` file has secure permissions (600)
- [ ] Database password is strong and unique
- [ ] SSL certificate is valid and auto-renewing
- [ ] `APP_DEBUG=false` in production
- [ ] `FORCE_HTTPS=true` enabled
- [ ] Firewall configured (UFW/iptables)
- [ ] Regular backups scheduled
- [ ] Error logs monitored
- [ ] Security headers enabled (check: securityheaders.com)
- [ ] SSL grade A or higher (check: ssllabs.com)

---

## 📞 Support & Troubleshooting

**Common Issues:**

**1. 500 Internal Server Error**
```bash
# Check permissions
sudo chown -R www-data:www-data storage bootstrap/cache
sudo chmod -R 755 storage bootstrap/cache

# Check logs
tail -f storage/logs/laravel.log
```

**2. Database Connection Error**
```bash
# Verify database credentials in .env
# Test connection:
php artisan tinker
>>> DB::connection()->getPdo();
```

**3. Rate Limit Not Working**
```bash
# Ensure cache is configured
php artisan config:cache
# Check cache driver in .env
CACHE_STORE=database
```

**4. HTTPS Not Enforcing**
```bash
# Verify .env settings:
FORCE_HTTPS=true
APP_ENV=production
# Clear config cache:
php artisan config:clear && php artisan config:cache
```

---

## 📊 Monitoring

**Health Check Endpoint:**
- URL: `https://injury.hsc.org.zw/up`
- Response: 200 OK if system is healthy

**Key Metrics to Monitor:**
- Server CPU/RAM usage
- Database connections
- Storage space
- Queue job processing time
- Failed jobs count
- Error log entries
- SSL certificate expiry

**Recommended Tools:**
- Uptime monitoring: UptimeRobot, Pingdom
- Server monitoring: Netdata, Grafana
- Error tracking: Laravel Telescope (dev), Sentry (prod)
- Performance: New Relic, DataDog

---

## ✅ Go-Live Checklist

- [ ] All environment variables configured
- [ ] Database migrated successfully
- [ ] SSL certificate installed and working
- [ ] HTTPS enforcement enabled
- [ ] Spam protection tested
- [ ] Privacy policy and terms accessible
- [ ] Sitemap and robots.txt working
- [ ] 404 page displays correctly
- [ ] Email notifications sending
- [ ] SMS notifications sending
- [ ] User registration working
- [ ] Login/logout functioning
- [ ] File uploads working
- [ ] All dashboards accessible
- [ ] Backups scheduled
- [ ] Monitoring configured
- [ ] Team trained
- [ ] Support contacts updated

---

**Deployment Date:** _____________

**Deployed By:** _____________

**Production URL:** https://injury.hsc.org.zw

**Documentation:** See `PRODUCTION_READINESS.md` for comprehensive details

