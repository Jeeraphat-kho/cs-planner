# ระบบหารค่าอาหารและคำนวณยอดชำระเงินแบบแบ่งรายคน (Bill Splitter / Party Payment)

เว็บแอปพลิเคชันสำหรับหารค่าอาหารในกลุ่มเพื่อนแบบละเอียดรายคน พัฒนาโดยใช้ **PHP** และ **Vanilla JavaScript** ไร้ฐานข้อมูล (**Zero Database / 100% Client-side Persistence**) คำนวณค่าใช้จ่ายแม่นยำระดับสตางค์ (Satang Precision) และสร้าง **Thai PromptPay EMVCo QR Code** พร้อมระบุยอดเงินเฉพาะบุคคลแบบออฟไลน์ 100% โดยไม่ต้องพึ่งพา External API ภายนอก

---

## 🌟 คุณสมบัติเด่น (Features)

1. **Zero Database & 100% Privacy**:
   - ข้อมูลปาร์ตี้, สมาชิก, เมนูอาหาร และหมายเลข PromptPay จะถูกจัดเก็บอยู่ใน `localStorage` ของเบราว์เซอร์ผู้ใช้เท่านั้น
   - ไม่มีการบันทึกข้อมูลส่วนตัวหรือยอดเงินลง Server
   - ไม่มีการส่งข้อมูลไปยัง API ภายนอก ปลอดภัย ไร้กังวลเรื่องข้อมูลรั่วไหล
2. **การคำนวณเงินระดับสตางค์ (Satang Precision)**:
   - แปลงยอดเงินเป็นจำนวนเต็มสตางค์ ($1 \text{ บาท} = 100 \text{ สตางค์}$) ก่อนคำนวณเพื่อตัดปัญหา Floating Point Rounding Error
   - ระบบเกลี่ยเศษสตางค์อย่างเป็นธรรม (Fair Remainder Balancing) กรณีหารไม่ลงตัว (เช่น $100 \div 3$)
   - **รับประกันผลรวม $100\%$**: $\sum \text{ยอดที่แต่ละคนต้องจ่าย} \equiv \text{ยอดรวมทั้งสิ้นของบิล}$ เสมอ ไม่มีเงินขาดหรือเกินแม้แต่สตางค์เดียว
3. **รองรับส่วนลด, Service Charge, VAT และค่าใช้จ่ายเพิ่มเติม**:
   - **ส่วนลด**: กำหนดได้ทั้งแบบจำนวนเงิน (บาท) หรือเปอร์เซ็นต์ (%) พร้อมกระจายส่วนลดตามสัดส่วนค่าอาหารที่แต่ละคนกินจริง
   - **Service Charge**: กำหนดเป็นเปอร์เซ็นต์ (%) และกระจายตามสัดส่วน
   - **ภาษีมูลค่าเพิ่ม (VAT)**: ค่าเริ่มต้น 7% (ปรับแต่งได้)
   - **ค่าใช้จ่ายเพิ่มเติม**: เช่น ค่าที่จอดรถ, ค่าถุง, ค่าเปิดโต๊ะ เลือกได้ว่าจะหารเท่าทุกคน หรือหารเฉพาะสมาชิกบางคน
4. **สร้าง PromptPay EMVCo QR Code ออฟไลน์**:
   - สร้าง QR Code ตามมาตรฐาน **EMVCo / BOT Thai PromptPay** ด้วย JavaScript ภายในเครื่อง
   - รองรับทั้งเบอร์โทรศัพท์ (10 หลัก), บัตรประชาชน (13 หลัก) หรือ e-Wallet (15 หลัก)
   - ระบุยอดเงินที่แต่ละคนต้องจ่ายลงใน QR Code อัตโนมัติ สแกนผ่านแอปธนาคารแล้วจ่ายได้ทันที
   - ปุ่มดาวน์โหลด QR Code เป็นรูปภาพ PNG และปุ่มคัดลอกเลขบัญชี
5. **แชร์ยอดเข้า LINE และพิมพ์บิล**:
   - ปุ่ม **"คัดลอกสรุปส่ง LINE"** จัดรูปแบบข้อความพร้อมแจกแจงรายคนและเลขพร้อมเพย์ สวยงามพร้อมส่งเข้ากลุ่มแชท
   - ปุ่มพิมพ์บิล หรือบันทึกเป็น PDF (Print Stylesheet สวยงาม)
   - ติ๊กสถานะ "ชำระเงินแล้ว / ยังไม่ชำระ" แบบ Real-time
6. **สำรองและกู้คืนข้อมูล (Backup / Restore)**:
   - Export ข้อมูลเป็นไฟล์ `bill-splitter-backup.json`
   - Import ไฟล์ข้อมูลพร้อมระบบตรวจสอบความถูกต้องของ JSON ป้องกันข้อมูลเสียหาย
7. **ดีไซน์ทันสมัย & Responsive**:
   - Mobile-First ออกแบบมาเพื่อการใช้งานบนมือถืออย่างลื่นไหล
   - รองรับ **Dark Mode** และ **Light Mode**

---

## 📋 ข้อกำหนดของระบบ (System Requirements)

- **PHP**: เวอร์ชัน 7.4.0 หรือใหม่กว่า (แนะนำ PHP 8.0, 8.1, 8.2 หรือ 8.3)
- **Web Server**: Apache, Nginx, LiteSpeed, IIS หรือ PHP Built-in Server
- **Web Browser**: Chrome, Safari, Firefox, Edge หรือเบราว์เซอร์บนมือถือที่รองรับ HTML5 และ `localStorage`

---

## 🚀 วิธีการติดตั้งและรันโปรเจกต์ (Installation & Running)

### 1. ใช้งานบน Localhost ด้วย MAMP / XAMPP / Laragon

1. คัดลอกโฟลเดอร์โปรเจกต์ไปวางไว้ใน Document Root ของ Web Server:
   - **MAMP (Windows/macOS)**: `C:\MAMP\htdocs\kla_project` หรือ `/Applications/MAMP/htdocs/kla_project`
   - **XAMPP (Windows)**: `C:\xampp\htdocs\kla_project`
   - **Laragon (Windows)**: `C:\laragon\www\kla_project`
2. เปิดเบราว์เซอร์แล้วเข้าไปที่:
   ```text
   http://localhost/kla_project/
   ```
   *(หรือพอร์ตที่ MAMP/XAMPP กำหนด เช่น `http://localhost:8888/kla_project/`)*

---

### 2. ใช้งานด้วย PHP Built-in Web Server (ไม่ต้องลงโปรแกรมเพิ่ม)

เปิด Terminal หรือ PowerShell แล้วเข้าไปที่โฟลเดอร์โปรเจกต์ จากนั้นรันคำสั่ง:

```bash
cd c:/MAMP/htdocs/kla_project
php -S localhost:8000
```

จากนั้นเปิดเบราว์เซอร์ไปที่:
```text
http://localhost:8000
```

---

### 3. อัปโหลดขึ้น Web Hosting (cPanel, DirectAdmin หรือ Apache/Nginx)

1. อัปโหลดไฟล์และโฟลเดอร์ทั้งหมดขึ้นไปยังโฟลเดอร์ `public_html/` หรือ sub-directory บน Hosting ของคุณผ่าน FTP หรือ File Manager
2. **ไม่จำเป็นต้องสร้างหรือตั้งค่าฐานข้อมูล Database ใดๆ ทั้งสิ้น**
3. ใช้งานผ่านโดเมนเนมของคุณได้ทันที เช่น `https://yourdomain.com/`

---

## 📂 โครงสร้างไฟล์ (Directory Structure)

```text
kla_project/
├── index.php                 # หน้าแรก: แสดงรายการปาร์ตี้, สถิติ, ปุ่มสร้างใหม่, Import/Export
├── party.php                 # หน้าจัดการปาร์ตี้: เพิ่ม/แก้ไขสมาชิก, เมนูอาหาร, ส่วนลด, VAT, ค่าใช้จ่ายอื่น
├── summary.php               # หน้าสรุปยอด: บิลรวม, รายการแจกแจงรายคน, สร้าง PromptPay QR, แชร์ LINE
├── settings.php              # หน้าตั้งค่า: หมายเลข PromptPay เริ่มต้น, ธีม, สำรองข้อมูล
│
├── assets/
│   ├── css/
│   │   └── style.css         # CSS หลัก: Mobile-first, Dark/Light theme, Modals, Cards, Print
│   └── js/
│       ├── qrcode.min.js     # Standalone Vanilla JS QR Code generator (ออฟไลน์ 100%)
│       ├── promptpay.js      # ตัวสร้าง EMVCo Thai PromptPay payload พร้อมคำนวณ CRC16-CCITT
│       ├── calculation.js    # คำนวณเงินระดับสตางค์ (Satang Precision & Fair Remainder Balancing)
│       ├── storage.js        # ตัวจัดการ localStorage CRUD, Backup Export และ JSON Import
│       └── app.js            # UI Controller: Modals, Toasts, Clipboard, Event bindings
│
├── includes/
│   ├── header.php            # ส่วนหัว HTML, Navigation bar, Theme switcher
│   ├── footer.php            # ส่วนท้าย HTML, Modals, Script includes
│   └── functions.php         # ฟังก์ชัน PHP (XSS escaping, Format money, Thai date)
│
├── composer.json             # Project metadata
└── README.md                 # เอกสารคู่มือการใช้งานภาษาไทยฉบับสมบูรณ์
```

---

## 📖 วิธีการใช้งาน (Step-by-Step Guide)

```text
[ 1. สร้างปาร์ตี้ ] ➡️ [ 2. เพิ่มสมาชิก ] ➡️ [ 3. เพิ่มเมนู & เลือกคนกิน ]
                                                       ⬇️
[ 6. สแกน QR / แชร์ LINE ] ⬅️ [ 5. สรุปยอดรายคน ] ⬅️ [ 4. ใส่ส่วนลด / SC / VAT ]
```

### ขั้นตอนที่ 1: สร้างปาร์ตี้
1. ในหน้าแรก (`index.php`) กดปุ่ม **"➕ สร้างปาร์ตี้ใหม่"**
2. กรอกชื่อปาร์ตี้ เช่น *"หมูกระทะกับแก๊งเพื่อน"* แล้วกดยืนยัน ระบบจะพาไปยังหน้าจัดการปาร์ตี้ทันที

### ขั้นตอนที่ 2: เพิ่มสมาชิก
1. ในหน้าจัดการปาร์ตี้ พิมพ์ชื่อเพื่อนในช่องด้านล่าง แล้วกด **"➕ เพิ่มสมาชิก"**
2. เพิ่มสมาชิกให้ครบทุกคนที่ไปกินด้วยกัน (สามารถแก้ไขชื่อหรือลบได้ตลอดเวลา)

### ขั้นตอนที่ 3: เพิ่มรายการอาหารและเครื่องดื่ม
1. กดปุ่ม **"➕ เพิ่มเมนูอาหาร"**
2. กรอกชื่ออาหาร, ราคาต่อหน่วย, จำนวน
3. ติ๊กเลือกสมาชิกที่กินเมนูนี้ (มีปุ่ม *"เลือกทุกคน"* และ *"ล้างทั้งหมด"* เพื่อความรวดเร็ว)
4. กดบันทึกเมนู (ระบบจะคำนวณยอดรวมและเฉลี่ยราคาต่อคนให้อัตโนมัติ)

### ขั้นตอนที่ 4: ใส่ส่วนลด, Service Charge, VAT และค่าใช้จ่ายอื่นๆ
1. หากมีส่วนลด ให้กรอกจำนวนเงิน หรือเลือกเป็นเปอร์เซ็นต์
2. หากร้านคิด Service Charge หรือ VAT สามารถระบุเปอร์เซ็นต์ได้
3. หากมีค่าใช้จ่ายเพิ่มเติม เช่น ค่าที่จอดรถ, ค่าถุง สามารถกด **"➕ เพิ่มค่าใช้จ่ายอื่น"** และเลือกว่าจะหารทุกคนหรือเลือกเฉพาะบางคน

### ขั้นตอนที่ 5: ดูสรุปยอดและสร้าง QR Code
1. กดปุ่ม **"🧾 สรุปยอดและสร้าง QR →"**
2. ระบบจะแสดงใบเสร็จภาพรวมบิล และการ์ดแจกแจงรายการค่าใช้จ่ายของสมาชิกแต่ละคนอย่างละเอียด
3. กดปุ่ม **"📱 สร้าง QR PromptPay"** ของสมาชิกคนใดก็ได้ เพื่อเปิดหน้าต่าง QR Code ที่ระบุยอดเงินของคนนั้นอย่างแม่นยำ
4. ผู้รับเงินสามารถกดปุ่ม **"💾 ดาวน์โหลด QR"** หรือกด **"📱 คัดลอกสรุปส่ง LINE"** เพื่อส่งยอดให้เพื่อนๆ ในกลุ่มแชทได้ทันที

---

## 🧮 หลักการคำนวณและความแม่นยำระดับสตางค์ (Satang Precision)

ระบบแปลงจำนวนเงินทั้งหมดเป็นจำนวนเต็มสตางค์ ($1 \text{ บาท} = 100 \text{ สตางค์}$):

1. **การคำนวณเมนูอาหาร**:
   $$\text{MenuTotalSatang} = \text{UnitPriceSatang} \times \text{Quantity}$$
   $$\text{PerPersonBase} = \lfloor \text{MenuTotalSatang} / N \rfloor$$
   $$\text{Remainder} = \text{MenuTotalSatang} \pmod N$$
   เศษสตางค์ที่เหลือจะถูกกระจายให้สมาชิก $N$ คนแรกคนละ 1 สตางค์
2. **การกระจายส่วนลด**:
   ส่วนลดจะถูกกระจายตามสัดส่วนค่าอาหารที่สมาชิกแต่ละคนกินจริง:
   $$\text{DiscountShare}_i = \text{TotalDiscountSatang} \times \frac{\text{FoodSubtotal}_i}{\text{TotalFoodSubtotal}}$$
3. **Service Charge & VAT**:
   คำนวณและกระจายตามสัดส่วนค่าอาหารหลังหักส่วนลดอย่างถูกต้อง
4. **Invariant Guarantee**:
   $$\sum_{i=1}^{M} \text{MemberFinalAmount}_i \equiv \text{BillGrandTotal}$$
   การันตีว่าผลรวมยอดจ่ายของทุกคนจะเท่ากับยอดรวมทั้งสิ้นของบิลอย่างสมบูรณ์แบบ $100\%$

---

## 💾 วิธีสำรองและกู้คืนข้อมูล (Backup & Restore)

- **สำรองข้อมูล (Export)**: กดปุ่ม **"📤 สำรองข้อมูล (Export)"** ในหน้าแรกหรือหน้าตั้งค่า ระบบจะดาวน์โหลดไฟล์ `bill-splitter-backup-YYYY-MM-DD.json`
- **กู้คืนข้อมูล (Import)**: กดปุ่ม **"📥 นำเข้าข้อมูล (Import)"** แล้วเลือกไฟล์ JSON ข้อมูลจะถูกนำเข้าและตรวจสอบความถูกต้องทันที

---

## 🔒 ความปลอดภัย (Security)

- ป้องกัน XSS ด้วยการ Escape Output ทั้งหมดผ่าน `htmlspecialchars()` ใน PHP และ `textContent` ใน JavaScript
- ไม่มีการส่งข้อมูลส่วนบุคคล, เบอร์โทรศัพท์ หรือประวัติการใช้งานไปยัง External API ใดๆ
- รองรับการทำงานแบบ Offline หลังจากโหลดหน้าเว็บแล้ว
