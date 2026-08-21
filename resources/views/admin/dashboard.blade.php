@extends('layouts.app')

@section('content')

<div class="container-fluid">

    <div class="mb-4">
        <h1 class="fw-bold">Dashboard</h1>
        <p class="text-muted">
            Welcome to Clinic Management System
        </p>
    </div>

    <div class="row">

        <!-- Patients -->
        <div class="col-md-4 mb-4">
            <div class="card shadow-sm border-0">
                <div class="card-body">

                    <div class="d-flex justify-content-between">

                        <div>
                            <h6 class="text-muted">
                                Patients
                            </h6>

                            <h2 class="fw-bold">
                                0
                            </h2>
                        </div>

                        <div>
                            <i class="bi bi-people fs-1 text-primary"></i>
                        </div>

                    </div>

                    <a href="{{ route('patients') }}"
                       class="btn btn-primary btn-sm">
                        View Patients
                    </a>

                </div>
            </div>
        </div>


        <!-- Doctors -->
        <div class="col-md-4 mb-4">
            <div class="card shadow-sm border-0">
                <div class="card-body">

                    <div class="d-flex justify-content-between">

                        <div>
                            <h6 class="text-muted">
                                Doctors
                            </h6>

                            <h2 class="fw-bold">
                                0
                            </h2>
                        </div>

                        <div>
                            <i class="bi bi-person-badge fs-1 text-success"></i>
                        </div>

                    </div>

                    <a href="{{ route('doctors.index') }}"
                       class="btn btn-success btn-sm">
                        View Doctors
                    </a>

                </div>
            </div>
        </div>


        <!-- Appointments -->
        <div class="col-md-4 mb-4">
            <div class="card shadow-sm border-0">
                <div class="card-body">

                    <div class="d-flex justify-content-between">

                        <div>
                            <h6 class="text-muted">
                                Appointments
                            </h6>

                            <h2 class="fw-bold">
                                0
                            </h2>
                        </div>

                        <div>
                            <i class="bi bi-calendar-check fs-1 text-warning"></i>
                        </div>

                    </div>

                    <a href="{{ route('appointments.index') }}"
                       class="btn btn-warning btn-sm">
                        View Appointments
                    </a>

                </div>
            </div>
        </div>

    </div>


    <!-- Welcome Card -->
    <div class="card shadow-sm border-0">

        <div class="card-body">

            <h4>
                Welcome to Clinic Management System
            </h4>

            <p class="text-muted mb-0">
                Use the sidebar to manage patients, doctors and appointments.
            </p>

        </div>

    </div>

</div>

@endsection