<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PatientController extends Controller
{
    // Show all patients
    public function index()
{
    $patients = Patient::latest()->paginate(3);

    return view('patients.index', compact('patients'));
}

    // Show create form
    public function create()
    {
        $patient = new Patient();

        return view('patients.form', compact('patient'));
    }

    // Store patient
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'father_name' => 'required|string|max:100',
            'gender' => 'required|in:Male,Female,Other',
            'cnic' => [
                'required',
                'string',
                'max:20',
                'unique:patients,cnic',
            ],
            'age' => 'required|integer|min:1|max:120',
            'phone' => 'required|string|max:15',
            'address' => 'required|string|max:500',
        ]);

        Patient::create($validated);

        return redirect()
            ->route('patients.index')
            ->with('success', 'Patient added successfully.');
    }

    // Show edit form
    public function edit(Patient $patient)
    {
        return view('patients.form', compact('patient'));
    }

    // Update patient
    public function update(Request $request, Patient $patient)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'father_name' => 'required|string|max:100',
            'gender' => 'required|in:Male,Female,Other',
            'cnic' => [
                'required',
                'string',
                'max:20',
                Rule::unique('patients', 'cnic')->ignore($patient->id),
            ],
            'age' => 'required|integer|min:1|max:120',
            'phone' => 'required|string|max:15',
            'address' => 'required|string|max:500',
        ]);

        $patient->update($validated);

        return redirect()
            ->route('patients.index')
            ->with('success', 'Patient updated successfully.');
    }

    // Delete patient
   public function destroy(Patient $patient)
{
    $patient->delete();

    return redirect()
        ->route('patients.index')
        ->with('success', 'Patient deleted successfully.');
}
    }
