<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EventController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'title'   => 'required|string|max:255',
            'type'    => 'required|string',
        ]);

        $event = Event::create([
            'title'       => $request->title,
            'type'        => $request->type,
            'status'      => 'Pending',
            'event_time'  => now(), // ← التاريخ والوقت تلقائي
            'user_id'     => auth()->id(), // ← المستخدم الحالي
        ]);

        return response()->json([
            'event' => $event->load('user') // يرجع الحدث مع بيانات المستخدم
        ]);
    }


}
