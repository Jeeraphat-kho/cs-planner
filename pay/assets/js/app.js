/**
 * @fileoverview Main Application Controller (Bootstrap 5.3 Integrated)
 * Manages UI interactions, Bootstrap Modals, Toasts, Clipboard operations, and Themes.
 */

const App = (() => {
    'use strict';

    let currentPromptPayData = null;
    let qrCodeInstance = null;

    /**
     * Show Bootstrap 5 Toast Notification
     * @param {string} message 
     * @param {'success'|'error'|'warning'|'info'} type 
     * @param {number} duration Duration in ms
     */
    function showToast(message, type = 'success', duration = 3000) {
        const container = document.getElementById('toastContainer');
        if (!container) return;

        const toastId = 'toast_' + Date.now();
        const toastEl = document.createElement('div');
        toastEl.id = toastId;
        toastEl.className = 'toast align-items-center shadow-lg border-0 mb-2 rounded-3';
        toastEl.setAttribute('role', 'alert');
        toastEl.setAttribute('aria-live', 'assertive');
        toastEl.setAttribute('aria-atomic', 'true');

        let bgClass = 'text-bg-primary';
        let icon = 'bi-info-circle-fill';

        if (type === 'success') {
            bgClass = 'text-bg-success';
            icon = 'bi-check-circle-fill';
        } else if (type === 'error') {
            bgClass = 'text-bg-danger';
            icon = 'bi-x-circle-fill';
        } else if (type === 'warning') {
            bgClass = 'text-bg-warning';
            icon = 'bi-exclamation-triangle-fill';
        }

        toastEl.classList.add(bgClass);

        toastEl.innerHTML = `
            <div class="d-flex">
                <div class="toast-body d-flex align-items-center gap-2 fw-medium">
                    <i class="bi ${icon} fs-5"></i>
                    <span>${escapeHtml(message)}</span>
                </div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
            </div>
        `;

        container.appendChild(toastEl);

        if (window.bootstrap && bootstrap.Toast) {
            const bsToast = new bootstrap.Toast(toastEl, { delay: duration });
            bsToast.show();
            toastEl.addEventListener('hidden.bs.toast', () => toastEl.remove());
        } else {
            setTimeout(() => toastEl.remove(), duration);
        }
    }

    /**
     * Escape HTML string
     * @param {string} str 
     * @returns {string}
     */
    function escapeHtml(str) {
        if (!str) return '';
        const div = document.createElement('div');
        div.textContent = str;
        return div.innerHTML;
    }

    /**
     * Format number as currency (THB)
     * @param {number|string} amount 
     * @returns {string}
     */
    function formatMoney(amount) {
        const num = Number(amount || 0);
        return '฿' + num.toLocaleString('th-TH', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
    }

    /**
     * Show confirmation modal (Bootstrap 5)
     * @param {string} title 
     * @param {string} message 
     * @param {Function} onConfirm Callback when user confirms
     * @param {string} confirmBtnText Text on confirm button
     * @param {string} confirmBtnClass CSS class on confirm button
     */
    function showConfirmModal(title, message, onConfirm, confirmBtnText = 'ยืนยัน', confirmBtnClass = 'btn-danger') {
        const modalEl = document.getElementById('confirmModal');
        const titleEl = document.getElementById('confirmModalTitle');
        const msgEl = document.getElementById('confirmModalMessage');
        const actionBtn = document.getElementById('confirmModalActionBtn');

        if (!modalEl || !actionBtn) return;

        titleEl.innerHTML = `<i class="bi bi-exclamation-triangle-fill text-warning me-2"></i> ${escapeHtml(title)}`;
        msgEl.innerHTML = message;
        actionBtn.textContent = confirmBtnText;
        actionBtn.className = `btn ${confirmBtnClass} rounded-pill px-4 shadow-sm`;

        let bsModal = null;
        if (window.bootstrap && bootstrap.Modal) {
            bsModal = bootstrap.Modal.getOrCreateInstance(modalEl);
        }

        const handleConfirm = () => {
            if (bsModal) bsModal.hide();
            if (typeof onConfirm === 'function') onConfirm();
            actionBtn.removeEventListener('click', handleConfirm);
        };

        actionBtn.onclick = handleConfirm;
        if (bsModal) bsModal.show();
    }

    /**
     * Close confirmation modal
     */
    function closeConfirmModal() {
        const modalEl = document.getElementById('confirmModal');
        if (modalEl && window.bootstrap && bootstrap.Modal) {
            const bsModal = bootstrap.Modal.getInstance(modalEl);
            if (bsModal) bsModal.hide();
        }
    }

    /**
     * Open PromptPay QR Modal
     * @param {Object} options { promptPayNumber, promptPayName, amount, memberName }
     */
    function openPromptPayModal(options) {
        const modalEl = document.getElementById('promptPayModal');
        const qrContainer = document.getElementById('qrCodeContainer');
        const receiverEl = document.getElementById('qrReceiverName');
        const accountEl = document.getElementById('qrAccountDisplay');
        const amountEl = document.getElementById('qrAmountDisplay');
        const titleEl = document.getElementById('promptPayModalTitle');

        if (!modalEl || !qrContainer) return;

        let promptPayNumber = options.promptPayNumber;
        let promptPayName = options.promptPayName;

        // Fallback to global settings if not specified in party
        if (!promptPayNumber) {
            const settings = StorageManager.getSettings();
            promptPayNumber = settings.defaultPromptPay;
            promptPayName = promptPayName || settings.defaultPromptPayName;
        }

        if (!promptPayNumber) {
            showToast('ยังไม่ได้ตั้งค่าหมายเลข PromptPay กรุณาตั้งค่าในหน้าตั้งค่าหรือแก้ไขปาร์ตี้', 'warning', 4000);
            return;
        }

        const val = PromptPay.validateTarget(promptPayNumber);
        if (!val.valid) {
            showToast(val.error || 'หมายเลข PromptPay ไม่ถูกต้อง', 'error');
            return;
        }

        const amount = Number(options.amount || 0);
        const memberName = options.memberName || 'สมาชิก';

        titleEl.innerHTML = `<i class="bi bi-qr-code-scan"></i> PromptPay — ${escapeHtml(memberName)}`;
        receiverEl.textContent = promptPayName ? `ชื่อผู้รับ: ${promptPayName}` : 'พร้อมเพย์ (PromptPay)';
        accountEl.textContent = PromptPay.formatDisplay(promptPayNumber);
        amountEl.textContent = formatMoney(amount);

        currentPromptPayData = {
            target: promptPayNumber,
            name: promptPayName,
            amount: amount,
            memberName: memberName
        };

        // Generate EMVCo QR Payload
        try {
            const payload = PromptPay.generatePayload(promptPayNumber, amount);

            qrContainer.innerHTML = '';
            qrCodeInstance = new QRCode(qrContainer, {
                text: payload,
                width: 220,
                height: 220,
                colorDark: '#000000',
                colorLight: '#ffffff',
                correctLevel: QRCode.CorrectLevel.M
            });

            if (window.bootstrap && bootstrap.Modal) {
                const bsModal = bootstrap.Modal.getOrCreateInstance(modalEl);
                bsModal.show();
            }
        } catch (err) {
            showToast('ไม่สามารถสร้าง QR Code ได้: ' + err.message, 'error');
        }
    }

    /**
     * Close PromptPay Modal
     */
    function closePromptPayModal() {
        const modalEl = document.getElementById('promptPayModal');
        if (modalEl && window.bootstrap && bootstrap.Modal) {
            const bsModal = bootstrap.Modal.getInstance(modalEl);
            if (bsModal) bsModal.hide();
        }
    }

    /**
     * Download QR Code as PNG image
     */
    function downloadQRCode() {
        const qrContainer = document.getElementById('qrCodeContainer');
        if (!qrContainer) return;

        const canvas = qrContainer.querySelector('canvas');
        if (!canvas) {
            showToast('ไม่พบรูปภาพ QR Code สำหรับดาวน์โหลด', 'error');
            return;
        }

        const memberName = currentPromptPayData ? currentPromptPayData.memberName : 'promptpay';
        const amount = currentPromptPayData ? currentPromptPayData.amount : 0;
        const filename = `promptpay-${memberName}-${amount}baht.png`;

        const link = document.createElement('a');
        link.download = filename;
        link.href = canvas.toDataURL('image/png');
        link.click();
        showToast('ดาวน์โหลด QR Code เรียบร้อยแล้ว', 'success');
    }

    /**
     * Copy PromptPay details to clipboard
     */
    function copyPromptPayDetails() {
        if (!currentPromptPayData) return;
        const text = `PromptPay: ${currentPromptPayData.target}\nชื่อ: ${currentPromptPayData.name || '-'}\nยอดชำระ: ฿${currentPromptPayData.amount.toFixed(2)}`;
        navigator.clipboard.writeText(text).then(() => {
            showToast('คัดลอกข้อมูล PromptPay เรียบร้อยแล้ว', 'success');
        }).catch(() => {
            showToast('ไม่สามารถคัดลอกได้ กรุณาคัดลอกด้วยตนเอง', 'warning');
        });
    }

    /**
     * Setup Theme Toggle listener (Bootstrap 5.3 data-bs-theme)
     */
    function setupThemeToggle() {
        const btn = document.getElementById('themeToggleBtn');
        const icon = document.getElementById('themeIcon');
        if (!btn) return;

        const updateBtnIcon = () => {
            const currentTheme = document.documentElement.getAttribute('data-bs-theme') || 'light';
            if (icon) {
                icon.className = currentTheme === 'dark' ? 'bi bi-sun-fill text-warning' : 'bi bi-moon-stars-fill';
            }
        };

        updateBtnIcon();

        btn.addEventListener('click', () => {
            const currentTheme = document.documentElement.getAttribute('data-bs-theme') || 'light';
            const newTheme = currentTheme === 'dark' ? 'light' : 'dark';
            document.documentElement.setAttribute('data-bs-theme', newTheme);
            document.documentElement.setAttribute('data-theme', newTheme);
            StorageManager.saveSettings({ theme: newTheme });
            updateBtnIcon();
            showToast(`เปลี่ยนธีมเป็น "${newTheme === 'dark' ? 'โหมดมืด' : 'โหมดสว่าง'}" แล้ว`, 'info');
        });
    }

    // Initialize Global App Listeners on DOMContentLoaded
    document.addEventListener('DOMContentLoaded', () => {
        setupThemeToggle();
    });

    return {
        showToast,
        escapeHtml,
        formatMoney,
        showConfirmModal,
        closeConfirmModal,
        openPromptPayModal,
        closePromptPayModal,
        downloadQRCode,
        copyPromptPayDetails
    };
})();
