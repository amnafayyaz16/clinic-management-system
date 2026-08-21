<?php

namespace App\Http\Controllers;

use App\Models\Doctor;
use Illuminate\Http\Request;

class DoctorController extends Controller
{
    // Show all doctors
    public function index()
    {
        $doctors = Doctor::latest()->paginate(2);

        return view('doctors.index', compact('doctors'));
    }

    // Show add doctor form
    public function create()
    {
        return view('doctors.create');
    }

    // Save new doctor
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'specialization' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'address' => 'nullable|string',
        ]);

        Doctor::create($request->all());

        return redirect()
            ->route('doctors.index')
            ->with('success', 'Doctor added successfully.');
    }

    // Show edit doctor form
    public function edit(Doctor $doctor)
    {
        return view('doctors.edit', compact('doctor'));
    }

    // Update doctor
    public function update(Request $request, Doctor $doctor)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'specialization' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'address' => 'nullable|string',
        ]);

        $doctor->update($request->all());

        return redirect()
            ->route('doctors.index')
            ->with('success', 'Doctor updated successfully.');
    }

    // Delete doctor
    public function destroy(Doctor $doctor)
{
    $doctor->delete();

    return response()->json([
        'success' => true,
        'message' => 'Doctor deleted successfully.'
    ]);
}
}