# Offline Form Storage & Auto-Sync System
## HSC Occupational Health System

This feature ensures that healthcare workers never lose incident report data, even with unstable internet connectivity.

---

## 🎯 Problem Solved

Healthcare workers in Zimbabwe often face:
- Unstable network connectivity
- Power outages during form submission
- Data loss when network drops mid-form
- Having to re-enter all information

**This system solves all these problems!**

---

## ✨ Features

### 1. **Auto-Save to Local Device**
- Saves form data **every 10 seconds** automatically
- Saves when user moves away from any field (blur event)
- Saves when user changes any dropdown or checkbox
- Data stored in browser's localStorage (survives page refresh)

### 2. **Network Detection**
- Automatically detects when device goes offline
- Shows clear visual indicator of network status
- Monitors connection status in real-time

### 3. **Auto-Sync When Online**
- Automatically submits form when network returns
- Asks user for confirmation before syncing
- Shows sync progress with visual feedback

### 4. **Data Recovery**
- Recovers data if browser crashes
- Recovers data if user accidentally closes tab
- Recovers data if device restarts
- Asks user if they want to restore saved data

### 5. **Visual Status Indicators**
- 🟢 **Green**: Online and saving
- 🔴 **Red**: Offline mode
- 💾 **Blue**: Saving data
- ✅ **Check**: Data saved successfully
- 🔄 **Sync**: Syncing to server
- ☁️ **Cloud**: Successfully synced

---

## 🎨 User Interface

### Status Indicator (Bottom Right Corner)

**When Online:**
```
🟢 Online
   Form data will sync automatically
```

**When Saving:**
```
💾 Saving...
```

**When Saved:**
```
✅ Saved locally
   2 min ago
```

**When Offline:**
```
🔴 Offline
   Data will be saved locally
```

**When Syncing:**
```
🔄 Syncing to server...
```

**When Synced:**
```
☁️ Synced successfully!
```

---

## 🔧 Technical Implementation

### File Structure
```
public/
└── js/
    └── offline-form-storage.js  (Main script)

resources/views/incidents/
└── create.blade.php  (Updated with offline support)
```

### How It Works

1. **Initialization**
   ```javascript
   // Auto-initializes when page loads
   window.offlineFormStorage = new OfflineFormStorage('incidentForm', {
       autoSaveInterval: 10000,  // 10 seconds
       storageKey: 'incident_form_data',
       syncEndpoint: '/incidents'
   });
   ```

2. **Local Storage Structure**
   ```json
   {
       "timestamp": "2026-12-01T14:30:00.000Z",
       "fields": {
           "incident_date": "2026-12-01",
           "incident_time": "14:30",
           "name": "John Doe",
           "employee_number": "EMP001",
           ...
       },
       "files": {
           "medical_certificate": {
               "name": "cert.pdf",
               "size": 150000,
               "type": "application/pdf"
           }
       }
   }
   ```

3. **Storage Keys**
   - `incident_form_data` - Main form data
   - `incident_form_data_synced` - Sync status (true/false)
   - `incident_form_data_pending` - Pending sync flag

### Event Flow

```
User fills form
      ↓
Auto-save every 10s OR on field blur
      ↓
Save to localStorage
      ↓
Show "Saved locally" message
      ↓
Network drops? → Keep saving locally
      ↓
Network returns? → Auto-sync prompt
      ↓
User confirms → Submit to server
      ↓
Success → Clear localStorage
```

---

## 📱 Supported Scenarios

### Scenario 1: Network Drops During Form Fill
```
1. User starts filling incident form
2. Network connection lost
3. Form continues saving to device
4. User sees "Offline - Data saved locally"
5. User can continue filling form
6. Network returns
7. System prompts: "Submit saved data?"
8. User clicks OK
9. Data syncs to server automatically
```

### Scenario 2: Browser Crashes
```
1. User fills 80% of form
2. Browser crashes or device restarts
3. User reopens browser
4. System detects saved data
5. Prompts: "Found data saved 5 minutes ago. Restore?"
6. User clicks OK
7. All form data restored
8. User completes remaining fields
9. Submits successfully
```

### Scenario 3: Accidental Tab Close
```
1. User fills form
2. Accidentally closes tab
3. Reopens incident form page
4. System prompts to restore data
5. All data recovered
6. User submits
```

### Scenario 4: Power Outage
```
1. User fills form on mobile device
2. Power outage occurs
3. Device turns off
4. User recharges device
5. Opens browser
6. System recovers all data
7. User submits when ready
```

---

## 🚀 Benefits

### For Healthcare Workers
- ✅ **Never lose data** - Even with network issues
- ✅ **Peace of mind** - Data saved automatically
- ✅ **Time-saving** - No need to re-enter information
- ✅ **Works offline** - Continue working without internet
- ✅ **Auto-recovery** - Data restored after crashes

### For HSC Management
- ✅ **Higher submission rates** - Less abandoned forms
- ✅ **Better data quality** - Less rushed submissions
- ✅ **Reduced support calls** - Fewer "lost data" complaints
- ✅ **Rural accessibility** - Works in areas with poor connectivity
- ✅ **Professional image** - Modern, reliable system

---

## ⚙️ Configuration Options

```javascript
new OfflineFormStorage('formId', {
    // How often to auto-save (milliseconds)
    autoSaveInterval: 10000,  // Default: 10 seconds
    
    // localStorage key name
    storageKey: 'my_form_data',
    
    // Server endpoint for syncing
    syncEndpoint: '/submit-url',
    
    // Show notification messages
    showNotifications: true
});
```

---

## 🔒 Security Considerations

### Data Storage
- Data stored **only on user's device** (localStorage)
- Not accessible by other websites
- Cleared after successful submission
- No sensitive data transmitted without user consent

### CSRF Protection
- CSRF token automatically included in sync requests
- Same security as normal form submission

### File Handling
- File names and sizes stored (not actual file data)
- Files must be re-selected if page reloaded
- Large files handled efficiently

---

## 🧪 Testing Instructions

### Test 1: Auto-Save
1. Open incident form
2. Fill in some fields
3. Wait 10 seconds
4. See "Saved locally" message
5. Check browser console: `localStorage.getItem('incident_form_data')`

### Test 2: Offline Mode
1. Open incident form
2. Fill in some fields
3. Turn on "Offline mode" in browser DevTools (Network tab)
4. Continue filling form
5. See "Offline" indicator
6. Try to submit
7. See message: "Data will sync when online"
8. Turn off offline mode
9. See "Back online" message
10. See prompt to sync data
11. Click OK to sync

### Test 3: Page Refresh
1. Fill incident form halfway
2. Wait for "Saved locally" message
3. Refresh page (F5)
4. See prompt: "Found data saved X minutes ago. Restore?"
5. Click OK
6. Verify all fields restored

### Test 4: Browser Restart
1. Fill incident form
2. Close browser completely
3. Reopen browser
4. Go to incident form
5. See restore prompt
6. Restore data
7. Submit successfully

---

## 📊 Browser Compatibility

| Browser | Version | Support |
|---------|---------|---------|
| Chrome | 60+ | ✅ Full |
| Firefox | 55+ | ✅ Full |
| Safari | 11+ | ✅ Full |
| Edge | 79+ | ✅ Full |
| Opera | 47+ | ✅ Full |
| Mobile Safari | 11+ | ✅ Full |
| Chrome Android | 60+ | ✅ Full |

**Requirements:**
- localStorage support
- JavaScript enabled
- Online/offline event support

---

## 🐛 Troubleshooting

### Issue: Data not saving
**Solution:** Check browser console for errors. Ensure localStorage is not disabled.

### Issue: Sync not working
**Solution:** Check network connection. Verify CSRF token is valid.

### Issue: Old data keeps appearing
**Solution:** Clear localStorage: `localStorage.clear()` in browser console.

### Issue: Status indicator not showing
**Solution:** Ensure JavaScript is enabled. Check for script loading errors.

---

## 📈 Future Enhancements

### Planned Features
1. **IndexedDB Storage** - For larger file support
2. **Background Sync API** - Sync even when tab is closed
3. **Multiple Form Support** - Save multiple draft forms
4. **Partial Sync** - Sync only changed fields
5. **Conflict Resolution** - Handle data conflicts gracefully
6. **Analytics** - Track save/sync success rates
7. **Compression** - Compress stored data for efficiency

---

## 📞 Support

For technical issues or questions:
- **IT Support:** support@hsc.org.zw
- **Phone:** +263 4 XXX XXX

---

## ✅ Deployment Checklist

- [x] JavaScript file created (`offline-form-storage.js`)
- [x] Script included in incident form
- [x] localStorage keys defined
- [x] Network detection implemented
- [x] Auto-save timer configured
- [x] Visual indicators added
- [x] Error handling implemented
- [x] Documentation completed
- [ ] Testing in staging environment
- [ ] User acceptance testing
- [ ] Production deployment
- [ ] User training materials

---

**Status:** ✅ Ready for Testing

**Version:** 1.0

**Last Updated:** December 2026

**Developed for:** HSC Occupational Health System
