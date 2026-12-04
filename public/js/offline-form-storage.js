/**
 * Offline Form Storage System
 * Saves form data locally when network drops
 * 
 * Features:
 * - Auto-saves form data every 10 seconds
 * - Saves on field blur (when user moves away from field)
 * - Detects network status changes
 * - Shows visual indicators for save status and network status
 * - Recovers data if page is refreshed or browser crashes
 */

class OfflineFormStorage {
    constructor(formId, options = {}) {
        this.formId = formId;
        this.form = document.getElementById(formId);
        
        if (!this.form) {
            console.error(`Form with ID "${formId}" not found`);
            return;
        }

        // Configuration
        this.config = {
            autoSaveInterval: options.autoSaveInterval || 10000, // 10 seconds
            storageKey: options.storageKey || `form_data_${formId}`,
            showNotifications: options.showNotifications !== false,
            ...options
        };

        // State
        this.isOnline = navigator.onLine;
        this.isSaving = false;
        this.lastSaveTime = null;
        this.autoSaveTimer = null;

        // Initialize
        this.init();
    }

    init() {
        this.createStatusIndicator();
        this.loadSavedData();
        this.attachEventListeners();
        this.startAutoSave();
        this.updateNetworkStatus();
    }

    /**
     * Create status indicator UI
     */
    createStatusIndicator() {
        const indicator = document.createElement('div');
        indicator.id = 'offline-status-indicator';
        indicator.style.cssText = `
            position: fixed;
            bottom: 20px;
            right: 20px;
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
            padding: 12px 16px;
            display: flex;
            align-items: center;
            gap: 10px;
            z-index: 9999;
            font-size: 14px;
            font-weight: 500;
            transition: all 0.3s ease;
            max-width: 300px;
        `;
        
        indicator.innerHTML = `
            <span id="status-icon" style="font-size: 18px;"></span>
            <div style="flex: 1; min-width: 0;">
                <div id="status-text" style="font-weight: 600; color: #334155;"></div>
                <div id="status-subtext" style="font-size: 12px; color: #64748b; margin-top: 2px;"></div>
            </div>
        `;
        
        document.body.appendChild(indicator);
        this.statusIndicator = indicator;
    }

    /**
     * Update status indicator
     */
    updateStatus(type, text, subtext = '') {
        const icon = document.getElementById('status-icon');
        const textEl = document.getElementById('status-text');
        const subtextEl = document.getElementById('status-subtext');
        
        const styles = {
            online: { icon: '🟢', color: '#22c55e', text: 'Online' },
            offline: { icon: '🔴', color: '#ef4444', text: 'Offline' },
            saving: { icon: '💾', color: '#3b82f6', text: 'Saving...' },
            saved: { icon: '✅', color: '#22c55e', text: 'Saved locally' },
            error: { icon: '⚠️', color: '#ef4444', text: 'Error' }
        };

        const style = styles[type] || styles.saved;
        
        icon.textContent = style.icon;
        textEl.textContent = text || style.text;
        textEl.style.color = style.color;
        subtextEl.textContent = subtext;
        
        // Auto-hide success messages after 3 seconds
        if (type === 'saved') {
            setTimeout(() => {
                this.statusIndicator.style.opacity = '0.6';
                this.statusIndicator.style.transform = 'scale(0.95)';
            }, 3000);
        } else {
            this.statusIndicator.style.opacity = '1';
            this.statusIndicator.style.transform = 'scale(1)';
        }
    }

    /**
     * Attach event listeners
     */
    attachEventListeners() {
        // Save on input (debounced)
        const inputs = this.form.querySelectorAll('input, textarea, select');
        inputs.forEach(input => {
            input.addEventListener('blur', () => this.saveFormData());
            input.addEventListener('change', () => this.saveFormData());
        });

        // Network status listeners
        window.addEventListener('online', () => this.handleOnline());
        window.addEventListener('offline', () => this.handleOffline());

        // Save before page unload
        window.addEventListener('beforeunload', () => {
            this.saveFormData();
        });

        // Clear saved data on successful form submission
        this.form.addEventListener('submit', (e) => {
            // Form will submit normally, but we'll clear saved data afterward
            setTimeout(() => {
                this.clearSavedData();
            }, 100);
        });
    }

    /**
     * Start auto-save timer
     */
    startAutoSave() {
        this.autoSaveTimer = setInterval(() => {
            this.saveFormData();
        }, this.config.autoSaveInterval);
    }

    /**
     * Save form data to localStorage
     */
    saveFormData() {
        if (this.isSaving) return;
        
        this.isSaving = true;
        this.updateStatus('saving', 'Saving...');

        try {
            const formData = new FormData(this.form);
            const data = {
                timestamp: new Date().toISOString(),
                fields: {},
                files: {}
            };

            // Save form fields
            for (let [key, value] of formData.entries()) {
                // Skip file inputs for now (handle separately)
                if (this.form.querySelector(`[name="${key}"]`)?.type !== 'file') {
                    data.fields[key] = value;
                }
            }

            // Handle file inputs
            const fileInputs = this.form.querySelectorAll('input[type="file"]');
            fileInputs.forEach(input => {
                if (input.files.length > 0) {
                    data.files[input.name] = {
                        name: input.files[0].name,
                        size: input.files[0].size,
                        type: input.files[0].type,
                        // Note: Actual file data not saved due to size limits
                    };
                }
            });

            // Save to localStorage
            localStorage.setItem(this.config.storageKey, JSON.stringify(data));
            
            this.lastSaveTime = new Date();
            this.updateStatus('saved', 'Saved locally', this.formatLastSaveTime());
            
            this.isSaving = false;
        } catch (error) {
            console.error('Error saving form data:', error);
            this.updateStatus('error', 'Save failed', error.message);
            this.isSaving = false;
        }
    }

    /**
     * Load saved data from localStorage
     */
    loadSavedData() {
        try {
            const savedData = localStorage.getItem(this.config.storageKey);
            if (!savedData) return;

            const data = JSON.parse(savedData);

            // Ask user if they want to restore
            const saveTime = new Date(data.timestamp);
            const timeDiff = (new Date() - saveTime) / 1000 / 60; // minutes
            
            const message = timeDiff < 60 
                ? `Found data saved ${Math.round(timeDiff)} minutes ago. Restore it?`
                : `Found data saved ${new Date(data.timestamp).toLocaleString()}. Restore it?`;

            if (confirm(message)) {
                // Restore form fields
                Object.entries(data.fields).forEach(([key, value]) => {
                    const field = this.form.querySelector(`[name="${key}"]`);
                    if (field) {
                        if (field.type === 'checkbox') {
                            field.checked = value === 'on' || value === '1';
                        } else if (field.type === 'radio') {
                            const radio = this.form.querySelector(`[name="${key}"][value="${value}"]`);
                            if (radio) radio.checked = true;
                        } else {
                            field.value = value;
                        }
                        // Trigger change event for dynamic fields
                        field.dispatchEvent(new Event('change', { bubbles: true }));
                    }
                });

                this.updateStatus('saved', 'Data restored', 'From ' + this.formatLastSaveTime(saveTime));
            } else {
                this.clearSavedData();
            }
        } catch (error) {
            console.error('Error loading saved data:', error);
        }
    }

    /**
     * Handle online event
     */
    handleOnline() {
        this.isOnline = true;
        this.updateNetworkStatus();
        this.updateStatus('online', 'Back online', 'You can now submit the form');
    }

    /**
     * Handle offline event
     */
    handleOffline() {
        this.isOnline = false;
        this.updateNetworkStatus();
        this.updateStatus('offline', 'You are offline', 'Data will be saved locally');
    }

    /**
     * Update network status in UI
     */
    updateNetworkStatus() {
        if (this.isOnline) {
            this.updateStatus('online', 'Online', 'Form ready to submit');
        } else {
            this.updateStatus('offline', 'Offline', 'Data will be saved locally');
        }
    }

    /**
     * Clear saved data
     */
    clearSavedData() {
        localStorage.removeItem(this.config.storageKey);
    }

    /**
     * Format last save time
     */
    formatLastSaveTime(time = this.lastSaveTime) {
        if (!time) return '';
        
        const now = new Date();
        const diff = (now - time) / 1000; // seconds
        
        if (diff < 60) return 'just now';
        if (diff < 3600) return `${Math.floor(diff / 60)} min ago`;
        if (diff < 86400) return `${Math.floor(diff / 3600)} hours ago`;
        return time.toLocaleString();
    }

    /**
     * Destroy instance
     */
    destroy() {
        if (this.autoSaveTimer) {
            clearInterval(this.autoSaveTimer);
        }
        if (this.statusIndicator) {
            this.statusIndicator.remove();
        }
    }
}

// Auto-initialize for incident form
document.addEventListener('DOMContentLoaded', () => {
    const incidentForm = document.getElementById('incidentForm');
    if (incidentForm) {
        window.offlineFormStorage = new OfflineFormStorage('incidentForm', {
            autoSaveInterval: 10000, // Save every 10 seconds
            storageKey: 'incident_form_data'
        });
    }
});
