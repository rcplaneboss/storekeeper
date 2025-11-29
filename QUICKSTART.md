# StoreKeeper Guard - Quick Start Guide

## 5-Minute Setup

### Step 1: Prerequisites Check
```bash
php -v          # Should be 7.4 or higher
mysql --version # MySQL 5.7+ (if installed)
```

### Step 2: Run Setup Script

**On Windows:**
```bash
setup.bat
```

**On Mac/Linux:**
```bash
chmod +x setup.sh
./setup.sh
```

### Step 3: Configure Database

Edit `.env` file:
```env
DB_HOST=localhost
DB_USER=root
DB_PASS=your_password
DB_NAME=storekeeper_guard
```

### Step 4: Start Server
```bash
php -S localhost:8000 -t public
```

### Step 5: Access Application
```
http://localhost:8000/views/login.html
```

## First Login

### Admin Account
- **Username:** admin
- **Password:** admin123
- **PIN:** 1234 (for sensitive operations)

### Staff Account
- **Username:** staff
- **Password:** staff123

⚠️ **Change these passwords immediately in production!**

## Quick Tasks

### Add Your First Product (Admin)
1. Login as admin
2. Go to "Manage Products" tab
3. Fill in:
   - Product Name
   - Price
   - Stock Quantity
   - Min Alert Level
   - Expiry Date (optional)
4. Click "Add Product"

### Record Your First Sale (Staff)
1. Login as staff
2. Go to "Record Sale" tab
3. Search for product by name
4. Enter quantity
5. Click "Add to Cart"
6. Select payment method
7. Click "Complete Sale"

### Check Alerts (Any User)
1. Go to Dashboard
2. Look at alerts section
3. Low stock items shown in yellow
4. Expiring items shown in red

### View Reports (Admin)
1. Go to "Reports" tab
2. Click "Download Daily Report" or "Download Monthly Report"
3. View stats and sales data
4. Export if needed

### Check Audit Log (Admin)
1. Go to "Audit Log" tab
2. View all system actions
3. Search by user or action
4. View timestamps and descriptions

## Common Operations

### Change Product Price (Admin)
1. Go to "Manage Products"
2. Find the product
3. Enter admin PIN when prompted
4. Update price in edit form
5. Save changes

### Adjust Stock (Admin)
1. Go to "Manage Products" or Dashboard
2. Find the product
3. Click edit stock button
4. Enter quantity (positive to add, negative to remove)
5. Confirm change

### Generate Report (Admin)
1. Go to "Reports" tab
2. Select "Daily Report" or "Monthly Report"
3. View statistics
4. Download as CSV

### Change Password (Any User)
1. Click profile icon (if available)
2. Select "Change Password"
3. Enter current and new password
4. Confirm

## Keyboard Shortcuts

| Shortcut | Action |
|----------|--------|
| `Ctrl+S` | Save |
| `Ctrl+E` | Export |
| `Escape` | Close modal |
| `Tab` | Next field |
| `Enter` | Submit form |

## Troubleshooting

### Cannot Login
- Check username and password
- Verify database is running
- Check .env credentials

### Database Connection Error
- Ensure MySQL is running
- Verify DB credentials in .env
- Check user has proper permissions

### No Products Appearing
- Add products first from admin panel
- Check database connection
- Refresh the page

### Sales Not Recording
- Verify product has stock
- Check payment method is selected
- Review browser console for errors

### Audit Log Empty
- System is working, logs are being created
- Filter by recent dates
- Check user permissions

## Next Steps

1. **Configure Settings**
   - Set minimum stock alert levels
   - Configure session timeout
   - Set up staff accounts

2. **Add Products**
   - Create product catalog
   - Set prices and stock
   - Add expiry dates

3. **Train Staff**
   - Show how to record sales
   - Explain product search
   - Train on offline mode

4. **Set Up Backups**
   - Configure daily backups
   - Test restore process
   - Document procedure

5. **Monitor System**
   - Check reports regularly
   - Review audit logs
   - Monitor alerts

## Support Resources

- **Documentation**: See README.md and DEVELOPER_GUIDE.md
- **Video Tutorials**: (Coming soon)
- **Email Support**: support@example.com
- **Phone Support**: +1-XXX-XXX-XXXX
- **Knowledge Base**: https://docs.example.com

## Tips & Best Practices

### For Admins
- ✅ Check dashboard daily for alerts
- ✅ Verify audit logs regularly
- ✅ Generate monthly reports
- ✅ Update expired products
- ✅ Create user accounts early
- ❌ Don't share PIN with staff
- ❌ Don't delete old records

### For Staff
- ✅ Search products carefully
- ✅ Verify quantities before sale
- ✅ Select correct payment method
- ✅ Check inventory before promising
- ❌ Don't bypass sales recording
- ❌ Don't modify prices
- ❌ Don't adjust stock manually

## Security Reminders

🔒 **Important**
- Change default passwords immediately
- Keep PIN confidential
- Don't share login credentials
- Log out when away
- Use HTTPS in production
- Enable firewalls
- Regular backups

## Version Information

- **Version**: 1.0.0
- **Release Date**: November 2025
- **PHP Requirement**: 7.4+
- **MySQL Requirement**: 5.7+

## Getting Help

1. Check this guide first
2. Review full documentation
3. Check browser console (F12)
4. Contact support team
5. Check system logs

---

**Ready to use?** Start with [Adding Your First Product](#add-your-first-product-admin)
