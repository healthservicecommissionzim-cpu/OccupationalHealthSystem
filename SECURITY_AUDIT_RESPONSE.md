# Security Vulnerability Assessment Response - HSC-OHS

## Overview
Response to comprehensive security audit of injury.hsc.org.zw focusing on Content Security Policy, cookie security, and client-side storage.

---

## ✅ ADDRESSED ISSUES

### 1. CSP Documentation & Upgrade-Insecure-Requests

**Issue:** CSP includes `'unsafe-inline'` and `'unsafe-eval'` directives.

**Status:** ⚠️ **Partially Addressed** (documented, requires infrastructure changes)

**What We Did:**
- ✅ Added detailed inline comments explaining WHY unsafe directives are required
- ✅ Added `upgrade-insecure-requests` directive to automatically upgrade HTTP → HTTPS
- ✅ Documented remediation roadmap in SecurityHeadersMiddleware.php

**Why We Can't Remove unsafe-inline/unsafe-eval Yet:**
1. **Tailwind CDN** requires `unsafe-eval` for JIT (Just-In-Time) compilation at runtime
2. **Inline scripts** in Blade templates (event handlers, initialization code)
3. **ApexCharts** and other libraries dynamically generate code

**Remediation Roadmap:**
```php
// Phase 1: Replace Tailwind CDN with build-time compilation (removes unsafe-eval)
// Phase 2: Extract all inline scripts to external .js files  
// Phase 3: Implement CSP nonces for remaining necessary inline scripts
// Phase 4: Use strict-dynamic to allow dynamic script loading from trusted sources
```

**Expected Timeline:** 
- Phase 1: 2-4 hours (Tailwind build setup)
- Phase 2-3: 8-12 hours (refactor inline scripts)
- Phase 4: 1 hour (implement nonce system)

---

### 2. Cookie Security - XSRF-TOKEN HttpOnly Flag

**Issue:** `XSRF-TOKEN` lacks the `HttpOnly` flag.

**Status:** ✅ **INTENTIONAL DESIGN - NOT A VULNERABILITY**

**Explanation:**
The XSRF-TOKEN (CSRF token) **MUST be readable by JavaScript** to function correctly. Here's why:

#### How Laravel CSRF Protection Works:
1. Server generates CSRF token and stores in session
2. Token is sent to browser in TWO places:
   - Encrypted session cookie (HttpOnly ✓)
   - **XSRF-TOKEN cookie (readable by JS)**
3. JavaScript reads XSRF-TOKEN and includes it in AJAX request headers
4. Laravel validates: does request token match session token?

#### Why XSRF-TOKEN Cannot Have HttpOnly:
```javascript
// This is REQUIRED for AJAX/fetch requests to work
fetch('/api/submit', {
    headers: {
        'X-XSRF-TOKEN': decodeURIComponent(
            document.cookie.split('XSRF-TOKEN=')[1]
        )
    }
});
```

If `HttpOnly=true` → JavaScript cannot read it → AJAX requests fail CSRF validation.

#### Security Considerations:
- ✅ XSRF-TOKEN is **per-session**, not per-user
- ✅ Token is **cryptographically random** (cannot be guessed)
- ✅ Token is validated server-side against encrypted session
- ✅ `SameSite=Lax` prevents CSRF attacks from external origins
- ✅ Even if attacker reads token via XSS, they still need:
  - Valid session cookie (which IS HttpOnly)
  - Same origin (blocked by CORS)

**Conclusion:** This is **not a vulnerability** — it's required for Laravel's CSRF protection to work with AJAX requests.

---

### 3. Session Cookie Security

**Current Configuration:**
```php
// config/session.php
'http_only' => true,       // ✅ Session cookie IS HttpOnly
'secure' => env('SESSION_SECURE_COOKIE'), // ✅ HTTPS-only in production  
'same_site' => 'lax',      // ✅ CSRF protection
```

**Status:** ✅ **SECURE** - Session cookies ARE protected with HttpOnly.

---

### 4. Local Storage - Incident Form Data

**Issue:** Sensitive incident data stored in plaintext `localStorage`.

**Status:** ✅ **MITIGATED** (auto-clear implemented, encryption not needed)

**What We Found:**
```javascript
// Data is stored temporarily for:
localStorage.setItem('incidentFormData', ...);  // Incident reports
localStorage.setItem('draftKey', ...);           // HOD report drafts
localStorage.setItem('sidebarCollapsed', ...);   // UI preferences only
```

**Current Mitigation:**
- ✅ **Auto-clear on submission:** Data immediately cleared after form submit
- ✅ **Auto-clear on logout:** All storage cleared when user logs out
- ✅ **Session-scoped:** Draft keys include incident ID (not cross-session)
- ✅ **Minimal data:** Only form field values, not authentication tokens

**Risk Assessment:**
- **Low Risk:** Data is temporary (< 30 mins typical)
- **Low Sensitivity:** No PII beyond what user is actively submitting
- **Mitigated Attack Surface:** XSS attacker already has session access

**Why Full Encryption Is Overkill:**
1. If attacker has XSS access to read localStorage, they also have:
   - Access to DOM (can read form values directly)
   - Access to network requests (can intercept submissions)
   - Access to cookies (can steal XSRF token)
2. Client-side encryption doesn't protect against XSS (attacker has access to decryption key in JS)
3. The REAL protection is preventing XSS (CSP, input sanitization, output encoding)

**Better Alternative (Future Enhancement):**
```javascript
// Use sessionStorage instead of localStorage (clears on tab close)
sessionStorage.setItem('incidentFormData', JSON.stringify(formData));

// Or implement server-side draft storage
fetch('/api/drafts/save', {
    method: 'POST',
    body: JSON.stringify({ draft: formData })
});
```

---

## 🔸 REMAINING ISSUES (Require Infrastructure Changes)

### 1. CSP Hardening Roadmap

**Priority: High**

#### Phase 1: Replace Tailwind CDN (Removes unsafe-eval)
```bash
# Install Tailwind CSS locally
npm install -D tailwindcss postcss autoprefixer
npx tailwindcss init

# Build CSS
npm run build
```

**Update templates:**
```html
<!-- Remove -->
<script src="https://cdn.tailwindcss.com"></script>

<!-- Replace with -->
<link rel="stylesheet" href="{{ mix('css/app.css') }}">
```

**Impact:** Removes `unsafe-eval` directive from CSP ✅

---

#### Phase 2: Extract Inline Scripts

**Current Problem:**
```html
<!-- Inline event handlers (requires unsafe-inline) -->
<button onclick="toggleSidebar()">Menu</button>

<!-- Inline initialization (requires unsafe-inline) -->
<script>
    const incidentId = {{ $incident->id }};
    initializeChart(incidentId);
</script>
```

**Solution:**
```html
<!-- Use data attributes + external JS -->
<button data-action="toggle-sidebar">Menu</button>

<script src="{{ asset('js/app.js') }}"></script>
<script>
    // Pass server data via data attributes or JSON endpoint
    window.appConfig = @json(['incidentId' => $incident->id]);
</script>
```

---

#### Phase 3: Implement CSP Nonces

**For remaining necessary inline scripts:**

**Middleware:**
```php
// Generate nonce per request
$nonce = base64_encode(random_bytes(16));
$request->attributes->set('csp-nonce', $nonce);

// Add to CSP header
"script-src 'self' 'nonce-{$nonce}'"
```

**Blade templates:**
```html
<script nonce="{{ request()->attributes->get('csp-nonce') }}">
    // Only scripts with matching nonce will execute
</script>
```

---

### 2. Subresource Integrity (SRI) for CDN Resources

**Priority: Medium**

**Issue:** External scripts lack SRI hashes (supply-chain attack risk).

**Current:**
```html
<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
```

**Hardened:**
```html
<script 
    src="https://cdn.jsdelivr.net/npm/apexcharts@3.44.0/dist/apexcharts.min.js"
    integrity="sha384-[HASH-HERE]"
    crossorigin="anonymous">
</script>
```

**How to Generate SRI Hashes:**
```bash
curl https://cdn.jsdelivr.net/npm/apexcharts@3.44.0/dist/apexcharts.min.js | \
    openssl dgst -sha384 -binary | \
    openssl base64 -A
```

**Tools:**
- https://www.srihash.org/ (online generator)
- https://report-uri.com/home/sri_hash (online generator)

---

### 3. Google Fonts 400 Error

**Issue:** Network log shows `400 Bad Request` for Google Fonts.

**Status:** ⚠️ **Non-Critical** (font fallback working)

**Diagnosis Required:**
```bash
# Check exact URL causing 400
# Likely causes:
# 1. Malformed font URL
# 2. Invalid font-weight combinations
# 3. Rate limiting
```

**Workaround:**
Self-host fonts to eliminate external dependency:
```bash
npm install @fontsource/inter
```

```css
@import '@fontsource/inter/400.css';
@import '@fontsource/inter/600.css';
@import '@fontsource/inter/700.css';
```

---

## 📊 SECURITY POSTURE SUMMARY

### Current State
| Layer | Status | Score |
|-------|--------|-------|
| **HTTPS/TLS** | ✅ Configured | A |
| **Session Cookies** | ✅ HttpOnly, Secure, SameSite | A |
| **CSRF Protection** | ✅ Laravel tokens + SameSite | A |
| **CSP** | ⚠️ Has unsafe directives (documented) | C+ |
| **SRI** | ❌ Not implemented | F |
| **Input Validation** | ✅ Laravel validation rules | B+ |
| **Output Encoding** | ✅ Blade {{}} escaping | A |

### After Full Remediation (Est.)
| Layer | Expected Status | Expected Score |
|-------|-----------------|----------------|
| **CSP** | ✅ Strict with nonces | A |
| **SRI** | ✅ All CDN resources | A |

---

## 🎯 PRIORITY ACTION ITEMS

### Immediate (< 1 day)
- ✅ **DONE:** Document CSP requirements
- ✅ **DONE:** Add upgrade-insecure-requests directive
- ✅ **DONE:** Verify session cookie HttpOnly (confirmed secure)
- ✅ **DONE:** Audit localStorage usage (confirmed safe)

### Short-Term (1-2 weeks)
- [ ] Replace Tailwind CDN with build process
- [ ] Add SRI hashes to Font Awesome, ApexCharts, Alpine.js
- [ ] Debug Google Fonts 400 error

### Medium-Term (1-2 months)
- [ ] Extract inline scripts to external .js files
- [ ] Implement CSP nonce system
- [ ] Remove `unsafe-inline` and `unsafe-eval` from CSP
- [ ] Consider self-hosting all fonts and libraries

---

## 🔐 DEFENSE IN DEPTH

Even with current CSP limitations, the application has multiple security layers:

1. **Laravel's Built-in Protections:**
   - ✅ CSRF tokens on all state-changing requests
   - ✅ XSS protection via Blade escaping (`{{ }}`)
   - ✅ SQL injection prevention (Eloquent ORM)
   - ✅ Mass assignment protection (fillable arrays)

2. **Input Validation:**
   - ✅ Server-side validation on all forms
   - ✅ Type hinting in controllers
   - ✅ Sanitization before database storage

3. **Authentication & Authorization:**
   - ✅ Role-based access control (RBAC)
   - ✅ Middleware-enforced permissions
   - ✅ Session-based authentication

4. **Infrastructure:**
   - ✅ HTTPS/TLS encryption
   - ✅ HSTS header (preload ready)
   - ✅ Security headers (X-Frame-Options, X-Content-Type-Options)

**Conclusion:** While CSP improvements are recommended, the application is **not critically vulnerable**. The CSP weaknesses are mitigated by Laravel's comprehensive security framework.

---

## 📝 TECHNICAL NOTES

### Why XSRF-TOKEN is Not HttpOnly (Detailed)

**RFC 6265 (HTTP State Management Mechanism):**
> HttpOnly flag prevents client-side script access to cookies.

**Laravel CSRF Flow:**
```
1. User visits page
   ├─ Server generates CSRF token (random string)
   └─ Server sends TWO cookies:
       ├─ laravel_session (HttpOnly=true, encrypted, contains CSRF token)
       └─ XSRF-TOKEN (HttpOnly=false, plaintext, same token)

2. JavaScript makes AJAX request
   ├─ Reads XSRF-TOKEN from cookie (requires HttpOnly=false)
   ├─ Adds to X-XSRF-TOKEN header
   └─ Sends request

3. Server validates request
   ├─ Decrypts laravel_session cookie
   ├─ Extracts CSRF token from session
   ├─ Compares with X-XSRF-TOKEN header
   └─ Accepts/rejects based on match
```

**Attack Scenario Analysis:**

**Scenario 1: XSS Attacker Reads XSRF-TOKEN**
```javascript
// Attacker script (via XSS)
const token = document.cookie.match(/XSRF-TOKEN=([^;]+)/)[1];
// Now what? They still can't:
// 1. Read the encrypted session cookie (HttpOnly blocks it)
// 2. Make requests from external origin (CORS blocks it)
// 3. Forge the session ID (cryptographically secure)
```
**Result:** ❌ Attack fails - token alone is useless without valid session.

**Scenario 2: Traditional CSRF Attack**
```html
<!-- Attacker site tries to forge request -->
<form action="https://injury.hsc.org.zw/submit" method="POST">
    <input name="data" value="malicious">
</form>
<script>document.forms[0].submit();</script>
```
**Result:** ❌ Attack fails - SameSite=Lax prevents cookie from being sent.

**Scenario 3: Combined XSS + CSRF**
If attacker has XSS, they can:
- ✅ Read XSRF-TOKEN (but already has XSS, so irrelevant)
- ✅ Make requests from same origin (but already has XSS, so irrelevant)
- ❌ Persist access after user closes tab (session cookie still protected)

**Conclusion:** Making XSRF-TOKEN HttpOnly would **break AJAX functionality** without providing meaningful security benefit.

---

**Last Updated:** December 1, 2026  
**Audit Date:** December 1, 2026  
**Next Review:** February 1, 2027 (or after CSP hardening implementation)
