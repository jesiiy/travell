<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class ChatController extends Controller
{
    public function send(Request $request)
    {
        $message = (string) $request->input('message', '');
        $apiUrl = config('services.chatbot.url');
        $apiKey = config('services.chatbot.key');
        $provider = config('services.chatbot.provider');
        $model = config('services.chatbot.model');
        $title = config('services.chatbot.title');

        if (!$apiUrl || !$apiKey) {
            return response()->json([
                'status' => 'error',
                'message' => 'Chatbot belum dikonfigurasi. Kirim API untuk integrasi.',
            ], 501);
        }

        if ($message === '') {
            return response()->json([
                'status' => 'error',
                'message' => 'Pesan kosong',
            ], 422);
        }

        $origin = $request->getSchemeAndHttpHost();
        $headers = [
            'Authorization' => "Bearer {$apiKey}",
            'Accept' => 'application/json',
            'Content-Type' => 'application/json',
            'Referer' => $origin,
            'X-Title' => $title ?: 'Travel Assistant',
        ];

        $payload = null;
        if (($provider && strtolower($provider) === 'openrouter') || str_contains((string)$apiUrl, 'openrouter.ai')) {
            $payload = [
                'model' => $model ?: 'openai/gpt-4o-mini',
                'messages' => [
                    ['role' => 'user', 'content' => $message],
                ],
            ];
        } else {
            $payload = [
                'message' => $message,
            ];
        }

        $resp = Http::withHeaders($headers)->post($apiUrl, $payload);

        if ($resp->failed()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Gagal menghubungi layanan chatbot',
                'detail' => $resp->json(),
            ], 502);
        }

        $json = $resp->json();
        $replyText = $json['choices'][0]['message']['content'] ?? ($json['reply'] ?? null);
        if ($replyText === null) {
            return response()->json([
                'status' => 'error',
                'message' => 'Balasan tidak tersedia',
                'raw' => $json,
            ], 502);
        }

        return response()->json([
            'status' => 'ok',
            'reply' => $replyText,
            'raw' => $json,
        ]);
    }
}
