<?php
/**
 * Bill Splitter - Home Page (Party List & Dashboard)
 * Styled with Bootstrap 5.3.3 & Bootstrap Icons
 */
$pageTitle = 'ปาร์ตี้ทั้งหมด';
require_once __DIR__ . '/includes/header.php';
?>

<!-- Page Header & Action Controls -->
<div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
    <div>
        <h1 class="h3 fw-bold mb-1 d-flex align-items-center gap-2">
            <span>🍜 ปาร์ตี้ที่บันทึกไว้</span>
        </h1>
        <p class="text-secondary mb-0 small">จัดการรายการอาหาร หารค่าใช้จ่าย และสร้าง QR PromptPay</p>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <button type="button" class="btn btn-outline-secondary btn-sm rounded-pill px-3" onclick="StorageManager.exportData()">
            <i class="bi bi-box-arrow-up me-1"></i> สำรองข้อมูล (Export)
        </button>
        <button type="button" class="btn btn-outline-secondary btn-sm rounded-pill px-3" onclick="document.getElementById('importFileInput').click()">
            <i class="bi bi-box-arrow-in-down me-1"></i> นำเข้าข้อมูล (Import)
        </button>
        <input type="file" id="importFileInput" accept=".json,application/json" style="display: none;">
        <button type="button" class="btn btn-success rounded-pill px-3 shadow-sm fw-semibold" onclick="openCreatePartyModal()">
            <i class="bi bi-plus-lg me-1"></i> สร้างปาร์ตี้ใหม่
        </button>
    </div>
</div>

<!-- Party Cards Grid Container -->
<div id="partyListContainer" class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-3">
    <!-- Party cards dynamically rendered here via JavaScript -->
</div>

<!-- Empty State Template -->
<div id="emptyState" class="custom-card text-center p-5 my-4" style="display: none;">
    <div class="display-3 mb-3">🍽️</div>
    <h2 class="h4 fw-bold mb-2">ยังไม่มีรายการปาร์ตี้</h2>
    <p class="text-secondary mx-auto mb-4" style="max-width: 420px;">
        เริ่มต้นสร้างปาร์ตี้เพื่อหารค่าอาหารกับเพื่อนๆ ได้ง่ายๆ พร้อมคำนวณเงินและสร้าง QR Code PromptPay
    </p>
    <button type="button" class="btn btn-success btn-lg rounded-pill px-4 shadow-sm" onclick="openCreatePartyModal()">
        <i class="bi bi-plus-circle me-1"></i> สร้างปาร์ตี้แรกของคุณ
    </button>
</div>

<!-- Create New Party Modal (Bootstrap 5) -->
<div class="modal fade" id="createPartyModal" tabindex="-1" aria-labelledby="createPartyModalTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content shadow-lg border-0 rounded-4">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-bold" id="createPartyModalTitle">
                    <i class="bi bi-plus-circle text-success me-2"></i>สร้างปาร์ตี้ใหม่
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="createPartyForm" onsubmit="handleCreateParty(event)">
                <div class="modal-body py-3">
                    <div class="mb-3">
                        <label class="form-label fw-semibold" for="newPartyName">ชื่อปาร์ตี้ / มื้ออาหาร <span class="text-danger">*</span></label>
                        <input type="text" id="newPartyName" class="form-control form-control-lg rounded-3" placeholder="เช่น กินข้าวกับเพื่อน, หมูกระทะทองหล่อ" required autofocus>
                        <div class="form-text">ระบุชื่อมื้ออาหารหรือกลุ่มเพื่อนเพื่อความสะดวกในการจดจำ</div>
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-light rounded-pill px-3" data-bs-dismiss="modal">ยกเลิก</button>
                    <button type="submit" class="btn btn-success rounded-pill px-4 shadow-sm">สร้างปาร์ตี้และเริ่มเพิ่มสมาชิก</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Page JavaScript Controller -->
<script>
    let createPartyBsModal = null;

    document.addEventListener('DOMContentLoaded', () => {
        const modalEl = document.getElementById('createPartyModal');
        if (modalEl && window.bootstrap && bootstrap.Modal) {
            createPartyBsModal = bootstrap.Modal.getOrCreateInstance(modalEl);
        }
        renderPartyList();
        setupImportHandler();
    });

    /**
     * Render list of saved parties from localStorage
     */
    function renderPartyList() {
        const container = document.getElementById('partyListContainer');
        const emptyState = document.getElementById('emptyState');
        const parties = StorageManager.getParties();

        if (!parties || parties.length === 0) {
            container.innerHTML = '';
            emptyState.style.display = 'block';
            return;
        }

        emptyState.style.display = 'none';
        container.innerHTML = '';

        parties.forEach(party => {
            const summary = BillCalculator.calculateParty(party);
            const memberCount = (party.members || []).length;
            const menuCount = (party.menus || []).length;
            const totalAmountFormatted = App.formatMoney(summary.grandTotalBaht);

            const col = document.createElement('div');
            col.className = 'col';

            const createdDate = party.createdAt ? new Date(party.createdAt).toLocaleDateString('th-TH', {
                year: 'numeric', month: 'short', day: 'numeric', hour: '2-digit', minute: '2-digit'
            }) : 'เมื่อสักครู่';

            col.innerHTML = `
                <div class="card h-100 custom-card party-grid-card border p-3 d-flex flex-column justify-content-between">
                    <div>
                        <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                            <h3 class="h5 fw-bold text-body text-truncate mb-0" title="${App.escapeHtml(party.name || 'ปาร์ตี้ไม่มีชื่อ')}">
                                ${App.escapeHtml(party.name || 'ปาร์ตี้ไม่มีชื่อ')}
                            </h3>
                            <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill">
                                <i class="bi bi-people-fill me-1"></i>${memberCount} คน
                            </span>
                        </div>
                        
                        <div class="d-flex align-items-center gap-3 text-muted small mb-3">
                            <span><i class="bi bi-calendar3 me-1"></i>${createdDate}</span>
                            <span><i class="bi bi-cup-hot me-1"></i>${menuCount} เมนู</span>
                        </div>

                        <div class="bg-body-tertiary rounded-3 p-3 mb-3 d-flex justify-content-between align-items-center border">
                            <div>
                                <div class="text-muted small text-uppercase fw-semibold" style="font-size: 0.75rem;">สมาชิก</div>
                                <div class="fw-bold text-body">${memberCount} คน</div>
                            </div>
                            <div class="text-end">
                                <div class="text-muted small text-uppercase fw-semibold" style="font-size: 0.75rem;">ยอดรวมทั้งสิ้น</div>
                                <div class="h5 fw-bold text-success mb-0">${totalAmountFormatted}</div>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex align-items-center gap-2 pt-2 border-top">
                        <a href="summary.php?id=${encodeURIComponent(party.id)}" class="btn btn-success btn-sm rounded-pill flex-grow-1 shadow-sm fw-semibold">
                            <i class="bi bi-receipt me-1"></i> สรุปยอด
                        </a>
                        <a href="party.php?id=${encodeURIComponent(party.id)}" class="btn btn-outline-secondary btn-sm rounded-pill" title="แก้ไขรายการ">
                            <i class="bi bi-pencil"></i>
                        </a>
                        <button type="button" class="btn btn-outline-secondary btn-sm rounded-pill" title="คัดลอกปาร์ตี้" onclick="handleDuplicateParty('${party.id}')">
                            <i class="bi bi-copy"></i>
                        </button>
                        <button type="button" class="btn btn-outline-danger btn-sm rounded-pill" title="ลบปาร์ตี้" onclick="handleDeleteParty('${party.id}', '${App.escapeHtml(party.name)}')">
                            <i class="bi bi-trash3"></i>
                        </button>
                    </div>
                </div>
            `;

            container.appendChild(col);
        });
    }

    /**
     * Open Create Party Modal
     */
    function openCreatePartyModal() {
        const input = document.getElementById('newPartyName');
        input.value = '';
        if (createPartyBsModal) {
            createPartyBsModal.show();
        }
        setTimeout(() => input.focus(), 150);
    }

    /**
     * Handle Create Party Form Submission
     */
    function handleCreateParty(e) {
        e.preventDefault();
        const input = document.getElementById('newPartyName');
        const name = input.value.trim();

        if (!name) {
            App.showToast('กรุณากรอกชื่อปาร์ตี้', 'warning');
            return;
        }

        const newParty = StorageManager.createEmptyParty(name);
        StorageManager.saveParty(newParty);
        if (createPartyBsModal) createPartyBsModal.hide();
        App.showToast('สร้างปาร์ตี้เรียบร้อยแล้ว', 'success');

        window.location.href = `party.php?id=${encodeURIComponent(newParty.id)}`;
    }

    /**
     * Handle Party Duplication
     */
    function handleDuplicateParty(partyId) {
        const clone = StorageManager.duplicateParty(partyId);
        if (clone) {
            App.showToast(`คัดลอก "${clone.name}" สำเร็จ`, 'success');
            renderPartyList();
        } else {
            App.showToast('ไม่สามารถคัดลอกปาร์ตี้ได้', 'error');
        }
    }

    /**
     * Handle Party Deletion
     */
    function handleDeleteParty(partyId, partyName) {
        App.showConfirmModal(
            'ยืนยันการลบปาร์ตี้',
            `คุณแน่ใจหรือไม่ว่าต้องการลบปาร์ตี้ <strong>"${partyName}"</strong>? ข้อมูลทั้งหมดจะถูกลบอย่างถาวร`,
            () => {
                StorageManager.deleteParty(partyId);
                App.showToast('ลบปาร์ตี้เรียบร้อยแล้ว', 'success');
                renderPartyList();
            },
            'ลบปาร์ตี้',
            'btn-danger'
        );
    }

    /**
     * Setup Import File Listener
     */
    function setupImportHandler() {
        const fileInput = document.getElementById('importFileInput');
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
                    renderPartyList();
                } else {
                    App.showToast(`นำเข้าข้อมูลล้มเหลว: ${result.error}`, 'error', 5000);
                }
                fileInput.value = '';
            };
            reader.readAsText(file);
        });
    }
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
