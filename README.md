# StoreKeeper Guard - Secure Inventory & Sales Logging System

A modern, secure, and scalable inventory management and sales logging system built with PHP, HTML, Tailwind CSS, and JavaScript.

## Features

### 🔐 Security
- Role-based access control (Admin & Staff)
- Password hashing with bcrypt
- PIN-protected admin actions
- Complete audit logging of all actions
- Session management with automatic timeout
- Anti-theft protections (no staff edit/delete)

### 📊 Admin Features
- Full dashboard with comprehensive insights
- Product management (add, update, delete, adjust stock)
- Real-time low stock alerts
- Expiry date tracking
- Daily and monthly reports with export capability
- Complete audit log access
- Staff performance tracking

### 👥 Staff Features
- Sales dashboard with personal statistics
- Intuitive sales logger with product search
- Shopping cart functionality
- Multiple payment method support
- Read-only inventory view
- Activity feed and alerts

### 💼 Reporting
- Daily sales reports with statistics
- Monthly revenue tracking
- Payment method breakdown
- Staff performance metrics
- Exportable reports (CSV format)

### 🔌 Offline Mode
- Sales can be recorded offline
- Automatic sync when connection restored
- Queue management for offline transactions

## Project Structure

```
storekeeper-guard/
├── public/
│   ├── api.php                 # Main API endpoint
│   ├── css/
│   │   └── style.css           # Custom styles
│   └── js/
│       └── api.js              # API helper functions
├── src/
│   ├── Auth.php                # Authentication class
│   ├── AuditLog.php            # Audit logging class
│   ├── Database.php            # Database connection
│   ├── Response.php            # Response formatting
│   ├── controllers/            # API controllers
│   ├── models/
│   │   ├── User.php
│   │   ├── Product.php
│   │   └── Sale.php
│   └── middleware/             # Request middleware
├── views/
│   ├── login.html              # Login page
│   ├── admin-dashboard.html    # Admin interface
│   └── staff-dashboard.html    # Staff interface
├── database/
│   ├── schema.sql              # Database schema
│   └── setup.php               # Database setup script
└── .env                        # Configuration file
```

## Installation & Setup

### Prerequisites
- PHP 7.4+ with mysqli extension
- MySQL 5.7+
- Modern web browser

### Steps

1. **Clone/Extract the project**
   ```bash
   cd storekeeper-guard
   ```

2. **Configure environment**
   - Edit `.env` file with your database credentials
   - Generate a secure JWT secret
   - Set admin PIN (4 digits)

3. **Setup database**
   ```bash
   php database/setup.php
   ```

4. **Start server**
   ```bash
   # Using PHP built-in server
   php -S localhost:8000 -t public
   ```

5. **Access the application**
   - Login: http://localhost:8000/views/login.html
   - Admin: username=`admin`, password=`admin123`
   - Staff: username=`staff`, password=`staff123`

## API Endpoints

### Authentication
- `POST /login` - User login
- `POST /logout` - User logout

### Products
- `GET /products/list` - Get all products
- `GET /products/search?q=query` - Search products
- `POST /products/add` - Add new product (Admin only)
- `POST /products/update` - Update product (Admin only)
- `POST /products/update-stock` - Adjust stock (Admin only)

### Sales
- `POST /sales/add` - Record a sale
- `GET /sales/today` - Get today's sales
- `GET /sales/all` - Get all sales

### Alerts
- `GET /alerts/low-stock` - Low stock items
- `GET /alerts/expiring` - Expiring products

### Reports
- `GET /reports/daily` - Daily report
- `GET /reports/monthly` - Monthly report

### Audit
- `GET /audit/logs` - View audit logs (Admin only)

## Database Schema

### Users Table
```sql
- id (INT, PK)
- name (VARCHAR)
- username (VARCHAR, UNIQUE)
- password (VARCHAR, hashed)
- role (ENUM: admin, staff)
- admin_pin (VARCHAR)
- created_at (TIMESTAMP)
```

### Products Table
```sql
- id (INT, PK)
- name (VARCHAR)
- price (DECIMAL)
- stock (INT)
- min_alert (INT)
- expiry_date (DATE)
- created_by (INT, FK)
- created_at (TIMESTAMP)
```

### Sales Table
```sql
- id (INT, PK)
- product_id (INT, FK)
- quantity (INT)
- total_amount (DECIMAL)
- payment_method (VARCHAR)
- staff_id (INT, FK)
- created_at (TIMESTAMP)
```

### Audit Logs Table
```sql
- id (INT, PK)
- action (VARCHAR)
- user_id (INT, FK)
- description (TEXT)
- created_at (TIMESTAMP)
```

## Configuration

Edit `.env` file to customize:

```env
DB_HOST=localhost
DB_USER=root
DB_PASS=
DB_NAME=storekeeper_guard
DB_PORT=3306
APP_NAME=StoreKeeper Guard
JWT_SECRET=your-secret-key
SESSION_TIMEOUT=3600
PIN_LENGTH=4
```

## Security Features

1. **Password Security**
   - Bcrypt hashing
   - Secure password comparison
   - Change password functionality

2. **Access Control**
   - Role-based permissions
   - Staff restrictions (read-only inventory)
   - Admin PIN verification for sensitive actions

3. **Audit Trail**
   - All actions logged with user ID and timestamp
   - Searchable audit logs
   - Export capability

4. **Session Management**
   - Automatic timeout after inactivity
   - Session validation on each request
   - Secure logout

5. **Input Validation**
   - Server-side validation
   - SQL injection prevention
   - XSS protection

## Browser Support

- Chrome/Edge 90+
- Firefox 88+
- Safari 14+
- Mobile browsers (iOS Safari, Chrome Mobile)

## Performance

- Optimized database queries with indexes
- Responsive design for all screen sizes
- Lazy loading for large datasets
- Caching for product searches

## License

Private - All rights reserved

## Support

For issues or questions, contact the development team.

## Version

Current Version: 1.0.0
Last Updated: November 2025
