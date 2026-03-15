# Digital Items - Face Value Logic Implementation

## Overview

This document explains how the face value logic from the Node.js marketplace has been implemented in the PHP integration, ensuring 100% parity with the original functionality.

## 📊 Face Value Data Structure

### From PPN API Response

Each gift card contains `min` and `max` objects with face value information:

```json
{
  "skuId": 12345,
  "productName": "Amazon Gift Card",
  "min": {
    "faceValue": 10.00,
    "faceValueCurrency": "USD",
    "deliveredAmount": 10.00,
    "deliveryCurrencyCode": "USD",
    "faceValueInWalletCurrency": 10.00
  },
  "max": {
    "faceValue": 500.00,
    "faceValueCurrency": "USD",
    "deliveredAmount": 500.00,
    "deliveryCurrencyCode": "USD",
    "faceValueInWalletCurrency": 500.00
  },
  "allowDecimal": true,
  "subCategory": "E-Commerce"
}
```

## 🎯 Three Types of Gift Cards

### 1. **Fixed Amount Cards**
- `min.faceValue === max.faceValue`
- Example: iTunes $25 Card
- **Behavior**: Amount field is pre-filled and readonly
- **Display**: Shows single badge with exact amount

### 2. **Range Amount Cards**
- `min.faceValue < max.faceValue`
- Example: Amazon $10-$500
- **Behavior**: User can input any amount within range
- **Display**: Shows badge with range (e.g., "USD 10.00 - 500.00")

### 3. **Decimal Handling**
- `allowDecimal: true` - Allows decimal inputs (e.g., $25.50)
- `allowDecimal: false` - Only whole numbers (e.g., $25)

## ✅ Validation Rules Implemented

### 1. Minimum Value Validation
```javascript
if (amount < minValue) {
    error = 'Minimum amount is $' + minValue.toFixed(2);
}
```

**Example**: Amazon card with min $10
- ❌ $9.99 → Error: "Minimum amount is $10.00"
- ✅ $10.00 → Valid
- ✅ $50.00 → Valid

### 2. Maximum Value Validation
```javascript
if (amount > maxValue) {
    error = 'Maximum amount is $' + maxValue.toFixed(2);
}
```

**Example**: Amazon card with max $500
- ✅ $499.99 → Valid
- ✅ $500.00 → Valid
- ❌ $500.01 → Error: "Maximum amount is $500.00"

### 3. Decimal Validation
```javascript
if (!allowDecimal && !Number.isInteger(amount)) {
    error = 'Decimal values are not allowed for this gift card.';
}
```

**Example**: Card with `allowDecimal: false`
- ❌ $25.50 → Error: "Decimal values are not allowed"
- ✅ $25.00 → Valid (treated as integer)
- ✅ $26 → Valid

### 4. Required Field Validation
- Amount must be provided
- Amount must be a valid number
- Amount must be greater than 0

## 🎨 UI Implementation

### Card Display (List View)

```php
@php
    $minFace = $card['min']['faceValue'] ?? 0;
    $maxFace = $card['max']['faceValue'] ?? $minFace;
    $currency = $card['min']['faceValueCurrency'] ?? 'USD';
@endphp

@if($minFace == $maxFace)
    <!-- Fixed Price -->
    <span class="badge badge-info">{{ $currency }} {{ number_format($minFace, 2) }}</span>
@else
    <!-- Range Price -->
    <span class="badge badge-info">{{ $currency }} {{ number_format($minFace, 2) }} - {{ number_format($maxFace, 2) }}</span>
@endif
```

**Display Examples**:
- Fixed: `USD 25.00`
- Range: `USD 10.00 - 500.00`

### Modal Display (Send Dialog)

#### For Fixed Price Cards:
```
Amount (USD 25.00)
[  25.00  ] ← Read-only, pre-filled, grey background
```

#### For Range Cards:
```
Amount (USD 10.00 - 500.00)
[________] ← Editable input field

ℹ️ Amount Range: USD 10.00 - 500.00
```

#### For Non-Decimal Cards:
```
Amount (USD 10.00 - 100.00)
[________]
⚠️ Only whole numbers allowed.
```

## 🔄 Real-time Validation Flow

### User Flow Example

1. **User clicks "Send" on Amazon $10-$500 card**
   - Modal opens
   - Amount field is empty
   - Range info shows: "USD 10.00 - 500.00"

2. **User types "5"**
   - Real-time validation triggers
   - Error shows: "Minimum amount is $10.00"
   - Send button still enabled (final validation on click)

3. **User changes to "600"**
   - Real-time validation triggers
   - Error shows: "Maximum amount is $500.00"

4. **User changes to "25.50"**
   - If `allowDecimal: true` → ✅ Valid, no error
   - If `allowDecimal: false` → ❌ Error: "Decimal values not allowed"

5. **User changes to "100"**
   - ✅ Valid (within range, follows decimal rules)
   - Error disappears
   - User can click "Send Now"

## 🧪 Test Cases

### Test Case 1: Fixed Amount Card
```
Card: iTunes $25 Gift Card
min.faceValue: 25.00
max.faceValue: 25.00
allowDecimal: true

Expected Behavior:
✅ Amount field pre-filled with 25.00
✅ Amount field is readonly (grey background)
✅ User cannot change amount
✅ Shows: "Amount (USD 25.00)"
```

### Test Case 2: Range with Decimals
```
Card: Amazon Gift Card
min.faceValue: 10.00
max.faceValue: 500.00
allowDecimal: true

Test Inputs:
❌ 5.00 → "Minimum amount is $10.00"
✅ 10.00 → Valid
✅ 25.50 → Valid (decimal allowed)
✅ 499.99 → Valid
✅ 500.00 → Valid
❌ 500.01 → "Maximum amount is $500.00"
```

### Test Case 3: Range without Decimals
```
Card: Steam Wallet
min.faceValue: 5.00
max.faceValue: 100.00
allowDecimal: false

Test Inputs:
❌ 4.00 → "Minimum amount is $5.00"
✅ 5.00 → Valid (treated as 5)
❌ 25.50 → "Decimal values are not allowed"
✅ 25.00 → Valid
✅ 100.00 → Valid
❌ 100.50 → "Decimal values are not allowed"
❌ 101.00 → "Maximum amount is $100.00"
```

### Test Case 4: Multi-Currency
```
Card: UK iTunes Card
min.faceValue: 10.00
max.faceValue: 100.00
faceValueCurrency: "GBP"
allowDecimal: true

Expected Display:
✅ Card badge: "GBP 10.00 - 100.00"
✅ Modal label: "Amount (GBP 10.00 - 100.00)"
✅ Validation messages: "Minimum amount is $10.00"
```

## 📝 Code Comparison: Node.js vs PHP

### Node.js Implementation (Original)
```typescript
const minAmount = card.min.faceValue
const maxAmount = card.max.faceValue
const isFixed = minAmount === maxAmount

if (amountValue < minAmount) {
  setError(`Minimum amount is $${minAmount.toFixed(2)}`)
  return false
}

if (amountValue > maxAmount) {
  setError(`Maximum amount is $${maxAmount.toFixed(2)}`)
  return false
}

if (!card.allowDecimal && !Number.isInteger(amountValue)) {
  setError('Decimal values are not allowed')
  return false
}
```

### PHP Implementation (Our Integration)
```javascript
const minValue = parseFloat(document.getElementById('modal-min-value').value);
const maxValue = parseFloat(document.getElementById('modal-max-value').value);
const allowDecimal = document.getElementById('modal-allow-decimal').value === '1';
const amount = parseFloat(amountInput.value);

if (amount < minValue) {
    errorDiv.textContent = 'Minimum amount is $' + minValue.toFixed(2);
    errorDiv.style.display = 'block';
    return false;
}

if (amount > maxValue) {
    errorDiv.textContent = 'Maximum amount is $' + maxValue.toFixed(2);
    errorDiv.style.display = 'block';
    return false;
}

if (!allowDecimal && !Number.isInteger(amount)) {
    errorDiv.textContent = 'Decimal values are not allowed for this gift card.';
    errorDiv.style.display = 'block';
    return false;
}
```

**Result**: ✅ 100% Logic Parity

## 🎯 Key Features Implemented

### ✅ Completed
1. **Min/Max Face Value Parsing** - Extracts from API response
2. **Fixed vs Range Detection** - Checks if min === max
3. **Currency Display** - Shows correct currency code
4. **Amount Badge** - Displays price/range on cards
5. **Modal Amount Input** - Pre-fills for fixed, allows entry for range
6. **Readonly Fixed Amounts** - Grey background, non-editable
7. **Range Info Display** - Alert box showing valid range
8. **Real-time Validation** - Validates as user types
9. **Min/Max Validation** - Enforces boundaries
10. **Decimal Validation** - Respects allowDecimal flag
11. **Error Messages** - Clear, specific error text
12. **Input Step Control** - 0.01 or 1 based on allowDecimal
13. **HTML5 Validation** - min/max attributes set

### 🎨 Visual Indicators
- **Fixed Price**: Blue badge with single amount
- **Range Price**: Blue badge with range
- **Readonly Input**: Grey background
- **Decimal Warning**: Yellow text below input
- **Range Info**: Blue alert box
- **Validation Errors**: Red alert box

## 🔍 Debugging

### Check Face Value Data
Open browser console when modal opens:
```javascript
console.log('Min:', currentCardData.min.faceValue);
console.log('Max:', currentCardData.max.faceValue);
console.log('Allow Decimal:', currentCardData.allowDecimal);
console.log('Currency:', currentCardData.min.faceValueCurrency);
```

### Test Validation
Try these amounts in console:
```javascript
// Set test amount
document.getElementById('modal-card-amount-input').value = 25.50;

// Trigger validation
validateAmount();
```

## 📚 Related Files

| File | Purpose |
|------|---------|
| `resources/views/backend/digital_items/index.blade.php` | UI + Validation Logic |
| `app/Http/Controllers/DigitalItemsController.php` | API Data Fetching |
| `tillmate marketplace/components/SendModal.tsx` | Original Node.js Reference |
| `tillmate marketplace/lib/types/giftcard.ts` | Type Definitions Reference |

## 🎉 Summary

The PHP integration now has **complete feature parity** with the Node.js marketplace for face value handling:

✅ Fixed amount cards → Readonly, pre-filled  
✅ Range amount cards → User input with validation  
✅ Minimum validation → "Minimum amount is $X.XX"  
✅ Maximum validation → "Maximum amount is $X.XX"  
✅ Decimal validation → "Decimal values not allowed"  
✅ Currency display → Shows correct currency code  
✅ Real-time validation → Instant feedback  
✅ Visual indicators → Colors, badges, alerts  

**All validation rules from the Node.js marketplace are now implemented in PHP!** 🚀

