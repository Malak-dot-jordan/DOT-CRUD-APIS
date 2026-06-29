<?php

namespace App\Http\Controllers;

use App\Models\Doctor;
use App\Models\Event;
use App\Models\Patient;
use App\Models\ProstheticPart;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    public function index()
    {
        $users = User::withTrashed()->get();                     // جدول المستخدمين
        $prostheticParts = ProstheticPart::all(); // جدول الأطراف لإدارة الادمن
        $events = Event::all();                   // جدول الأحداث

        return view('Admin.index', compact('users', 'prostheticParts', 'events'));
    }

    public function removeUser($id)
    {
        $user = User::findOrFail($id);

        $user->status = 'inactive';
        $user->save();

        $user->delete();

        return redirect()->back()->with('success', 'User removed successfully');
    }
    public function approveEvent(Event $event)
    {
        $event->update([
            'status' => 'approved'
        ]);

        return back()->with('success', 'Event approved');
    }

    public function rejectEvent(Event $event)
    {
        $event->update([
            'status' => 'rejected'
        ]);

        return back()->with('success', 'Event rejected');
    }
}
