<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Patient;
use App\Models\Doctor;
use Illuminate\Http\Request;

class AppointmentController extends Controller
{
    /**
     * Display a listing of appointments.
     */
    public function index()
    {
        $appointments = Appointment::with(['patient', 'doctor'])
            ->latest()
            ->paginate(2);

        return view('appointments.index', compact('appointments'));
    }


    /**
     * Show the form for creating a new appointment.
     */
    public function create()
    {
        $patients = Patient::orderBy('name')->get();

        $doctors = Doctor::orderBy('name')->get();

        return view(
            'appointments.create',
            compact('patients', 'doctors')
        );
    }


    /**
     * Store a newly created appointment.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([

            'patient_id' => 'required|exists:patients,id',

            'doctor_id' => 'required|exists:doctors,id',

            'appointment_date' => 'required|date|after_or_equal:today',

            'appointment_time' => 'required|date_format:H:i',

            'appointment_type' => 'required|in:Consultation,Follow-up',

            'reason' => 'required|string|max:1000',

            'status' => 'required|in:Pending,Confirmed,Completed,Cancelled',

            'notes' => 'nullable|string|max:1000',

        ]);


        /*
         * Prevent duplicate appointment
         * for the same doctor, date and time.
         */
        $duplicate = Appointment::where('doctor_id', $request->doctor_id)
            ->where('appointment_date', $request->appointment_date)
            ->where('appointment_time', $request->appointment_time)
            ->exists();


        if ($duplicate) {

            return back()
                ->withInput()
                ->withErrors([
                    'appointment_time' =>
                        'This doctor already has an appointment at the selected date and time.'
                ]);
        }


        Appointment::create($validated);


        return redirect()
            ->route('appointments.index')
            ->with('success', 'Appointment created successfully.');
    }


    /**
     * Display the specified appointment.
     */
    public function show(string $id)
    {
        $appointment = Appointment::with(['patient', 'doctor'])
            ->findOrFail($id);

        return view(
            'appointments.show',
            compact('appointment')
        );
    }


    /**
     * Show the form for editing the specified appointment.
     */
    public function edit(string $id)
    {
        $appointment = Appointment::findOrFail($id);

        $patients = Patient::orderBy('name')->get();

        $doctors = Doctor::orderBy('name')->get();

        return view(
            'appointments.edit',
            compact('appointment', 'patients', 'doctors')
        );
    }


    /**
     * Update the specified appointment.
     */
    public function update(Request $request, string $id)
    {
        $appointment = Appointment::findOrFail($id);


        $validated = $request->validate([

            'patient_id' => 'required|exists:patients,id',

            'doctor_id' => 'required|exists:doctors,id',

            'appointment_date' => 'required|date|after_or_equal:today',

            'appointment_time' => 'required|date_format:H:i',

            'appointment_type' => 'required|in:Consultation,Follow-up',

            'reason' => 'required|string|max:1000',

            'status' => 'required|in:Pending,Confirmed,Completed,Cancelled',

            'notes' => 'nullable|string|max:1000',

        ]);


        /*
         * Prevent duplicate appointment
         * while excluding the current appointment.
         */
        $duplicate = Appointment::where('doctor_id', $request->doctor_id)
            ->where('appointment_date', $request->appointment_date)
            ->where('appointment_time', $request->appointment_time)
            ->where('id', '!=', $appointment->id)
            ->exists();


        if ($duplicate) {

            return back()
                ->withInput()
                ->withErrors([
                    'appointment_time' =>
                        'This doctor already has an appointment at the selected date and time.'
                ]);
        }


        $appointment->update($validated);


        return redirect()
            ->route('appointments.index')
            ->with('success', 'Appointment updated successfully.');
    }


    /**
     * Remove the specified appointment.
     */
    public function destroy(string $id)
    {
        $appointment = Appointment::findOrFail($id);

        $appointment->delete();


        return redirect()
            ->route('appointments.index')
            ->with('success', 'Appointment deleted successfully.');
    }


    /**
     * Update appointment status using AJAX.
     */
    public function updateStatus(Request $request, string $id)
    {
        $appointment = Appointment::findOrFail($id);


        $validated = $request->validate([
            'status' => 'required|in:Pending,Confirmed,Completed,Cancelled',
        ]);


        $appointment->update([
            'status' => $validated['status'],
        ]);


        return response()->json([
            'success' => true,
            'message' => 'Appointment status updated successfully.',
            'status' => $appointment->status,
        ]);
    }
}