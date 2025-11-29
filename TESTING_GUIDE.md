# StoreKeeper Guard - Testing & Validation Guide

## Pre-Launch Checklist

### ✅ Database Setup
- [ ] MySQL server is running
- [ ] Database created: `storekeeper_guard`
- [ ] All tables created successfully
- [ ] Sample data inserted
- [ ] Indexes verified
- [ ] Permissions set correctly

### ✅ Application Configuration
- [ ] `.env` file created with correct credentials
- [ ] Database connection verified
- [ ] Session configuration working
- [ ] Timezones set correctly
- [ ] JWT secret generated
- [ ] PIN length configured (4 digits)

### ✅ Security
- [ ] Default passwords changed
- [ ] HTTPS enabled (production)
- [ ] Firewall configured
- [ ] Database user has minimal permissions
- [ ] File permissions set to 755
- [ ] Sensitive files protected
- [ ] Error reporting disabled (production)

### ✅ Frontend
- [ ] All HTML files load correctly
- [ ] CSS styling displays properly
- [ ] JavaScript executes without errors
- [ ] Responsive design works on all devices
- [ ] Icons load correctly
- [ ] Forms validate input

### ✅ Backend
- [ ] API endpoints respond correctly
- [ ] Authentication works properly
- [ ] Database queries execute successfully
- [ ] Error handling works
- [ ] Audit logging records actions

## Test Scenarios

### 1. Authentication Testing

#### Test 1.1: Admin Login
```
Steps:
1. Navigate to login page
2. Enter username: admin
3. Enter password: admin123
4. Click Login

Expected Result:
- Login successful
- Redirected to admin dashboard
- User name displayed in header
- All admin features visible
```

#### Test 1.2: Staff Login
```
Steps:
1. Navigate to login page
2. Enter username: staff
3. Enter password: staff123
4. Click Login

Expected Result:
- Login successful
- Redirected to staff dashboard
- User name displayed in header
- Only staff features visible
```

#### Test 1.3: Invalid Credentials
```
Steps:
1. Navigate to login page
2. Enter wrong username/password
3. Click Login

Expected Result:
- Error message displayed
- Not logged in
- Stay on login page
```

#### Test 1.4: Session Timeout
```
Steps:
1. Login successfully
2. Wait for session timeout (1 hour default)
3. Try to access another page

Expected Result:
- Automatically logged out
- Redirected to login page
- Session cleared
```

### 2. Admin Functionality Testing

#### Test 2.1: Add Product
```
Steps:
1. Login as admin
2. Go to "Manage Products" tab
3. Fill in product details:
   - Name: Test Product
   - Price: 99.99
   - Stock: 50
   - Min Alert: 10
4. Click "Add Product"

Expected Result:
- Success message displayed
- Product appears in list
- Audit log created
- Stock quantity correct
```

#### Test 2.2: Update Stock
```
Steps:
1. Login as admin
2. Go to "Manage Products"
3. Click edit stock button
4. Enter quantity: 10
5. Confirm

Expected Result:
- Stock updated
- New quantity displayed
- Audit log recorded
- Alert status updated if needed
```

#### Test 2.3: View Audit Log
```
Steps:
1. Login as admin
2. Go to "Audit Log" tab
3. Review entries

Expected Result:
- All actions displayed
- User names shown
- Actions described
- Timestamps correct
- Can filter by user
```

#### Test 2.4: Generate Report
```
Steps:
1. Login as admin
2. Go to "Reports" tab
3. Click "Download Daily Report"
4. Check data

Expected Result:
- Report generated
- Statistics correct
- Sales data accurate
- Downloadable format
- All data present
```

### 3. Staff Functionality Testing

#### Test 3.1: Record Sale
```
Steps:
1. Login as staff
2. Go to "Record Sale" tab
3. Search for product
4. Enter quantity: 2
5. Click "Add to Cart"
6. Select payment method: Cash
7. Click "Complete Sale"

Expected Result:
- Sale recorded
- Stock reduced by 2
- Total calculated correctly
- Audit log created
- Dashboard updated
```

#### Test 3.2: View Personal Stats
```
Steps:
1. Login as staff
2. View Dashboard
3. Check stats

Expected Result:
- Today's revenue shown
- Sales count correct
- Personal stats only (not others)
- Activity feed displays sales
```

#### Test 3.3: Search Products
```
Steps:
1. Login as staff
2. Go to "Record Sale"
3. Type partial product name
4. View results

Expected Result:
- Products found
- Correct matching
- Quick results
- Stock shown
- Can add to cart
```

#### Test 3.4: Cannot Edit Stock (Staff Restriction)
```
Steps:
1. Login as staff
2. Go to "Inventory" tab
3. Check for edit buttons

Expected Result:
- Edit buttons not visible
- Stock is read-only
- Cannot change prices
- Cannot delete products
```

### 4. Alert Testing

#### Test 4.1: Low Stock Alert
```
Steps:
1. Login as admin
2. Create product with stock: 5, min alert: 10
3. View dashboard

Expected Result:
- Low stock alert appears
- Product shown in red
- Alert widget updated
- Quick edit available
```

#### Test 4.2: Expiry Alert
```
Steps:
1. Login as admin
2. Create product with expiry: tomorrow
3. View dashboard

Expected Result:
- Expiry alert appears
- Product shown in red
- Alert widget updated
- Can view all expiring items
```

### 5. Offline Mode Testing

#### Test 5.1: Record Sale Offline
```
Steps:
1. Login as staff
2. Disconnect internet (dev tools)
3. Search product and record sale
4. Try to complete sale

Expected Result:
- Sale saved to local cache
- Notification shown
- Sale queued for sync
- Can continue with other sales
```

#### Test 5.2: Sync When Online
```
Steps:
1. Complete Test 5.1
2. Reconnect to internet
3. Navigate to sales page

Expected Result:
- Automatic sync triggered
- Success notification
- Sales recorded in system
- Audit log updated
```

### 6. Data Integrity Testing

#### Test 6.1: Stock Consistency
```
Steps:
1. Record multiple sales of same product
2. Check final stock quantity
3. Verify against initial stock

Expected Result:
- Stock = Initial - Total Sold
- No discrepancies
- Audit trail shows all changes
```

#### Test 6.2: Audit Log Completeness
```
Steps:
1. Perform various actions
2. Review audit log
3. Verify all actions logged

Expected Result:
- Every action recorded
- All users tracked
- Timestamps accurate
- Descriptions clear
```

### 7. Security Testing

#### Test 7.1: SQL Injection
```
Steps:
1. Try to search for product
2. Enter: ' OR '1'='1
3. Check result

Expected Result:
- No SQL injection
- Treated as literal string
- No unauthorized data
```

#### Test 7.2: XSS Attack
```
Steps:
1. Try to add product with name: <script>alert('xss')</script>
2. Save product
3. View product list

Expected Result:
- Script not executed
- Displayed as text
- No security breach
```

#### Test 7.3: Unauthorized Access
```
Steps:
1. Login as staff
2. Try to modify product (via URL)
3. Try to access admin page

Expected Result:
- Access denied
- Redirected to dashboard
- No data modification
- Logged in audit trail
```

### 8. Performance Testing

#### Test 8.1: Page Load Time
```
Steps:
1. Open any page
2. Measure load time
3. Check browser performance

Expected Result:
- Load time < 2 seconds
- DOM interactive < 1.5 seconds
- No blocking resources
```

#### Test 8.2: Large Dataset
```
Steps:
1. Add 1000+ products
2. Load products list
3. Measure performance

Expected Result:
- Page loads in acceptable time
- Search works correctly
- No slowdown
```

### 9. Device Testing

#### Test 9.1: Mobile Responsiveness
```
Devices:
- iPhone 12
- iPad Pro
- Android phone
- Android tablet

Expected Result:
- Layout adapts correctly
- All features accessible
- Touch-friendly buttons
- No horizontal scroll
```

#### Test 9.2: Browser Compatibility
```
Browsers:
- Chrome 90+
- Firefox 88+
- Safari 14+
- Edge 90+

Expected Result:
- Full functionality in all
- Consistent appearance
- No JavaScript errors
```

### 10. Error Handling Testing

#### Test 10.1: Database Down
```
Steps:
1. Stop MySQL server
2. Try to login
3. Check error message

Expected Result:
- Proper error message
- Graceful handling
- No crash
- Helpful message
```

#### Test 10.2: Invalid Data
```
Steps:
1. Try to add product without name
2. Try negative stock
3. Try invalid email

Expected Result:
- Validation errors shown
- Data not saved
- User guided to fix
```

## Automated Testing

### Unit Tests
```php
// Test User model
$user = new User();
$id = $user->create('John', 'john', 'pass123');
assert($id > 0);
```

### Integration Tests
```javascript
// Test API
const response = await API.post('login', {
    username: 'admin',
    password: 'admin123'
});
assert(response.success === true);
```

## Test Data

### Sample Products
```
1. Laptop - $999.99, Stock: 10
2. Mouse - $25.99, Stock: 50
3. Keyboard - $79.99, Stock: 30
4. Monitor - $299.99, Stock: 5 (Low)
5. USB Cable - $9.99, Stock: 100 (expires tomorrow)
```

### Test Users
- **Admin**: admin / admin123 / PIN: 1234
- **Staff 1**: staff / staff123
- **Staff 2**: john / pass123

## Performance Benchmarks

### Target Performance
- Page load: < 2 seconds
- API response: < 500ms
- Database query: < 100ms
- Search: < 1 second
- Report generation: < 5 seconds

### Stress Testing
- Concurrent users: 100+
- Concurrent sales: 50/minute
- Product list: 10,000+ items
- Audit log: 100,000+ entries

## Bug Reporting

### When you find a bug:
1. Note exact steps to reproduce
2. Document expected vs actual result
3. Take screenshots
4. Check browser console (F12)
5. Note browser and OS
6. Submit to support team

## Sign-Off Checklist

- [ ] All tests passed
- [ ] No critical bugs
- [ ] Performance acceptable
- [ ] Security verified
- [ ] Documentation complete
- [ ] Team trained
- [ ] Backup procedure tested
- [ ] Support team ready
- [ ] Monitoring configured
- [ ] Ready for production

## Post-Launch Monitoring

### Daily Checks
- [ ] System running
- [ ] No errors in logs
- [ ] Sales recorded correctly
- [ ] Users can login
- [ ] Reports generating

### Weekly Checks
- [ ] Review audit logs
- [ ] Check performance metrics
- [ ] Verify backups
- [ ] User feedback review
- [ ] Database health

### Monthly Checks
- [ ] Full system audit
- [ ] Security review
- [ ] Performance optimization
- [ ] Backup restoration test
- [ ] Team training update

---

**Validation Status**: Ready for testing
**Test Environment**: Local/Staging
**Production Ready**: Yes (after completion)
