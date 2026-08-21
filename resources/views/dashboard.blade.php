@extends('layouts.app')

@section('content')
<style>
    .dashboard-icon {
        font-size: 14px !important;
        width: auto !important;
        height: auto !important;
        line-height: 1 !important;
    }
</style>

<div class="container-fluid">

    <!-- Page Heading -->
    <div class="mb-4">

        <h1 class="mb-1">
            Dashboard
        </h1>

        <p class="text-muted">
            Welcome to Clinic Management System
        </p>

    </div>


    <!-- Dashboard Cards -->
    <div class="row">


        <!-- Patients -->
        <div class="col-lg-3 col-md-6 mb-4">

            <div class="dashboard-card card-patients">

                <div class="d-flex justify-content-between">

                    <div>

                        <h2>0</h2>

                        <h5>
                            Patients
                        </h5>

                    </div>

                    <div>
                        <i class="bi bi-people dashboard-icon"></i> Ugly
                    </div>

                </div>

                <a href="/patients"
                   class="text-white">
                    View Patients
                </a>

            </div>

        </div>


        <!-- Doctors -->
        <div class="col-lg-3 col-md-6 mb-4">

            <div class="dashboard-card card-doctors">

                <div class="d-flex justify-content-between">

                    <div>

                        <h2>0</h2>

                        <h5>
                            Doctors
                        </h5>

                    </div>

                    <div>
                        <i class="bi bi-person-badge dashboard-icon"></i> Local
                    </div>

                </div>

                <a href="{{ route('doctors.index') }}"
                   class="text-white">
                    View Doctors
                </a>

            </div>

        </div>


        <!-- Appointments -->
        <div class="col-lg-3 col-md-6 mb-4">

            <div class="dashboard-card card-appointments">

                <div class="d-flex justify-content-between">

                    <div>

                        <h2>0</h2>

                        <h5>
                            Appointments
                        </h5>

                    </div>

                    <div>
                        <i class="bi bi-calendar-check dashboard-icon"></i>
                    </div>

                </div>

                <a href="#" class="text-dark">
                    View Appointments
                </a>

            </div>

        </div>


        <!-- Billing -->
        <div class="col-lg-3 col-md-6 mb-4">

            <div class="dashboard-card card-billing">

                <div class="d-flex justify-content-between">

                    <div>

                        <h2>0</h2>

                        <h5>
                            Billing
                        </h5>

                    </div>

                    <div>
                       <i class="bi bi-receipt dashboard-icon"></i>
                    </div>

                </div>

                <a href="#" class="text-white">
                    View Billing
                </a>

            </div>

        </div>


    </div>

</div>

@endsection