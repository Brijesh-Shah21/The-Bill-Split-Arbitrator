# Next Steps After MySQL Fix

## Step 1: Verify MySQL is Running

Check if MySQL is running:
```bash
sudo systemctl status mysql
```

If it's not running, start it:
```bash
sudo systemctl start mysql
```

## Step 2: Set MySQL Root Password in .env

If you set a password during the fix script, update your `.env` file:

```bash
nano .env
```

Update this line:
```
DB_PASSWORD=your_mysql_password_here
```

If you didn't set a password and want to remove it:
```bash
mysql -u root -p
# Enter your current password, then:
ALTER USER 'root'@'localhost' IDENTIFIED BY '';
FLUSH PRIVILEGES;
exit;
```

Then keep `DB_PASSWORD=` empty in `.env`.

## Step 3: Create Database (if not already created)

If the database wasn't created by the script:
```bash
# With password:
mysql -u root -p -e "CREATE DATABASE IF NOT EXISTS bill_split_arbitrator CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"

# Without password:
mysql -u root -e "CREATE DATABASE IF NOT EXISTS bill_split_arbitrator CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
```

## Step 4: Run Laravel Migrations

```bash
cd /var/www/The-Bill-Split-Arbitrator
php artisan migrate
```

This will create the `chat_conversations` table.

## Step 5: Verify Database Connection

Test the connection:
```bash
php artisan tinker
# Then in tinker:
DB::connection()->getPdo();
# Should show PDO connection info
exit
```

## Step 6: Start the Application

### Terminal 1: Start Laravel Backend
```bash
cd /var/www/The-Bill-Split-Arbitrator
php artisan serve
```
This will start Laravel on http://localhost:8000

### Terminal 2: Start Vite Frontend
```bash
cd /var/www/The-Bill-Split-Arbitrator
export NVM_DIR="$HOME/.nvm"
[ -s "$NVM_DIR/nvm.sh" ] && \. "$NVM_DIR/nvm.sh"
npm run dev
```
This will start Vite on http://localhost:5173

## Step 7: Access the Application

Open your browser and go to:
- **http://localhost:5173** (Vite dev server with hot reload)

The app should now be fully functional with MySQL database!

## Troubleshooting

### If migrations fail:
- Check MySQL is running: `sudo systemctl status mysql`
- Verify database exists: `mysql -u root -p -e "SHOW DATABASES;"`
- Check .env file has correct credentials

### If you can't connect to MySQL:
- Try: `mysql -u root -p` (with password)
- Or: `mysql -u root` (without password)
- Reset password if needed (see Step 2)

