<?php

namespace App\Http\Controllers;

use App\Models\Conversation;
use App\Models\ConversationMessage;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ConversationController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(): View
    {
        $conversation = $this->getOrCreateConversation();
        $conversation->load(['messages.sender', 'admin']);

        return view('shop.support', [
            'conversation' => $conversation,
        ]);
    }

    public function messages(): JsonResponse
    {
        $conversation = $this->getOrCreateConversation();

        return response()->json([
            'messages' => $conversation->messages()
                ->with('sender')
                ->orderBy('id')
                ->get()
                ->map(fn (ConversationMessage $message) => [
                    'id' => $message->id,
                    'sender' => $message->sender?->name ?? 'Unknown',
                    'sender_id' => $message->sender_id,
                    'message' => $message->message,
                    'created_at' => $message->created_at?->format('H:i d/m/Y'),
                ]),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'message' => ['required', 'string', 'max:1500'],
        ]);

        $conversation = $this->getOrCreateConversation();

        ConversationMessage::create([
            'conversation_id' => $conversation->id,
            'sender_id' => auth()->id(),
            'message' => $data['message'],
        ]);

        $conversation->update([
            'last_message_at' => now(),
        ]);

        return back()->with('success', 'Da gui tin nhan cho tu van vien.');
    }

    private function getOrCreateConversation(): Conversation
    {
        $adminId = User::where('role', 'admin')->value('id');

        return Conversation::firstOrCreate(
            ['user_id' => auth()->id(), 'status' => 'open'],
            ['admin_id' => $adminId, 'last_message_at' => now()]
        );
    }
}
