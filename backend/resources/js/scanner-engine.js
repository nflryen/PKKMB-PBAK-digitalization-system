/**
 * PBAK Scanner Engine - Offline First Synchronization
 * Antigravity Philosophy: Clean, Modular, Efficient
 */

const ScannerEngine = (() => {
    const STORAGE_KEY = 'offline_scans';
    const SYNC_ENDPOINT = '/api/scanner/sync'; 
    let isSyncing = false;

    // 1. Get offline scans from localStorage
    const getOfflineScans = () => {
        try {
            return JSON.parse(localStorage.getItem(STORAGE_KEY)) || [];
        } catch (e) {
            return [];
        }
    };

    // 2. Save scan data to localStorage
    const saveToLocalStorage = (scanData) => {
        const currentScans = getOfflineScans();
        currentScans.push(scanData);
        localStorage.setItem(STORAGE_KEY, JSON.stringify(currentScans));
        
        // Broadcast UI update event
        window.dispatchEvent(new CustomEvent('scanner:queue-updated', { 
            detail: { count: currentScans.length } 
        }));
    };

    // 3. Clear localStorage upon successful sync
    const clearLocalStorage = () => {
        localStorage.removeItem(STORAGE_KEY);
        
        // Broadcast UI update event
        window.dispatchEvent(new CustomEvent('scanner:queue-updated', { 
            detail: { count: 0 } 
        }));
    };

    // 4. UI Notification Handler for 'Syncing...' state
    const setSyncUIState = (state) => {
        isSyncing = state;
        
        // Broadcast UI update event to be captured by Alpine.js or custom UI script
        window.dispatchEvent(new CustomEvent('scanner:sync-state', { 
            detail: { isSyncing: state } 
        }));
        
        if (state) {
            console.log('🔄 Syncing offline data to server...');
            // Optional: You can explicitly inject DOM elements here if not using Alpine
        } else {
            console.log('✅ Sync process finished.');
        }
    };

    // 5. Main Sync Function
    const syncToServer = async () => {
        // Guard clause: Cancel if offline, already syncing, or queue is empty
        if (!navigator.onLine || isSyncing) return;
        
        const dataToSync = getOfflineScans();
        if (dataToSync.length === 0) return;

        setSyncUIState(true);

        try {
            // Note: Add 'Authorization': `Bearer ${token}` to headers if needed for Sanctum
            const response = await fetch(SYNC_ENDPOINT, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                },
                body: JSON.stringify({ data: dataToSync })
            });

            if (response.ok) {
                clearLocalStorage();
                console.log(`🎉 Successfully synced ${dataToSync.length} items!`);
            } else {
                console.error('❌ Sync failed with status:', response.status);
            }
        } catch (error) {
            console.error('❌ Sync failed due to network error:', error);
        } finally {
            setSyncUIState(false);
        }
    };

    // 6. Public method to trigger a new scan from the UI
    const handleNewScan = (scanData) => {
        // Simply save locally first, then try to sync
        saveToLocalStorage(scanData);
        syncToServer();
    };

    // 7. Initialize event listeners
    const init = () => {
        // Automatically sync when browser goes back online
        window.addEventListener('online', syncToServer);
        
        // Trigger initial UI state
        window.dispatchEvent(new CustomEvent('scanner:queue-updated', { 
            detail: { count: getOfflineScans().length } 
        }));
    };

    return {
        init,
        handleNewScan,
        syncToServer,
        getOfflineScans
    };
})();

// Auto-initialize when the DOM is fully loaded
document.addEventListener('DOMContentLoaded', () => {
    ScannerEngine.init();
});

// Expose to window so Alpine.js/Blade can call it directly even if bundled by Vite
window.ScannerEngine = ScannerEngine;
