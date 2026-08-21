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
</style>


<div class="page-container">

    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center mb-3">

        <h1 class="page-title mb-0">
            Doctors
        </h1>

        <a href="{{ route('doctors.create') }}"
           class="btn btn-primary btn-sm">

            <i class="bi bi-plus-circle"></i>
            Add Doctor

        </a>

    </div>


    {{-- Doctor Table --}}
    <div class="card shadow-sm">

        <div class="card-header">
            <strong>Doctor List</strong>
        </div>

        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-bordered table-hover mb-0">

                    <thead class="table-dark">

                        <tr>
                            <th>#</th>
                            <th>Name</th>
                            <th>Specialization</th>
                            <th>Phone</th>
                            <th>Email</th>
                            <th>Actions</th>
                        </tr>

                    </thead>

                    <tbody>

                        @forelse($doctors as $doctor)

                            <tr>

                                <td>
                                    {{ $loop->iteration }}
                                </td>

                                <td>
                                    {{ $doctor->name }}
                                </td>

                                <td>
                                    {{ $doctor->specialization }}
                                </td>

                                <td>
                                    {{ $doctor->phone }}
                                </td>

                                <td>
                                    {{ $doctor->email }}
                                </td>

                                <td>

                                    <a href="{{ route('doctors.edit', $doctor->id) }}"
                                       class="btn btn-warning btn-sm">
                                        Edit
                                    </a>

                                    <form action="{{ route('doctors.destroy', $doctor->id) }}"
                                          method="POST"
                                          class="d-inline">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="btn btn-danger btn-sm"
                                                onclick="return confirm('Are you sure you want to delete this doctor?')">
                                            Delete
                                        </button>

                                    </form>

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="6"
                                    class="text-center">
                                    No doctors found.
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

        {{ $doctors->links() }}

    </div>

</div>

@endsection