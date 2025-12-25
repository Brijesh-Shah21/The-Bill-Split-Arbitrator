#!/bin/bash

# Start script for Bill Split Arbitrator
# This script starts both Laravel and Vite servers

echo "🚀 Starting Bill Split Arbitrator..."

# Check if .env exists
if [ ! -f .env ]; then
    echo "❌ Error: .env file not found!"
    exit 1
fi

# Load nvm for Node.js
export NVM_DIR="$HOME/.nvm"
[ -s "$NVM_DIR/nvm.sh" ] && \. "$NVM_DIR/nvm.sh"

# Check if MySQL is running
if ! mysql -u root -p12345678 -e "SELECT 1" > /dev/null 2>&1; then
    echo "⚠️  Warning: MySQL connection failed. Make sure MySQL is running."
    echo "   Try: sudo systemctl start mysql"
fi

echo ""
echo "📦 Starting Laravel backend server..."
echo "   Backend will be available at: http://localhost:8000"
php artisan serve > /dev/null 2>&1 &
LARAVEL_PID=$!

echo "✅ Laravel server started (PID: $LARAVEL_PID)"
echo ""

echo "📦 Starting Vite frontend server..."
echo "   Frontend will be available at: http://localhost:5173"
echo "   Open this URL in your browser!"
echo ""

# Start Vite in foreground so user can see output
npm run dev

# Cleanup on exit
trap "kill $LARAVEL_PID 2>/dev/null" EXIT

