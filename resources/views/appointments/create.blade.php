<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Create Appointment</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >
</head>

<body>

<div class="container mt-5">

    <div class="card shadow">

        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">Create Appointment</h4>
        </div>

        <div class="card-body">

            {{-- Success Message --}}
            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif


            {{-- Validation Errors --}}
            @if ($errors->any())
                <div class="alert alert-danger">

                    <strong>Please fix the following errors:</strong>

                    <ul class="mb-0 mt-2">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>

                </div>
            @endif


            <form action="{{ route('appointments.store') }}" method="POST">

                @csrf


                {{-- Patient --}}
                <div class="mb-3">

                    <label for="patient_id" class="form-label">
                        Patient
                    </label>

                    <select
                        name="patient_id"
                        id="patient_id"
                        class="form-select"
                        required
                    >

                        <option value="">
                            Select Patient
                        </option>

                        @foreach($patients as $patient)

                            <option
                                value="{{ $patient->id }}"
                                {{ old('patient_id') == $patient->id ? 'selected' : '' }}
                            >
                                {{ $patient->name }}
                            </option>

                        @endforeach

                    </select>

                </div>


                {{-- Doctor --}}
                <div class="mb-3">

                    <label for="doctor_id" class="form-label">
                        Doctor
                    </label>

                    <select
                        name="doctor_id"
                        id="doctor_id"
                        class="form-select"
                        required
                    >

                        <option value="">
                            Select Doctor
                        </option>

                        @foreach($doctors as $doctor)

                            <option
                                value="{{ $doctor->id }}"
                                {{ old('doctor_id') == $doctor->id ? 'selected' : '' }}
                            >
                                {{ $doctor->name }}
                            </option>

                        @endforeach

                    </select>

                </div>


                {{-- Appointment Date --}}
                <div class="mb-3">

                    <label for="appointment_date" class="form-label">
                        Appointment Date
                    </label>

                    <input
                        type="date"
                        name="appointment_date"
                        id="appointment_date"
                        class="form-control"
                        value="{{ old('appointment_date') }}"
                        min="{{ date('Y-m-d') }}"
                        required
                    >

                </div>


                {{-- Appointment Time --}}
                <div class="mb-3">

                    <label for="appointment_time" class="form-label">
                        Appointment Time
                    </label>

                    <input
                        type="time"
                        name="appointment_time"
                        id="appointment_time"
                        class="form-control"
                        value="{{ old('appointment_time') }}"
                        required
                    >

                </div>


                {{-- Appointment Type --}}
                <div class="mb-3">

                    <label for="appointment_type" class="form-label">
                        Appointment Type
                    </label>

                    <select
                        name="appointment_type"
                        id="appointment_type"
                        class="form-select"
                        required
                    >

                        <option value="">
                            Select Appointment Type
                        </option>

                        <option
                            value="Consultation"
                            {{ old('appointment_type') == 'Consultation' ? 'selected' : '' }}
                        >
                            Consultation
                        </option>

                        <option
                            value="Follow-up"
                            {{ old('appointment_type') == 'Follow-up' ? 'selected' : '' }}
                        >
                            Follow-up
                        </option>

                    </select>

                </div>


                {{-- Reason / Symptoms --}}
                <div class="mb-3">

                    <label for="reason" class="form-label">
                        Reason / Symptoms
                    </label>

                    <textarea
                        name="reason"
                        id="reason"
                        class="form-control"
                        rows="3"
                        placeholder="Enter reason or symptoms..."
                        required
                    >{{ old('reason') }}</textarea>

                </div>


                {{-- Status --}}
                <div class="mb-3">

                    <label for="status" class="form-label">
                        Status
                    </label>

                    <select
                        name="status"
                        id="status"
                        class="form-select"
                        required
                    >

                        <option value="Pending" selected>
                            Pending
                        </option>

                        <option value="Confirmed">
                            Confirmed
                        </option>

                        <option value="Completed">
                            Completed
                        </option>

                        <option value="Cancelled">
                            Cancelled
                        </option>

                    </select>

                </div>


                {{-- Notes --}}
                <div class="mb-3">

                    <label for="notes" class="form-label">
                        Notes
                    </label>

                    <textarea
                        name="notes"
                        id="notes"
                        class="form-control"
                        rows="4"
                        placeholder="Enter notes..."
                    >{{ old('notes') }}</textarea>

                </div>


                {{-- Buttons --}}
                <div class="mt-4">

                    <button
                        type="submit"
                        class="btn btn-primary"
                    >
                        Create Appointment
                    </button>

                    <a
                        href="{{ route('appointments.index') }}"
                        class="btn btn-secondary"
                    >
                        Cancel
                    </a>

                </div>

            </form>

        </div>

    </div>

</div>

</body>

</html>