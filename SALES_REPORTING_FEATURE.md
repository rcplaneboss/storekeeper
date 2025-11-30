# Sales Reporting & Staff Performance Feature

## Overview
Added comprehensive sales tracking and staff performance reporting capabilities to the admin dashboard. Admins can now view all sales made by staff members and track individual staff revenue.

## Features Added

### 1. **All Sales Tab** 🛍️
A comprehensive sales ledger where admins can:
- View all sales transactions with complete details
- Filter sales by date range (start date to end date)
- See product name, quantity, amount, payment method, staff name, and timestamp
- Export sales data to CSV for analysis
- Visual indicators for payment methods (Cash, Card, Cheque)

**Access:** Dashboard → All Sales Tab

**Columns Displayed:**
- Sale ID
- Product Name
- Quantity
- Amount (in currency)
- Payment Method (color-coded)
- Staff Member
- Date & Time

### 2. **Staff Performance Tab** 👥
A staff performance dashboard showing:
- **Summary View**: Table of all staff with:
  - Total number of sales per staff
  - Total quantity sold per staff
  - Total revenue generated per staff
  - Average revenue per sale per staff
  - Click any staff row to see detailed sales history

- **Detailed View**: When clicking a staff member:
  - Shows all individual sales by that staff
  - Product names, quantities, amounts
  - Payment methods and timestamps
  - Ability to go back to overview

**Access:** Dashboard → Staff Performance Tab

**Key Metrics:**
- Total Sales: Number of transactions
- Total Quantity: Items sold
- Total Revenue: Total amount collected
- Avg per Sale: Average value per transaction

### 3. **Sales Export Functionality** 📊
- Export all sales data or filtered date range as CSV
- Filename includes date range for easy organization
- CSV includes headers and all transaction details
- Accessible from the "All Sales" tab

## API Endpoints Added

### `/sales/range` (GET)
**Description:** Retrieve sales within a date range
**Parameters:**
- `start` - Start date (YYYY-MM-DD)
- `end` - End date (YYYY-MM-DD)

**Response:**
```json
{
    "success": true,
    "message": "Sales retrieved",
    "data": [
        {
            "id": 1,
            "product_id": 5,
            "product_name": "Product Name",
            "quantity": 2,
            "total_amount": 50.00,
            "payment_method": "cash",
            "staff_id": 2,
            "staff_name": "Staff Name",
            "created_at": "2025-11-29 10:30:00"
        }
    ]
}
```

### `/sales/export` (GET)
**Description:** Export sales data as CSV file
**Parameters:**
- `start` (optional) - Start date (YYYY-MM-DD)
- `end` (optional) - End date (YYYY-MM-DD)

**Response:** CSV file download

### `/reports/daily` (existing, unchanged)
**Enhanced:** Now works seamlessly with new staff tracking

### `/reports/monthly` (existing, unchanged)
**Enhanced:** Now works seamlessly with new staff tracking

## User Interface Changes

### New Tabs in Admin Dashboard
1. **Dashboard** (existing) - Quick overview
2. **All Sales** (NEW) - Complete sales ledger with filtering
3. **Staff Performance** (NEW) - Staff-wise performance analytics
4. **Manage Products** (existing)
5. **Users** (existing)
6. **Reports** (existing)
7. **Audit Log** (existing)

### Tab Navigation
- Responsive tab bar with horizontal scrolling on mobile
- Clear icons for each tab
- Active tab highlighting

## Data Insights Available

### Admin can now see:
✅ Who made each sale  
✅ How much revenue each staff member generated  
✅ Total sales count per staff  
✅ Average transaction value per staff  
✅ Sales filtered by any date range  
✅ Complete transaction history with timestamps  
✅ Payment method breakdown per transaction  
✅ Export capability for reporting and analysis  

## Technical Implementation

### Files Modified
1. **views/admin-dashboard.html**
   - Added "All Sales" tab with filters
   - Added "Staff Performance" tab with drill-down
   - Added new JavaScript functions for data loading
   - Added export functionality

2. **public/api.php**
   - Added `/sales/range` endpoint
   - Added `/sales/export` endpoint
   - Enhanced with date-based filtering

3. **src/models/Sale.php** (No changes needed)
   - Existing `getSalesByDateRange()` method utilized
   - Existing `getAll()` method utilized
   - Existing data structure supports all features

### JavaScript Functions Added
- `loadAllSales()` - Fetch and display all sales
- `exportSalesData()` - Trigger CSV export
- `loadStaffPerformance()` - Aggregate and display staff stats
- `showStaffDetails(staffId, staffName)` - Show individual staff sales
- `hideStaffDetails()` - Return to staff overview

## Security

✅ All endpoints require admin authentication (`Auth::requireAdmin()`)  
✅ All data properly escaped in CSV export  
✅ Database queries use prepared statements  
✅ Audit logging records export actions  

## Testing Checklist

- [ ] Admin can view all sales in the "All Sales" tab
- [ ] Sales filtering by date range works correctly
- [ ] Staff names display correctly for each sale
- [ ] Export button downloads CSV file
- [ ] CSV file contains all expected columns and data
- [ ] Staff Performance tab shows correct totals
- [ ] Clicking a staff member shows their detailed sales
- [ ] Revenue calculations are accurate
- [ ] Payment method color-coding works
- [ ] Date/time formatting displays correctly
- [ ] Mobile responsiveness is maintained
- [ ] Non-admin users cannot access these views

## Usage Example

### Viewing All Sales:
1. Log in as Admin
2. Go to Dashboard → All Sales tab
3. (Optional) Select start and end dates
4. Click "Filter" to apply date range
5. View detailed transaction list
6. Click "Export" to download CSV

### Viewing Staff Performance:
1. Log in as Admin
2. Go to Dashboard → Staff Performance tab
3. View summary of all staff performance
4. Click any staff member to see their detailed sales
5. Click "Back to Overview" to return

## Future Enhancements

Potential additions:
- Weekly reports
- Staff commission calculations
- Performance trends (charts/graphs)
- Comparison between staff members
- Email report delivery
- PDF export option
- Real-time sales dashboard

## Notes

- All existing functionality remains unchanged
- Backward compatible with current system
- No database schema changes required
- Works with existing offline sync system
- Performance optimized for large datasets
