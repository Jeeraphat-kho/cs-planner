/**
 * @fileoverview Client-Side Storage Manager (localStorage)
 * Handles Party CRUD, Global Settings, Data Backup Export, and Strict JSON Import.
 * Zero database dependency.
 */

const StorageManager = (() => {
    'use strict';

    const STORAGE_KEY_PARTIES = 'BILL_SPLITTER_PARTIES_V1';
    const STORAGE_KEY_SETTINGS = 'BILL_SPLITTER_SETTINGS_V1';

    /**
     * Generate unique random ID with prefix
     * @param {string} prefix 
     * @returns {string}
     */
    function generateId(prefix = 'id') {
        const rand = Math.random().toString(36).substring(2, 9);
        const time = Date.now().toString(36);
        return `${prefix}_${time}_${rand}`;
    }

    /**
     * Get default settings object
     * @returns {Object}
     */
    function getDefaultSettings() {
        return {
            defaultPromptPay: '',
            defaultPromptPayName: '',
            defaultVat: 7,
            defaultVatBase: 'after_discount_sc',
            defaultServiceCharge: 0,
            theme: 'system' // 'light' | 'dark' | 'system'
        };
    }

    /**
     * Get global settings from localStorage
     * @returns {Object}
     */
    function getSettings() {
        try {
            const raw = localStorage.getItem(STORAGE_KEY_SETTINGS);
            if (!raw) return getDefaultSettings();
            return { ...getDefaultSettings(), ...JSON.parse(raw) };
        } catch (e) {
            console.error('Error reading settings from localStorage:', e);
            return getDefaultSettings();
        }
    }

    /**
     * Save global settings to localStorage
     * @param {Object} newSettings 
     * @returns {boolean}
     */
    function saveSettings(newSettings) {
        try {
            const current = getSettings();
            const updated = { ...current, ...newSettings };
            localStorage.setItem(STORAGE_KEY_SETTINGS, JSON.stringify(updated));
            return true;
        } catch (e) {
            console.error('Error saving settings to localStorage:', e);
            return false;
        }
    }

    /**
     * Get all saved parties from localStorage
     * @returns {Array<Object>}
     */
    function getParties() {
        try {
            const raw = localStorage.getItem(STORAGE_KEY_PARTIES);
            if (!raw) return [];
            const parsed = JSON.parse(raw);
            return Array.isArray(parsed) ? parsed : [];
        } catch (e) {
            console.error('Error reading parties from localStorage:', e);
            return [];
        }
    }

    /**
     * Save the entire array of parties to localStorage
     * @param {Array<Object>} parties 
     * @returns {boolean}
     */
    function savePartiesList(parties) {
        try {
            localStorage.setItem(STORAGE_KEY_PARTIES, JSON.stringify(parties));
            return true;
        } catch (e) {
            console.error('Error writing parties to localStorage:', e);
            return false;
        }
    }

    /**
     * Get a single party by ID
     * @param {string} partyId 
     * @returns {Object|null}
     */
    function getParty(partyId) {
        if (!partyId) return null;
        const parties = getParties();
        return parties.find(p => p.id === partyId) || null;
    }

    /**
     * Create a new blank party template
     * @param {string} name 
     * @returns {Object}
     */
    function createEmptyParty(name = 'ปาร์ตี้ใหม่') {
        const settings = getSettings();
        const now = new Date().toISOString();
        return {
            id: generateId('party'),
            name: name.trim() || 'ปาร์ตี้ใหม่',
            createdAt: now,
            updatedAt: now,
            promptPayNumber: settings.defaultPromptPay || '',
            promptPayName: settings.defaultPromptPayName || '',
            members: [],
            menus: [],
            discount: 0,
            discountType: 'fixed', // 'fixed' | 'percent'
            serviceCharge: settings.defaultServiceCharge || 0,
            scBase: 'net', // 'net' | 'subtotal'
            vat: settings.defaultVat !== undefined ? settings.defaultVat : 7,
            vatBase: settings.defaultVatBase || 'after_discount_sc',
            extraCharges: []
        };
    }

    /**
     * Save or update a single party
     * @param {Object} party 
     * @returns {boolean}
     */
    function saveParty(party) {
        if (!party || !party.id) return false;
        const parties = getParties();
        const index = parties.findIndex(p => p.id === party.id);
        
        party.updatedAt = new Date().toISOString();

        if (index >= 0) {
            parties[index] = party;
        } else {
            if (!party.createdAt) {
                party.createdAt = party.updatedAt;
            }
            parties.unshift(party); // Add newest at beginning
        }

        return savePartiesList(parties);
    }

    /**
     * Delete a party by ID
     * @param {string} partyId 
     * @returns {boolean}
     */
    function deleteParty(partyId) {
        if (!partyId) return false;
        const parties = getParties().filter(p => p.id !== partyId);
        return savePartiesList(parties);
    }

    /**
     * Duplicate an existing party
     * @param {string} partyId 
     * @returns {Object|null} The newly cloned party
     */
    function duplicateParty(partyId) {
        const original = getParty(partyId);
        if (!original) return null;

        const clone = JSON.parse(JSON.stringify(original));
        clone.id = generateId('party');
        clone.name = `${original.name} (คัดลอก)`;
        clone.createdAt = new Date().toISOString();
        clone.updatedAt = clone.createdAt;

        // Reset paid status for all members
        if (Array.isArray(clone.members)) {
            clone.members.forEach(m => { m.isPaid = false; });
        }

        if (saveParty(clone)) {
            return clone;
        }
        return null;
    }

    /**
     * Export all data to JSON file download
     */
    function exportData() {
        const exportObj = {
            appName: 'BillSplitter',
            version: '1.0.0',
            exportedAt: new Date().toISOString(),
            parties: getParties(),
            settings: getSettings()
        };

        const dataStr = 'data:text/json;charset=utf-8,' + encodeURIComponent(JSON.stringify(exportObj, null, 2));
        const dateFormatted = new Date().toISOString().slice(0, 10);
        const fileName = `bill-splitter-backup-${dateFormatted}.json`;

        const downloadAnchor = document.createElement('a');
        downloadAnchor.setAttribute('href', dataStr);
        downloadAnchor.setAttribute('download', fileName);
        document.body.appendChild(downloadAnchor);
        downloadAnchor.click();
        downloadAnchor.remove();
    }

    /**
     * Validate and import data from JSON string
     * @param {string} jsonString 
     * @param {boolean} overwrite If true, replaces existing; if false, merges
     * @returns {{ success: boolean, partyCount: number, error?: string }}
     */
    function importData(jsonString, overwrite = false) {
        try {
            if (!jsonString || typeof jsonString !== 'string') {
                return { success: false, partyCount: 0, error: 'ข้อมูลไฟล์ว่างเปล่าหรือไม่ถูกต้อง' };
            }

            const data = JSON.parse(jsonString);

            // Accept format: either direct Array of parties or Object with parties array
            let importedParties = [];
            let importedSettings = null;

            if (Array.isArray(data)) {
                importedParties = data;
            } else if (data && typeof data === 'object') {
                if (Array.isArray(data.parties)) {
                    importedParties = data.parties;
                }
                if (data.settings && typeof data.settings === 'object') {
                    importedSettings = data.settings;
                }
            } else {
                return { success: false, partyCount: 0, error: 'รูปแบบโครงสร้างข้อมูล JSON ไม่ตรงตามที่ระบบกำหนด' };
            }

            // Validate each party structure
            const validParties = [];
            for (let i = 0; i < importedParties.length; i++) {
                const p = importedParties[i];
                if (!p || typeof p !== 'object' || !p.name) {
                    continue; // Skip invalid items
                }

                // Ensure required fields
                const sanitizedParty = {
                    id: p.id || generateId('party'),
                    name: String(p.name).trim() || `ปาร์ตี้ที่ ${i + 1}`,
                    createdAt: p.createdAt || new Date().toISOString(),
                    updatedAt: p.updatedAt || new Date().toISOString(),
                    promptPayNumber: p.promptPayNumber || '',
                    promptPayName: p.promptPayName || '',
                    members: Array.isArray(p.members) ? p.members.map(m => ({
                        id: m.id || generateId('member'),
                        name: String(m.name || 'สมาชิก').trim(),
                        isPaid: !!m.isPaid
                    })) : [],
                    menus: Array.isArray(p.menus) ? p.menus.map(m => ({
                        id: m.id || generateId('menu'),
                        name: String(m.name || 'รายการอาหาร').trim(),
                        price: Math.max(0, Number(m.price) || 0),
                        quantity: Math.max(1, parseInt(m.quantity, 10) || 1),
                        eaters: Array.isArray(m.eaters) ? m.eaters : []
                    })) : [],
                    discount: Math.max(0, Number(p.discount) || 0),
                    discountType: p.discountType === 'percent' ? 'percent' : 'fixed',
                    serviceCharge: Math.max(0, Number(p.serviceCharge) || 0),
                    scBase: p.scBase === 'subtotal' ? 'subtotal' : 'net',
                    vat: p.vat !== undefined ? Math.max(0, Number(p.vat)) : 7,
                    vatBase: p.vatBase || 'after_discount_sc',
                    extraCharges: Array.isArray(p.extraCharges) ? p.extraCharges.map(ec => ({
                        id: ec.id || generateId('extra'),
                        name: String(ec.name || 'ค่าใช้จ่ายเพิ่มเติม').trim(),
                        amount: Math.max(0, Number(ec.amount) || 0),
                        splitType: ec.splitType === 'selected' ? 'selected' : 'all',
                        members: Array.isArray(ec.members) ? ec.members : []
                    })) : []
                };

                validParties.push(sanitizedParty);
            }

            if (validParties.length === 0 && !importedSettings) {
                return { success: false, partyCount: 0, error: 'ไม่พบข้อมูลปาร์ตี้ที่ถูกต้องในไฟล์ JSON' };
            }

            if (overwrite) {
                savePartiesList(validParties);
                if (importedSettings) {
                    saveSettings(importedSettings);
                }
            } else {
                // Merge: update existing by ID, add new ones
                const currentParties = getParties();
                const partyMap = new Map();
                currentParties.forEach(p => partyMap.set(p.id, p));
                validParties.forEach(p => partyMap.set(p.id, p));
                savePartiesList(Array.from(partyMap.values()));

                if (importedSettings) {
                    saveSettings({ ...getSettings(), ...importedSettings });
                }
            }

            return {
                success: true,
                partyCount: validParties.length
            };
        } catch (e) {
            console.error('Import error:', e);
            return { success: false, partyCount: 0, error: 'ไฟล์ JSON เสียหายหรือไม่สามารถแปลงข้อมูลได้ (' + e.message + ')' };
        }
    }

    /**
     * Clear all data in storage (Reset)
     */
    function clearAllData() {
        localStorage.removeItem(STORAGE_KEY_PARTIES);
        localStorage.removeItem(STORAGE_KEY_SETTINGS);
    }

    return {
        generateId,
        getSettings,
        saveSettings,
        getParties,
        getParty,
        saveParty,
        deleteParty,
        duplicateParty,
        createEmptyParty,
        exportData,
        importData,
        clearAllData
    };
})();

// Export for testing environment
if (typeof module !== 'undefined' && module.exports) {
    module.exports = StorageManager;
}
