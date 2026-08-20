<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class ChatbotProxyController extends Controller
{
    public function proxyChat(Request $request)
    {
        // Validate request input
        $request->validate([
            'message' => 'required|string|max:1000',
            'history' => 'nullable|array'
        ]);

        // Dynamically get backend URL from Laravel .env with a fallback to port 8005
        $backendUrl = rtrim(env('CHATBOT_BACKEND_URL', 'http://127.0.0.1:8005'), '/') . '/chat';

        try {
            // Forward input to the local FastAPI RAG server with a timeout
            $response = Http::timeout(15)->post($backendUrl, [
                'message' => $request->input('message'),
                'history' => $request->input('history', [])
            ]);

            if ($response->successful()) {
                return response()->json($response->json(), $response->status());
            }

            Log::error('Chatbot backend returned error status: ' . $response->status() . ' - Body: ' . $response->body());
            return response()->json([
                'answer' => 'Sorry, the chatbot service encountered an internal error. Please try again later.'
            ], 500);

        } catch (\Exception $e) {
            Log::error('Chatbot proxy exception: ' . $e->getMessage());
            return response()->json([
                'answer' => 'Sorry, I am unable to connect to the assistant at the moment. Please try again later.'
            ], 500);
        }
    }
}
