<?php

namespace App\Http\Controllers;
use App\Models\PatientDocument;
use Illuminate\Http\Request;

class PatientDocumentController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'patient_id' => 'required|exists:patients,id',
            'file_path' => 'required|file|mimes:jpg,jpeg,png,pdf,doc,docx|max:4096',
        ]);

        $path = $request->file('file_path')->store('patient_docs', 'public');

        PatientDocument::create([
            'patient_id' => $request->patient_id,
            'file_path' => $path,
            'description' => $request->description,
        ]);

        return back()->with('success', 'Document uploaded successfully!');
    }
}
