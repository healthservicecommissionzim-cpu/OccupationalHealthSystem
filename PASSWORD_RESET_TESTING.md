# Password Reset Testing Guide

## Changes Made

### 1. Custom Password Reset Notification
**File**: `app/Notifications/CustomResetPasswordNotification.php`
- Created custom notification to handle password reset emails
- Removed queue dependency (sends immediately instead of queuing)
- Added detailed logging for debugging

### 2. User Model Update
**File**: `app/Models/User.php`
- Added `sendPasswordResetNotification()` method
- Now uses custom notification instead of Laravel default

### 3. Enhanced Controller Logging
**File**: `app/Http/Controllers/Auth/PasswordResetLinkController.php`
- Added logging before and after sending reset link
- Logs user existence check
- Logs success/failure status
- Records IP address for security

## How Password Reset Works Now

1. User enters email on `/forgot-password`
2. System checks if user exists
3. If exists, generates reset token and sends email **immediately** (no queue)
4. Email contains clickable link to `/reset-password/{token}`
5. All actions are logged to `storage/logs/laravel.log`

## Testing Steps

### Step 1: Test with Valid Email
1. Go to `https://injury.hsc.org.zw/forgot-password`
2. Enter a valid registered email address
3. Click "Send Password Reset Link"
4. You should see: "We have emailed your password reset link!"
5. Check the email inbox for the reset link

### Step 2: Test with Invalid Email
1. Go to `https://injury.hsc.org.zw/forgot-password`
2. Enter an email that doesn't exist in the system
3. Click "Send Password Reset Link"
4. You should see: "We can't find a user with that email address."

### Step 3: Check Logs
Check `storage/logs/laravel.log` for entries like:

```
[INFO] Password reset link requested
user_id: 123
email: user@example.com
ip_address: 192.168.1.1

[INFO] Password reset notification created
token: abc123...

[INFO] Password reset email being sent
email: user@example.com
reset_url: https://injury.hsc.org.zw/reset-password/token...

[INFO] Password reset link sent successfully
email: user@example.com
status: passwords.sent
```

## Troubleshooting

### Issue 1: Email Not Received
**Check:**
1. Verify email is in logs: `tail -n 100 storage/logs/laravel.log`
2. Check Gmail credentials in `.env` are correct:
   ```
   MAIL_HOST=smtp.gmail.com
   MAIL_PORT=465
   MAIL_USERNAME=healthservicecommissionzim@gmail.com
   MAIL_PASSWORD="wocn sprc djjx xlpa"
   MAIL_ENCRYPTION=ssl
   ```
3. Verify Gmail allows "App Passwords" (not regular password)
4. Check spam/junk folder

### Issue 2: Error in Logs
**Common Errors:**

**"Connection refused"**
- Gmail SMTP port blocked
- Try changing `MAIL_PORT` to `587` and `MAIL_ENCRYPTION` to `tls`

**"Authentication failed"**
- Gmail password incorrect
- Need to generate new App Password from Google Account settings

**"Must issue STARTTLS"**
- Wrong encryption method
- Change `MAIL_ENCRYPTION=ssl` to `tls` or vice versa

### Issue 3: "We can't find a user with that email address"
**Check:**
1. User exists in database:
   ```sql
   SELECT * FROM users WHERE email = 'test@example.com';
   ```
2. Email exactly matches (case-sensitive)
3. User account is approved (status = 'approved')

## Email Configuration Test

Test if email sending works at all:

```bash
php artisan tinker
```

Then run:
```php
Mail::raw('Test email from HSC-OHS', function ($message) {
    $message->to('your-email@example.com')
            ->subject('Test Email');
});
```

If this fails, the issue is with mail configuration, not password reset.

## Database Check

Verify password reset tokens are being created:

```sql
SELECT * FROM password_reset_tokens ORDER BY created_at DESC LIMIT 10;
```

You should see entries with:
- `email`: The user's email
- `token`: Hashed token
- `created_at`: Timestamp

## Security Notes

- Reset links expire after 60 minutes (Laravel default)
- Tokens are hashed in database for security
- Each new request invalidates previous token
- IP addresses are logged for security monitoring

## Support Contacts

If emails still not working after troubleshooting:

1. Check Laravel logs: `storage/logs/laravel.log`
2. Check web server error logs
3. Verify Gmail account hasn't blocked the app
4. Try different SMTP provider (e.g., Mailtrap for testing)

## Alternative: Use Mailtrap for Testing

For testing without real emails:

1. Sign up at https://mailtrap.io
2. Get SMTP credentials
3. Update `.env`:
   ```
   MAIL_MAILER=smtp
   MAIL_HOST=sandbox.smtp.mailtrap.io
   MAIL_PORT=2525
   MAIL_USERNAME=your_mailtrap_username
   MAIL_PASSWORD=your_mailtrap_password
   MAIL_ENCRYPTION=tls
   ```
4. All emails will be caught in Mailtrap inbox (not sent to real users)
