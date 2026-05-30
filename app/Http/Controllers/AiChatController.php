<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class AiChatController extends Controller
{
    public function index()
    {
        return view('ai.chat');
    }

    public function ask(Request $request)
    {
        $request->validate([
            'message' => ['required', 'string', 'max:1000'],
        ]);

        $apiKey = trim((string) config('services.groq.api_key'));
        $model = config('services.groq.model', 'llama-3.1-8b-instant');

        if (!$apiKey) {
            return response()->json([
                'reply' => 'Groq error: API key belum kebaca. Cek GROQ_API_KEY di file .env, lalu jalankan php artisan config:clear.',
            ]);
        }

        $user = auth()->user();

        $systemPrompt = 'Kamu adalah AI Career Assistant di website WorkerPro. Jawab dengan bahasa Indonesia yang ramah, singkat, jelas, dan mudah dipahami. Bantu user tentang karier, skill, pelatihan, lowongan kerja, CV, interview, dan jaminan sosial. Jangan jawab terlalu panjang.';

        try {
            $response = Http::withToken($apiKey)
                ->acceptJson()
                ->timeout(60)
                ->post('https://api.groq.com/openai/v1/chat/completions', [
                    'model' => $model,
                    'messages' => [
                        [
                            'role' => 'system',
                            'content' => $systemPrompt,
                        ],
                        [
                            'role' => 'user',
                            'content' => 'Nama user: ' . ($user->name ?? 'User') . "\n\nPertanyaan user: " . $request->message,
                        ],
                    ],
                    'temperature' => 0.7,
                    'max_tokens' => 600,
                ]);

            $data = $response->json();

            if ($response->failed()) {
                $message = data_get($data, 'error.message')
                    ?? data_get($data, 'message')
                    ?? 'Error tidak diketahui dari Groq.';

                return response()->json([
                    'reply' => 'Groq error: ' . $message,
                    'debug' => $data,
                ]);
            }

            $reply = data_get($data, 'choices.0.message.content');

            return response()->json([
                'reply' => $reply ?: 'Maaf, AI belum bisa menjawab saat ini.',
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'reply' => 'Laravel error: ' . $e->getMessage(),
            ]);
        }
    }
}