        </div><!-- /.container -->
    </main><!-- /main -->

    <!-- Modern Site Footer -->
    <footer class="site-footer-custom py-4 border-top mt-auto text-center text-muted">
        <div class="container">
            <div class="row align-items-center gy-2">
                <div class="col-md-6 text-md-start">
                    <span class="fw-bold text-body">🍜 Bill Splitter</span> — ระบบหารค่าอาหารและคำนวณยอดชำระเงินรายคน
                </div>
                <div class="col-md-6 text-md-end small">
                    <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill me-2">
                        <i class="bi bi-shield-check"></i> Zero Database
                    </span>
                    <span class="badge bg-primary-subtle text-primary border border-primary-subtle rounded-pill">
                        <i class="bi bi-qr-code"></i> PromptPay EMVCo
                    </span>
                </div>
            </div>
        </div>
    </footer>

    <!-- Toast Notifications Container -->
    <div class="toast-container position-fixed bottom-0 end-0 p-3" id="toastContainer" style="z-index: 1090;"></div>

    <!-- Confirmation Modal (Bootstrap 5 Modal) -->
    <div class="modal fade" id="confirmModal" tabindex="-1" aria-labelledby="confirmModalTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content shadow-lg border-0 rounded-4">
                <div class="modal-header border-bottom-0 pb-0">
                    <h5 class="modal-title fw-bold" id="confirmModalTitle">
                        <i class="bi bi-exclamation-triangle-fill text-warning me-2"></i>ยืนยันการทำรายการ
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body py-3">
                    <p id="confirmModalMessage" class="text-secondary mb-0">คุณแน่ใจหรือไม่ว่าต้องการดำเนินการนี้?</p>
                </div>
                <div class="modal-footer border-top-0 pt-0">
                    <button type="button" class="btn btn-light rounded-pill px-3" data-bs-dismiss="modal">ยกเลิก</button>
                    <button type="button" class="btn btn-danger rounded-pill px-4 shadow-sm" id="confirmModalActionBtn">ยืนยัน</button>
                </div>
            </div>
        </div>
    </div>

    <!-- PromptPay QR Code Modal (Bootstrap 5 Modal) -->
    <div class="modal fade" id="promptPayModal" tabindex="-1" aria-labelledby="promptPayModalTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content shadow-lg border-0 rounded-4 overflow-hidden">
                <div class="modal-header bg-primary text-white border-0 py-3">
                    <h5 class="modal-title fw-bold d-flex align-items-center gap-2" id="promptPayModalTitle">
                        <i class="bi bi-qr-code-scan"></i> PromptPay QR Code
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body text-center p-4 bg-body-tertiary">
                    <div class="promptpay-badge-wrapper mb-3">
                        <span class="promptpay-header-badge">
                            <i class="bi bi-bank me-1"></i> THAI QR PAYMENT • PROMPTPAY
                        </span>
                    </div>
                    
                    <div class="qr-canvas-wrapper shadow-sm rounded-4 p-3 bg-white d-inline-block mb-3 border">
                        <div id="qrCodeContainer">
                            <!-- QR Canvas Injected Here -->
                        </div>
                    </div>
                    
                    <div class="fw-semibold text-body mb-1" id="qrReceiverName">ชื่อผู้รับ: -</div>
                    <div class="font-monospace fw-bold text-muted mb-2 fs-5" id="qrAccountDisplay">08X-XXX-XXXX</div>
                    <div class="display-6 fw-bold text-success mb-2" id="qrAmountDisplay">฿0.00</div>
                    
                    <div class="alert alert-light border rounded-3 p-2 small text-muted mb-0">
                        <i class="bi bi-info-circle me-1"></i> สแกนผ่านแอปธนาคารใดก็ได้ ยอดเงินจะถูกระบุอัตโนมัติ
                    </div>
                </div>
                <div class="modal-footer d-flex justify-content-between bg-body border-top py-3">
                    <button type="button" class="btn btn-outline-secondary rounded-pill btn-sm px-3" onclick="App.copyPromptPayDetails()">
                        <i class="bi bi-clipboard me-1"></i> คัดลอกเลขบัญชี
                    </button>
                    <div class="d-flex gap-2">
                        <button type="button" class="btn btn-success rounded-pill btn-sm px-3 shadow-sm" onclick="App.downloadQRCode()">
                            <i class="bi bi-download me-1"></i> ดาวน์โหลด QR
                        </button>
                        <button type="button" class="btn btn-secondary rounded-pill btn-sm px-3" data-bs-dismiss="modal">
                            ปิด
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap 5.3.3 JavaScript Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Core Standalone JavaScript Modules (100% Offline Capable) -->
    <script src="assets/js/qrcode.min.js?v=<?= e($appMeta['version']); ?>"></script>
    <script src="assets/js/promptpay.js?v=<?= e($appMeta['version']); ?>"></script>
    <script src="assets/js/calculation.js?v=<?= e($appMeta['version']); ?>"></script>
    <script src="assets/js/storage.js?v=<?= e($appMeta['version']); ?>"></script>
    <script src="assets/js/app.js?v=<?= e($appMeta['version']); ?>"></script>
</body>
</html>
