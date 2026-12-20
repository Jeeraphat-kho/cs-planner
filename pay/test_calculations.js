/**
 * Comprehensive Mathematical & Logic Test Suite for Bill Splitter
 */

const BillCalculator = require('./assets/js/calculation.js');
const PromptPay = require('./assets/js/promptpay.js');

let passed = 0;
let failed = 0;

function assert(condition, message) {
    if (condition) {
        console.log(`✅ PASS: ${message}`);
        passed++;
    } else {
        console.error(`❌ FAIL: ${message}`);
        failed++;
    }
}

console.log('====================================================');
console.log('🧪 1. Testing Menu Items & Equal Split');
console.log('====================================================');

// Scenario 1: หมูกระทะ 300 (A,B,C) + โค้ก 20x3=60 (A,B)
const party1 = {
    id: 'p1',
    name: 'กินข้าวกับเพื่อน',
    members: [
        { id: 'm1', name: 'A' },
        { id: 'm2', name: 'B' },
        { id: 'm3', name: 'C' }
    ],
    menus: [
        { id: 'menu1', name: 'หมูกระทะ', price: 300, quantity: 1, eaters: ['m1', 'm2', 'm3'] },
        { id: 'menu2', name: 'โค้ก', price: 20, quantity: 3, eaters: ['m1', 'm2'] }
    ],
    discount: 0,
    serviceCharge: 0,
    vat: 0,
    extraCharges: []
};

const res1 = BillCalculator.calculateParty(party1);
assert(res1.foodTotalBaht === 360, `Total food should be 360 THB (got ${res1.foodTotalBaht})`);
assert(res1.grandTotalBaht === 360, `Grand total should be 360 THB (got ${res1.grandTotalBaht})`);

const mA1 = res1.members.find(m => m.id === 'm1');
const mB1 = res1.members.find(m => m.id === 'm2');
const mC1 = res1.members.find(m => m.id === 'm3');

assert(mA1.finalTotalBaht === 130, `A should pay 130 THB (got ${mA1.finalTotalBaht})`);
assert(mB1.finalTotalBaht === 130, `B should pay 130 THB (got ${mB1.finalTotalBaht})`);
assert(mC1.finalTotalBaht === 100, `C should pay 100 THB (got ${mC1.finalTotalBaht})`);

const sum1 = mA1.finalTotalBaht + mB1.finalTotalBaht + mC1.finalTotalBaht;
assert(sum1 === 360, `Sum of individual shares (${sum1}) equals Grand Total (360)`);

console.log('\n====================================================');
console.log('🧪 2. Testing Satang Remainder Balancing (100 / 3)');
console.log('====================================================');

const party2 = {
    id: 'p2',
    name: 'หาร 100 บาท 3 คน',
    members: [
        { id: 'm1', name: 'A' },
        { id: 'm2', name: 'B' },
        { id: 'm3', name: 'C' }
    ],
    menus: [
        { id: 'menu1', name: 'อาหารจานเดียว', price: 100, quantity: 1, eaters: ['m1', 'm2', 'm3'] }
    ],
    discount: 0,
    serviceCharge: 0,
    vat: 0,
    extraCharges: []
};

const res2 = BillCalculator.calculateParty(party2);
const mA2 = res2.members.find(m => m.id === 'm1');
const mB2 = res2.members.find(m => m.id === 'm2');
const mC2 = res2.members.find(m => m.id === 'm3');

assert(mA2.finalTotalBaht === 33.34, `A gets first satang: 33.34 THB (got ${mA2.finalTotalBaht})`);
assert(mB2.finalTotalBaht === 33.33, `B gets 33.33 THB (got ${mB2.finalTotalBaht})`);
assert(mC2.finalTotalBaht === 33.33, `C gets 33.33 THB (got ${mC2.finalTotalBaht})`);

const sum2 = Number((mA2.finalTotalBaht + mB2.finalTotalBaht + mC2.finalTotalBaht).toFixed(2));
assert(sum2 === 100.00, `Sum of individual shares (${sum2}) equals exactly 100.00 THB`);

console.log('\n====================================================');
console.log('🧪 3. Testing Full Combination (Discount 10% + SC 10% + VAT 7% + Extra 50 THB)');
console.log('====================================================');

// Food = 1000 THB (A=500, B=300, C=200)
// Discount 10% = 100 THB -> Net Food = 900 THB
// SC 10% = 90 THB
// VAT 7% on (900 + 90 = 990) = 69.30 THB
// Extra Parking = 50 THB
// Total Bill = 900 + 90 + 69.30 + 50 = 1,109.30 THB
const party3 = {
    id: 'p3',
    name: 'ปาร์ตี้รวมทุกอย่าง',
    members: [
        { id: 'm1', name: 'A' },
        { id: 'm2', name: 'B' },
        { id: 'm3', name: 'C' }
    ],
    menus: [
        { id: 'menu1', name: 'เมนูแพง A', price: 500, quantity: 1, eaters: ['m1'] },
        { id: 'menu2', name: 'เมนูปานกลาง B', price: 300, quantity: 1, eaters: ['m2'] },
        { id: 'menu3', name: 'เมนูเบา C', price: 200, quantity: 1, eaters: ['m3'] }
    ],
    discount: 10,
    discountType: 'percent',
    serviceCharge: 10,
    scBase: 'net',
    vat: 7,
    vatBase: 'after_discount_sc',
    extraCharges: [
        { id: 'ec1', name: 'ค่าที่จอดรถ', amount: 50, splitType: 'all' }
    ]
};

const res3 = BillCalculator.calculateParty(party3);
assert(res3.foodTotalBaht === 1000, `Food Total is 1000 THB (got ${res3.foodTotalBaht})`);
assert(res3.discountBaht === 100, `Discount is 100 THB (got ${res3.discountBaht})`);
assert(res3.netFoodTotalBaht === 900, `Net Food Total is 900 THB (got ${res3.netFoodTotalBaht})`);
assert(res3.serviceChargeBaht === 90, `Service charge is 90 THB (got ${res3.serviceChargeBaht})`);
assert(res3.vatBaht === 69.30, `VAT is 69.30 THB (got ${res3.vatBaht})`);
assert(res3.extraChargesBaht === 50, `Extra charges is 50 THB (got ${res3.extraChargesBaht})`);
assert(res3.grandTotalBaht === 1109.30, `Grand Total is 1109.30 THB (got ${res3.grandTotalBaht})`);

const mA3 = res3.members.find(m => m.id === 'm1');
const mB3 = res3.members.find(m => m.id === 'm2');
const mC3 = res3.members.find(m => m.id === 'm3');

console.log(`- Member A (50% food): Total = ฿${mA3.finalTotalBaht}`);
console.log(`- Member B (30% food): Total = ฿${mB3.finalTotalBaht}`);
console.log(`- Member C (20% food): Total = ฿${mC3.finalTotalBaht}`);

const sum3 = Number((mA3.finalTotalBaht + mB3.finalTotalBaht + mC3.finalTotalBaht).toFixed(2));
assert(sum3 === 1109.30, `Sum of individual shares (${sum3}) equals Grand Total (1109.30) to the exact satang`);

console.log('\n====================================================');
console.log('🧪 4. Testing PromptPay EMVCo Payload Generation');
console.log('====================================================');

// Test 1: Mobile 0812345678 with amount 141.24
const payload1 = PromptPay.generatePayload('0812345678', 141.24);
console.log('PromptPay Mobile Payload:', payload1);
assert(payload1.startsWith('000201010212'), 'Starts with Tag 00 and dynamic Tag 01 (12)');
assert(payload1.includes('0016A000000677010111'), 'Contains PromptPay AID');
assert(payload1.includes('01130066812345678'), 'Contains formatted mobile 0066812345678');
assert(payload1.includes('5303764'), 'Contains Currency THB (764)');
assert(payload1.includes('5406141.24'), 'Contains Amount 141.24');
assert(payload1.includes('5802TH'), 'Contains Country Code TH');

// Test CRC16 correctness
const dataPart1 = payload1.slice(0, -4);
const crcPart1 = payload1.slice(-4);
assert(PromptPay.crc16(dataPart1) === crcPart1, `CRC16 matches (${crcPart1})`);

// Test 2: National ID 1234567890123 with amount 203.50
const payload2 = PromptPay.generatePayload('1234567890123', 203.50);
console.log('PromptPay National ID Payload:', payload2);
assert(payload2.includes('02131234567890123'), 'Contains National ID');
assert(payload2.includes('5406203.50'), 'Contains Amount 203.50');
const dataPart2 = payload2.slice(0, -4);
const crcPart2 = payload2.slice(-4);
assert(PromptPay.crc16(dataPart2) === crcPart2, `CRC16 matches (${crcPart2})`);

console.log('\n====================================================');
console.log(`📊 TEST RESULTS: ${passed} Passed, ${failed} Failed`);
console.log('====================================================');

if (failed > 0) {
    process.exit(1);
}
