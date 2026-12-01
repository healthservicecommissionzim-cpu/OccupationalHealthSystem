# Production Quick Reference Card
## HSC Occupational Health System

This is a one-page quick reference for production deployment and operations.

---

## 🔗 Important URLs

| Page | URL | Purpose |
|------|-----|---------|
| Homepage | https://injury.hsc.org.zw | Public landing page |
| Privacy Policy | https://injury.hsc.org.zw/privacy-policy | Legal compliance |
| Terms of Service | https://injury.hsc.org.zw/terms | User agreement |
| Sitemap | https://injury.hsc.org.zw/sitemap.xml | SEO/Search engines |
| Robots.txt | https://injury.hsc.org.zw/robots.txt | Crawler instructions |
| Health Check | https://injury.hsc.org.zw/up | System status |

---

## ⚙️ Production Environment Variables

```env
# CRITICAL SETTINGS - MUST BE CONFIGURED
APP_ENV=production
APP_DEBUG=false
FORCE_HTTPS=true
SESSION_SECURE_COOKIE=true
APP_URL=https://injury.hsc.org.zw

# Generate with: php artisan key:generate
APP_KEY=base64:...

# Your database credentials
DB_DATABASE=hsc_occupational_health
DB_USERNAME=hsc_user
DB_PASSWORD=STRONG_PASSWORD_HERE

# Your email credentials
MAIL_USERNAME=noreply@hsc.org.zw
MAIL_PASSWORD=YOUR_APP_PASSWORD

# Your SMS API key
ECONET_SMS_API_KEY=YOUR_API_KEY
```

---

## 🚀 Deployment Commands

```bash
# One-line production deployment
cd /var/www/hsc-ohs && \
composer install --optimize-autoloader --no-dev && \
php artisan migrate --force && \
npm install && npm run build && \
php artisan config:cache && \
php artisan route:cache && \
php artisan view:cache && \
php artisan event:cache && \
php artisan queue:restart

# Set permissions
sudo chown -R www-data:www-data storage bootstrap/cache
sudo chmod -R 755 storage bootstrap/cache
```

---

## 🔐 Security Checklist (Pre-Go-Live)

- [ ] `APP_DEBUG=false`
- [ ] `FORCE_HTTPS=true`
- [ ] SSL certificate installed
- [ ] Database password is strong
- [ ] `.env` permissions set to 600
- [ ] API keys are production keys (not dev)
- [ ] Email 2FA enabled
- [ ] Firewall configured (ports 22, 80, 443)
- [ ] Backups scheduled
- [ ] Monitoring configured

---

## 📊 Rate Limits (Spam Protection)

| Action | Limit | Cooldown |
|--------|-------|----------|
| Incident submission | 5 | 10 minutes |
| Document upload | 10 | 5 minutes |
| Registration | 5 | 60 minutes |
| Login attempts | 5 | 5 minutes |
| Password reset | 3 | 10 minutes |

**When exceeded:** Returns HTTP 429 with `Retry-After` header

---

## 🛠️ Common Maintenance Tasks

**Update application:**
```bash
git pull && composer install --no-dev && npm run build && php artisan migrate --force && php artisan config:cache
```

**Clear caches:**
```bash
php artisan cache:clear && php artisan config:clear && php artisan route:clear && php artisan view:clear
```

**Database backup:**
```bash
php artisan system:backup-database
# Or: mysqldump -u hsc_user -p hsc_occupational_health > backup.sql
```

**View logs:**
```bash
tail -f storage/logs/laravel.log
```

**Restart queue:**
```bash
php artisan queue:restart
```

---

## 🔍 Troubleshooting Quick Fixes

**500 Error:**
```bash
sudo chown -R www-data:www-data storage bootstrap/cache
php artisan config:clear
tail -f storage/logs/laravel.log
```

**HTTPS not working:**
```bash
# Check .env
FORCE_HTTPS=true
APP_ENV=production
# Then cache
php artisan config:cache
```

**Rate limit not working:**
```bash
php artisan config:cache
# Check CACHE_STORE in .env
```

**Database connection error:**
```bash
php artisan tinker
>>> DB::connection()->getPdo();
```

---

## 📞 Support Contacts

| Issue | Contact | Email | Phone |
|-------|---------|-------|-------|
| Technical | IT Support | support@hsc.org.zw | +263 4 XXX XXX |
| Security | Security Team | security@hsc.org.zw | +263 4 XXX XXX |
| Data Privacy | DPO | dpo@hsc.org.zw | +263 4 XXX XXX |
| Legal | Legal Dept | legal@hsc.org.zw | +263 4 XXX XXX |

---

## 📈 Monitoring Metrics

**Key metrics to watch:**
- Server uptime and response time
- SSL certificate expiry (renews automatically with Certbot)
- Database connection pool usage
- Storage space (uploaded documents)
- Failed jobs in queue
- Error rate in logs
- Failed login attempts

**Tools:**
- Uptime: UptimeRobot, Pingdom
- SSL: ssllabs.com
- Security headers: securityheaders.com
- Performance: Google PageSpeed Insights

---

## 🎯 Go-Live Final Checks

**5 minutes before launch:**
- [ ] All environment variables set
- [ ] Database migrations completed
- [ ] SSL certificate active
- [ ] Privacy policy accessible
- [ ] Terms of service accessible
- [ ] 404 page working
- [ ] Spam protection tested
- [ ] Email sending tested
- [ ] SMS sending tested
- [ ] Backups working

**Launch command:**
```bash
sudo systemctl restart nginx && php artisan queue:restart
```

**Post-launch (monitor for 1 hour):**
- [ ] Check homepage loads
- [ ] Submit test incident
- [ ] Check error logs
- [ ] Monitor server resources
- [ ] Test login/logout
- [ ] Verify HTTPS redirect

---

## 📚 Documentation Links

- **Full Guide:** `PRODUCTION_READINESS.md`
- **Deployment:** `DEPLOYMENT_GUIDE.md`
- **Config Template:** `.env.production.example`
- **Witness Fallback:** `.kiro/steering/witness-email-fallback.md`
- **Document Uploads:** `.kiro/steering/document-upload-notifications.md`

---

**System Status:** ✅ Production Ready

**Version:** 1.0

**Last Updated:** December 2026
