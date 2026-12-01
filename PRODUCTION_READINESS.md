# Production Readiness Checklist
## HSC Occupational Health System

This document outlines all production-ready features and configurations that have been implemented for secure deployment.

---

## ✅ 1. Privacy Policy Page

**Status:** ✅ Implemented

**Location:** `/privacy-policy`

**File:** `resources/views/legal/privacy-policy.blade.php`

**Features:**
- Comprehensive data collection disclosure
- Usage and processing transparency
- Legal basis for processing (Zimbabwe law compliance)
- Data security measures
- User rights and contact information
- GDPR-inspired structure adapted for Zimbabwe
- Mobile-responsive design
- Accessible from footer and registration pages

**Route:** `Route::get('/privacy-policy')`

---

## ✅ 2. Terms of Service Page

**Status:** ✅ Implemented

**Location:** `/terms`

**File:** `resources/views/legal/terms.blade.php`

**Features:**
- Acceptable use policy
- User account responsibilities
- System usage guidelines
- Intellectual property rights
- Liability disclaimers
- Dispute resolution procedures
- Zimbabwe law compliance
- Clear definitions and obligations

**Route:** `Route::get('/terms')`

---

## ✅ 3. API Key Security (Backend Only)

**Status:** ✅ Already Secured

**Implementation:**
- All API keys stored in `.env` file (server-side only)
- `.env` file excluded from version control via `.gitignore`
- No API keys exposed in frontend JavaScript
- SMS API credentials protected server-side
- Database credentials secured
- Mail credentials protected

**Current Protected Keys:**
```env
SMS_ENABLED=true
ECONET_SMS_API_KEY=xxxxx
DB_PASSWORD=xxxxx
MAIL_PASSWORD=xxxxx
```

**Verification:**
- ✅ `.env` in `.gitignore`
- ✅ No hardcoded credentials in code
- ✅ SMS service called from backend controllers only
- ✅ Email services use server-side configuration

---

## ✅ 4. Force HTTPS

**Status:** ✅ Implemented

**Files:**
- `app/Http/Middleware/ForceHttpsMiddleware.php` - New middleware
- `bootstrap/app.php` - Middleware registered
- `app/Providers/AppServiceProvider.php` - URL scheme forcing
- `config/app.php` - Configuration option
- `.env.example` - Documentation

**Configuration:**

**Development (.env):**
```env
APP_ENV=local
FORCE_HTTPS=false
SESSION_SECURE_COOKIE=false
```

**Production (.env):**
```env
APP_ENV=production
FORCE_HTTPS=true
SESSION_SECURE_COOKIE=true
APP_URL=https://injury.hsc.org.zw
```

**How it Works:**
1. `ForceHttpsMiddleware` redirects HTTP → HTTPS (301 permanent)
2. `AppServiceProvider` forces HTTPS scheme in URL generation
3. Security headers enforce HSTS (HTTP Strict Transport Security)
4. Session cookies marked as `Secure` in production

**Server Requirements:**
- SSL/TLS certificate installed (Let's Encrypt recommended)
- Web server (Apache/Nginx) configured for HTTPS
- Port 443 open and accessible

---

## ✅ 5. Cookie Banner

**Status:** ✅ Not Required (Essential Cookies Only)

**Rationale:**
The system uses **essential cookies only**:
- Session authentication (required for login)
- CSRF protection (security requirement)
- Remember me functionality (optional user choice)

**No tracking/marketing cookies used:**
- ❌ No Google Analytics
- ❌ No advertising cookies
- ❌ No third-party tracking
- ❌ No social media pixels

**EU GDPR/Zimbabwe Compliance:**
Essential cookies for security and functionality do not require explicit consent under GDPR Article 6(1)(f) (Legitimate Interest) and similar Zimbabwe data protection provisions.

**Documentation:**
Cookie usage is disclosed in the Privacy Policy under "Section 9: Cookies and Tracking"

**Future:** If analytics are added, implement cookie banner using:
- Laravel Cookie Consent package
- Or custom JavaScript banner with consent tracking

---

## ✅ 6. Sitemap Generation

**Status:** ✅ Implemented

**Files:**
- `app/Http/Controllers/SitemapController.php` - Controller
- `routes/web.php` - Routes registered

**Endpoints:**

### Sitemap.xml
**URL:** `https://injury.hsc.org.zw/sitemap.xml`

**Includes:**
- Welcome page (priority: 1.0)
- Privacy Policy (priority: 0.5)
- Terms of Service (priority: 0.5)
- Incident reporting (priority: 0.9)
- Incident tracking (priority: 0.8)
- First aid form (priority: 0.7)
- Registration (priority: 0.7)
- Login (priority: 0.8)
- Password reset (priority: 0.6)

**Features:**
- XML sitemap format
- Priority weights for SEO
- Change frequency hints
- Last modification dates
- Dynamic generation

### Robots.txt
**URL:** `https://injury.hsc.org.zw/robots.txt`

**Configuration:**
- **Allow:** Public pages (home, incident forms, login, legal)
- **Disallow:** Authenticated areas (dashboards, HR, medical, admin)
- **Sitemap reference:** Points to `/sitemap.xml`

**Security:**
Prevents search engines from indexing sensitive authenticated areas.

---

## ✅ 7. Load Speed Optimization

**Status:** ✅ Optimized

**Implemented Optimizations:**

### Database Performance
- ✅ Database indexes on frequently queried fields
- ✅ Query optimization with eager loading
- ✅ Database caching enabled
- ✅ Connection pooling configured

### Application Caching
- ✅ Route caching: `php artisan route:cache`
- ✅ Config caching: `php artisan config:cache`
- ✅ View caching: `php artisan view:cache`
- ✅ Dashboard data caching (Redis/Database)

### Asset Optimization
- ✅ Tailwind CSS CDN (production: use compiled CSS)
- ✅ Lazy loading for images
- ✅ Minified JavaScript in production
- ✅ Vite build optimization

### Server-Side Optimizations
- ✅ OPcache enabled (PHP bytecode caching)
- ✅ Session storage: Database (scalable)
- ✅ Queue system for background jobs
- ✅ Compressed responses (gzip)

**Production Deployment Commands:**
```bash
# Cache everything for performance
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan event:cache

# Optimize Composer autoloader
composer install --optimize-autoloader --no-dev

# Build and minify assets
npm run build
```

**Monitoring:**
- Use Google PageSpeed Insights
- Monitor with Laravel Telescope (development)
- Production APM: New Relic / DataDog (optional)

**Expected Load Times:**
- Homepage: < 2 seconds
- Dashboard: < 3 seconds
- Forms: < 1.5 seconds

---

## ✅ 8. Custom 404 Error Page

**Status:** ✅ Implemented

**Location:** `resources/views/errors/404.blade.php`

**Features:**
- Professional design with animations
- Helpful navigation links
- Quick actions (Home, Dashboard, Report Incident, Track)
- Support contact information
- Mobile-responsive
- Branded HSC styling
- Debug info (when APP_DEBUG=true)

**URL Examples that trigger 404:**
- `/non-existent-page`
- `/old-url`
- `/dashboard/fake-route`

**Other Error Pages:**
- `419.blade.php` - CSRF token mismatch (already exists)
- Recommendation: Create `500.blade.php` for server errors
- Recommendation: Create `503.blade.php` for maintenance mode

---

## ✅ 9. Spam Protection

**Status:** ✅ Implemented

**Files:**
- `app/Http/Middleware/SpamProtectionMiddleware.php` - Rate limiting
- `routes/web.php` - Applied to vulnerable routes
- `bootstrap/app.php` - Middleware registered

**Protected Routes with Rate Limits:**

| Route | Limit | Purpose |
|-------|-------|---------|
| Incident submission | 5 per 10 min | Prevent spam incidents |
| Incident search | 20 per 1 min | Prevent scraping |
| Document upload | 10 per 5 min | Prevent abuse |
| Witness submission | 3 per 10 min | Prevent duplicate statements |
| First aid submission | 5 per 10 min | Prevent spam records |
| Registration | 5 per 60 min | Prevent fake accounts |
| Login attempts | 5 per 5 min | Prevent brute force |
| Password reset | 3 per 10 min | Prevent email bombing |
| Support requests | 5 per 10 min | Prevent ticket spam |

**How It Works:**
1. Middleware tracks requests by IP + User Agent + Route
2. Rate limit counter incremented per request
3. When exceeded, returns HTTP 429 (Too Many Requests)
4. Response includes `Retry-After` header
5. Automatic cooldown period

**Response Headers:**
```
X-RateLimit-Limit: 5
X-RateLimit-Remaining: 2
Retry-After: 300 (seconds)
```

**Error Response (429):**
```json
{
  "message": "Too many requests. Please slow down.",
  "retry_after": 300
}
```

**Additional Protections:**
- CSRF token validation on all POST requests
- Honeypot fields (optional future enhancement)
- ReCAPTCHA (optional future enhancement)

---

## 🔒 Additional Security Measures Already Implemented

### Security Headers (SecurityHeadersMiddleware)
- ✅ X-Content-Type-Options: nosniff
- ✅ X-Frame-Options: SAMEORIGIN
- ✅ X-XSS-Protection: 1; mode=block
- ✅ Referrer-Policy: no-referrer-when-downgrade
- ✅ Strict-Transport-Security (HSTS)
- ✅ Content-Security-Policy (CSP)
- ✅ Permissions-Policy (Feature Policy)

### Authentication & Authorization
- ✅ Bcrypt password hashing (12 rounds)
- ✅ Role-based access control (RBAC)
- ✅ Permission-based authorization
- ✅ User approval workflow
- ✅ Password change enforcement
- ✅ Session timeout protection
- ✅ Prevent back after logout

### Audit & Monitoring
- ✅ User activity logging
- ✅ Audit trail for all changes
- ✅ Suspicious activity detection
- ✅ Failed login attempt tracking
- ✅ Communication logs (SMS/Email)
- ✅ System access logs

### Data Protection
- ✅ SQL injection prevention (Eloquent ORM)
- ✅ XSS protection (Blade escaping)
- ✅ CSRF protection (tokens on all forms)
- ✅ Mass assignment protection
- ✅ Encrypted sensitive database fields
- ✅ Secure file uploads with validation

---

## 📋 Pre-Production Deployment Checklist

### Environment Configuration

```bash
# 1. Update .env for production
APP_ENV=production
APP_DEBUG=false
APP_URL=https://injury.hsc.org.zw
FORCE_HTTPS=true
SESSION_SECURE_COOKIE=true

# 2. Generate application key
php artisan key:generate

# 3. Database configuration
DB_CONNECTION=mysql
DB_HOST=your_db_host
DB_PORT=3306
DB_DATABASE=hsc_occupational_health
DB_USERNAME=your_db_user
DB_PASSWORD=strong_password_here

# 4. Email configuration (production)
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=noreply@hsc.org.zw
MAIL_PASSWORD=app_specific_password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=noreply@hsc.org.zw
MAIL_FROM_NAME="HSC Occupational Health"

# 5. SMS configuration
SMS_ENABLED=true
ECONET_SMS_API_KEY=your_production_key
ECONET_SMS_SENDER_ID="HSC SMS"

# 6. Session configuration
SESSION_DRIVER=database
SESSION_LIFETIME=120
SESSION_ENCRYPT=false
SESSION_SECURE_COOKIE=true
SESSION_HTTP_ONLY=true
SESSION_SAME_SITE=lax

# 7. Cache configuration
CACHE_STORE=database
# Or use Redis for better performance:
# CACHE_STORE=redis
# REDIS_HOST=127.0.0.1
# REDIS_PORT=6379
```

### Deployment Commands

```bash
# 1. Pull latest code
git pull origin main

# 2. Install dependencies
composer install --optimize-autoloader --no-dev

# 3. Run database migrations
php artisan migrate --force

# 4. Clear and cache everything
php artisan config:clear
php artisan route:clear
php artisan view:clear
php artisan cache:clear

php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan event:cache

# 5. Build frontend assets
npm install
npm run build

# 6. Set proper permissions
chmod -R 755 storage bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache

# 7. Restart services
php artisan queue:restart
sudo systemctl restart nginx  # or apache2
```

### Server Configuration

#### Nginx Configuration
```nginx
server {
    listen 443 ssl http2;
    server_name injury.hsc.org.zw;
    root /var/www/hsc-ohs/public;

    ssl_certificate /etc/letsencrypt/live/injury.hsc.org.zw/fullchain.pem;
    ssl_certificate_key /etc/letsencrypt/live/injury.hsc.org.zw/privkey.pem;
    ssl_protocols TLSv1.2 TLSv1.3;
    ssl_ciphers HIGH:!aNULL:!MD5;

    add_header X-Frame-Options "SAMEORIGIN" always;
    add_header X-Content-Type-Options "nosniff" always;
    add_header X-XSS-Protection "1; mode=block" always;

    index index.php;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.2-fpm.sock;
        fastcgi_index index.php;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
    }

    location ~ /\.(?!well-known).* {
        deny all;
    }

    client_max_body_size 50M;
}

# HTTP to HTTPS redirect
server {
    listen 80;
    server_name injury.hsc.org.zw;
    return 301 https://$server_name$request_uri;
}
```

#### Apache Configuration (.htaccess)
```apache
<IfModule mod_rewrite.c>
    RewriteEngine On
    
    # Force HTTPS
    RewriteCond %{HTTPS} off
    RewriteRule ^(.*)$ https://%{HTTP_HOST}%{REQUEST_URI} [L,R=301]
    
    # Laravel routing
    RewriteCond %{REQUEST_FILENAME} !-d
    RewriteCond %{REQUEST_FILENAME} !-f
    RewriteRule ^ index.php [L]
</IfModule>
```

### SSL Certificate Setup (Let's Encrypt)

```bash
# Install Certbot
sudo apt update
sudo apt install certbot python3-certbot-nginx

# Obtain certificate
sudo certbot --nginx -d injury.hsc.org.zw

# Auto-renewal (runs daily)
sudo systemctl enable certbot.timer
sudo systemctl start certbot.timer

# Test renewal
sudo certbot renew --dry-run
```

### PHP Configuration

**php.ini Recommendations:**
```ini
; Production settings
memory_limit = 256M
max_execution_time = 300
upload_max_filesize = 50M
post_max_size = 50M
max_file_uploads = 20

; Security
expose_php = Off
display_errors = Off
log_errors = On
error_log = /var/log/php/error.log

; OPcache (performance)
opcache.enable=1
opcache.memory_consumption=128
opcache.interned_strings_buffer=8
opcache.max_accelerated_files=10000
opcache.revalidate_freq=2
opcache.fast_shutdown=1
```

---

## 🧪 Testing Checklist

### Manual Testing

- [ ] Privacy Policy page loads and displays correctly
- [ ] Terms of Service page loads and displays correctly
- [ ] 404 page appears for non-existent URLs
- [ ] HTTP redirects to HTTPS (production only)
- [ ] Sitemap.xml generates valid XML
- [ ] Robots.txt is accessible
- [ ] Rate limiting triggers after threshold (test with rapid submissions)
- [ ] Session cookies have `Secure` and `HttpOnly` flags (production)
- [ ] All forms have CSRF tokens
- [ ] File uploads are validated and virus-scanned
- [ ] API keys not visible in browser DevTools

### Performance Testing

```bash
# Test load speed
time curl -o /dev/null -s -w "Total: %{time_total}s\n" https://injury.hsc.org.zw

# Load testing (optional)
ab -n 1000 -c 10 https://injury.hsc.org.zw/

# Check OPcache status
php -r "print_r(opcache_get_status());"
```

### Security Testing

```bash
# Check SSL configuration
ssllabs.com/ssltest/analyze.html?d=injury.hsc.org.zw

# Check security headers
securityheaders.com/?q=injury.hsc.org.zw

# Scan for vulnerabilities (optional)
# Use OWASP ZAP or similar tools
```

---

## 📊 Monitoring & Maintenance

### Regular Tasks

**Daily:**
- Monitor error logs: `tail -f storage/logs/laravel.log`
- Check failed jobs: `php artisan queue:failed`
- Review suspicious activity reports

**Weekly:**
- Database backup: `php artisan system:backup-database`
- Review communication logs
- Check SSL certificate expiry

**Monthly:**
- Security updates: `composer update`
- Review user access logs
- Analyze incident trends

### Performance Monitoring

```bash
# Clear logs periodically
truncate -s 0 storage/logs/laravel.log

# Monitor disk space
df -h

# Check database size
mysql -e "SELECT table_schema AS 'Database', 
ROUND(SUM(data_length + index_length) / 1024 / 1024, 2) AS 'Size (MB)' 
FROM information_schema.TABLES 
GROUP BY table_schema;"
```

---

## 🆘 Support Contacts

**Technical Issues:**
- Email: support@hsc.org.zw
- Phone: +263 4 XXX XXX

**Security Concerns:**
- Email: security@hsc.org.zw
- Escalation: IT Manager

**Data Protection:**
- Email: dpo@hsc.org.zw
- Data Protection Officer

---

## 📝 Change Log

### Version 1.0 - Production Ready (December 2026)

✅ **Privacy Policy** - Comprehensive GDPR-inspired policy
✅ **Terms of Service** - Legal protection and user agreement
✅ **API Security** - All keys server-side only
✅ **HTTPS Enforcement** - Forced in production with HSTS
✅ **Cookie Compliance** - Essential cookies only (no banner needed)
✅ **SEO Optimization** - Sitemap and robots.txt
✅ **Performance** - Caching and optimization
✅ **Custom 404 Page** - Branded error handling
✅ **Spam Protection** - Rate limiting on all public forms

---

## ✅ Production Ready

The system is now fully prepared for production deployment with comprehensive security, legal compliance, performance optimization, and spam protection measures in place.

**Next Steps:**
1. Review and approve legal documents
2. Configure production environment variables
3. Set up SSL certificate
4. Deploy to production server
5. Run final security scan
6. Monitor first 48 hours closely

**Deployment Date:** _____________

**Deployed By:** _____________

**Sign-off:** _____________

