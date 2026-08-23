<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\PrivateMessage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PrivateChatController extends Controller
{
    /**
     * عرض دليل المستخدمين مع حساب عدد الرسائل غير المقروءة لكل عضو [6]
     */
    public function index()
    {
        $user = Auth::user();

        // جلب كافّة مستخدمي المنصة النشطين
        $contacts = User::with('profile')
            ->where('id', '!=', $user->id)
            ->where('status', 'active')
            ->get()
            ->map(function($contact) use ($user) {
                // حساب عدد الرسائل غير المقروءة المرسلة من هذا العضو بالتحديد إلى المستخدم الحالي [6]
                $contact->unread_messages_count = PrivateMessage::where('sender_id', $contact->id)
                    ->where('receiver_id', $user->id)
                    ->where('is_read', false)
                    ->count();
                return $contact;
            });

        return view('chat.index', compact('contacts'));
    }

    /**
     * جلب الرسائل وتعليمها تلقائياً كـ "قُرئت" لتصفير العداد [6]
     */
    public function getMessages(User $user)
    {
        $myId = Auth::id();
        $targetId = $user->id;

        // [تحديث حركي فخم]: تعليم جميع الرسائل الواردة من هذا العضو إليك كـ "قُرئت" فور فتح الشات [6]
        PrivateMessage::where('sender_id', $targetId)
            ->where('receiver_id', $myId)
            ->where('is_read', false)
            ->update(['is_read' => true]);

        // جلب جميع الرسائل المتبادلة
        $messages = PrivateMessage::where(function ($query) use ($myId, $targetId) {
                $query->where('sender_id', $myId)->where('receiver_id', $targetId);
            })
            ->orWhere(function ($query) use ($myId, $targetId) {
                $query->where('sender_id', $targetId)->where('receiver_id', $myId);
            })
            ->orderBy('created_at', 'asc')
            ->get()
            ->map(function ($m) use ($myId) {
                return [
                    'id' => $m->id,
                    'message' => $m->message,
                    'time' => $m->created_at->format('H:i'),
                    'is_me' => $m->sender_id === $myId
                ];
            });

        return response()->json($messages);
    }

    /**
     * إرسال رسالة جديدة
     */
    public function sendMessage(Request $request, User $user)
    {
        $request->validate([
            'message' => ['required', 'string', 'max:1000'],
        ]);

        $msg = PrivateMessage::create([
            'sender_id' => Auth::id(),
            'receiver_id' => $user->id,
            'message' => $request->message,
            'is_read' => false, // الرسائل الجديدة تكون غير مقروءة افتراضياً
        ]);

        return response()->json([
            'success' => true,
            'id' => $msg->id,
            'message' => $msg->message,
            'time' => $msg->created_at->format('H:i'),
            'is_me' => true
        ]);
    }
}