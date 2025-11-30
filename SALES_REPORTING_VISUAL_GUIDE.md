# 📊 Sales Reporting & Staff Performance - Visual Guide

## Dashboard Navigation Structure

```
┌───────────────────────────────────────────────────────────────────┐
│                     STOREKEEPER GUARD ADMIN                       │
│                     Dashboard Overview                             │
└───────────────────────────────────────────────────────────────────┘

┌─ TABS ──────────────────────────────────────────────────────────┐
│                                                                  │
│  📊 Dashboard    🛍️ All Sales    👥 Staff Perf.   📦 Products  │
│  👤 Users        📈 Reports      📋 Audit Log                   │
│                                                                  │
└──────────────────────────────────────────────────────────────────┘

              ┌─────────────┬──────────────────┐
              │ All Sales   │ Staff Performance│
              │   (NEW)     │     (NEW)        │
              └─────────────┴──────────────────┘
```

---

## Feature 1: All Sales Tab

```
┌─ ALL SALES ────────────────────────────────────────────────────┐
│                                                                │
│  Filters:                                                      │
│  ┌────────────────┬────────────────┐                          │
│  │ Start Date: □  │ End Date: □   │ [Filter] [Export CSV] │
│  └────────────────┴────────────────┘                          │
│                                                                │
│  Results: 523 sales found                                     │
│  ┌────────────────────────────────────────────────────────┐  │
│  │ ID  Product   Qty Amount  Payment Staff         Time   │  │
│  ├────────────────────────────────────────────────────────┤  │
│  │ 523 Widget    2   $50.00  🟢Cash   John Smith  14:30  │  │
│  │ 522 Gadget    1   $75.00  🔵Card   Jane Doe    13:45  │  │
│  │ 521 Doohickey 3  $120.00  🟡Cheque Bob Jones  11:20  │  │
│  │ 520 Widget    1   $50.00  🟢Cash   John Smith  10:15  │  │
│  │ ...                                                    │  │
│  └────────────────────────────────────────────────────────┘  │
│                                                                │
└────────────────────────────────────────────────────────────────┘

Key Actions:
- Filter by any date range
- View all transaction details
- See staff member for each sale
- Export to CSV for analysis
- Payment method color-coded
```

---

## Feature 2: Staff Performance Tab

### Part A: Performance Summary

```
┌─ STAFF PERFORMANCE ────────────────────────────────────────┐
│                                                           │
│  STAFF SALES PERFORMANCE                                │
│  ┌─────────────────────────────────────────────────────┐│
│  │ Staff Name      Sales  Qty    Revenue      Avg/Sale││
│  ├─────────────────────────────────────────────────────┤│
│  │ 🏆 Jane Doe      52   156   $3,920.00      $75.38  ││  ← Top performer
│  │ John Smith      45   123   $2,850.00      $63.33  ││  ← Click for details
│  │ Bob Jones       38    95   $2,375.00      $62.50  ││
│  └─────────────────────────────────────────────────────┘│
│  [Click any staff member to see their detailed sales]  │
│                                                           │
└───────────────────────────────────────────────────────────┘
```

### Part B: Staff Details (After Clicking "Jane Doe")

```
┌─ STAFF PERFORMANCE ────────────────────────────────────────┐
│                                                           │
│  📊 Jane Doe's Sales Details                            │
│                                                           │
│  ┌─────────────────────────────────────────────────────┐│
│  │ Product    Qty  Amount  Payment Date/Time          ││
│  ├─────────────────────────────────────────────────────┤│
│  │ Widget     2    $50.00  🟢Cash   2025-11-29 14:30 ││
│  │ Gadget     1    $75.00  🔵Card   2025-11-29 13:45 ││
│  │ Doohickey  3   $120.00  🟡Cheque 2025-11-29 11:20 ││
│  │ Widget     1    $50.00  🟢Cash   2025-11-29 10:15 ││
│  │ ... (48 more sales)                               ││
│  └─────────────────────────────────────────────────────┘│
│                                                           │
│  [Back to Overview]                                     │
│                                                           │
└───────────────────────────────────────────────────────────┘
```

---

## Data Flow Diagram

```
                        ┌─────────────────┐
                        │ Admin Logs In   │
                        └────────┬────────┘
                                 │
                    ┌────────────┴────────────┐
                    │                         │
              ┌─────▼────┐          ┌────────▼──────┐
              │ All Sales │          │ Staff Perf.  │
              │   Tab     │          │     Tab      │
              └─────┬────┘          └────────┬──────┘
                    │                        │
         ┌──────────┼──────────┐    ┌────────┼────────┐
         │          │          │    │        │        │
    ┌────▼──┐  ┌───▼──┐  ┌───▼──┐ │ ┌──────▼───┐ ┌──▼────────┐
    │ View  │  │Filter│  │Export│ │ │ View All │ │ Click to  │
    │ All   │  │ By   │  │ As   │ │ │  Staff   │ │ View Dept │
    │ Sales │  │ Date │  │ CSV  │ │ │ Summary  │ │  Details  │
    └───┬───┘  └───┬──┘  └───┬──┘ │ └──────────┘ └──────┬────┘
        │          │          │   │                     │
        └──────────┼──────────┘   │              ┌──────▼─────┐
                   │              │              │ Show Dept  │
        ┌──────────▼──────────┐   │              │ Sales List │
        │ Fetch from API      │   │              └────────────┘
        │ /sales/all          │   │
        │ /sales/range        │   │
        │ /sales/export   ◄───┘   │
        └──────────┬──────────┘    │
                   │               │
        ┌──────────▼──────────┐    │
        │ Display in Table    │    │
        │ Show All Details    │    │
        └─────────────────────┘    │
                                   │
                          ┌────────▼──────────┐
                          │ Calculate Totals: │
                          │ • Total Sales     │
                          │ • Total Qty       │
                          │ • Total Revenue   │
                          │ • Avg per Sale    │
                          └───────────────────┘
```

---

## Data Structure Example

### All Sales Table Data

```javascript
[
  {
    id: 523,
    product_name: "Widget",
    quantity: 2,
    total_amount: 50.00,
    payment_method: "cash",
    staff_name: "John Smith",
    staff_id: 2,
    created_at: "2025-11-29 14:30:00"
  },
  {
    id: 522,
    product_name: "Gadget",
    quantity: 1,
    total_amount: 75.00,
    payment_method: "card",
    staff_name: "Jane Doe",
    staff_id: 3,
    created_at: "2025-11-29 13:45:00"
  },
  ...
]
```

### Staff Performance Calculated Data

```javascript
{
  "Jane Doe": {
    totalSales: 52,
    totalQuantity: 156,
    totalRevenue: 3920.00,
    avgPerSale: 75.38
  },
  "John Smith": {
    totalSales: 45,
    totalQuantity: 123,
    totalRevenue: 2850.00,
    avgPerSale: 63.33
  }
}
```

---

## API Endpoints Used

```
┌─────────────────────────────────────────────────────────┐
│               API ENDPOINTS                             │
├─────────────────────────────────────────────────────────┤
│                                                         │
│  GET /sales/all                                        │
│  └─ Returns: All sales in database                     │
│                                                         │
│  GET /sales/range?start=DATE&end=DATE                 │
│  └─ Returns: Sales between two dates                   │
│                                                         │
│  GET /sales/export?start=DATE&end=DATE                │
│  └─ Returns: CSV file download                         │
│                                                         │
│  GET /sales/today                                      │
│  └─ Returns: Today's sales (existing)                  │
│                                                         │
│  GET /reports/daily                                    │
│  └─ Returns: Daily report (existing)                   │
│                                                         │
│  GET /reports/monthly                                  │
│  └─ Returns: Monthly report (existing)                 │
│                                                         │
└─────────────────────────────────────────────────────────┘
```

---

## Export to CSV Format

```
All Sales Report - 2025-11-01 to 2025-11-30

ID,Product,Quantity,Amount,Payment Method,Staff,Date/Time
523,"Widget",2,50.00,cash,"John Smith","2025-11-29 14:30:00"
522,"Gadget",1,75.00,card,"Jane Doe","2025-11-29 13:45:00"
521,"Doohickey",3,120.00,cheque,"Bob Jones","2025-11-29 11:20:00"
520,"Widget",1,50.00,cash,"John Smith","2025-11-29 10:15:00"
...
```

---

## Permission Model

```
┌──────────────────┬──────────┬────────┐
│ Feature          │ Admin    │ Staff  │
├──────────────────┼──────────┼────────┤
│ View Own Sales   │ ✅ Yes   │ ✅ Yes │
│ View All Sales   │ ✅ Yes   │ ❌ No  │
│ View Staff Perf. │ ✅ Yes   │ ❌ No  │
│ Filter by Date   │ ✅ Yes   │ ❌ No  │
│ Export Data      │ ✅ Yes   │ ❌ No  │
│ View Other Staff │ ✅ Yes   │ ❌ No  │
│ Record Sales     │ ✅ Yes   │ ✅ Yes │
│ View Reports     │ ✅ Yes   │ ❌ No  │
└──────────────────┴──────────┴────────┘
```

---

## Use Cases

### 1. **Daily Revenue Check**
```
Admin → Dashboard → All Sales
→ No date filter (shows all)
→ Sees: All transactions, total from all staff
→ Knows: How much money came in
```

### 2. **Weekly Analysis**
```
Admin → All Sales
→ Filter: Nov 22-28
→ Export to CSV
→ Import to accounting software
→ Reconcile with bank deposits
```

### 3. **Staff Performance**
```
Admin → Staff Performance
→ Sees: John $2,850, Jane $3,920, Bob $2,375
→ Identifies: Jane is top performer
→ Notes: John needs more training? Jane eligible for bonus?
```

### 4. **Audit Specific Staff**
```
Admin → Staff Performance
→ Clicks "John Smith"
→ Sees all 45 sales he made
→ Verifies: All products, amounts, payment methods correct
→ Notes any issues
```

### 5. **Monthly Report for Owner**
```
Admin → All Sales
→ Filter: Full month (Nov 1-30)
→ Export to CSV
→ Creates summary for owner
→ Shows: Total revenue, per-staff breakdown, trends
```

---

## Color Coding

```
Payment Methods:
🟢 Green  = Cash
🔵 Blue   = Card
🟡 Yellow = Cheque

Tab Active State:
🔵 Blue   = Currently active tab
⚪ Gray   = Inactive tabs

Alerts:
🔴 Red    = Error/warning
🟡 Yellow = Caution
🟢 Green  = Success

Stock Status:
🟢 Green  = Good stock
🟡 Yellow = Low stock
🔴 Red    = Critical
```

---

## Summary Matrix

```
┌─────────────┬──────────────┬──────────────────┬──────────────┐
│ Feature     │ Location     │ Shows             │ Actions      │
├─────────────┼──────────────┼──────────────────┼──────────────┤
│ All Sales   │ Tab 2        │ Every sale ever   │ Filter, View │
│             │              │ Product, Qty,Amt  │ Export, Sort │
│             │              │ Payment, Staff    │              │
│             │              │ Date/Time         │              │
├─────────────┼──────────────┼──────────────────┼──────────────┤
│ Staff Perf. │ Tab 3        │ Staff Summary     │ View, Click  │
│             │              │ Total Sales, Qty  │ Drill-Down   │
│             │              │ Revenue, Avg      │ Compare      │
│             │              │                   │              │
│ Details     │ (in tab 3)   │ Individual sales  │ View, Return │
│             │              │ by staff member   │ to Overview  │
└─────────────┴──────────────┴──────────────────┴──────────────┘
```

---

This visual guide shows exactly how the new sales reporting features work! 📊
