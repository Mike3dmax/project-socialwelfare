<?php
namespace App\Http\Controllers\Beneficiary;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use Illuminate\Http\Request;

class MessageController extends Controller
{
    public function index()
    {
        $notifications = Notification::where('user_id', auth()->id())
            ->latest()->paginate(20);
        return view('beneficiary.messages.index', compact('notifications'));
    }

    public function store(Request $request)
    {
        $request->validate(['message' => 'required|string|max:1000']);

        Notification::create([
            'user_id' => auth()->id(),
            'type' => 'beneficiary_message',
            'title' => 'Message from ' . auth()->user()->name,
            'message' => $request->message,
            'is_read' => false,
        ]);

        $admins = \App\Models\User::where('role', 'admin')->get();
        foreach ($admins as $admin) {
            Notification::create([
                'user_id' => $admin->id,
                'type' => 'beneficiary_message',
                'title' => 'New message from ' . auth()->user()->name,
                'message' => $request->message,
                'is_read' => false,
                'action_url' => route('admin.dashboard'),
            ]);
        }

        return back()->with('success', 'Message sent successfully.');
    }
}
