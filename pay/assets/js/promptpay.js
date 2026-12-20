/**
 * @fileoverview PromptPay EMVCo QR Code Payload Generator
 * Conforms to Thai PromptPay Standard (BOT / EMVCo Specification)
 * Calculates CRC16-CCITT checksum (0x1021, init 0xFFFF).
 */

const PromptPay = (() => {
    'use strict';

    const AID = 'A000000677010111'; // PromptPay Application ID

    /**
     * Helper to format TLV (Tag-Length-Value)
     * @param {string} tag 2-digit tag
     * @param {string} value Value string
     * @returns {string}
     */
    function tlv(tag, value) {
        const len = String(value.length).padStart(2, '0');
        return `${tag}${len}${value}`;
    }

    /**
     * Calculate CRC16-CCITT (Polynomial: 0x1021, Initial: 0xFFFF)
     * @param {string} data Input string
     * @returns {string} 4-character uppercase hex string
     */
    function crc16(data) {
        let crc = 0xFFFF;
        for (let i = 0; i < data.length; i++) {
            const code = data.charCodeAt(i);
            crc ^= (code << 8);
            for (let j = 0; j < 8; j++) {
                if ((crc & 0x8000) !== 0) {
                    crc = ((crc << 1) ^ 0x1021) & 0xFFFF;
                } else {
                    crc = (crc << 1) & 0xFFFF;
                }
            }
        }
        return crc.toString(16).toUpperCase().padStart(4, '0');
    }

    /**
     * Sanitize PromptPay target string (strip dashes, spaces)
     * @param {string} rawTarget
     * @returns {string}
     */
    function sanitizeTarget(rawTarget) {
        return (rawTarget || '').toString().replace(/[^0-9]/g, '');
    }

    /**
     * Validate PromptPay Target Identifier
     * @param {string} target
     * @returns {{ valid: boolean, type: string, error?: string }}
     */
    function validateTarget(target) {
        const cleaned = sanitizeTarget(target);
        if (!cleaned) {
            return { valid: false, type: 'unknown', error: 'กรุณาระบุหมายเลข PromptPay' };
        }

        if (cleaned.length === 10 && cleaned.startsWith('0')) {
            return { valid: true, type: 'mobile', clean: cleaned };
        } else if (cleaned.length === 13) {
            return { valid: true, type: 'national_id', clean: cleaned };
        } else if (cleaned.length === 15) {
            return { valid: true, type: 'ewallet', clean: cleaned };
        }

        return {
            valid: false,
            type: 'invalid',
            error: 'หมายเลข PromptPay ต้องเป็นเบอร์โทรศัพท์ (10 หลัก), บัตรประชาชน/Tax ID (13 หลัก) หรือ e-Wallet (15 หลัก)'
        };
    }

    /**
     * Format PromptPay ID for beautiful UI presentation
     * @param {string} target
     * @returns {string}
     */
    function formatDisplay(target) {
        const cleaned = sanitizeTarget(target);
        if (cleaned.length === 10) {
            // 081-234-5678
            return `${cleaned.slice(0, 3)}-${cleaned.slice(3, 6)}-${cleaned.slice(6)}`;
        } else if (cleaned.length === 13) {
            // 1-2345-67890-12-3
            return `${cleaned.slice(0, 1)}-${cleaned.slice(1, 5)}-${cleaned.slice(5, 10)}-${cleaned.slice(10, 12)}-${cleaned.slice(12)}`;
        } else if (cleaned.length === 15) {
            // 14000-12345-67890
            return `${cleaned.slice(0, 5)}-${cleaned.slice(5, 10)}-${cleaned.slice(10)}`;
        }
        return target || '';
    }

    /**
     * Build PromptPay EMVCo QR Code Payload String
     * @param {string} target Phone (10 digits), National ID (13 digits), or e-Wallet (15 digits)
     * @param {number|string|null} amount Amount in THB (optional, e.g. 141.24)
     * @returns {string} EMVCo Payload
     */
    function generatePayload(target, amount = null) {
        const val = validateTarget(target);
        if (!val.valid) {
            throw new Error(val.error || 'หมายเลข PromptPay ไม่ถูกต้อง');
        }

        let merchantInfoValue = tlv('00', AID);

        if (val.type === 'mobile') {
            // Format 0066 + 9 digits (exclude leading zero)
            const formattedMobile = '0066' + val.clean.slice(1);
            merchantInfoValue += tlv('01', formattedMobile);
        } else if (val.type === 'national_id') {
            merchantInfoValue += tlv('02', val.clean);
        } else if (val.type === 'ewallet') {
            merchantInfoValue += tlv('03', val.clean);
        }

        const hasAmount = amount !== null && amount !== undefined && !isNaN(Number(amount)) && Number(amount) > 0;
        const initMethod = hasAmount ? '12' : '11'; // 12 = Dynamic (with amount), 11 = Static

        let payload = '';
        payload += tlv('00', '01');          // Payload Format Indicator
        payload += tlv('01', initMethod);    // Point of Initiation Method
        payload += tlv('29', merchantInfoValue); // Merchant Account Information
        payload += tlv('53', '764');         // Transaction Currency: 764 (THB)

        if (hasAmount) {
            const formattedAmount = Number(amount).toFixed(2);
            payload += tlv('54', formattedAmount); // Transaction Amount
        }

        payload += tlv('58', 'TH');          // Country Code

        // Tag 63: Checksum
        const payloadBeforeChecksum = payload + '6304';
        const checksum = crc16(payloadBeforeChecksum);

        return payloadBeforeChecksum + checksum;
    }

    return {
        sanitizeTarget,
        validateTarget,
        formatDisplay,
        generatePayload,
        crc16
    };
})();

// Export for Node/CommonJS test environments if available
if (typeof module !== 'undefined' && module.exports) {
    module.exports = PromptPay;
}
