<?php

namespace App\Http\Controllers\Api;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;

class ChatProxyController extends Controller
{
    public function chat(Request $request)
    {
        $data = $request->validate([
            'messages' => ['required', 'array', 'min:1'],
            'messages.*.role' => ['required', 'in:user,assistant'],
            'messages.*.content' => ['required', 'string', 'max:48000'],
        ]);

        try {
            $response = Http::timeout(180)
                ->accept('application/json')
                ->post(config('services.ai_chat.url'), [
                    'messages' => $data['messages'],
                ]);

            return response($response->body(), $response->status())
                ->header(
                    'Content-Type',
                    $response->header('Content-Type', 'application/json')
                );
        } catch (\Throwable $e) {
            Log::error('AI chat proxy failed', [
                'message' => $e->getMessage(),
            ]);

            return response()->json([
                'error' => 'AI service connection failed.',
                'details' => config('app.debug')
                    ? $e->getMessage()
                    : null,
            ], 502);
        }
    }
}
