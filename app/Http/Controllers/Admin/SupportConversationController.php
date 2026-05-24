<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Conversation;
use App\Models\ConversationMessage;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class SupportConversationController extends Controller
{
    public function index(): View
    {
        $conversations = Conversation::query()
            ->with(['customer', 'admin'])
            ->withCount('messages')
            ->orderByDesc('last_message_at')
            ->orderByDesc('id')
            ->paginate(15);

        return view('admin.support.index', [
            'conversations' => $conversations,
        ]);
    }

    public function show(Conversation $conversation): View
    {
        $conversation->load(['customer', 'admin', 'messages.sender']);

        return view('admin.support.show', [
            'conversation' => $conversation,
        ]);
    }

    public function messages(Conversation $conversation): JsonResponse
    {
        abort_unless($conversation->admin_id === null || $conversation->admin_id === auth()->id(), 403);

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

    public function send(Request $request, Conversation $conversation): RedirectResponse
    {
        $data = $request->validate([
            'message' => ['required', 'string', 'max:1500'],
        ]);

        if ($conversation->admin_id && $conversation->admin_id !== auth()->id()) {
            return back()->with('error', 'Hoi thoai dang duoc admin khac xu ly.');
        }

        $conversation->update([
            'admin_id' => auth()->id(),
            'last_message_at' => now(),
        ]);

        ConversationMessage::create([
            'conversation_id' => $conversation->id,
            'sender_id' => auth()->id(),
            'message' => $data['message'],
        ]);

        return back()->with('success', 'Da gui phan hoi cho khach.');
    }

    public function close(Conversation $conversation): RedirectResponse
    {
        $conversation->update(['status' => 'closed']);

        return redirect()->route('admin.support.index')
            ->with('success', 'Da dong hoi thoai.');
    }
}
