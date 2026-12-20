<?php
/**
 * Bill Splitter - Global Settings Page
 * Styled with Bootstrap 5.3.3 & Bootstrap Icons
 */
$pageTitle = 'การตั้งค่าระบบ';
require_once __DIR__ . '/includes/header.php';
?>

<div class="mb-4">
    <h1 class="h3 fw-bold mb-1 d-flex align-items-center gap-2">
        <span>⚙️ การตั้งค่าระบบ</span>
    </h1>
    <p class="text-secondary mb-0 small">กำหนดหมายเลข PromptPay เริ่มต้น, ภาษี, ธีม และการสำรองข้อมูล</p>
</div>

<div class="row justify-content-center">
    <div class="col-lg-8">
        
        <!-- 1. PromptPay Settings Card -->
        <div class="card custom-card border p-4 mb-4 shadow-sm">
            <div class="d-flex align-items-center gap-2 mb-3 pb-2 border-bottom">
                <h2 class="h5 fw-bold mb-0 text-body">
                    <i class="bi bi-credit-card-2-front text-primary me-2"></i>ตั้งค่าบัญชี PromptPay เริ่มต้น
                </h2>
            </div>
            <form id="promptPaySettingsForm" onsubmit="handleSavePromptPaySettings(event)">
                <div class="mb-3">
                    <label class="form-label fw-semibold" for="defaultPromptPayInput">หมายเลข PromptPay <span class="text-danger">*</span></label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-qr-code"></i></span>
                        <input type="text" id="defaultPromptPayInput" class="form-control rounded-end-3" placeholder="เช่น 0812345678, 1234567890123" required>
                    </div>
                    <div class="form-text small">รองรับเบอร์โทรศัพท์มือถือ (10 หลัก), บัตรประชาชน (13 หลัก) หรือ e-Wallet (15 หลัก)</div>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold" for="defaultPromptPayNameInput">ชื่อบัญชีผู้รับเงิน (สำหรับแสดงผล)</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-person"></i></span>
                        <input type="text" id="defaultPromptPayNameInput" class="form-control rounded-end-3" placeholder="เช่น นายสมชาย ใจดี">
                    </div>
                </div>

                <button type="submit" class="btn btn-success rounded-pill px-4 shadow-sm fw-semibold">
                    <i class="bi bi-floppy me-1"></i> บันทึกข้อมูล PromptPay
                </button>
            </form>
        </div>

        <!-- 2. Defaults for VAT & Service Charge -->
        <div class="card custom-card border p-4 mb-4 shadow-sm">
            <div class="d-flex align-items-center gap-2 mb-3 pb-2 border-bottom">
                <h2 class="h5 fw-bold mb-0 text-body">
                    <i class="bi bi-receipt text-info me-2"></i>ค่าเริ่มต้นภาษีและบริการ
                </h2>
            </div>
            <form id="taxSettingsForm" onsubmit="handleSaveTaxSettings(event)">
                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold" for="defaultVatInput">ภาษีมูลค่าเพิ่ม VAT (%) เริ่มต้น</label>
                        <div class="input-group">
                            <input type="number" id="defaultVatInput" class="form-control" min="0" max="100" step="any" value="7">
                            <span class="input-group-text">%</span>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold" for="defaultScInput">Service Charge (%) เริ่มต้น</label>
                        <div class="input-group">
                            <input type="number" id="defaultScInput" class="form-control" min="0" max="100" step="any" value="0">
                            <span class="input-group-text">%</span>
                        </div>
                    </div>
                </div>

                <button type="submit" class="btn btn-success rounded-pill px-4 shadow-sm fw-semibold">
                    <i class="bi bi-floppy me-1"></i> บันทึกค่าเริ่มต้น
                </button>
            </form>
        </div>

        <!-- 3. Appearance & Theme -->
        <div class="card custom-card border p-4 mb-4 shadow-sm">
            <div class="d-flex align-items-center gap-2 mb-3 pb-2 border-bottom">
                <h2 class="h5 fw-bold mb-0 text-body">
                    <i class="bi bi-palette text-warning me-2"></i>รูปแบบธีมการแสดงผล
                </h2>
            </div>
            <div class="mb-2">
                <label class="form-label fw-semibold mb-3">เลือกธีม:</label>
                <div class="d-flex flex-wrap gap-3">
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="themeOption" id="themeLight" value="light" onchange="handleChangeTheme('light')">
                        <label class="form-check-label fw-medium" for="themeLight">
                            <i class="bi bi-sun-fill text-warning me-1"></i> สว่าง (Light)
                        </label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="themeOption" id="themeDark" value="dark" onchange="handleChangeTheme('dark')">
                        <label class="form-check-label fw-medium" for="themeDark">
                            <i class="bi bi-moon-stars-fill text-primary me-1"></i> มืด (Dark)
                        </label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="themeOption" id="themeSystem" value="system" onchange="handleChangeTheme('system')">
                        <label class="form-check-label fw-medium" for="themeSystem">
                            <i class="bi bi-laptop me-1"></i> ตามระบบ (System)
                        </label>
                    </div>
                </div>
            </div>
        </div>

        <!-- 4. Backup, Restore & Data Management -->
        <div class="card custom-card border p-4 mb-4 shadow-sm">
            <div class="d-flex align-items-center gap-2 mb-3 pb-2 border-bottom">
                <h2 class="h5 fw-bold mb-0 text-body">
                    <i class="bi bi-database-check text-success me-2"></i>จัดการและสำรองข้อมูล
                </h2>
            </div>
            <p class="text-secondary small mb-3">
                เนื่องจากระบบไม่ได้ใช้ฐานข้อมูลบน Server ข้อมูลทั้งหมดจะถูกเก็บอยู่ในเบราว์เซอร์นี้ คุณสามารถดาวน์โหลดไฟล์สำรองข้อมูล (JSON) เพื่อนำไปใช้งานต่อในอุปกรณ์อื่นได้
            </p>

            <div class="d-flex flex-wrap gap-2 mb-4">
                <button type="button" class="btn btn-outline-secondary rounded-pill px-3" onclick="StorageManager.exportData()">
                    <i class="bi bi-box-arrow-up me-1"></i> สำรองข้อมูลทั้งหมด (Export JSON)
                </button>
                <button type="button" class="btn btn-outline-secondary rounded-pill px-3" onclick="document.getElementById('settingsImportFile').click()">
                    <i class="bi bi-box-arrow-in-down me-1"></i> นำเข้าข้อมูล (Import JSON)
                </button>
                <input type="file" id="settingsImportFile" accept=".json,application/json" style="display: none;">
            </div>

            <div class="pt-3 border-top">
                <label class="form-label fw-semibold text-danger mb-1">ล้างข้อมูลทั้งหมด</label>
                <p class="text-muted small mb-2">
                    ลบปาร์ตี้ทั้งหมดและการตั้งค่าออกจากเบราว์เซอร์นี้ ข้อมูลจะไม่สามารถกู้คืนได้เว้นแต่จะมีไฟล์ JSON
                </p>
                <button type="button" class="btn btn-outline-danger btn-sm rounded-pill px-3" onclick="handleClearAllData()">
                    <i class="bi bi-trash3 me-1"></i> ล้างข้อมูลทั้งหมดในเครื่อง
                </button>
            </div>
        </div>

    </div>
</div>

<!-- Page JavaScript Controller -->
<script>
    document.addEventListener('DOMContentLoaded', () => {
        loadSettingsToForm();
        setupSettingsImport();
    });

    /**
     * Load current settings from localStorage into form
     */
    function loadSettingsToForm() {
        const settings = StorageManager.getSettings();

        document.getElementById('defaultPromptPayInput').value = settings.defaultPromptPay || '';
        document.getElementById('defaultPromptPayNameInput').value = settings.defaultPromptPayName || '';
        document.getElementById('defaultVatInput').value = settings.defaultVat !== undefined ? settings.defaultVat : 7;
        document.getElementById('defaultScInput').value = settings.defaultServiceCharge !== undefined ? settings.defaultServiceCharge : 0;

        const currentTheme = settings.theme || 'system';
        const radio = document.querySelector(`input[name="themeOption"][value="${currentTheme}"]`);
        if (radio) radio.checked = true;
    }

    /**
     * Save PromptPay Settings
     */
    function handleSavePromptPaySettings(e) {
        e.preventDefault();
        const number = document.getElementById('defaultPromptPayInput').value.trim();
        const name = document.getElementById('defaultPromptPayNameInput').value.trim();

        if (number) {
            const val = PromptPay.validateTarget(number);
            if (!val.valid) {
                App.showToast(val.error, 'error');
                return;
            }
        }

        StorageManager.saveSettings({
            defaultPromptPay: number,
            defaultPromptPayName: name
        });

        App.showToast('บันทึกข้อมูล PromptPay เรียบร้อยแล้ว', 'success');
    }

    /**
     * Save Tax / VAT Settings
     */
    function handleSaveTaxSettings(e) {
        e.preventDefault();
        const vat = parseFloat(document.getElementById('defaultVatInput').value) || 0;
        const sc = parseFloat(document.getElementById('defaultScInput').value) || 0;

        StorageManager.saveSettings({
            defaultVat: vat,
            defaultServiceCharge: sc
        });

        App.showToast('บันทึกค่าเริ่มต้นภาษีและบริการเรียบร้อยแล้ว', 'success');
    }

    /**
     * Change Theme (Bootstrap 5.3 data-bs-theme)
     */
    function handleChangeTheme(theme) {
        let appliedTheme = theme;
        if (theme === 'system') {
            appliedTheme = (window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches) ? 'dark' : 'light';
        }

        document.documentElement.setAttribute('data-bs-theme', appliedTheme);
        document.documentElement.setAttribute('data-theme', appliedTheme);
        StorageManager.saveSettings({ theme: theme });

        const icon = document.getElementById('themeIcon');
        if (icon) {
            icon.className = appliedTheme === 'dark' ? 'bi bi-sun-fill text-warning' : 'bi bi-moon-stars-fill';
        }

        App.showToast(`เปลี่ยนธีมเป็น "${theme === 'dark' ? 'โหมดมืด' : theme === 'light' ? 'โหมดสว่าง' : 'ตามระบบ'}" แล้ว`, 'info');
    }

    /**
     * Setup Import Listener
     */
    function setupSettingsImport() {
        const fileInput = document.getElementById('settingsImportFile');
        if (!fileInput) return;

        fileInput.addEventListener('change', (e) => {
            const file = e.target.files[0];
            if (!file) return;

            const reader = new FileReader();
            reader.onload = (event) => {
                const content = event.target.result;
                const result = StorageManager.importData(content, false);

                if (result.success) {
                    App.showToast(`นำเข้าข้อมูลสำเร็จ (${result.partyCount} ปาร์ตี้)`, 'success');
                    loadSettingsToForm();
                } else {
                    App.showToast(`นำเข้าข้อมูลล้มเหลว: ${result.error}`, 'error', 5000);
                }
                fileInput.value = '';
            };
            reader.readAsText(file);
        });
    }

    /**
     * Clear All Data
     */
    function handleClearAllData() {
        App.showConfirmModal(
            'ยืนยันการล้างข้อมูลทั้งหมด',
            'คำเตือน: การกระทำนี้จะลบรายการปาร์ตี้ทั้งหมดและรีเซ็ตการตั้งค่าของคุณอย่างถาวร ข้อมูลจะไม่สามารถกู้คืนได้เว้นแต่คุณจะมีไฟล์สำรอง JSON',
            () => {
                StorageManager.clearAllData();
                loadSettingsToForm();
                App.showToast('ล้างข้อมูลทั้งหมดในเครื่องเรียบร้อยแล้ว', 'info');
            },
            'ล้างข้อมูลทั้งหมด',
            'btn-danger'
        );
    }
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
