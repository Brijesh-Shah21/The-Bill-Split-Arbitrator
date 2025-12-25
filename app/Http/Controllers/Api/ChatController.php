<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ChatConversation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class ChatController extends Controller
{
    public function parse(Request $request)
    {
        $request->validate([
            'chat_text' => 'required|string|min:10',
        ]);

        $chatText = $request->input('chat_text');
        $apiKey = config('services.openai.api_key');
        
        if (!$apiKey) {
            return response()->json([
                'error' => 'OpenAI API key not configured'
            ], 500);
        }

        try {
            // Call OpenAI API
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $apiKey,
                'Content-Type' => 'application/json',
            ])->post('https://api.openai.com/v1/chat/completions', [
                'model' => 'gpt-4',
                'messages' => [
                    [
                        'role' => 'system',
                        'content' => 'You are a bill splitting expert. Parse group chat conversations about shared expenses and calculate who owes what to whom.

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
- Calculate each person\'s balance (paid - share)
- Generate minimal settlements (who should pay whom to balance everything)
- Use positive amounts for money received, negative for money owed
- Return ONLY the JSON, no other text'
                    ],
                    [
                        'role' => 'user',
                        'content' => $chatText
                    ]
                ],
                'temperature' => 0.3,
                'max_tokens' => 2000
            ]);

            if (!$response->successful()) {
                Log::error('OpenAI API Error', [
                    'status' => $response->status(),
                    'body' => $response->body()
                ]);

                return response()->json([
                    'error' => 'Failed to parse conversation. Please try again.'
                ], $response->status());
            }

            $content = $response->json('choices.0.message.content');
            
            if (!$content) {
                return response()->json([
                    'error' => 'No response from AI'
                ], 500);
            }

            // Extract JSON from response
            $jsonMatch = preg_match('/\{[\s\S]*\}/', $content, $matches);
            if (!$jsonMatch) {
                return response()->json([
                    'error' => 'Could not parse AI response'
                ], 500);
            }

            $parsed = json_decode($matches[0], true);
            
            if (json_last_error() !== JSON_ERROR_NONE) {
                return response()->json([
                    'error' => 'Invalid JSON from AI response'
                ], 500);
            }

            // Structure the response
            $results = [
                'transactions' => $parsed['transactions'] ?? [],
                'breakdown' => $parsed['breakdown'] ?? [],
                'settlements' => $parsed['settlements'] ?? []
            ];

            // Store in database
            $conversation = ChatConversation::create([
                'chat_content' => $chatText,
                'parsed_results' => $results,
            ]);

            return response()->json([
                'success' => true,
                'data' => $results,
                'conversation_id' => $conversation->id
            ]);

        } catch (\Exception $e) {
            Log::error('Chat parsing error', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'error' => 'An error occurred while parsing the conversation'
            ], 500);
        }
    }
}
