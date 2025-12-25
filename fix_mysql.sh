#!/bin/bash

# MySQL Fix Script for Version Downgrade Issue
# This script will reinitialize MySQL data directory

echo "⚠️  WARNING: This will delete all existing MySQL data!"
echo "Press Ctrl+C to cancel, or wait 5 seconds to continue..."
sleep 5

echo "Stopping MySQL service..."
sudo systemctl stop mysql

echo "Backing up current data directory (if it exists)..."
sudo mv /var/lib/mysql /var/lib/mysql.backup.$(date +%Y%m%d_%H%M%S) 2>/dev/null || true

echo "Creating new MySQL data directory..."
sudo mkdir -p /var/lib/mysql
sudo chown mysql:mysql /var/lib/mysql

echo "Initializing MySQL data directory..."
sudo mysqld --initialize-insecure --user=mysql --datadir=/var/lib/mysql

echo "Setting proper permissions..."
sudo chown -R mysql:mysql /var/lib/mysql
sudo chmod 755 /var/lib/mysql

echo "Creating socket directory..."
sudo mkdir -p /var/run/mysqld
sudo chown mysql:mysql /var/run/mysqld

echo "Starting MySQL service..."
sudo systemctl start mysql

echo "Waiting for MySQL to start..."
sleep 3

echo "Setting root password (optional - leave empty for no password)..."
read -p "Enter MySQL root password (or press Enter for no password): " MYSQL_PASSWORD

if [ -z "$MYSQL_PASSWORD" ]; then
    echo "No password set for root user"
else
    mysql -u root -e "ALTER USER 'root'@'localhost' IDENTIFIED BY '$MYSQL_PASSWORD';" 2>/dev/null || echo "Password already set or error occurred"
fi

echo "Creating database for Bill Split Arbitrator..."
mysql -u root ${MYSQL_PASSWORD:+-p$MYSQL_PASSWORD} -e "CREATE DATABASE IF NOT EXISTS bill_split_arbitrator CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;" 2>/dev/null

echo "✅ MySQL should now be working!"
echo "Test with: mysql -u root${MYSQL_PASSWORD:+-p}"

