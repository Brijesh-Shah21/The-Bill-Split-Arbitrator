<template>
  <div class="app">
    <header class="header">
      <h1 class="title">
        <span class="icon">⚖️</span>
        Bill Split Arbitrator
      </h1>
      <p class="subtitle">Paste your group chat and let AI figure out who owes what</p>
    </header>

    <main class="main-content">
      <div class="input-section">
        <div class="input-wrapper">
          <label for="chat-input" class="input-label">
            Paste your group chat conversation here
          </label>
          <textarea
            id="chat-input"
            v-model="chatText"
            class="chat-input"
            placeholder="Example:&#10;Alice: I paid $120 for the hotel&#10;Bob: I got dinner, $45&#10;Charlie: I'll cover the gas, $30&#10;Alice: Bob, can you send me $60?&#10;..."
            rows="10"
          ></textarea>
          <div class="input-footer">
            <button
              @click="parseChat"
              :disabled="!chatText.trim() || isLoading"
              class="parse-button"
            >
              <span v-if="!isLoading">🔍 Parse & Calculate</span>
              <span v-else>⏳ Processing...</span>
            </button>
            <button
              @click="clearAll"
              :disabled="isLoading"
              class="clear-button"
            >
              Clear
            </button>
          </div>
        </div>
      </div>

      <div v-if="error" class="error-message">
        <span class="error-icon">⚠️</span>
        {{ error }}
      </div>

      <div v-if="results && !isLoading" class="results-section">
        <h2 class="results-title">💰 Settlement Summary</h2>
        
        <div class="summary-cards">
          <div class="summary-card">
            <div class="card-label">Total Expenses</div>
            <div class="card-value">${{ totalExpenses.toFixed(2) }}</div>
          </div>
          <div class="summary-card">
            <div class="card-label">People Involved</div>
            <div class="card-value">{{ peopleCount }}</div>
          </div>
          <div class="summary-card">
            <div class="card-label">Fair Share</div>
            <div class="card-value">${{ fairShare.toFixed(2) }}</div>
          </div>
        </div>

        <div class="transactions-section">
          <h3 class="section-title">📋 Transactions</h3>
          <div class="transactions-list">
            <div
              v-for="(transaction, index) in results.transactions"
              :key="index"
              class="transaction-item"
            >
              <div class="transaction-icon">💸</div>
              <div class="transaction-details">
                <div class="transaction-person">{{ transaction.person }}</div>
                <div class="transaction-description">{{ transaction.description }}</div>
              </div>
              <div class="transaction-amount" :class="transaction.amount >= 0 ? 'positive' : 'negative'">
                {{ transaction.amount >= 0 ? '+' : '' }}${{ Math.abs(transaction.amount).toFixed(2) }}
              </div>
            </div>
          </div>
        </div>

        <div class="settlements-section">
          <h3 class="section-title">💳 Who Pays Whom</h3>
          <div class="settlements-list">
            <div
              v-for="(settlement, index) in results.settlements"
              :key="index"
              class="settlement-item"
            >
              <div class="settlement-arrow">
                <span class="from-person">{{ settlement.from }}</span>
                <span class="arrow">→</span>
                <span class="to-person">{{ settlement.to }}</span>
              </div>
              <div class="settlement-amount">${{ settlement.amount.toFixed(2) }}</div>
            </div>
            <div v-if="results.settlements.length === 0" class="no-settlements">
              ✅ Everyone is settled up!
            </div>
          </div>
        </div>

        <div class="breakdown-section">
          <h3 class="section-title">📊 Individual Breakdown</h3>
          <div class="breakdown-list">
            <div
              v-for="(person, name) in results.breakdown"
              :key="name"
              class="breakdown-item"
            >
              <div class="breakdown-name">{{ name }}</div>
              <div class="breakdown-details">
                <div class="breakdown-paid">Paid: ${{ person.paid.toFixed(2) }}</div>
                <div class="breakdown-share">Share: ${{ person.share.toFixed(2) }}</div>
                <div class="breakdown-balance" :class="person.balance >= 0 ? 'owed' : 'owes'">
                  {{ person.balance >= 0 ? 'Owed' : 'Owes' }}: ${{ Math.abs(person.balance).toFixed(2) }}
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </main>

    <footer class="footer">
      <p>Powered by AI • No backend required</p>
    </footer>
  </div>
</template>

<script>
import axios from 'axios'

export default {
  name: 'App',
  data() {
    return {
      chatText: '',
      isLoading: false,
      error: null,
      results: null
    }
  },
  computed: {
    totalExpenses() {
      if (!this.results?.breakdown) return 0
      return Object.values(this.results.breakdown).reduce((sum, person) => sum + person.paid, 0)
    },
    peopleCount() {
      if (!this.results?.breakdown) return 0
      return Object.keys(this.results.breakdown).length
    },
    fairShare() {
      if (this.peopleCount === 0) return 0
      return this.totalExpenses / this.peopleCount
    }
  },
  methods: {
    async parseChat() {
      if (!this.chatText.trim()) {
        this.error = 'Please paste a conversation first'
        return
      }

      this.isLoading = true
      this.error = null
      this.results = null

      try {
        // Call OpenAI API directly from frontend
        const apiKey = import.meta.env.VITE_OPENAI_API_KEY
        if (!apiKey) {
          throw new Error('OpenAI API key not found. Please set VITE_OPENAI_API_KEY in your .env file')
        }

        const response = await axios.post(
          'https://api.openai.com/v1/chat/completions',
          {
            model: 'gpt-4',
            messages: [
              {
                role: 'system',
                content: `You are a bill splitting expert. Parse group chat conversations about shared expenses and calculate who owes what to whom.

Return ONLY a valid JSON object with this exact structure:
{
  "transactions": [
    {"person": "Name", "description": "What they paid for", "amount": 120.00}
  ],
  "breakdown": {
    "Name": {"paid": 120.00, "share": 60.00, "balance": 60.00}
  },
  "settlements": [
    {"from": "Name1", "to": "Name2", "amount": 30.00}
  ]
}

Rules:
- Extract all payments and expenses mentioned
- Calculate fair share (total / number of people)
- Calculate each person's balance (paid - share)
- Generate minimal settlements (who should pay whom to balance everything)
- Use positive amounts for money received, negative for money owed
- Return ONLY the JSON, no other text`
              },
              {
                role: 'user',
                content: this.chatText
              }
            ],
            temperature: 0.3,
            max_tokens: 2000
          },
          {
            headers: {
              'Authorization': `Bearer ${apiKey}`,
              'Content-Type': 'application/json'
            }
          }
        )

        const content = response.data.choices[0].message.content.trim()
        
        // Extract JSON from response (in case there's extra text)
        const jsonMatch = content.match(/\{[\s\S]*\}/)
        if (!jsonMatch) {
          throw new Error('Could not parse AI response')
        }

        const parsed = JSON.parse(jsonMatch[0])
        
        // Validate and structure the response
        this.results = {
          transactions: parsed.transactions || [],
          breakdown: parsed.breakdown || {},
          settlements: parsed.settlements || []
        }

      } catch (err) {
        console.error('Error parsing chat:', err)
        if (err.response?.data?.error?.message) {
          this.error = `AI Error: ${err.response.data.error.message}`
        } else if (err.message) {
          this.error = err.message
        } else {
          this.error = 'Failed to parse conversation. Please check your API key and try again.'
        }
      } finally {
        this.isLoading = false
      }
    },
    clearAll() {
      this.chatText = ''
      this.results = null
      this.error = null
    }
  }
}
</script>

