#!/bin/bash

# StoreKeeper Guard Setup Script for Linux/Mac

echo "================================"
echo "StoreKeeper Guard Setup"
echo "================================"

# Check PHP
if ! command -v php &> /dev/null; then
    echo "ERROR: PHP is not installed"
    exit 1
fi

echo "✓ PHP detected: $(php -v | head -n 1)"

# Check MySQL
if ! command -v mysql &> /dev/null; then
    echo "WARNING: MySQL CLI not found (optional)"
else
    echo "✓ MySQL detected"
fi

# Create required directories
echo "Creating directories..."
mkdir -p database backup logs

# Set permissions
echo "Setting permissions..."
chmod 755 database
chmod 755 public/js
chmod 755 public/css

# Copy .env if not exists
if [ ! -f .env ]; then
    echo "Creating .env file..."
    cp .env.example .env 2>/dev/null || echo "DB_HOST=localhost" > .env
    echo "⚠ Please edit .env with your database credentials"
fi

# Run database setup
echo ""
echo "Setting up database..."
php database/setup.php

echo ""
echo "================================"
echo "✓ Setup Complete!"
echo "================================"
echo ""
echo "Next steps:"
echo "1. Edit .env file with your database credentials"
echo "2. Run: php -S localhost:8000 -t public"
echo "3. Visit: http://localhost:8000/views/login.html"
echo ""
echo "Default credentials:"
echo "  Admin: admin / admin123"
echo "  Staff: staff / staff123"
echo ""
