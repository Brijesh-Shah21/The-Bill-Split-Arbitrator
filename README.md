# Bill Split Arbitrator

AI-powered web application that parses messy group chat conversations to figure out exactly who owes what to whom.

## Features

- 📝 Paste group chat text dumps
- 🤖 AI-powered parsing using OpenAI GPT-4 (via Laravel backend)
- 💰 Automatic calculation of expenses and settlements
- 📊 Visual breakdown of who paid what and who owes whom
- 🎨 Clean, modern UI with dark theme
- 💾 Database storage of all chat conversations and parsed results
- ⚡ Laravel + Vue.js full-stack application

## Tech Stack

- **Laravel 12** - Backend framework
- **Vue.js 3** - Frontend framework
- **Vite** - Build tool and dev server
- **OpenAI API** - AI conversation parsing
- **MySQL 8.0+** - Database
- **Axios** - HTTP client

## Setup

### Prerequisites

1. **PHP 8.4+** with extensions:
   - PDO MySQL (php8.4-mysql)
   - OpenSSL
   - PDO
   - Mbstring
   - Tokenizer
   - XML
   - Ctype
   - JSON

2. **MySQL 8.0+** - Database server

3. **Composer** - PHP dependency manager

4. **Node.js 20+** and **npm**

### Installation Steps

1. **Install MySQL and PHP MySQL extension** (if not already installed):
   ```bash
   sudo apt-get install mysql-server php8.4-mysql
   sudo systemctl start mysql
   sudo systemctl enable mysql
   ```

   **If MySQL fails to start** (version downgrade error):
   ```bash
   # Run the fix script
   ./fix_mysql.sh
   ```
   Or manually:
   ```bash
   sudo systemctl stop mysql
   sudo mv /var/lib/mysql /var/lib/mysql.backup
   sudo mkdir -p /var/lib/mysql
   sudo chown mysql:mysql /var/lib/mysql
   sudo mysqld --initialize-insecure --user=mysql --datadir=/var/lib/mysql
   sudo chown -R mysql:mysql /var/lib/mysql
   sudo systemctl start mysql
   ```

2. **Create MySQL database:**
   ```bash
   mysql -u root -p -e "CREATE DATABASE IF NOT EXISTS bill_split_arbitrator CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
   ```
   Or if MySQL root has no password:
   ```bash
   mysql -u root -e "CREATE DATABASE IF NOT EXISTS bill_split_arbitrator CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
   ```

3. **Configure database in `.env` file:**
   Make sure your `.env` has:
   ```
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=bill_split_arbitrator
   DB_USERNAME=root
   DB_PASSWORD=your_mysql_password_here
   ```

4. **Install Composer dependencies:**
   ```bash
   composer install
   ```

5. **Install Node.js dependencies:**
   ```bash
   # Make sure nvm is loaded
   export NVM_DIR="$HOME/.nvm"
   [ -s "$NVM_DIR/nvm.sh" ] && \. "$NVM_DIR/nvm.sh"
   npm install
   ```

6. **Set up environment:**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

7. **Configure your OpenAI API key:**
   Edit `.env` file and add:
   ```
   OPENAI_API_KEY=sk-your-openai-api-key-here
   ```
   Get your API key from [OpenAI Platform](https://platform.openai.com/api-keys)

8. **Run database migrations:**
   ```bash
   php artisan migrate
   ```

9. **Start the development server:**
   ```bash
   # Terminal 1: Laravel backend
   php artisan serve
   
   # Terminal 2: Vite frontend (in a new terminal)
   export NVM_DIR="$HOME/.nvm"
   [ -s "$NVM_DIR/nvm.sh" ] && \. "$NVM_DIR/nvm.sh"
   npm run dev
   ```

   Or use the startup script:
   ```bash
   ./start.sh  # This starts the Vite dev server
   ```

8. **Access the application:**
   - Frontend: http://localhost:5173 (Vite dev server)
   - Backend API: http://localhost:8000 (Laravel server)

## Usage

1. Open the application in your browser
2. Paste a group chat conversation about shared expenses
3. Click "Parse & Calculate"
4. View the results:
   - **Summary**: Total expenses, people involved, fair share
   - **Transactions**: All payments mentioned in the chat
   - **Settlements**: Who should pay whom to balance everything
   - **Individual Breakdown**: Each person's paid amount, share, and balance

## Example Chat Format

```
Alice: I paid $120 for the hotel room
Bob: I got dinner last night, $45
Charlie: I'll cover the gas, $30
Alice: Bob, can you send me $60?
Charlie: I also paid for parking, $15
```

The AI will parse this and calculate:
- Total expenses: $210
- Fair share per person: $70
- Who owes what to balance everything out

## Database

All chat conversations are stored in the `chat_conversations` table with:
- `chat_content` - The original chat text
- `parsed_results` - The AI parsed results (JSON)
- `created_at` / `updated_at` - Timestamps

## API Endpoints

- `POST /api/parse-chat` - Parse a chat conversation
  - Body: `{ "chat_text": "..." }`
  - Returns: `{ "success": true, "data": {...}, "conversation_id": 1 }`

## Notes

- The OpenAI API key is stored securely in the `.env` file (never commit this!)
- All API calls go through the Laravel backend for security
- Chat conversations are automatically saved to the database
- The app uses GPT-4 for accurate parsing, but you can switch to GPT-3.5-turbo in the controller for lower costs

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
