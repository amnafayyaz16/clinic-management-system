<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Edit Doctor - Clinic Management System</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
    >

    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background-color: #f4f6f9;
        }

        .sidebar {
            position: fixed;
            left: 0;
            top: 0;
            width: 250px;
            height: 100vh;
            background-color: #343a40;
            color: white;
            padding-top: 20px;
        }

        .sidebar h3 {
            text-align: center;
            margin-bottom: 30px;
            font-size: 22px;
        }

        .sidebar a {
            display: block;
            color: white;
            text-decoration: none;
            padding: 13px 25px;
            font-size: 16px;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background-color: #007bff;
        }

        .sidebar i {
            margin-right: 10px;
        }

        .main-content {
            margin-left: 250px;
            padding: 30px;
        }

        .topbar {
            background-color: white;
            padding: 15px 20px;
            margin-bottom: 25px;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.08);
        }

        .card {
            border: none;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
        }

        .card-header {
            background-color: #007bff;
            color: white;
            font-size: 20px;
            font-weight: bold;
            border-radius: 10px 10px 0 0 !important;
        }

        .form-label {
            font-weight: 600;
        }

        .required {
            color: red;
        }
    </style>
</head>

<body>

    <!-- Sidebar -->
    <div class="sidebar">

        <h3>
            <i class="bi bi-hospital"></i>
            Clinic Management
        </h3>

        <a href="{{ route('dashboard') }}">
            <i class="bi bi-speedometer2"></i>
            Dashboard
        </a>

        <!-- Patients -->
        <a href="{{ route('patients.index') }}">
            <i class="bi bi-people"></i>
            Patients
        </a>

        <!-- Doctors -->
        <a href="{{ route('doctors.index') }}" class="active">
            <i class="bi bi-person-badge"></i>
            Doctors
        </a>

        <a href="#">
            <i class="bi bi-calendar-check"></i>
            Appointments
        </a>

    </div>


    <!-- Main Content -->
    <div class="main-content">

        <!-- Topbar -->
        <div class="topbar d-flex justify-content-between align-items-center">

            <h4 class="mb-0">
                Edit Doctor
            </h4>

            <span class="text-muted">
                Clinic Management System
            </span>

        </div>


        <!-- Validation Errors -->
        @if($errors->any())

            <div class="alert alert-danger">

                <strong>Please fix the following errors:</strong>

                <ul class="mb-0 mt-2">

                    @foreach($errors->all() as $error)

                        <li>{{ $error }}</li>

                    @endforeach

                </ul>

            </div>

        @endif


        <!-- Edit Doctor Card -->
        <div class="card">

            <div class="card-header">

                <i class="bi bi-pencil-square"></i>

                Edit Doctor Information

            </div>


            <div class="card-body">

                <form
                    action="{{ route('doctors.update', $doctor->id) }}"
                    method="POST"
                >

                    @csrf

                    @method('PUT')


                    <!-- Doctor Name -->
                    <div class="mb-3">

                        <label for="name" class="form-label">

                            Doctor Name

                            <span class="required">*</span>

                        </label>

                        <input
                            type="text"
                            name="name"
                            id="name"
                            class="form-control @error('name') is-invalid @enderror"
                            value="{{ old('name', $doctor->name) }}"
                            placeholder="Enter doctor name"
                            required
                        >

                        @error('name')

                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>

                        @enderror

                    </div>


                    <!-- Specialization -->
                    <div class="mb-3">

                        <label for="specialization" class="form-label">

                            Specialization

                            <span class="required">*</span>

                        </label>

                        <input
                            type="text"
                            name="specialization"
                            id="specialization"
                            class="form-control @error('specialization') is-invalid @enderror"
                            value="{{ old('specialization', $doctor->specialization) }}"
                            placeholder="e.g. Cardiologist, Dermatologist"
                            required
                        >

                        @error('specialization')

                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>

                        @enderror

                    </div>


                    <!-- Phone -->
                    <div class="mb-3">

                        <label for="phone" class="form-label">

                            Phone Number

                            <span class="required">*</span>

                        </label>

                        <input
                            type="text"
                            name="phone"
                            id="phone"
                            class="form-control @error('phone') is-invalid @enderror"
                            value="{{ old('phone', $doctor->phone) }}"
                            placeholder="Enter phone number"
                            required
                        >

                        @error('phone')

                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>

                        @enderror

                    </div>


                    <!-- Email -->
                    <div class="mb-3">

                        <label for="email" class="form-label">

                            Email

                            <span class="required">*</span>

                        </label>

                        <input
                            type="email"
                            name="email"
                            id="email"
                            class="form-control @error('email') is-invalid @enderror"
                            value="{{ old('email', $doctor->email) }}"
                            placeholder="Enter email address"
                            required
                        >

                        @error('email')

                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>

                        @enderror

                    </div>


                    <!-- Address -->
                    <div class="mb-4">

                        <label for="address" class="form-label">
                            Address
                        </label>

                        <textarea
                            name="address"
                            id="address"
                            rows="4"
                            class="form-control @error('address') is-invalid @enderror"
                            placeholder="Enter doctor address"
                        >{{ old('address', $doctor->address) }}</textarea>

                        @error('address')

                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>

                        @enderror

                    </div>


                    <!-- Buttons -->
                    <div class="d-flex gap-2">

                        <button
                            type="submit"
                            class="btn btn-primary"
                        >

                            <i class="bi bi-check-circle"></i>

                            Update Doctor

                        </button>


                        <a
                            href="{{ route('doctors.index') }}"
                            class="btn btn-secondary"
                        >

                            <i class="bi bi-arrow-left"></i>

                            Back to Doctors

                        </a>

                    </div>

                </form>

            </div>

        </div>

    </div>


    <script
        src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js">
    </script>

</body>
</html>