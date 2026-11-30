# Password Reset Email Not Sending - Diagnosis Guide

## Issue
The password reset page shows "Please wait before retrying" error, and emails are not being received.

## Quick Diagnosis Steps

### Step 1: Check Mail Configuration
Run this command to verify your mail settings:

```bash
php artisan check:mail-config
```

This will show:
- Current mail configuration
- Environment variables
- Common configuration issues

**Expected Output:**
```
MAIL_HOST: smtp.gmail.com
MAIL_PORT: 465
MAIL_ENCRYPTION: ssl
MAIL_USERNAME: healthservicecommissionzim@gmail.com
MAIL_PASSWORD: ***SET***
```

### Step 2: Test Password Reset for Specific Email
Replace `your-email@example.com` with the email you're testing:

```bash
php artisan test:password-reset your-email@example.com
```

This will:
1. Check if user exists
2. Send a basic test email
3. Send password reset email
4. Check if token was created in database

**What to Look For:**
- ✓ Green checkmarks = success
- ✗ Red X marks = failure (shows exact error)

### Step 3: Check Laravel Logs
Open the log file and look for recent entries:

```bash
tail -n 100 storage/logs/laravel.log
```

Look for:
- "Password reset link requested"
- "Password reset email being sent"
- Any error messages

### Step 4: Clear Rate Limiting
The "Please wait before retrying" error means you've hit rate limits. Clear the cache:

```bash
php artisan cache:clear
php artisan config:clear
```

Then try again.

## Common Issues & Solutions

### Issue 1: Gmail Authentication Error
**Symptoms:** 
- "Authentication failed" in logs
- Email not received

**Solution:**
1. Go to Google Account settings
2. Enable 2-Factor Authentication
3. Generate App Password:
   - Go to: https://myaccount.google.com/apppasswords
   - Create new app password for "Mail"
   - Copy the 16-character password
4. Update `.env`:
   ```
   MAIL_PASSWORD="xxxx xxxx xxxx xxxx"
   ```
5. Run: `php artisan config:clear`

### Issue 2: Port/Encryption Mismatch
**Symptoms:**
- "Connection refused"
- Timeout errors

**Solution:**
Try different port/encryption combinations:

**Option A (Current):**
```
MAIL_PORT=465
MAIL_ENCRYPTION=ssl
```

**Option B (Alternative):**
```
MAIL_PORT=587
MAIL_ENCRYPTION=tls
```

After changing, run:
```bash
php artisan config:clear
```

### Issue 3: Rate Limiting
**Symptoms:**
- "Please wait before retrying"
- Throttle errors

**Solution:**
Clear cache and wait 1 minute:
```bash
php artisan cache:clear
# Wait 60 seconds, then try again
```

### Issue 4: Firewall Blocking SMTP
**Symptoms:**
- Connection timeout
- "Could not connect to SMTP host"

**Solution:**
Check if your server/firewall blocks outgoing connections on port 465 or 587.

**Test Connection:**
```bash
telnet smtp.gmail.com 465
# or
telnet smtp.gmail.com 587
```

If it hangs or refuses, your firewall is blocking SMTP.

### Issue 5: Queue Not Processing
**Symptoms:**
- No errors but email never arrives
- Jobs stuck in database

**Solution:**
Since we removed queue from notification, this shouldn't be an issue. But verify:

```sql
SELECT * FROM jobs LIMIT 10;
```

If you see jobs piling up, process them:
```bash
php artisan queue:work --once
```

## Testing with Real Email

### Test 1: Basic Email
```bash
php artisan tinker
```

Then:
```php
Mail::raw('Test email', function($msg) {
    $msg->to('nyamunokoranl6@gmail.com')
        ->subject('Test from HSC-OHS');
});
```

Press Ctrl+C to exit tinker.

**Check inbox:** Should receive email within 30 seconds.

### Test 2: Password Reset
1. Clear cache: `php artisan cache:clear`
2. Wait 60 seconds (rate limit cooldown)
3. Go to: https://injury.hsc.org.zw/forgot-password
4. Enter: `nyamunokoranl6@gmail.com`
5. Click "Send Password Reset Link"
6. Check email (including spam folder)

## Check Database Token

Verify token was created:

```sql
SELECT * FROM password_reset_tokens 
WHERE email = 'nyamunokoranl6@gmail.com' 
ORDER BY created_at DESC 
LIMIT 1;
```

**If token exists:**
- Email might be in spam
- Gmail might be blocking HSC emails
- Check Gmail filters

**If no token:**
- User doesn't exist in database
- Email validation failed
- Check logs for exact error

## Alternative: Use Mailtrap for Testing

If Gmail continues to have issues, use Mailtrap for testing:

1. Sign up: https://mailtrap.io (free)
2. Get SMTP credentials from inbox
3. Update `.env`:
```
MAIL_MAILER=smtp
MAIL_HOST=sandbox.smtp.mailtrap.io
MAIL_PORT=2525
MAIL_USERNAME=<your_username>
MAIL_PASSWORD=<your_password>
MAIL_ENCRYPTION=tls
```
4. Run: `php artisan config:clear`
5. Test password reset
6. Check Mailtrap inbox (emails won't go to real users)

## Final Checklist

- [ ] Mail configuration verified (`php artisan check:mail-config`)
- [ ] Gmail App Password generated and set in `.env`
- [ ] Config cache cleared (`php artisan config:clear`)
- [ ] Rate limit cooldown waited (60 seconds)
- [ ] User exists in database with correct email
- [ ] Laravel logs checked for errors
- [ ] Test email command tried (`php artisan test:password-reset email@example.com`)
- [ ] Spam folder checked
- [ ] Firewall/SMTP ports verified

## Need More Help?

If still not working after all diagnostics:

1. Run: `php artisan test:password-reset nyamunokoranl6@gmail.com`
2. Copy the full output (errors included)
3. Check `storage/logs/laravel.log` for the timestamp of your attempt
4. Share the error messages for further investigation
