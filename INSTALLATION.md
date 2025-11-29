# StoreKeeper Guard Installation Guide

## Quick Start

### 1. Prerequisites
- PHP 7.4 or higher with mysqli extension
- MySQL 5.7+ or MariaDB 10.2+
- A web server (Apache, Nginx, or PHP built-in)

### 2. Database Setup

#### Option A: Using PHPMyAdmin
1. Create a new database called `storekeeper_guard`
2. Import the `database/schema.sql` file
3. Update `.env` with your database credentials

#### Option B: Using Command Line
```bash
mysql -u root -p -e "CREATE DATABASE storekeeper_guard;"
mysql -u root -p storekeeper_guard < database/schema.sql
```

#### Option C: Using Setup Script
```bash
php database/setup.php
```

### 3. Configure Application

Edit `.env`:
```env
DB_HOST=localhost
DB_USER=root
DB_PASS=your_password
DB_NAME=storekeeper_guard
```

### 4. Run Application

Using PHP built-in server:
```bash
cd storekeeper-guard
php -S localhost:8000 -t public
```

Then visit: http://localhost:8000/views/login.html

### 5. Default Credentials

**Admin Account**
- Username: `admin`
- Password: `admin123`
- PIN: `1234`

**Staff Account**
- Username: `staff`
- Password: `staff123`

**⚠️ IMPORTANT: Change these credentials in production!**

## Server Configuration

### Apache
```apache
<Directory /path/to/storekeeper-guard/public>
    AllowOverride All
    Require all granted
</Directory>
```

### Nginx
```nginx
location /api {
    try_files $uri $uri/ /api.php?$query_string;
}
```

## Troubleshooting

### Database Connection Error
1. Check database server is running
2. Verify credentials in `.env`
3. Check user has CREATE/INSERT/SELECT permissions

### File Upload Issues
- Ensure `uploads/` directory is writable
- Check file permissions: `chmod 755 uploads/`

### Session Issues
- Ensure `tmp/` directory exists and is writable
- Check PHP session configuration

### Performance Issues
- Enable MySQL query indexing
- Implement caching layer
- Optimize database queries

## Deployment Checklist

- [ ] Change default credentials
- [ ] Generate secure JWT secret
- [ ] Set up database backups
- [ ] Enable HTTPS
- [ ] Configure firewall rules
- [ ] Set up monitoring
- [ ] Review security settings
- [ ] Test all features
- [ ] Set up logging

## Support

For issues, check:
1. PHP error logs
2. MySQL error logs
3. Browser console (F12)
4. Application documentation
