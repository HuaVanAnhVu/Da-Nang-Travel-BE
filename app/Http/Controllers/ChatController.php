<?php

namespace App\Http\Controllers;

use App\Services\AiChatService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ChatController extends Controller
{
    public function send(Request $request, AiChatService $ai): JsonResponse
    {
        $data = $request->validate([
            'message'           => 'required|string|min:2|max:500', // Chặn tin nhắn quá dài đốt token
            'history'           => 'sometimes|array|max:4',
            'history.*.role'    => 'required|in:user,assistant',
            'history.*.content' => 'required|string|max:2000',
        ]);

        try {
            $result = $ai->chat($data['message'], $data['history'] ?? []);
            return response()->json($result);
        } catch (\Throwable $e) {
            return response()->json([
                'status'  => 0,
                'message' => $e->getMessage(),
                'error'   => $e->getMessage(),
            ]);
        }
    }
}
