# Bill Split Arbitrator

AI-powered web application that parses messy group chat conversations to figure out exactly who owes what to whom.

## Features

- 📝 Paste group chat text dumps
- 🤖 AI-powered parsing using OpenAI GPT-4
- 💰 Automatic calculation of expenses and settlements
- 📊 Visual breakdown of who paid what and who owes whom
- 🎨 Clean, modern UI with dark theme
- ⚡ No backend required - calls AI APIs directly from frontend

## Tech Stack

- **Vue.js 3** - Frontend framework
- **Vite** - Build tool and dev server
- **OpenAI API** - AI conversation parsing
- **Axios** - HTTP client

## Setup

1. **Install Node.js and npm (if not already installed):**
   ```bash
   # Install nvm (Node Version Manager)
   curl -o- https://raw.githubusercontent.com/nvm-sh/nvm/v0.39.0/install.sh | bash
   
   # Load nvm and install Node.js 20
   export NVM_DIR="$HOME/.nvm"
   [ -s "$NVM_DIR/nvm.sh" ] && \. "$NVM_DIR/nvm.sh"
   nvm install 20
   nvm use 20
   ```

2. **Install dependencies:**
   ```bash
   # Make sure nvm is loaded first
   export NVM_DIR="$HOME/.nvm"
   [ -s "$NVM_DIR/nvm.sh" ] && \. "$NVM_DIR/nvm.sh"
   npm install
   ```

3. **Set up your OpenAI API key:**
   - Copy `.env.example` to `.env`
   - Get your API key from [OpenAI Platform](https://platform.openai.com/api-keys)
   - Add your key to `.env`:
     ```
     VITE_OPENAI_API_KEY=sk-your-key-here
     ```

4. **Run the development server:**
   ```bash
   # Option 1: Use the startup script (recommended)
   ./start.sh
   
   # Option 2: Manual start (make sure nvm is loaded)
   export NVM_DIR="$HOME/.nvm"
   [ -s "$NVM_DIR/nvm.sh" ] && \. "$NVM_DIR/nvm.sh"
   npm run dev
   ```

4. **Build for production:**
   ```bash
   npm run build
   ```

## Usage

1. Paste a group chat conversation about shared expenses
2. Click "Parse & Calculate"
3. View the results:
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

## Notes

- This is a frontend-only application
- API calls are made directly from the browser
- Make sure to keep your API key secure and never commit it to version control
- The app uses GPT-4 for accurate parsing, but you can switch to GPT-3.5-turbo in the code for lower costs

