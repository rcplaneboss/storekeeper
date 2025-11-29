# StoreKeeper Guard - Developer Guide

## Architecture Overview

### Tech Stack
- **Backend**: PHP 7.4+ with mysqli
- **Frontend**: HTML5, Tailwind CSS 3, Vanilla JavaScript
- **Database**: MySQL 5.7+
- **Security**: bcrypt password hashing, session management, audit logging

### Design Patterns
- **MVC Architecture**: Models, Views, API Controllers
- **Singleton Pattern**: Database connection
- **Static Methods**: Authentication, Response handling
- **Repository Pattern**: Data models

## Code Organization

### Backend Structure

#### Database.php
- Singleton instance for database connection
- Parameterized queries for SQL injection prevention
- CRUD operations with type safety

#### Auth.php
- Session-based authentication
- Role verification (admin/staff)
- PIN verification for sensitive operations
- Session timeout management

#### AuditLog.php
- Centralized logging for all actions
- Searchable by user, action, or date
- Immutable audit trail

#### Models
- **User**: User management and password handling
- **Product**: Inventory management with expiry tracking
- **Sale**: Sales recording with stock synchronization

### Frontend Structure

#### Views
- **login.html**: Authentication interface
- **admin-dashboard.html**: Full admin panel
- **staff-dashboard.html**: Staff interface

#### JavaScript
- **api.js**: API client with offline support
- Helper classes: Storage, Notify, Export, OfflineMode

## API Implementation Details

### Request/Response Format

All API endpoints return JSON:

```json
{
    "success": true,
    "message": "Operation successful",
    "data": {}
}
```

### Authentication Flow

1. User submits username/password via login form
2. Backend verifies credentials against hashed password
3. Session is created with user data
4. User data stored in localStorage (frontend)
5. On protected endpoints, session is verified

### Role-Based Access

```php
// Staff can only read
Auth::requireLogin(); // Any logged-in user

// Admin operations
Auth::requireAdmin(); // Admin role required

// Sensitive admin operations
Auth::requireAdmin();
Auth::requireAdminPINVerified();
```

## Key Features Implementation

### 1. Sales Recording

```javascript
// Frontend adds items to cart
cart = [
    { productId: 1, name: 'Product', price: 10, quantity: 2 }
];

// On completion, iterate and record
for (const item of cart) {
    API.post('sales/add', {
        product_id: item.productId,
        quantity: item.quantity,
        total_amount: item.price * item.quantity,
        payment_method: 'cash'
    });
}
```

### 2. Stock Management

- Product stock updated automatically on sale
- Admin can manually adjust stock
- Low stock alerts triggered when stock <= min_alert
- Audit trail for all stock changes

### 3. Audit Logging

Every action is logged:
```php
AuditLog::log($userId, 'SALE_RECORDED', 'Description');
```

### 4. Offline Mode

```javascript
// Check if online
if (OfflineMode.isOnline()) {
    // Normal API call
} else {
    // Queue for later sync
    OfflineMode.addSaleToQueue(saleData);
}

// When back online
OfflineMode.syncOfflineSales();
```

## Database Indexes

Key indexes for performance:

```sql
-- Users
INDEX idx_username (username)
INDEX idx_role (role)

-- Products
INDEX idx_stock (stock)
INDEX idx_expiry (expiry_date)
INDEX idx_name (name)

-- Sales
INDEX idx_product (product_id)
INDEX idx_staff (staff_id)
INDEX idx_date (created_at)

-- Audit Logs
INDEX idx_user (user_id)
INDEX idx_action (action)
INDEX idx_date (created_at)
```

## Security Considerations

### Password Security
- Stored as bcrypt hashes
- Never transmitted in plain text (HTTPS in production)
- Minimum 8 characters recommended

### SQL Injection Prevention
- All queries use parameterized statements
- Type casting for parameters
- No string concatenation in queries

### Session Security
- Session timeout after inactivity
- Session validation on each request
- PIN timeout for admin operations
- Automatic logout on session expiry

### Access Control
- Staff cannot edit/delete anything
- Staff cannot view audit logs
- Admin actions all logged
- Role-based endpoint protection

### Data Encryption
- HTTPS required for production
- Sensitive data not logged
- Secure cookies with HttpOnly flag

## Performance Optimization

### Database
- Indexes on frequently queried columns
- Prepared statements reduce parsing time
- Connection pooling (when applicable)

### Frontend
- Lazy loading for large lists
- Local caching of searches
- Async API calls
- Minimal DOM manipulation

### Caching Strategy
- Product list cached in localStorage
- Search results cached temporarily
- User session cached in localStorage

## Testing Workflow

### Unit Testing

Test individual components:
```php
// Test User model
$user = new User();
$id = $user->create('John', 'john', 'password123');
assert($id > 0);
```

### Integration Testing

Test API endpoints:
```javascript
// Test login
const response = await API.post('login', {
    username: 'admin',
    password: 'admin123'
});
assert(response.success === true);
```

### Manual Testing

1. **Admin Features**
   - Create products
   - Update stock
   - View reports
   - Check audit logs

2. **Staff Features**
   - Search products
   - Add sales
   - View personal stats
   - Use offline mode

3. **Security Tests**
   - Try unauthorized access
   - Verify audit logs
   - Test session timeout
   - Verify PIN protection

## Deployment Guide

### Pre-Deployment Checklist
- [ ] Change default credentials
- [ ] Generate secure JWT secret
- [ ] Enable HTTPS
- [ ] Set up database backups
- [ ] Configure environment variables
- [ ] Set correct file permissions
- [ ] Disable debug mode
- [ ] Set up logging
- [ ] Test all features

### Production Configuration

```env
APP_ENV=production
SESSION_TIMEOUT=1800
JWT_SECRET=<generate-secure-key>
DB_HOST=<production-host>
```

### Backup Strategy
- Daily database backups
- Keep 30 days retention
- Test restore procedure
- Document backup location

## Troubleshooting

### Common Issues

**Issue**: Database connection fails
- **Solution**: Verify .env credentials and MySQL service running

**Issue**: Sessions not persisting
- **Solution**: Check PHP session configuration and tmp directory permissions

**Issue**: Audit logs not recording
- **Solution**: Verify audit_logs table exists and user has INSERT permission

**Issue**: API returns 401 Unauthorized
- **Solution**: Check session validity and user role

### Debug Mode

Enable in `.env`:
```env
APP_ENV=development
```

This will show detailed error messages.

## Future Enhancements

1. Two-factor authentication
2. Email notifications for alerts
3. Barcode scanning integration
4. Mobile app version
5. Multi-store support
6. Advanced analytics dashboard
7. Inventory forecasting
8. Supplier management
9. Return/Refund tracking
10. Multi-currency support

## Performance Metrics

Target performance:
- Page load: < 2 seconds
- API response: < 500ms
- Database query: < 100ms
- Report generation: < 5 seconds

## Version History

### v1.0.0 (November 2025)
- Initial release
- Core features implemented
- Security features complete
- Documentation finalized

## Support & Maintenance

- Monthly security updates
- Quarterly feature updates
- Continuous monitoring
- User support via email/phone
