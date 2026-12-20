<?php
/**
 * Bill Splitter - Summary & PromptPay QR Code Generation Page
 * Styled with Bootstrap 5.3.3 & Bootstrap Icons
 */
$pageTitle = 'สรุปยอดชำระเงิน';
require_once __DIR__ . '/includes/header.php';
?>

<!-- Summary Page Container -->
<div id="summaryApp">
    <!-- Breadcrumb & Top Actions -->
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
        <div>
            <div class="d-flex align-items-center gap-2 mb-1">
                <a href="index.php" class="btn btn-outline-secondary btn-sm rounded-pill">
                    <i class="bi bi-arrow-left me-1"></i>หน้ารายการ
                </a>
                <a href="#" id="editPartyLink" class="btn btn-outline-secondary btn-sm rounded-pill">
                    <i class="bi bi-pencil me-1"></i>แก้ไขปาร์ตี้
                </a>
            </div>
            <h1 class="h3 fw-bold mb-0 text-body" id="summaryPartyTitle">🧾 กำลังสรุปยอดค่าใช้จ่าย...</h1>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <button type="button" class="btn btn-success rounded-pill px-3 shadow-sm fw-semibold" onclick="copyFullLineSummary()">
                <i class="bi bi-chat-dots-fill me-1"></i> คัดลอกสรุปส่ง LINE
            </button>
            <button type="button" class="btn btn-outline-secondary rounded-pill px-3" onclick="window.print()">
                <i class="bi bi-printer-fill me-1"></i> พิมพ์บิล
            </button>
        </div>
    </div>

    <!-- Error / Not Found Alert -->
    <div id="summaryNotFoundAlert" class="custom-card text-center p-5 my-4" style="display: none;">
        <div class="display-3 mb-3">⚠️</div>
        <h2 class="h4 fw-bold mb-2">ไม่พบข้อมูลปาร์ตี้</h2>
        <p class="text-secondary mx-auto mb-4">ไม่พบข้อมูลปาร์ตี้ที่คุณต้องการดูสรุปยอด</p>
        <a href="index.php" class="btn btn-success rounded-pill px-4">กลับหน้าหลัก</a>
    </div>

    <!-- Summary Content Container -->
    <div id="summaryContent" style="display: none;">
        
        <!-- 1. Overall Bill Receipt Card -->
        <div class="card custom-card receipt-paper-card border p-4 mb-4 shadow-sm">
            <div class="text-center mb-4 pb-3 border-bottom">
                <div class="display-6 mb-1">🧾</div>
                <h2 class="h4 fw-bold text-body mb-1" id="receiptPartyName">ใบเสร็จสรุปค่าใช้จ่าย</h2>
                <div class="text-muted small" id="receiptDateDisplay">วันที่</div>
            </div>

            <div class="receipt-item-row">
                <span class="text-muted">🍲 ค่าอาหารรวม (<span id="receiptMenuCount">0</span> รายการ)</span>
                <strong class="text-body font-monospace" id="receiptFoodTotal">฿0.00</strong>
            </div>

            <div class="receipt-item-row text-danger" id="receiptDiscountRow" style="display: none;">
                <span>🏷️ ส่วนลด (<span id="receiptDiscountLabel">0%</span>)</span>
                <strong class="font-monospace" id="receiptDiscountTotal">-฿0.00</strong>
            </div>

            <div class="receipt-item-row small text-muted ps-3" id="receiptNetFoodRow" style="display: none;">
                <span>ยอดอาหารสุทธิหลังหักส่วนลด</span>
                <span class="font-monospace" id="receiptNetFoodTotal">฿0.00</span>
            </div>

            <div class="receipt-item-row" id="receiptScRow" style="display: none;">
                <span class="text-muted">🛎️ Service Charge (<span id="receiptScPercent">0</span>%)</span>
                <strong class="text-body font-monospace" id="receiptScTotal">฿0.00</strong>
            </div>

            <div class="receipt-item-row" id="receiptVatRow" style="display: none;">
                <span class="text-muted">🏛️ ภาษีมูลค่าเพิ่ม VAT (<span id="receiptVatPercent">7</span>%)</span>
                <strong class="text-body font-monospace" id="receiptVatTotal">฿0.00</strong>
            </div>

            <div class="receipt-item-row" id="receiptExtraRow" style="display: none;">
                <span class="text-muted">🚗 ค่าใช้จ่ายเพิ่มเติม</span>
                <strong class="text-body font-monospace" id="receiptExtraTotal">฿0.00</strong>
            </div>

            <hr class="my-3">

            <div class="d-flex justify-content-between align-items-center">
                <span class="h5 fw-bold text-body mb-0">ยอดรวมทั้งสิ้น (Grand Total)</span>
                <span class="h3 fw-bold text-success font-monospace mb-0" id="receiptGrandTotal">฿0.00</span>
            </div>

            <div class="d-flex justify-content-between align-items-center mt-3 pt-3 border-top border-dashed small text-muted">
                <span>สถานะการชำระเงิน:</span>
                <span id="paymentProgressText" class="badge bg-success-subtle text-success border border-success-subtle rounded-pill">
                    0/0 คนชำระแล้ว
                </span>
            </div>
        </div>

        <!-- 2. Individual Breakdown Cards Header -->
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
            <h2 class="h5 fw-bold text-body mb-0 d-flex align-items-center gap-2">
                <i class="bi bi-people-fill text-primary"></i> สรุปยอดรายบุคคล (<span id="summaryMemberCount">0</span> คน)
            </h2>
            <span class="text-muted small">
                กดปุ่ม "สร้าง QR PromptPay" เพื่อสแกนจ่ายเงิน
            </span>
        </div>

        <!-- 3. Member Breakdown Cards Grid/List -->
        <div id="membersBreakdownContainer" class="row row-cols-1 row-cols-md-2 g-3">
            <!-- Individual member cards rendered here via JS -->
        </div>

    </div>
</div>

<!-- Page JavaScript Controller -->
<script>
    let currentParty = null;
    let calculationResult = null;

    document.addEventListener('DOMContentLoaded', () => {
        const urlParams = new URLSearchParams(window.location.search);
        const partyId = urlParams.get('id');

        if (!partyId) {
            showSummaryNotFound();
            return;
        }

        currentParty = StorageManager.getParty(partyId);
        if (!currentParty) {
            showSummaryNotFound();
            return;
        }

        initializeSummaryView();
    });

    function showSummaryNotFound() {
        document.getElementById('summaryNotFoundAlert').style.display = 'block';
        document.getElementById('summaryContent').style.display = 'none';
        document.getElementById('summaryPartyTitle').textContent = 'ไม่พบปาร์ตี้';
    }

    /**
     * Initialize summary view
     */
    function initializeSummaryView() {
        document.getElementById('summaryNotFoundAlert').style.display = 'none';
        document.getElementById('summaryContent').style.display = 'block';

        document.getElementById('summaryPartyTitle').textContent = `🧾 สรุปยอด: ${currentParty.name || 'ปาร์ตี้ไม่มีชื่อ'}`;
        document.getElementById('receiptPartyName').textContent = currentParty.name || 'ปาร์ตี้ไม่มีชื่อ';
        document.getElementById('editPartyLink').href = `party.php?id=${encodeURIComponent(currentParty.id)}`;

        const createdDate = currentParty.createdAt ? new Date(currentParty.createdAt).toLocaleDateString('th-TH', {
            year: 'numeric', month: 'long', day: 'numeric', hour: '2-digit', minute: '2-digit'
        }) : '';
        document.getElementById('receiptDateDisplay').textContent = createdDate;

        calculationResult = BillCalculator.calculateParty(currentParty);

        renderOverallReceipt();
        renderMemberBreakdowns();
    }

    /**
     * Render the overall receipt
     */
    function renderOverallReceipt() {
        const calc = calculationResult;

        document.getElementById('receiptMenuCount').textContent = calc.menuCount;
        document.getElementById('receiptFoodTotal').textContent = App.formatMoney(calc.foodTotalBaht);

        // Discount
        const discountRow = document.getElementById('receiptDiscountRow');
        const netFoodRow = document.getElementById('receiptNetFoodRow');
        if (calc.discountSatang > 0) {
            discountRow.style.display = 'flex';
            document.getElementById('receiptDiscountLabel').textContent = calc.discountType === 'percent' ? `${calc.discountValue}%` : 'ระบุจำนวน';
            document.getElementById('receiptDiscountTotal').textContent = `-${App.formatMoney(calc.discountBaht)}`;

            netFoodRow.style.display = 'flex';
            document.getElementById('receiptNetFoodTotal').textContent = App.formatMoney(calc.netFoodTotalBaht);
        } else {
            discountRow.style.display = 'none';
            netFoodRow.style.display = 'none';
        }

        // Service Charge
        const scRow = document.getElementById('receiptScRow');
        if (calc.serviceChargeSatang > 0) {
            scRow.style.display = 'flex';
            document.getElementById('receiptScPercent').textContent = calc.serviceChargePercent;
            document.getElementById('receiptScTotal').textContent = App.formatMoney(calc.serviceChargeBaht);
        } else {
            scRow.style.display = 'none';
        }

        // VAT
        const vatRow = document.getElementById('receiptVatRow');
        if (calc.vatSatang > 0) {
            vatRow.style.display = 'flex';
            document.getElementById('receiptVatPercent').textContent = calc.vatPercent;
            document.getElementById('receiptVatTotal').textContent = App.formatMoney(calc.vatBaht);
        } else {
            vatRow.style.display = 'none';
        }

        // Extra Charges
        const extraRow = document.getElementById('receiptExtraRow');
        if (calc.extraChargesSatang > 0) {
            extraRow.style.display = 'flex';
            document.getElementById('receiptExtraTotal').textContent = App.formatMoney(calc.extraChargesBaht);
        } else {
            extraRow.style.display = 'none';
        }

        // Grand Total
        document.getElementById('receiptGrandTotal').textContent = App.formatMoney(calc.grandTotalBaht);

        updatePaymentProgress();
    }

    /**
     * Update payment progress
     */
    function updatePaymentProgress() {
        const members = currentParty.members || [];
        const paidCount = members.filter(m => m.isPaid).length;
        document.getElementById('paymentProgressText').innerHTML = `
            <i class="bi bi-check2-circle me-1"></i> ${paidCount} / ${members.length} คนชำระแล้ว (${Math.round((paidCount / Math.max(1, members.length)) * 100)}%)
        `;
    }

    /**
     * Render individual member breakdowns
     */
    function renderMemberBreakdowns() {
        const container = document.getElementById('membersBreakdownContainer');
        const calc = calculationResult;
        const members = calc.members || [];

        document.getElementById('summaryMemberCount').textContent = members.length;
        container.innerHTML = '';

        if (members.length === 0) {
            container.innerHTML = '<div class="col-12 text-center text-muted p-4">ยังไม่มีสมาชิกในปาร์ตี้นี้</div>';
            return;
        }

        members.forEach(m => {
            const col = document.createElement('div');
            col.className = 'col';

            let itemsHtml = '';
            if (m.items && m.items.length > 0) {
                m.items.forEach(item => {
                    const eaterText = item.eaterCount > 1 ? ` (หาร ${item.eaterCount} คน)` : '';
                    itemsHtml += `
                        <li class="d-flex justify-content-between py-1 small text-muted border-bottom border-dashed">
                            <span>• ${App.escapeHtml(item.name)}${eaterText}</span>
                            <span class="font-monospace text-body">${App.formatMoney(item.shareBaht)}</span>
                        </li>
                    `;
                });
            } else {
                itemsHtml += `
                    <li class="d-flex justify-content-between py-1 small text-muted">
                        <span>(ไม่ได้กินอาหารในเมนู)</span>
                        <span class="font-monospace">฿0.00</span>
                    </li>
                `;
            }

            let adjustmentsHtml = '';
            if (m.discountSatang > 0) {
                adjustmentsHtml += `
                    <li class="d-flex justify-content-between py-1 small text-danger border-bottom border-dashed">
                        <span>• ส่วนลดตามสัดส่วน</span>
                        <span class="font-monospace">-${App.formatMoney(m.discountBaht)}</span>
                    </li>
                `;
            }
            if (m.serviceChargeSatang > 0) {
                adjustmentsHtml += `
                    <li class="d-flex justify-content-between py-1 small text-muted border-bottom border-dashed">
                        <span>• Service Charge</span>
                        <span class="font-monospace text-body">${App.formatMoney(m.serviceChargeBaht)}</span>
                    </li>
                `;
            }
            if (m.vatSatang > 0) {
                adjustmentsHtml += `
                    <li class="d-flex justify-content-between py-1 small text-muted border-bottom border-dashed">
                        <span>• VAT (${calc.vatPercent}%)</span>
                        <span class="font-monospace text-body">${App.formatMoney(m.vatBaht)}</span>
                    </li>
                `;
            }
            if (m.extraCharges && m.extraCharges.length > 0) {
                m.extraCharges.forEach(ec => {
                    adjustmentsHtml += `
                        <li class="d-flex justify-content-between py-1 small text-muted border-bottom border-dashed">
                            <span>• ${App.escapeHtml(ec.name)} (หาร ${ec.splitCount} คน)</span>
                            <span class="font-monospace text-body">${App.formatMoney(ec.shareBaht)}</span>
                        </li>
                    `;
                });
            }

            col.innerHTML = `
                <div class="card custom-card member-summary-card border p-3 h-100 ${m.isPaid ? 'is-paid-card' : ''}" id="memberCard_${m.id}">
                    <div class="d-flex justify-content-between align-items-start pb-2 mb-2 border-bottom">
                        <div>
                            <div class="d-flex align-items-center gap-2">
                                <h3 class="h6 fw-bold text-body mb-0">👤 ${App.escapeHtml(m.name)}</h3>
                                ${m.isPaid ? '<span class="badge bg-success rounded-pill small">✓ ชำระแล้ว</span>' : ''}
                            </div>
                            <div class="form-check form-switch mt-1">
                                <input class="form-check-input" type="checkbox" role="switch" id="paidSwitch_${m.id}" ${m.isPaid ? 'checked' : ''} onchange="toggleMemberPaidStatus('${m.id}', this.checked)">
                                <label class="form-check-label small text-muted" for="paidSwitch_${m.id}">ทำเครื่องหมายว่าชำระแล้ว</label>
                            </div>
                        </div>
                        <div class="text-end">
                            <div class="text-muted small" style="font-size: 0.75rem;">ยอดที่ต้องชำระ</div>
                            <div class="h4 fw-bold text-success font-monospace mb-0">${App.formatMoney(m.finalTotalBaht)}</div>
                        </div>
                    </div>

                    <div class="bg-body-tertiary p-3 rounded-3 mb-3 border flex-grow-1">
                        <div class="text-uppercase small fw-bold text-muted mb-2" style="font-size: 0.75rem;">รายการแจกแจงค่าใช้จ่าย:</div>
                        <ul class="list-unstyled mb-0">
                            ${itemsHtml}
                            ${adjustmentsHtml}
                        </ul>
                    </div>

                    <div class="d-flex justify-content-end gap-2 no-print">
                        <button type="button" class="btn btn-outline-secondary btn-sm rounded-pill" onclick="copyMemberSummary('${m.id}')">
                            <i class="bi bi-clipboard me-1"></i> คัดลอกยอด
                        </button>
                        <button type="button" class="btn btn-success btn-sm rounded-pill px-3 shadow-sm fw-semibold" onclick="openMemberPromptPay('${m.id}')">
                            <i class="bi bi-qr-code me-1"></i> สร้าง QR PromptPay
                        </button>
                    </div>
                </div>
            `;

            container.appendChild(col);
        });
    }

    /**
     * Toggle Paid Status
     */
    function toggleMemberPaidStatus(memberId, isPaid) {
        const member = (currentParty.members || []).find(m => m.id === memberId);
        if (member) {
            member.isPaid = isPaid;
            StorageManager.saveParty(currentParty);
            calculationResult = BillCalculator.calculateParty(currentParty);
            renderMemberBreakdowns();
            updatePaymentProgress();
            App.showToast(isPaid ? `บันทึกว่า "${member.name}" ชำระเงินแล้ว` : `ยกเลิกสถานะชำระเงินของ "${member.name}"`, 'info');
        }
    }

    /**
     * Open PromptPay QR Modal
     */
    function openMemberPromptPay(memberId) {
        const member = (calculationResult.members || []).find(m => m.id === memberId);
        if (!member) return;

        App.openPromptPayModal({
            promptPayNumber: currentParty.promptPayNumber,
            promptPayName: currentParty.promptPayName,
            amount: member.finalTotalBaht,
            memberName: member.name
        });
    }

    /**
     * Copy Single Member Summary
     */
    function copyMemberSummary(memberId) {
        const member = (calculationResult.members || []).find(m => m.id === memberId);
        if (!member) return;

        let text = `🍜 สรุปยอดของ ${member.name} (${currentParty.name})\n`;
        text += `--------------------------------\n`;
        if (member.items && member.items.length > 0) {
            member.items.forEach(i => {
                text += `• ${i.name}: ฿${i.shareBaht.toFixed(2)}\n`;
            });
        }
        if (member.discountSatang > 0) text += `• ส่วนลด: -฿${member.discountBaht.toFixed(2)}\n`;
        if (member.serviceChargeSatang > 0) text += `• Service Charge: ฿${member.serviceChargeBaht.toFixed(2)}\n`;
        if (member.vatSatang > 0) text += `• VAT: ฿${member.vatBaht.toFixed(2)}\n`;
        if (member.extraCharges && member.extraCharges.length > 0) {
            member.extraCharges.forEach(ec => {
                text += `• ${ec.name}: ฿${ec.shareBaht.toFixed(2)}\n`;
            });
        }
        text += `--------------------------------\n`;
        text += `💰 ยอดที่ต้องโอน: ฿${member.finalTotalBaht.toFixed(2)}\n`;

        const pp = currentParty.promptPayNumber || StorageManager.getSettings().defaultPromptPay;
        const ppName = currentParty.promptPayName || StorageManager.getSettings().defaultPromptPayName;
        if (pp) {
            text += `📲 PromptPay: ${pp} (${ppName || 'บัญชีพร้อมเพย์'})\n`;
        }

        navigator.clipboard.writeText(text).then(() => {
            App.showToast(`คัดลอกยอดของ "${member.name}" แล้ว`, 'success');
        }).catch(() => {
            App.showToast('ไม่สามารถคัดลอกได้', 'error');
        });
    }

    /**
     * Copy Full LINE Summary
     */
    function copyFullLineSummary() {
        const calc = calculationResult;
        let text = `🍜 สรุปบิล: ${calc.partyName}\n`;
        text += `📅 วันที่: ${new Date().toLocaleDateString('th-TH')}\n`;
        text += `--------------------------------\n`;
        text += `🍲 ค่าอาหารรวม: ฿${calc.foodTotalBaht.toFixed(2)}\n`;
        if (calc.discountSatang > 0) text += `🏷️ ส่วนลด: -฿${calc.discountBaht.toFixed(2)}\n`;
        if (calc.serviceChargeSatang > 0) text += `🛎️ Service Charge: ฿${calc.serviceChargeBaht.toFixed(2)}\n`;
        if (calc.vatSatang > 0) text += `🏛️ VAT: ฿${calc.vatBaht.toFixed(2)}\n`;
        if (calc.extraChargesSatang > 0) text += `🚗 ค่าใช้จ่ายอื่น: ฿${calc.extraChargesBaht.toFixed(2)}\n`;
        text += `💰 ยอดรวมทั้งสิ้น: ฿${calc.grandTotalBaht.toFixed(2)}\n`;
        text += `================================\n`;
        text += `สรุปยอดรายคน:\n`;

        (calc.members || []).forEach(m => {
            const status = m.isPaid ? ' (จ่ายแล้ว ✅)' : '';
            text += `• ${m.name}: ฿${m.finalTotalBaht.toFixed(2)}${status}\n`;
        });

        const pp = currentParty.promptPayNumber || StorageManager.getSettings().defaultPromptPay;
        const ppName = currentParty.promptPayName || StorageManager.getSettings().defaultPromptPayName;
        if (pp) {
            text += `--------------------------------\n`;
            text += `📲 PromptPay: ${pp}\n`;
            if (ppName) text += `ชื่อบัญชี: ${ppName}\n`;
        }
        text += `ขอบคุณครับ/ค่ะ 🙏`;

        navigator.clipboard.writeText(text).then(() => {
            App.showToast('คัดลอกข้อความสรุปสำหรับส่ง LINE เรียบร้อยแล้ว', 'success');
        }).catch(() => {
            App.showToast('ไม่สามารถคัดลอกข้อความได้', 'error');
        });
    }
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
