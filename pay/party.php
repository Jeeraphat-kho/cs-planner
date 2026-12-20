<?php
/**
 * Bill Splitter - Party Details & Menu Editor Page
 * Styled with Bootstrap 5.3.3 & Bootstrap Icons
 */
$pageTitle = 'จัดการปาร์ตี้และรายการอาหาร';
require_once __DIR__ . '/includes/header.php';
?>

<!-- Party Editor Container -->
<div id="partyEditorApp">
    <!-- Breadcrumb & Top Actions -->
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
        <div>
            <div class="d-flex align-items-center gap-2 mb-1">
                <a href="index.php" class="btn btn-outline-secondary btn-sm rounded-pill">
                    <i class="bi bi-arrow-left me-1"></i>กลับหน้ารายการ
                </a>
                <span id="autoSaveIndicator" class="badge bg-success-subtle text-success border border-success-subtle rounded-pill" style="display: none;">
                    <i class="bi bi-check-circle me-1"></i>บันทึกอัตโนมัติแล้ว
                </span>
            </div>
            <h1 class="h3 fw-bold mb-0 text-body" id="partyTitleDisplay">🍜 กำลังโหลดข้อมูลปาร์ตี้...</h1>
        </div>
        <div>
            <a href="summary.php" id="goToSummaryTopBtn" class="btn btn-success rounded-pill px-4 shadow-sm fw-semibold">
                <i class="bi bi-receipt me-1"></i> สรุปยอดและสร้าง QR →
            </a>
        </div>
    </div>

    <!-- Error/Not Found Alert -->
    <div id="notFoundAlert" class="custom-card text-center p-5 my-4" style="display: none;">
        <div class="display-3 mb-3">⚠️</div>
        <h2 class="h4 fw-bold mb-2">ไม่พบข้อมูลปาร์ตี้นี้</h2>
        <p class="text-secondary mx-auto mb-4">ปาร์ตี้ที่คุณเรียกดูอาจถูกลบไปแล้ว หรือข้อมูลไม่ถูกต้อง</p>
        <a href="index.php" class="btn btn-success rounded-pill px-4">กลับหน้าหลัก</a>
    </div>

    <!-- Main Party Content -->
    <div id="partyContent" style="display: none;">
        
        <!-- 1. Party Settings Card -->
        <div class="card custom-card border p-4 mb-4">
            <div class="d-flex align-items-center gap-2 mb-3 pb-2 border-bottom">
                <h2 class="h5 fw-bold mb-0 text-body">
                    <i class="bi bi-sliders text-success me-2"></i>ข้อมูลปาร์ตี้และการชำระเงิน
                </h2>
            </div>
            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label fw-semibold" for="partyNameInput">ชื่อปาร์ตี้ / มื้ออาหาร <span class="text-danger">*</span></label>
                    <input type="text" id="partyNameInput" class="form-control rounded-3" placeholder="ชื่อปาร์ตี้">
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold" for="partyPromptPayInput">หมายเลข PromptPay (เฉพาะปาร์ตี้นี้)</label>
                    <input type="text" id="partyPromptPayInput" class="form-control rounded-3" placeholder="เช่น 0812345678 หรือเว้นว่างใช้ค่าเริ่มต้น">
                    <div class="form-text small">เว้นว่างไว้หากต้องการใช้หมายเลขจากหน้าตั้งค่า</div>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold" for="partyPromptPayNameInput">ชื่อบัญชีผู้รับเงิน</label>
                    <input type="text" id="partyPromptPayNameInput" class="form-control rounded-3" placeholder="เช่น นายพร้อมเพย์ ใจดี">
                </div>
            </div>
        </div>

        <!-- 2. Members Management Card -->
        <div class="card custom-card border p-4 mb-4">
            <div class="d-flex align-items-center justify-content-between mb-3 pb-2 border-bottom">
                <div class="d-flex align-items-center gap-2">
                    <h2 class="h5 fw-bold mb-0 text-body">
                        <i class="bi bi-people-fill text-primary me-2"></i>สมาชิกในปาร์ตี้
                    </h2>
                    <span class="badge bg-primary-subtle text-primary border border-primary-subtle rounded-pill" id="memberCountBadge">0 คน</span>
                </div>
            </div>
            
            <div id="membersContainer" class="d-flex flex-wrap gap-2 mb-3">
                <!-- Member chips will be rendered here -->
            </div>

            <form id="addMemberForm" onsubmit="handleAddMember(event)" class="row g-2 align-items-center" style="max-width: 480px;">
                <div class="col">
                    <input type="text" id="newMemberNameInput" class="form-control rounded-pill" placeholder="พิมพ์ชื่อเพื่อน เช่น อีพราว, ยอ, จิ้บ, ฟิวส์, กล้า" required>
                </div>
                <div class="col-auto">
                    <button type="submit" class="btn btn-primary rounded-pill px-3 shadow-sm">
                        <i class="bi bi-person-plus-fill me-1"></i> เพิ่มสมาชิก
                    </button>
                </div>
            </form>
        </div>

        <!-- 3. Menu Items Card -->
        <div class="card custom-card border p-4 mb-4">
            <div class="d-flex align-items-center justify-content-between mb-3 pb-2 border-bottom">
                <div class="d-flex align-items-center gap-2">
                    <h2 class="h5 fw-bold mb-0 text-body">
                        <i class="bi bi-cup-hot-fill text-warning me-2"></i>รายการอาหารและเครื่องดื่ม
                    </h2>
                    <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle rounded-pill" id="menuCountBadge">0 รายการ</span>
                </div>
                <button type="button" class="btn btn-success btn-sm rounded-pill px-3 shadow-sm" onclick="openMenuModal()">
                    <i class="bi bi-plus-lg me-1"></i> เพิ่มเมนูอาหาร
                </button>
            </div>

            <!-- Menu items list container -->
            <div id="menuItemsList" class="d-flex flex-column gap-3">
                <!-- Menu item cards rendered here -->
            </div>

            <div id="emptyMenuState" class="text-center py-4 text-muted" style="display: none;">
                <div class="fs-1 mb-2">🍽️</div>
                <p class="mb-3">ยังไม่มีรายการอาหารในปาร์ตี้นี้</p>
                <button type="button" class="btn btn-outline-success btn-sm rounded-pill px-3" onclick="openMenuModal()">
                    <i class="bi bi-plus-lg me-1"></i> เพิ่มเมนูแรก
                </button>
            </div>
        </div>

        <!-- 4. Discounts, Service Charge, VAT & Extra Charges Card -->
        <div class="card custom-card border p-4 mb-4">
            <div class="d-flex align-items-center gap-2 mb-3 pb-2 border-bottom">
                <h2 class="h5 fw-bold mb-0 text-body">
                    <i class="bi bi-receipt-cutoff text-info me-2"></i>ส่วนลด, Service Charge, VAT และค่าใช้จ่ายอื่นๆ
                </h2>
            </div>
            
            <div class="row g-3 mb-3">
                <!-- Discount -->
                <div class="col-md-4">
                    <label class="form-label fw-semibold" for="discountInput">ส่วนลด (Discount)</label>
                    <div class="input-group">
                        <input type="number" id="discountInput" class="form-control" min="0" step="any" placeholder="0">
                        <select id="discountTypeSelect" class="form-select" style="max-width: 110px;">
                            <option value="fixed">฿ (บาท)</option>
                            <option value="percent">% (เปอร์เซ็นต์)</option>
                        </select>
                    </div>
                </div>

                <!-- Service Charge -->
                <div class="col-md-4">
                    <label class="form-label fw-semibold" for="serviceChargeInput">Service Charge (%)</label>
                    <div class="input-group">
                        <input type="number" id="serviceChargeInput" class="form-control" min="0" max="100" step="any" placeholder="0">
                        <span class="input-group-text">%</span>
                    </div>
                </div>

                <!-- VAT -->
                <div class="col-md-4">
                    <label class="form-label fw-semibold" for="vatInput">ภาษีมูลค่าเพิ่ม VAT (%)</label>
                    <div class="input-group">
                        <input type="number" id="vatInput" class="form-control" min="0" max="100" step="any" placeholder="7">
                        <span class="input-group-text">%</span>
                    </div>
                </div>
            </div>

            <!-- Extra Charges Section -->
            <div class="pt-3 border-top">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <label class="form-label fw-semibold mb-0">
                        <i class="bi bi-car-front me-1"></i> ค่าใช้จ่ายเพิ่มเติม (เช่น ค่าที่จอดรถ, ค่าถุง, ค่าเปิดโต๊ะ)
                    </label>
                    <button type="button" class="btn btn-outline-secondary btn-sm rounded-pill" onclick="openExtraChargeModal()">
                        <i class="bi bi-plus-lg me-1"></i> เพิ่มค่าใช้จ่ายอื่น
                    </button>
                </div>
                <div id="extraChargesList" class="d-flex flex-column gap-2">
                    <!-- Extra charge items will be rendered here -->
                </div>
            </div>
        </div>

        <!-- 5. Sticky Floating Live Summary Bar -->
        <div class="floating-live-bar p-3 d-flex flex-wrap align-items-center justify-content-between gap-3">
            <div>
                <div class="text-uppercase small fw-bold text-muted" style="font-size: 0.75rem;">ยอดสุทธิรวมทั้งบิล</div>
                <div class="h3 fw-bold text-success mb-0" id="liveGrandTotalDisplay">฿0.00</div>
                <div class="small text-muted" id="liveSummaryDetailText">อาหาร: ฿0.00 | สมาชิก: 0 คน</div>
            </div>
            <div>
                <a href="summary.php" id="goToSummaryBottomBtn" class="btn btn-success btn-lg rounded-pill px-4 shadow-sm fw-semibold">
                    <i class="bi bi-receipt me-1"></i> สรุปยอดและสร้าง QR →
                </a>
            </div>
        </div>

    </div>
</div>

<!-- Modal: Add / Edit Menu Item (Bootstrap 5) -->
<div class="modal fade" id="menuModal" tabindex="-1" aria-labelledby="menuModalTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content shadow-lg border-0 rounded-4">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-bold" id="menuModalTitle">
                    <i class="bi bi-cup-hot text-success me-2"></i>เพิ่มรายการอาหาร
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="menuForm" onsubmit="handleSaveMenuItem(event)">
                <input type="hidden" id="menuEditId">
                <div class="modal-body py-3">
                    <div class="mb-3">
                        <label class="form-label fw-semibold" for="menuNameInput">ชื่อรายการอาหาร / เครื่องดื่ม <span class="text-danger">*</span></label>
                        <input type="text" id="menuNameInput" class="form-control rounded-3" placeholder="เช่น หมูกระทะชุดใหญ่, โค้กลิตร" required autofocus>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-6">
                            <label class="form-label fw-semibold" for="menuPriceInput">ราคาต่อหน่วย (฿) <span class="text-danger">*</span></label>
                            <input type="number" id="menuPriceInput" class="form-control rounded-3" min="0" step="any" placeholder="0.00" required>
                        </div>
                        <div class="col-6">
                            <label class="form-label fw-semibold" for="menuQtyInput">จำนวน <span class="text-danger">*</span></label>
                            <input type="number" id="menuQtyInput" class="form-control rounded-3" min="1" step="1" value="1" required>
                        </div>
                    </div>

                    <div class="bg-body-tertiary p-3 rounded-3 mb-3 d-flex justify-content-between align-items-center border">
                        <span class="fw-semibold small">ราคารวมเมนูนี้:</span>
                        <span class="h5 fw-bold text-success mb-0" id="menuSubtotalPreview">฿0.00</span>
                    </div>

                    <div class="mb-2">
                        <div class="d-flex align-items-center justify-content-between mb-2">
                            <label class="form-label fw-semibold mb-0 small">คนที่กินเมนูนี้ (หารค่าอาหาร):</label>
                            <div class="btn-group btn-group-sm">
                                <button type="button" class="btn btn-outline-secondary btn-sm" onclick="toggleAllEaters(true)">เลือกทุกคน</button>
                                <button type="button" class="btn btn-outline-secondary btn-sm" onclick="toggleAllEaters(false)">ล้างทั้งหมด</button>
                            </div>
                        </div>
                        <div id="eatersSelectionContainer" class="d-flex flex-wrap gap-2">
                            <!-- Member checkboxes rendered dynamically -->
                        </div>
                        <div class="form-text text-danger mt-2" id="eatersErrorHint" style="display: none;">
                            * กรุณาเลือกคนที่กินอย่างน้อย 1 คน
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-light rounded-pill px-3" data-bs-dismiss="modal">ยกเลิก</button>
                    <button type="submit" class="btn btn-success rounded-pill px-4 shadow-sm" id="saveMenuBtn">บันทึกเมนู</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal: Add / Edit Extra Charge (Bootstrap 5) -->
<div class="modal fade" id="extraChargeModal" tabindex="-1" aria-labelledby="extraModalTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content shadow-lg border-0 rounded-4">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-bold" id="extraModalTitle">
                    <i class="bi bi-car-front text-info me-2"></i>เพิ่มค่าใช้จ่ายเพิ่มเติม
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="extraChargeForm" onsubmit="handleSaveExtraCharge(event)">
                <input type="hidden" id="extraEditId">
                <div class="modal-body py-3">
                    <div class="mb-3">
                        <label class="form-label fw-semibold" for="extraNameInput">ชื่อค่าใช้จ่าย <span class="text-danger">*</span></label>
                        <input type="text" id="extraNameInput" class="form-control rounded-3" placeholder="เช่น ค่าที่จอดรถ, ค่าถุง, ค่าเปิดโต๊ะ" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold" for="extraAmountInput">จำนวนเงิน (฿) <span class="text-danger">*</span></label>
                        <input type="number" id="extraAmountInput" class="form-control rounded-3" min="0" step="any" placeholder="0.00" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">รูปแบบการหารค่าใช้จ่าย:</label>
                        <select id="extraSplitTypeSelect" class="form-select rounded-3" onchange="toggleExtraMemberSelection()">
                            <option value="all">หารเท่าทุกคนในปาร์ตี้</option>
                            <option value="selected">หารเฉพาะบางคน</option>
                        </select>
                    </div>
                    <div class="mb-3" id="extraMembersGroup" style="display: none;">
                        <label class="form-label fw-semibold small">เลือกสมาชิกที่หารค่าใช้จ่ายนี้:</label>
                        <div id="extraMembersSelector" class="d-flex flex-wrap gap-2">
                            <!-- Checkboxes for extra charge members -->
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-light rounded-pill px-3" data-bs-dismiss="modal">ยกเลิก</button>
                    <button type="submit" class="btn btn-success rounded-pill px-4 shadow-sm">บันทึก</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal: Edit Member Name (Bootstrap 5) -->
<div class="modal fade" id="editMemberModal" tabindex="-1" aria-labelledby="editMemberModalTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content shadow-lg border-0 rounded-4">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-bold" id="editMemberModalTitle">
                    <i class="bi bi-person-gear text-primary me-2"></i>แก้ไขชื่อสมาชิก
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="editMemberForm" onsubmit="handleSaveMemberName(event)">
                <input type="hidden" id="editMemberId">
                <div class="modal-body py-3">
                    <div class="mb-3">
                        <label class="form-label fw-semibold" for="editMemberNameInput">ชื่อสมาชิก <span class="text-danger">*</span></label>
                        <input type="text" id="editMemberNameInput" class="form-control rounded-3" required autofocus>
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-light rounded-pill px-3" data-bs-dismiss="modal">ยกเลิก</button>
                    <button type="submit" class="btn btn-primary rounded-pill px-4 shadow-sm">บันทึกชื่อ</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Page JavaScript Controller -->
<script>
    let currentParty = null;
    let autoSaveTimeout = null;
    let menuBsModal = null;
    let extraChargeBsModal = null;
    let editMemberBsModal = null;

    document.addEventListener('DOMContentLoaded', () => {
        // Init Bootstrap Modals
        if (window.bootstrap && bootstrap.Modal) {
            menuBsModal = bootstrap.Modal.getOrCreateInstance(document.getElementById('menuModal'));
            extraChargeBsModal = bootstrap.Modal.getOrCreateInstance(document.getElementById('extraChargeModal'));
            editMemberBsModal = bootstrap.Modal.getOrCreateInstance(document.getElementById('editMemberModal'));
        }

        const urlParams = new URLSearchParams(window.location.search);
        const partyId = urlParams.get('id');

        if (!partyId) {
            showNotFound();
            return;
        }

        currentParty = StorageManager.getParty(partyId);
        if (!currentParty) {
            showNotFound();
            return;
        }

        initializePartyView();
        setupPartyFormListeners();
    });

    function showNotFound() {
        document.getElementById('notFoundAlert').style.display = 'block';
        document.getElementById('partyContent').style.display = 'none';
        document.getElementById('partyTitleDisplay').textContent = 'ไม่พบปาร์ตี้';
    }

    /**
     * Initialize party view
     */
    function initializePartyView() {
        document.getElementById('notFoundAlert').style.display = 'none';
        document.getElementById('partyContent').style.display = 'block';

        document.getElementById('partyTitleDisplay').textContent = currentParty.name || 'ปาร์ตี้ไม่มีชื่อ';
        document.getElementById('goToSummaryTopBtn').href = `summary.php?id=${encodeURIComponent(currentParty.id)}`;
        document.getElementById('goToSummaryBottomBtn').href = `summary.php?id=${encodeURIComponent(currentParty.id)}`;

        document.getElementById('partyNameInput').value = currentParty.name || '';
        document.getElementById('partyPromptPayInput').value = currentParty.promptPayNumber || '';
        document.getElementById('partyPromptPayNameInput').value = currentParty.promptPayName || '';
        document.getElementById('discountInput').value = currentParty.discount || '';
        document.getElementById('discountTypeSelect').value = currentParty.discountType || 'fixed';
        document.getElementById('serviceChargeInput').value = currentParty.serviceCharge || '';
        document.getElementById('vatInput').value = currentParty.vat !== undefined ? currentParty.vat : 7;

        renderMembers();
        renderMenus();
        renderExtraCharges();
        updateLiveCalculation();
    }

    /**
     * Trigger auto-save
     */
    function triggerAutoSave() {
        if (!currentParty) return;

        currentParty.name = document.getElementById('partyNameInput').value.trim() || 'ปาร์ตี้ไม่มีชื่อ';
        currentParty.promptPayNumber = document.getElementById('partyPromptPayInput').value.trim();
        currentParty.promptPayName = document.getElementById('partyPromptPayNameInput').value.trim();
        currentParty.discount = Math.max(0, parseFloat(document.getElementById('discountInput').value) || 0);
        currentParty.discountType = document.getElementById('discountTypeSelect').value;
        currentParty.serviceCharge = Math.max(0, parseFloat(document.getElementById('serviceChargeInput').value) || 0);
        currentParty.vat = document.getElementById('vatInput').value !== '' ? Math.max(0, parseFloat(document.getElementById('vatInput').value)) : 7;

        document.getElementById('partyTitleDisplay').textContent = currentParty.name;

        StorageManager.saveParty(currentParty);
        updateLiveCalculation();

        const indicator = document.getElementById('autoSaveIndicator');
        indicator.style.display = 'inline-flex';
        clearTimeout(autoSaveTimeout);
        autoSaveTimeout = setTimeout(() => {
            indicator.style.display = 'none';
        }, 1500);
    }

    /**
     * Setup form listeners
     */
    function setupPartyFormListeners() {
        ['partyNameInput', 'partyPromptPayInput', 'partyPromptPayNameInput', 'discountInput', 'serviceChargeInput', 'vatInput'].forEach(id => {
            document.getElementById(id).addEventListener('input', triggerAutoSave);
        });

        document.getElementById('discountTypeSelect').addEventListener('change', triggerAutoSave);

        const priceInput = document.getElementById('menuPriceInput');
        const qtyInput = document.getElementById('menuQtyInput');
        const updateMenuPreview = () => {
            const price = Math.max(0, parseFloat(priceInput.value) || 0);
            const qty = Math.max(1, parseInt(qtyInput.value, 10) || 1);
            document.getElementById('menuSubtotalPreview').textContent = App.formatMoney(price * qty);
        };
        priceInput.addEventListener('input', updateMenuPreview);
        qtyInput.addEventListener('input', updateMenuPreview);
    }

    /**
     * Render Members List Chips
     */
    function renderMembers() {
        const container = document.getElementById('membersContainer');
        const countBadge = document.getElementById('memberCountBadge');
        const members = currentParty.members || [];

        countBadge.textContent = `${members.length} คน`;
        container.innerHTML = '';

        if (members.length === 0) {
            container.innerHTML = '<span class="text-muted small">ยังไม่มีสมาชิก พิมพ์ชื่อเพื่อนด้านล่างแล้วกดเพิ่ม</span>';
            return;
        }

        members.forEach(member => {
            const chip = document.createElement('div');
            chip.className = 'member-chip-modern';
            chip.innerHTML = `
                <span>👤 ${App.escapeHtml(member.name)}</span>
                <button type="button" class="member-chip-btn" title="แก้ไขชื่อ" onclick="openEditMemberModal('${member.id}', '${App.escapeHtml(member.name)}')">
                    <i class="bi bi-pencil"></i>
                </button>
                <button type="button" class="member-chip-btn" title="ลบสมาชิก" onclick="handleDeleteMember('${member.id}', '${App.escapeHtml(member.name)}')">
                    <i class="bi bi-x-circle"></i>
                </button>
            `;
            container.appendChild(chip);
        });
    }

    /**
     * Add new member
     */
    function handleAddMember(e) {
        e.preventDefault();
        const input = document.getElementById('newMemberNameInput');
        const name = input.value.trim();

        if (!name) {
            App.showToast('กรุณากรอกชื่อสมาชิก', 'warning');
            return;
        }

        const exists = (currentParty.members || []).some(m => m.name.toLowerCase() === name.toLowerCase());
        if (exists) {
            App.showToast(`มีสมาชิกชื่อ "${name}" ในปาร์ตี้นี้แล้ว`, 'warning');
            return;
        }

        const newMember = {
            id: StorageManager.generateId('member'),
            name: name,
            isPaid: false
        };

        if (!currentParty.members) currentParty.members = [];
        currentParty.members.push(newMember);

        input.value = '';
        renderMembers();
        triggerAutoSave();
        App.showToast(`เพิ่มสมาชิก "${name}" แล้ว`, 'success');
    }

    /**
     * Edit Member Name
     */
    function openEditMemberModal(memberId, currentName) {
        document.getElementById('editMemberId').value = memberId;
        document.getElementById('editMemberNameInput').value = currentName;
        if (editMemberBsModal) editMemberBsModal.show();
        setTimeout(() => document.getElementById('editMemberNameInput').focus(), 150);
    }

    function handleSaveMemberName(e) {
        e.preventDefault();
        const id = document.getElementById('editMemberId').value;
        const newName = document.getElementById('editMemberNameInput').value.trim();

        if (!newName) {
            App.showToast('กรุณาระบุชื่อสมาชิก', 'warning');
            return;
        }

        const member = (currentParty.members || []).find(m => m.id === id);
        if (member) {
            member.name = newName;
            if (editMemberBsModal) editMemberBsModal.hide();
            renderMembers();
            renderMenus();
            triggerAutoSave();
            App.showToast('แก้ไขชื่อสมาชิกเรียบร้อยแล้ว', 'success');
        }
    }

    /**
     * Delete Member
     */
    function handleDeleteMember(memberId, memberName) {
        const assignedMenus = (currentParty.menus || []).filter(m => (m.eaters || []).includes(memberId));
        let warningText = `คุณแน่ใจหรือไม่ว่าต้องการลบ <strong>"${memberName}"</strong> ออกจากปาร์ตี้?`;

        if (assignedMenus.length > 0) {
            const menuNames = assignedMenus.map(m => `"${m.name}"`).join(', ');
            warningText += `<br><br><span class="text-danger"><i class="bi bi-exclamation-circle me-1"></i> สมาชิกนี้กำลังกินเมนู: ${menuNames} ระบบจะนำชื่อออกจากรายการดังกล่าวโดยอัตโนมัติ</span>`;
        }

        App.showConfirmModal(
            'ยืนยันการลบสมาชิก',
            warningText,
            () => {
                currentParty.members = (currentParty.members || []).filter(m => m.id !== memberId);
                (currentParty.menus || []).forEach(m => {
                    m.eaters = (m.eaters || []).filter(id => id !== memberId);
                });
                (currentParty.extraCharges || []).forEach(ec => {
                    if (ec.members) {
                        ec.members = ec.members.filter(id => id !== memberId);
                    }
                });

                renderMembers();
                renderMenus();
                triggerAutoSave();
                App.showToast(`ลบสมาชิก "${memberName}" เรียบร้อยแล้ว`, 'success');
            },
            'ลบสมาชิก',
            'btn-danger'
        );
    }

    /**
     * Render Menus List
     */
    function renderMenus() {
        const container = document.getElementById('menuItemsList');
        const emptyState = document.getElementById('emptyMenuState');
        const countBadge = document.getElementById('menuCountBadge');
        const menus = currentParty.menus || [];
        const memberMap = new Map((currentParty.members || []).map(m => [m.id, m.name]));

        countBadge.textContent = `${menus.length} รายการ`;
        container.innerHTML = '';

        if (menus.length === 0) {
            emptyState.style.display = 'block';
            return;
        }

        emptyState.style.display = 'none';

        menus.forEach(menu => {
            const price = Number(menu.price || 0);
            const qty = parseInt(menu.quantity || 1, 10);
            const total = price * qty;
            const eaters = (menu.eaters || []).filter(id => memberMap.has(id));
            const eaterCount = eaters.length;
            const perPersonEstimate = eaterCount > 0 ? (total / eaterCount) : 0;

            const card = document.createElement('div');
            card.className = 'card border rounded-3 p-3 bg-body';

            const eaterNames = eaters.map(id => memberMap.get(id)).join(', ') || 'ไม่มีคนกิน';

            card.innerHTML = `
                <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-2">
                    <div>
                        <h4 class="h6 fw-bold text-body mb-1">${App.escapeHtml(menu.name)}</h4>
                        <div class="d-flex flex-wrap align-items-center gap-2 small text-muted">
                            <span>฿${price.toLocaleString()} × ${qty} หน่วย</span>
                            <span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle rounded-pill">${eaterCount} คนกิน</span>
                            ${eaterCount > 0 ? `<span class="text-success fw-semibold">คนละ ~${App.formatMoney(perPersonEstimate)}</span>` : '<span class="text-danger">⚠️ ยังไม่ได้เลือกคนกิน</span>'}
                        </div>
                    </div>
                    <div class="text-end">
                        <div class="h5 fw-bold text-success mb-1">${App.formatMoney(total)}</div>
                        <div class="btn-group btn-group-sm">
                            <button type="button" class="btn btn-outline-secondary rounded-pill btn-sm" title="แก้ไข" onclick="openMenuModal('${menu.id}')">
                                <i class="bi bi-pencil"></i>
                            </button>
                            <button type="button" class="btn btn-outline-secondary rounded-pill btn-sm" title="คัดลอกรายการ" onclick="handleDuplicateMenu('${menu.id}')">
                                <i class="bi bi-copy"></i>
                            </button>
                            <button type="button" class="btn btn-outline-danger rounded-pill btn-sm" title="ลบรายการ" onclick="handleDeleteMenu('${menu.id}', '${App.escapeHtml(menu.name)}')">
                                <i class="bi bi-trash3"></i>
                            </button>
                        </div>
                    </div>
                </div>
                <div class="bg-body-tertiary p-2 rounded-2 small text-muted border">
                    <strong class="text-body">คนที่กิน:</strong> ${App.escapeHtml(eaterNames)}
                </div>
            `;
            container.appendChild(card);
        });
    }

    /**
     * Open Menu Add/Edit Modal
     */
    function openMenuModal(menuId = null) {
        const members = currentParty.members || [];
        if (members.length === 0) {
            App.showToast('กรุณาเพิ่มสมาชิกในปาร์ตี้ก่อนเพิ่มรายการอาหาร', 'warning', 4000);
            return;
        }

        const titleEl = document.getElementById('menuModalTitle');
        const idInput = document.getElementById('menuEditId');
        const nameInput = document.getElementById('menuNameInput');
        const priceInput = document.getElementById('menuPriceInput');
        const qtyInput = document.getElementById('menuQtyInput');
        const eatersContainer = document.getElementById('eatersSelectionContainer');
        const hintEl = document.getElementById('eatersErrorHint');

        hintEl.style.display = 'none';
        eatersContainer.innerHTML = '';

        let selectedEaters = [];

        if (menuId) {
            const menu = (currentParty.menus || []).find(m => m.id === menuId);
            if (!menu) return;
            titleEl.innerHTML = '<i class="bi bi-pencil text-success me-2"></i>แก้ไขรายการอาหาร';
            idInput.value = menu.id;
            nameInput.value = menu.name;
            priceInput.value = menu.price;
            qtyInput.value = menu.quantity;
            selectedEaters = menu.eaters || [];
        } else {
            titleEl.innerHTML = '<i class="bi bi-cup-hot text-success me-2"></i>เพิ่มรายการอาหาร';
            idInput.value = '';
            nameInput.value = '';
            priceInput.value = '';
            qtyInput.value = '1';
            selectedEaters = members.map(m => m.id);
        }

        members.forEach(m => {
            const isChecked = selectedEaters.includes(m.id);
            const label = document.createElement('label');
            label.className = `eater-chip-checkbox ${isChecked ? 'checked' : ''}`;
            label.innerHTML = `
                <input type="checkbox" name="eaterCheckbox" value="${m.id}" ${isChecked ? 'checked' : ''} onchange="handleEaterCheckChange(this)">
                <span>${App.escapeHtml(m.name)}</span>
            `;
            eatersContainer.appendChild(label);
        });

        const p = parseFloat(priceInput.value) || 0;
        const q = parseInt(qtyInput.value, 10) || 1;
        document.getElementById('menuSubtotalPreview').textContent = App.formatMoney(p * q);

        if (menuBsModal) menuBsModal.show();
        setTimeout(() => nameInput.focus(), 150);
    }

    function handleEaterCheckChange(checkbox) {
        if (checkbox.checked) {
            checkbox.closest('.eater-chip-checkbox').classList.add('checked');
        } else {
            checkbox.closest('.eater-chip-checkbox').classList.remove('checked');
        }
    }

    function toggleAllEaters(selectAll) {
        const checkboxes = document.querySelectorAll('#eatersSelectionContainer input[type="checkbox"]');
        checkboxes.forEach(cb => {
            cb.checked = selectAll;
            if (selectAll) {
                cb.closest('.eater-chip-checkbox').classList.add('checked');
            } else {
                cb.closest('.eater-chip-checkbox').classList.remove('checked');
            }
        });
    }

    /**
     * Save Menu Item
     */
    function handleSaveMenuItem(e) {
        e.preventDefault();
        const menuId = document.getElementById('menuEditId').value;
        const name = document.getElementById('menuNameInput').value.trim();
        const price = Math.max(0, parseFloat(document.getElementById('menuPriceInput').value) || 0);
        const qty = Math.max(1, parseInt(document.getElementById('menuQtyInput').value, 10) || 1);

        const checkedEaters = Array.from(document.querySelectorAll('#eatersSelectionContainer input[type="checkbox"]:checked')).map(cb => cb.value);

        if (!name) {
            App.showToast('กรุณากรอกชื่อเมนูอาหาร', 'warning');
            return;
        }

        if (checkedEaters.length === 0) {
            document.getElementById('eatersErrorHint').style.display = 'block';
            App.showToast('กรุณาเลือกคนที่กินอย่างน้อย 1 คน', 'warning');
            return;
        }

        if (!currentParty.menus) currentParty.menus = [];

        if (menuId) {
            const index = currentParty.menus.findIndex(m => m.id === menuId);
            if (index >= 0) {
                currentParty.menus[index] = {
                    id: menuId,
                    name: name,
                    price: price,
                    quantity: qty,
                    eaters: checkedEaters
                };
                App.showToast(`แก้ไขเมนู "${name}" แล้ว`, 'success');
            }
        } else {
            currentParty.menus.push({
                id: StorageManager.generateId('menu'),
                name: name,
                price: price,
                quantity: qty,
                eaters: checkedEaters
            });
            App.showToast(`เพิ่มเมนู "${name}" แล้ว`, 'success');
        }

        if (menuBsModal) menuBsModal.hide();
        renderMenus();
        triggerAutoSave();
    }

    function handleDuplicateMenu(menuId) {
        const menu = (currentParty.menus || []).find(m => m.id === menuId);
        if (!menu) return;

        const clone = JSON.parse(JSON.stringify(menu));
        clone.id = StorageManager.generateId('menu');
        clone.name = `${menu.name} (คัดลอก)`;
        currentParty.menus.push(clone);

        renderMenus();
        triggerAutoSave();
        App.showToast(`คัดลอกเมนู "${clone.name}" แล้ว`, 'success');
    }

    function handleDeleteMenu(menuId, menuName) {
        App.showConfirmModal(
            'ยืนยันการลบเมนู',
            `คุณแน่ใจหรือไม่ว่าต้องการลบเมนู <strong>"${menuName}"</strong>?`,
            () => {
                currentParty.menus = (currentParty.menus || []).filter(m => m.id !== menuId);
                renderMenus();
                triggerAutoSave();
                App.showToast(`ลบเมนู "${menuName}" แล้ว`, 'success');
            },
            'ลบเมนู',
            'btn-danger'
        );
    }

    /**
     * Extra Charges Management
     */
    function renderExtraCharges() {
        const container = document.getElementById('extraChargesList');
        const extraCharges = currentParty.extraCharges || [];
        const memberMap = new Map((currentParty.members || []).map(m => [m.id, m.name]));

        container.innerHTML = '';
        if (extraCharges.length === 0) {
            container.innerHTML = '<p class="text-muted small mb-0">ยังไม่มีค่าใช้จ่ายเพิ่มเติม</p>';
            return;
        }

        extraCharges.forEach(ec => {
            const row = document.createElement('div');
            row.className = 'd-flex align-items-center justify-content-between p-2 border rounded-3 bg-body-tertiary';

            let splitInfo = 'หารทุกคน';
            if (ec.splitType === 'selected') {
                const names = (ec.members || []).map(id => memberMap.get(id)).filter(Boolean).join(', ');
                splitInfo = `หารเฉพาะ (${names || 'ไม่มีคน'})`;
            }

            row.innerHTML = `
                <div>
                    <span class="fw-semibold text-body">${App.escapeHtml(ec.name)}</span>
                    <span class="badge bg-info-subtle text-info border border-info-subtle rounded-pill ms-2">${splitInfo}</span>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <span class="fw-bold text-success">${App.formatMoney(ec.amount)}</span>
                    <button type="button" class="btn btn-outline-danger btn-sm rounded-pill" onclick="handleDeleteExtraCharge('${ec.id}')">
                        <i class="bi bi-trash3"></i>
                    </button>
                </div>
            `;
            container.appendChild(row);
        });
    }

    function openExtraChargeModal() {
        const members = currentParty.members || [];
        if (members.length === 0) {
            App.showToast('กรุณาเพิ่มสมาชิกก่อนเพิ่มค่าใช้จ่าย', 'warning');
            return;
        }

        document.getElementById('extraEditId').value = '';
        document.getElementById('extraNameInput').value = '';
        document.getElementById('extraAmountInput').value = '';
        document.getElementById('extraSplitTypeSelect').value = 'all';

        const selector = document.getElementById('extraMembersSelector');
        selector.innerHTML = '';

        members.forEach(m => {
            const label = document.createElement('label');
            label.className = 'eater-chip-checkbox checked';
            label.innerHTML = `
                <input type="checkbox" name="extraMemberCheckbox" value="${m.id}" checked onchange="handleEaterCheckChange(this)">
                <span>${App.escapeHtml(m.name)}</span>
            `;
            selector.appendChild(label);
        });

        toggleExtraMemberSelection();
        if (extraChargeBsModal) extraChargeBsModal.show();
    }

    function toggleExtraMemberSelection() {
        const type = document.getElementById('extraSplitTypeSelect').value;
        document.getElementById('extraMembersGroup').style.display = (type === 'selected') ? 'block' : 'none';
    }

    function handleSaveExtraCharge(e) {
        e.preventDefault();
        const name = document.getElementById('extraNameInput').value.trim();
        const amount = Math.max(0, parseFloat(document.getElementById('extraAmountInput').value) || 0);
        const splitType = document.getElementById('extraSplitTypeSelect').value;

        let selectedMembers = [];
        if (splitType === 'selected') {
            selectedMembers = Array.from(document.querySelectorAll('#extraMembersSelector input[type="checkbox"]:checked')).map(cb => cb.value);
            if (selectedMembers.length === 0) {
                App.showToast('กรุณาเลือกสมาชิกอย่างน้อย 1 คน', 'warning');
                return;
            }
        }

        if (!name || amount <= 0) {
            App.showToast('กรุณากรอกชื่อและจำนวนเงินที่มากกว่า 0', 'warning');
            return;
        }

        if (!currentParty.extraCharges) currentParty.extraCharges = [];
        currentParty.extraCharges.push({
            id: StorageManager.generateId('extra'),
            name: name,
            amount: amount,
            splitType: splitType,
            members: selectedMembers
        });

        if (extraChargeBsModal) extraChargeBsModal.hide();
        renderExtraCharges();
        triggerAutoSave();
        App.showToast(`เพิ่มค่าใช้จ่าย "${name}" แล้ว`, 'success');
    }

    function handleDeleteExtraCharge(id) {
        currentParty.extraCharges = (currentParty.extraCharges || []).filter(ec => ec.id !== id);
        renderExtraCharges();
        triggerAutoSave();
        App.showToast('ลบค่าใช้จ่ายเรียบร้อยแล้ว', 'success');
    }

    /**
     * Update Live Calculation in sticky bottom bar
     */
    function updateLiveCalculation() {
        if (!currentParty) return;
        const summary = BillCalculator.calculateParty(currentParty);

        document.getElementById('liveGrandTotalDisplay').textContent = App.formatMoney(summary.grandTotalBaht);
        document.getElementById('liveSummaryDetailText').textContent = `ค่าอาหาร: ${App.formatMoney(summary.foodTotalBaht)} | สมาชิก: ${summary.memberCount} คน | เมนู: ${summary.menuCount} รายการ`;
    }
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
