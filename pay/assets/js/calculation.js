/**
 * @fileoverview High-Precision Financial Calculation Engine for Bill Splitter
 * Uses Integer Satang Precision (1 THB = 100 Satangs) to avoid Floating Point rounding issues.
 * Guarantees that the sum of individual shares ALWAYS equals the bill grand total.
 */

const BillCalculator = (() => {
    'use strict';

    /**
     * Convert THB float/string to integer Satangs
     * @param {number|string} baht
     * @returns {number} Integer satangs
     */
    function toSatang(baht) {
        if (baht === null || baht === undefined || isNaN(Number(baht))) return 0;
        // Round to nearest integer after multiplying by 100
        return Math.round(Number(baht) * 100);
    }

    /**
     * Convert integer Satangs to THB float
     * @param {number} satang
     * @returns {number} THB (float)
     */
    function toBaht(satang) {
        return Number((Number(satang || 0) / 100).toFixed(2));
    }

    /**
     * Distribute an integer amount of satangs among N recipients with fair remainder handling
     * @param {number} totalSatang
     * @param {number} recipientCount
     * @returns {number[]} Array of satang amounts for each recipient
     */
    function splitSatangEqually(totalSatang, recipientCount) {
        if (recipientCount <= 0 || totalSatang === 0) return [];
        const base = Math.floor(totalSatang / recipientCount);
        const remainder = totalSatang % recipientCount; // e.g. 100 satangs / 3 = 33 base, 1 remainder

        const shares = [];
        for (let i = 0; i < recipientCount; i++) {
            // First 'remainder' members get +1 satang
            shares.push(base + (i < remainder ? 1 : 0));
        }
        return shares;
    }

    /**
     * Distribute an integer total proportionally based on weights with exact sum balancing
     * @param {number} totalSatang
     * @param {number[]} weights Array of positive integer weights (e.g. member subtotal in satang)
     * @returns {number[]} Array of satang allocations that exactly sum to totalSatang
     */
    function distributeProportionally(totalSatang, weights) {
        const totalWeight = weights.reduce((sum, w) => sum + w, 0);
        if (totalWeight === 0 || totalSatang === 0) {
            return weights.map(() => 0);
        }

        // Calculate raw allocations and keep track of fractional parts for remainder sorting
        const rawAllocations = weights.map((w, index) => {
            const exact = (totalSatang * w) / totalWeight;
            const floorVal = Math.floor(exact);
            return {
                index,
                floorVal,
                fraction: exact - floorVal,
                weight: w
            };
        });

        let allocatedSum = rawAllocations.reduce((sum, item) => sum + item.floorVal, 0);
        let remainder = totalSatang - allocatedSum;

        // Sort by fractional part descending so largest fractions get +1 satang first
        const sorted = [...rawAllocations].sort((a, b) => b.fraction - a.fraction);

        for (let i = 0; i < remainder; i++) {
            sorted[i % sorted.length].floorVal += 1;
        }

        const result = new Array(weights.length);
        for (const item of sorted) {
            result[item.index] = item.floorVal;
        }

        return result;
    }

    /**
     * Calculate party bill breakdown
     * @param {Object} party Party data object
     * @returns {Object} Complete calculation summary
     */
    function calculateParty(party) {
        const members = party.members || [];
        const menus = party.menus || [];
        const extraCharges = party.extraCharges || [];

        // 1. Initialize per-member tracking
        const memberMap = {};
        for (const m of members) {
            memberMap[m.id] = {
                id: m.id,
                name: m.name,
                isPaid: !!m.isPaid,
                items: [],            // List of { menuId, name, unitPrice, qty, total, eaterCount, shareSatang, shareBaht }
                foodSubtotalSatang: 0,
                discountSatang: 0,
                netFoodSatang: 0,
                serviceChargeSatang: 0,
                vatSatang: 0,
                extraCharges: [],     // List of { name, shareSatang, shareBaht }
                extraChargesSatang: 0,
                finalTotalSatang: 0
            };
        }

        // 2. Calculate menu item totals and per-eater split
        let totalFoodSatang = 0;
        const processedMenus = [];

        for (const menu of menus) {
            const unitPriceSatang = toSatang(menu.price);
            const qty = Math.max(1, parseInt(menu.quantity || 1, 10));
            const menuTotalSatang = unitPriceSatang * qty;
            totalFoodSatang += menuTotalSatang;

            // Filter valid eaters who are active members of this party
            const eaterIds = (menu.eaters || []).filter(id => memberMap[id]);
            const eaterCount = eaterIds.length;

            const eaterSharesSatang = eaterCount > 0 ? splitSatangEqually(menuTotalSatang, eaterCount) : [];

            // Assign shares to eaters
            eaterIds.forEach((eaterId, idx) => {
                const shareSatang = eaterSharesSatang[idx];
                memberMap[eaterId].foodSubtotalSatang += shareSatang;
                memberMap[eaterId].items.push({
                    menuId: menu.id,
                    name: menu.name,
                    price: menu.price,
                    quantity: qty,
                    totalSatang: menuTotalSatang,
                    totalBaht: toBaht(menuTotalSatang),
                    eaterCount: eaterCount,
                    shareSatang: shareSatang,
                    shareBaht: toBaht(shareSatang)
                });
            });

            processedMenus.push({
                id: menu.id,
                name: menu.name,
                price: menu.price,
                quantity: qty,
                totalSatang: menuTotalSatang,
                totalBaht: toBaht(menuTotalSatang),
                eaters: eaterIds,
                eaterCount: eaterCount,
                hasEaters: eaterCount > 0
            });
        }

        // 3. Calculate Discount
        const discountType = party.discountType || 'fixed'; // 'fixed' (THB) or 'percent' (%)
        const discountVal = Number(party.discount || 0);
        let totalDiscountSatang = 0;

        if (discountVal > 0 && totalFoodSatang > 0) {
            if (discountType === 'percent') {
                totalDiscountSatang = Math.round((totalFoodSatang * discountVal) / 100);
            } else {
                totalDiscountSatang = toSatang(discountVal);
            }
            // Discount cannot exceed total food cost
            totalDiscountSatang = Math.min(totalDiscountSatang, totalFoodSatang);
        }

        // Distribute discount proportionally based on each member's foodSubtotalSatang
        const memberList = members.map(m => memberMap[m.id]);
        const foodWeights = memberList.map(m => m.foodSubtotalSatang);
        const memberDiscountShares = distributeProportionally(totalDiscountSatang, foodWeights);

        memberList.forEach((m, idx) => {
            m.discountSatang = memberDiscountShares[idx];
            m.netFoodSatang = m.foodSubtotalSatang - m.discountSatang;
        });

        const netFoodTotalSatang = totalFoodSatang - totalDiscountSatang;

        // 4. Calculate Service Charge (SC)
        const scPercent = Number(party.serviceCharge || 0);
        let totalServiceChargeSatang = 0;

        if (scPercent > 0 && totalFoodSatang > 0) {
            // In TH restaurant standard, SC is calculated on (FoodSubtotal - Discount) or FoodSubtotal.
            // Using netFoodTotalSatang (standard after discount) ensures no double-taxing on discounts.
            const scBaseSatang = (party.scBase === 'subtotal') ? totalFoodSatang : netFoodTotalSatang;
            totalServiceChargeSatang = Math.round((scBaseSatang * scPercent) / 100);
        }

        // Distribute SC proportionally to member net food shares
        const scWeights = memberList.map(m => (party.scBase === 'subtotal' ? m.foodSubtotalSatang : m.netFoodSatang));
        const memberScShares = distributeProportionally(totalServiceChargeSatang, scWeights);

        memberList.forEach((m, idx) => {
            m.serviceChargeSatang = memberScShares[idx];
        });

        // 5. Calculate VAT
        const vatPercent = party.vat !== undefined && party.vat !== null && party.vat !== '' ? Number(party.vat) : 7;
        let totalVatSatang = 0;

        // Base for VAT: Default is (Net Food + Service Charge)
        const vatBaseType = party.vatBase || 'after_discount_sc';
        let totalVatBaseSatang = 0;

        if (vatPercent > 0) {
            if (vatBaseType === 'subtotal') {
                totalVatBaseSatang = totalFoodSatang;
            } else {
                // 'after_discount_sc': Net food + Service charge
                totalVatBaseSatang = netFoodTotalSatang + totalServiceChargeSatang;
            }
            totalVatSatang = Math.round((totalVatBaseSatang * vatPercent) / 100);
        }

        // Distribute VAT proportionally
        const vatWeights = memberList.map(m => {
            if (vatBaseType === 'subtotal') {
                return m.foodSubtotalSatang;
            }
            return m.netFoodSatang + m.serviceChargeSatang;
        });

        const memberVatShares = distributeProportionally(totalVatSatang, vatWeights);

        memberList.forEach((m, idx) => {
            m.vatSatang = memberVatShares[idx];
        });

        // 6. Calculate Extra Charges (e.g. Parking, Bag fee, Corkage)
        let totalExtraChargesSatang = 0;
        const processedExtraCharges = [];

        for (const ec of extraCharges) {
            const amountSatang = toSatang(ec.amount);
            if (amountSatang <= 0) continue;
            totalExtraChargesSatang += amountSatang;

            let targetMemberIds = [];
            if (ec.splitType === 'selected') {
                targetMemberIds = (ec.members || []).filter(id => memberMap[id]);
            } else {
                // Split among all party members
                targetMemberIds = members.map(m => m.id);
            }

            const ecCount = targetMemberIds.length;
            const ecSharesSatang = ecCount > 0 ? splitSatangEqually(amountSatang, ecCount) : [];

            targetMemberIds.forEach((mId, idx) => {
                const shareSatang = ecSharesSatang[idx];
                memberMap[mId].extraChargesSatang += shareSatang;
                memberMap[mId].extraCharges.push({
                    id: ec.id,
                    name: ec.name || 'ค่าใช้จ่ายเพิ่มเติม',
                    amountSatang: amountSatang,
                    amountBaht: toBaht(amountSatang),
                    shareSatang: shareSatang,
                    shareBaht: toBaht(shareSatang),
                    splitCount: ecCount
                });
            });

            processedExtraCharges.push({
                id: ec.id,
                name: ec.name || 'ค่าใช้จ่ายเพิ่มเติม',
                amountSatang: amountSatang,
                amountBaht: toBaht(amountSatang),
                splitType: ec.splitType || 'all',
                members: targetMemberIds,
                count: ecCount
            });
        }

        // 7. Compute Final Totals per member and Grand Total
        let calculatedGrandTotalSatang = 0;

        memberList.forEach(m => {
            m.finalTotalSatang = m.netFoodSatang + m.serviceChargeSatang + m.vatSatang + m.extraChargesSatang;
            m.foodSubtotalBaht = toBaht(m.foodSubtotalSatang);
            m.discountBaht = toBaht(m.discountSatang);
            m.netFoodBaht = toBaht(m.netFoodSatang);
            m.serviceChargeBaht = toBaht(m.serviceChargeSatang);
            m.vatBaht = toBaht(m.vatSatang);
            m.extraChargesBaht = toBaht(m.extraChargesSatang);
            m.finalTotalBaht = toBaht(m.finalTotalSatang);

            calculatedGrandTotalSatang += m.finalTotalSatang;
        });

        const billGrandTotalSatang = netFoodTotalSatang + totalServiceChargeSatang + totalVatSatang + totalExtraChargesSatang;

        // Verify mathematical invariant
        const diffSatang = calculatedGrandTotalSatang - billGrandTotalSatang;
        if (diffSatang !== 0 && memberList.length > 0) {
            // Adjust any 1-satang floating difference to the highest payer
            const sortedByTotal = [...memberList].sort((a, b) => b.finalTotalSatang - a.finalTotalSatang);
            sortedByTotal[0].finalTotalSatang -= diffSatang;
            sortedByTotal[0].finalTotalBaht = toBaht(sortedByTotal[0].finalTotalSatang);
            calculatedGrandTotalSatang = billGrandTotalSatang;
        }

        return {
            partyId: party.id,
            partyName: party.name || 'ปาร์ตี้ไม่มีชื่อ',
            promptPayNumber: party.promptPayNumber || '',
            promptPayName: party.promptPayName || '',
            memberCount: members.length,
            menuCount: menus.length,
            // Overall Totals (in Satang & Baht)
            foodTotalSatang: totalFoodSatang,
            foodTotalBaht: toBaht(totalFoodSatang),
            discountSatang: totalDiscountSatang,
            discountBaht: toBaht(totalDiscountSatang),
            discountType: discountType,
            discountValue: discountVal,
            netFoodTotalSatang: netFoodTotalSatang,
            netFoodTotalBaht: toBaht(netFoodTotalSatang),
            serviceChargePercent: scPercent,
            serviceChargeSatang: totalServiceChargeSatang,
            serviceChargeBaht: toBaht(totalServiceChargeSatang),
            vatPercent: vatPercent,
            vatBase: vatBaseType,
            vatSatang: totalVatSatang,
            vatBaht: toBaht(totalVatSatang),
            extraChargesSatang: totalExtraChargesSatang,
            extraChargesBaht: toBaht(totalExtraChargesSatang),
            grandTotalSatang: billGrandTotalSatang,
            grandTotalBaht: toBaht(billGrandTotalSatang),
            // Detailed collections
            members: memberList,
            menus: processedMenus,
            extraCharges: processedExtraCharges
        };
    }

    return {
        toSatang,
        toBaht,
        splitSatangEqually,
        distributeProportionally,
        calculateParty
    };
})();

// Export for Node/testing environment
if (typeof module !== 'undefined' && module.exports) {
    module.exports = BillCalculator;
}
