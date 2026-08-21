@extends('layouts.app')

@section('content')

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

    /* =========================
       PAGINATION ARROWS SIZE
    ========================= */

    .pagination svg {
        width: 12px !important;
        height: 12px !important;
    }

    .pagination .page-link {
        font-size: 12px !important;
        padding: 5px 9px !important;
        line-height: 1 !important;
    }

</style>


<div class="page-container">

    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center mb-3">

        <h1 class="page-title mb-0">
            Patients
        </h1>

        <a href="{{ route('patients.create') }}"
           class="btn btn-primary btn-sm">
            <i class="bi bi-plus-circle"></i>
            Add Patient
        </a>

    </div>


    {{-- Patient Table --}}
    <div class="card shadow-sm">

        <div class="card-header">
            <strong>Patient List</strong>
        </div>

        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-bordered table-hover mb-0">

                    <thead class="table-dark">

                        <tr>
                            <th>#</th>
                            <th>Name</th>
                            <th>Father Name</th>
                            <th>Gender</th>
                            <th>CNIC</th>
                            <th>Age</th>
                            <th>Contact</th>
                            <th>Address</th>
                            <th>Actions</th>
                        </tr>

                    </thead>

                    <tbody>

                        @forelse($patients as $patient)

                            <tr>

                                <td>
                                    {{ $loop->iteration }}
                                </td>

                                <td>
                                    {{ $patient->name }}
                                </td>

                                <td>
                                    {{ $patient->father_name }}
                                </td>

                                <td>
                                    {{ $patient->gender }}
                                </td>

                                <td>
                                    {{ $patient->cnic }}
                                </td>

                                <td>
                                    {{ $patient->age }}
                                </td>

                                <td>
                                    {{ $patient->contact_number }}
                                </td>

                                <td>
                                    {{ $patient->address }}
                                </td>

                                <td>

                                    <a href="{{ route('patients.edit', $patient->id) }}"
                                       class="btn btn-warning btn-sm">
                                        Edit
                                    </a>

                                    <form action="{{ route('patients.destroy', $patient->id) }}"
                                          method="POST"
                                          class="d-inline">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="btn btn-danger btn-sm"
                                                onclick="return confirm('Are you sure you want to delete this patient?')">
                                            Delete
                                        </button>

                                    </form>

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="9"
                                    class="text-center">
                                    No patients found.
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

        {{ $patients->links() }}

    </div>

</div>

@endsection