<?php

namespace App\Http\Controllers;

use App\Models\Doctor;
use App\Models\Patient;
use App\Models\Prosthetic;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PatientController extends Controller
{

    public function index()
    {
$user = Auth::user();

        $doctors = Doctor::whereHas('user', function ($q) {
            $q->whereNull('deleted_at');
        })->get();


        $patients = Patient::with('prosthetics')->where('user_id', Auth::id())->first();
        if ($patients) {
            $patients->last_visit = now();
            $patients->save();
        }
        return view('Patient.index', compact('doctors','patients'));

    }


    public function create()
    {
        //
    }
    public function store(Request $request)
    {
        $validated = $request->validate([
            'age' => 'required|integer',
            'gender' => 'required|string',
            'has_disease' => 'required|in:yes,no',
            'limb_number' => 'required|string',
            'limb_type' => 'required|string',
        ]);

        $patient = Patient::firstOrCreate(['user_id' => Auth::id()]);
//
        $existingPatient = Patient::where('user_id', $patient->user->id)->first();

        if (
            $existingPatient &&
            in_array($existingPatient->status, ['Pending', 'Approved']) &&
            !is_null($existingPatient->age) // تأكيد إنه عبّى بيانات فعلاً
        ) {
            return redirect()->back()->with('error', 'You already have an active request. You can submit a new one only if your previous request was rejected.');
        }

        $patient->update([
            'age' => $validated['age'],
            'gender' => $validated['gender'],
            'has_disease' => $validated['has_disease'],
            'status'=>'Pending',
            'last_visit' => now(),
        ]);

        Prosthetic::create([
            'patient_id' => $patient->id,
            'prosthetic_number' => $validated['limb_number'],
            'limb_type' => $validated['limb_type'],
        ]);

        return redirect()->back()->with('success', 'Medical profile saved successfully!');
    }




    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }


    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
//    public function showProfile()
//    {
//        $patient = auth()->user()->patient;
//
//        $patient->update(['last_visit' => now()]);
//
//        return view('Doctor.index', compact('patient'));
//    }
}
