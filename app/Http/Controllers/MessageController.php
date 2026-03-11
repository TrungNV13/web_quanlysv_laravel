<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Message;
use App\Models\User;
use Auth;
class MessageController extends Controller
{
    
    public function index()
    {
        $messages = Message::where('receiver_id', Auth::id())
                           ->orWhere('sender_id', Auth::id()) 
                           ->with('sender', 'receiver')
                           ->latest()
                           ->get();

        return view('messages.index', compact('messages'));
    }

    public function store(Request $request, User $user)
    {
        $request->validate([
            'content' => 'required|string|max:1000'
        ]);

        Message::create([
            'sender_id' => Auth::id(),
            'receiver_id' => $user->id,
            'content' => $request->content,
        ]);

        return back()->with('success', 'Gửi tin nhắn thành công!');
    }

    public function update(Request $request, Message $message)
    {
        if ($message->sender_id !== Auth::id()) {
            abort(403); 
        }

        $request->validate([
            'content' => 'required|string|max:1000'
        ]);

        $message->update([
            'content' => $request->content,
        ]);

        return back()->with('success', 'Tin nhắn đã được cập nhật!');
    }

    public function destroy(Message $message)
    {
        if ($message->receiver_id !== Auth::id() && $message->sender_id !== Auth::id()) {
            abort(403);
        }

        $message->delete();
        return back()->with('success', 'Đã xóa tin nhắn');
    }
}
