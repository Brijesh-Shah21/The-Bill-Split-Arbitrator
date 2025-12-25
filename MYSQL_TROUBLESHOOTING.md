# MySQL Troubleshooting Guide

If MySQL service is failing to start, here are common solutions:

## Check MySQL Error Log

```bash
sudo tail -50 /var/log/mysql/error.log
```

## Common Issues and Solutions

### 1. Permission Issues with Data Directory

If you see permission errors:
```bash
sudo chown -R mysql:mysql /var/lib/mysql
sudo chmod 755 /var/lib/mysql
```

### 2. Missing Socket Directory

Create the socket directory:
```bash
sudo mkdir -p /var/run/mysqld
sudo chown mysql:mysql /var/run/mysqld
```

### 3. Corrupted Data Files

If MySQL data is corrupted, you may need to reinitialize:
```bash
# WARNING: This will delete all MySQL data!
sudo systemctl stop mysql
sudo rm -rf /var/lib/mysql/*
sudo mysql_install_db --user=mysql --basedir=/usr --datadir=/var/lib/mysql
sudo systemctl start mysql
```

### 4. Port Already in Use

Check if port 3306 is in use:
```bash
sudo netstat -tlnp | grep 3306
# or
sudo ss -tlnp | grep 3306
```

If something else is using it, either stop that service or change MySQL port in `/etc/mysql/mysql.conf.d/mysqld.cnf`

### 5. Check MySQL Configuration

Check MySQL configuration files:
```bash
sudo cat /etc/mysql/mysql.conf.d/mysqld.cnf
```

### 6. Reset MySQL Root Password (if needed)

If you can't access MySQL:
```bash
sudo systemctl stop mysql
sudo mysqld_safe --skip-grant-tables &
mysql -u root
# Then in MySQL:
FLUSH PRIVILEGES;
ALTER USER 'root'@'localhost' IDENTIFIED BY 'new_password';
exit;
sudo systemctl restart mysql
```

### 7. Reinstall MySQL (Last Resort)

If nothing else works:
```bash
sudo apt-get remove --purge mysql-server mysql-common mysql-client
sudo apt-get autoremove
sudo apt-get autoclean
sudo rm -rf /var/lib/mysql
sudo apt-get install mysql-server
```

## Start MySQL Service

After fixing issues:
```bash
sudo systemctl start mysql
sudo systemctl enable mysql
sudo systemctl status mysql
```

## Test MySQL Connection

```bash
mysql -u root -p
# or if no password:
mysql -u root
```

## Create Database for Bill Split Arbitrator

Once MySQL is running:
```bash
mysql -u root -p -e "CREATE DATABASE IF NOT EXISTS bill_split_arbitrator CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
```

