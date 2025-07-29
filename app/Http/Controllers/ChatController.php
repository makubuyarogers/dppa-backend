<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Ramsey\Uuid\Uuid;

class ChatController extends Controller
{
    public function create()
    {
        return view('chat');
    }

    public function chat(Request $request)
    {
        $message = $request->input('message');
        $image_url = $request->input('image_url');
        $image_file = $request->file('image_file');

        $messages = [
            [
                'role' => 'user',
                'content' => [],
            ],
        ];

        if ($message) {
            $messages[0]['content'][] = [
                'type' => 'text',
                'text' => $message,
            ];
        }

        if ($image_url) {
            $messages[0]['content'][] = [
                'type' => 'image_url',
                'image_url' => [
                    'url' => $image_url,
                ],
            ];
        } elseif ($image_file) {
            $path = $image_file->store('images', 'public');
            $image_url = asset('storage/' . $path);
            $messages[0]['content'][] = [
                'type' => 'image_url',
                'image_url' => [
                    'url' => $image_url,
                ],
            ];
        }

        try {
            $request_id = Uuid::uuid4()->toString(); // Generate unique request_id
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . env('ZHIPU_API_KEY'),
                'Content-Type' => 'application/json',
            ])->post(env('ZHIPU_API_ENDPOINT'), [
                'model' => env('HUGGINGFACE_MODEL'),
                'messages' => $messages,
                'max_tokens' => 512,
                'temperature' => 0.7,
                'stream' => false,
                'request_id' => $request_id,
                'user_id' => 'guest-user',
            ]);

            // Log request and response details
            Log::info('Zhipu API Request:', [
                'endpoint' => env('ZHIPU_API_ENDPOINT'),
                'model' => env('HUGGINGFACE_MODEL'),
                'request_id' => $request_id,
                'payload' => $messages,
            ]);
            Log::info('Zhipu API Response:', [
                'status' => $response->status(),
                'headers' => $response->headers(),
                'body' => $response->json(),
            ]);

            // Check response status and structure
            if ($response->successful()) {
                $json = $response->json();
                if (isset($json['error'])) {
                    Log::error('Zhipu API Error:', ['error' => $json['error']]);
                    $errorMessage = $json['error']['message'] ?? 'Unknown API error';
                    return response()->json([
                        'reply' => "API Error: $errorMessage",
                    ], 500);
                }
                if (isset($json['choices'][0]['message']['content'])) {
                    $reply = $json['choices'][0]['message']['content'];
                } else {
                    Log::warning('Unexpected Zhipu API response format:', ['body' => $json]);
                    $reply = 'Unexpected response format: ' . json_encode($json);
                }
            } else {
                $json = $response->json();
                $errorMessage = $json['error']['message'] ?? 'HTTP ' . $response->status();
                Log::error('Zhipu API Request Failed:', [
                    'status' => $response->status(),
                    'body' => $json,
                ]);
                $reply = "API Error: $errorMessage";
            }
        } catch (\Exception $e) {
            Log::error('Zhipu API Exception:', [
                'message' => $e->getMessage(),
                'code' => $e->getCode(),
                'trace' => $e->getTraceAsString(),
            ]);
            $reply = 'Error connecting to Zhipu AI: ' . $e->getMessage();
        }

        return response()->json([
            'reply' => $reply,
        ]);
    }
}