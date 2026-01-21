<?php

namespace App\Http\Controllers;

use App\Models\Message;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class MessageController extends Controller
{
    public function store(Request $request)
    {
        $auth = $request->user();

        $validated = $request->validate([
            'receiver_id' => ['required', 'integer', Rule::exists('users', 'id')],
            'body'        => ['required', 'string', 'max:5000'],
            'meta'        => ['nullable', 'array'],
        ]);

        if ((int) $validated['receiver_id'] === (int) $auth->id) {
            return response()->json(['message' => 'Cannot send a message to yourself.'], 422);
        }

        $message = Message::create([
            'sender_id'   => $auth->id,
            'receiver_id' => (int) $validated['receiver_id'],
            'body'        => $validated['body'],
            'meta'        => $validated['meta'] ?? null,
        ]);

        return response()->json(
            $message->load(['sender:id,name', 'receiver:id,name']),
            201
        );
    }

    public function thread(Request $request, User $user)
    {
        $auth = $request->user();

        $messages = Message::where(function ($q) use ($auth, $user) {
            $q->where('sender_id', $auth->id)
                ->where('receiver_id', $user->id);
        })
            ->orWhere(function ($q) use ($auth, $user) {
                $q->where('sender_id', $user->id)
                    ->where('receiver_id', $auth->id);
            })
            ->orderBy('created_at', 'asc')
            ->paginate(50);

        return response()->json($messages);
    }

    public function markAsRead(Request $request, Message $message)
    {
        $auth = $request->user();

        if ($message->receiver_id !== $auth->id) {
            abort(403, 'You can only mark your incoming messages as read.');
        }

        $message->update(['read_at' => now()]);

        return response()->json($message);
    }
}
