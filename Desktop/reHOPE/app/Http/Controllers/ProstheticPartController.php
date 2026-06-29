<?php

namespace App\Http\Controllers;

use App\Models\ProstheticPart;
use App\Models\User;
use Illuminate\Http\Request;

class ProstheticPartController extends Controller
{
  
        public function index()
    {
        // جلب كل الأطراف
        $prostheticParts = ProstheticPart::all();

        // تمرير المتغير للـ Blade
        return view('Prosthetics.index', compact('prostheticParts'));
    }


    // عرض الأطراف بلوحة الأدمن
    public function adminIndex()
    {
        $prostheticParts = ProstheticPart::all();
        return view('Admin.index', compact('prostheticParts'));
    }

    // إضافة طرف جديد
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'description' => 'required',
            'specs' => 'required',
            'type' => 'required',
            'image' => 'required|image'
        ]);

        $imagePath = $request->file('image')->store('prosthetics', 'public');

        ProstheticPart::create([
            'name' => $request->name,
            'description' => $request->description,
            'specs' => $request->specs,
            'type' => $request->type,
            'image' => $imagePath,
        ]);

        return back()->with('success', 'Prosthetic added');
    }

    // حذف طرف
    public function destroy($id)
    {
        ProstheticPart::findOrFail($id)->delete();
        return back();
    }
}
