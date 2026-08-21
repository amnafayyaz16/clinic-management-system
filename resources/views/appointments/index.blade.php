@extends('layouts.app')

@section('content')

{{-- =========================
     TOASTR CSS
========================= --}}

<link rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">


<style>

    .page-container {
        max-width: 1100px;
        margin: 0 auto;
        padding: 20px;
    }

    .page-title {
        font-size: 26px;
        font-weight: 600;
        margin-bottom: 20px;
    }

    .table {
        font-size: 14px;
    }

    .table th,
    .table td {
        padding: 8px 10px;
        vertical-align: middle;
        white-space: nowrap;
    }

    .btn-sm {
        font-size: 12px;
        padding: 4px 8px;
    }

    .card-header {
        padding: 10px 15px;
    }

    .card-body {
        padding: 15px;
    }

    .status-select {
        width: 120px;
        font-size: 13px;
        padding: 4px 8px;
    }


    /* =========================
       TOASTR
    ========================= */

    #toast-container > .toast {
        opacity: 1 !important;
        color: #000 !important;
        background-color: #fff !important;
    }

    #toast-container .toast-message {
        color: #000 !important;
        font-weight: 500;
    }

    #toast-container .toast-title {
        color: #000 !important;
    }

    #toast-container > .toast-success {
        border-left: 5px solid #198754;
    }

    #toast-container > .toast-error {
        border-left: 5px solid #dc3545;
    }

</style>


<div class="page-container">

    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center mb-3">

        <h1 class="page-title mb-0">
            Appointments
        </h1>

        <a href="{{ route('appointments.create') }}"
           class="btn btn-primary btn-sm">

            <i class="bi bi-plus-circle"></i>
            Add Appointment

        </a>

    </div>


    {{-- Appointment Table --}}
    <div class="card shadow-sm">

        <div class="card-header">
            <strong>Appointment List</strong>
        </div>

        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-bordered table-hover mb-0">

                    <thead class="table-dark">

                        <tr>

                            <th>#</th>
                            <th>Patient</th>
                            <th>Doctor</th>
                            <th>Date</th>
                            <th>Time</th>
                            <th>Reason</th>
                            <th>Status</th>
                            <th>Actions</th>

                        </tr>

                    </thead>


                    <tbody>

                        @forelse($appointments as $appointment)

                            <tr>

                                <td>
                                    {{ $loop->iteration }}
                                </td>


                                <td>
                                    {{ $appointment->patient->name ?? 'N/A' }}
                                </td>


                                <td>
                                    {{ $appointment->doctor->name ?? 'N/A' }}
                                </td>


                                <td>
                                    {{ $appointment->appointment_date }}
                                </td>


                                <td>
                                    {{ $appointment->appointment_time }}
                                </td>


                                <td>
                                    {{ $appointment->reason }}
                                </td>


                                {{-- STATUS --}}
                                <td>

                                    <select
                                        class="form-select status-select"
                                        data-id="{{ $appointment->id }}">

                                        <option value="Pending"
                                            {{ $appointment->status == 'Pending' ? 'selected' : '' }}>
                                            Pending
                                        </option>

                                        <option value="Confirmed"
                                            {{ $appointment->status == 'Confirmed' ? 'selected' : '' }}>
                                            Confirmed
                                        </option>

                                        <option value="Completed"
                                            {{ $appointment->status == 'Completed' ? 'selected' : '' }}>
                                            Completed
                                        </option>

                                        <option value="Cancelled"
                                            {{ $appointment->status == 'Cancelled' ? 'selected' : '' }}>
                                            Cancelled
                                        </option>

                                    </select>

                                </td>


                                {{-- ACTIONS --}}
                                <td>

                                    <a href="{{ route('appointments.edit', $appointment->id) }}"
                                       class="btn btn-warning btn-sm">
                                        Edit
                                    </a>


                                    <form action="{{ route('appointments.destroy', $appointment->id) }}"
                                          method="POST"
                                          class="d-inline">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="btn btn-danger btn-sm"
                                                onclick="return confirm('Are you sure you want to delete this appointment?')">

                                            Delete

                                        </button>

                                    </form>

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="8"
                                    class="text-center">

                                    No appointments found.

                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>


    {{-- Pagination --}}
    <div class="mt-3">

        {{ $appointments->links() }}

    </div>

</div>


{{-- =========================
     JQUERY
========================= --}}

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>


{{-- =========================
     TOASTR JS
========================= --}}

<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>


{{-- =========================
     AJAX STATUS UPDATE
========================= --}}

<script>

$(document).ready(function () {

    $('.status-select').on('change', function () {

        const select = $(this);

        const appointmentId = select.data('id');

        const newStatus = select.val();


        $.ajax({

            url: `/appointments/${appointmentId}/status`,

            type: 'PATCH',

            data: {

                status: newStatus,

                _token: '{{ csrf_token() }}'

            },

            dataType: 'json',


            success: function (data) {

                if (data.success) {

                    toastr.success(data.message);

                    setTimeout(function () {

                        window.location.reload();

                    }, 1000);

                } else {

                    toastr.error('Status update failed.');

                }

            },


            error: function (xhr) {

                console.error(xhr);

                toastr.error('Something went wrong.');

            }

        });

    });

});

</script>

@endsection