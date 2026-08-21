@extends('layouts.app')

@section('content')

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <h1 class="page-title mb-0">
            Add Doctor
        </h1>

        <a href="{{ route('doctors.index') }}"
           class="btn btn-secondary">

            <i class="bi bi-arrow-left"></i>
            Back

        </a>

    </div>


    <div class="card">

        <div class="card-header bg-primary text-white">

            <h5 class="mb-0">
                Doctor Information
            </h5>

        </div>


        <div class="card-body">

            <form action="{{ route('doctors.store') }}"
                  method="POST">

                @csrf

                <div class="row">

                    <!-- Name -->
                    <div class="col-md-6 mb-3">

                        <label class="form-label">
                            Doctor Name
                        </label>

                        <input type="text"
                               name="name"
                               class="form-control"
                               placeholder="Enter doctor name"
                               required>

                    </div>


                    <!-- Specialization -->
                    <div class="col-md-6 mb-3">

                        <label class="form-label">
                            Specialization
                        </label>

                        <input type="text"
                               name="specialization"
                               class="form-control"
                               placeholder="e.g. Cardiologist"
                               required>

                    </div>


                    <!-- Phone -->
                    <div class="col-md-6 mb-3">

                        <label class="form-label">
                            Phone
                        </label>

                        <input type="text"
                               name="phone"
                               class="form-control"
                               placeholder="Enter phone number"
                               required>

                    </div>


                    <!-- Email -->
                    <div class="col-md-6 mb-3">

                        <label class="form-label">
                            Email
                        </label>

                        <input type="email"
                               name="email"
                               class="form-control"
                               placeholder="Enter email"
                               required>

                    </div>


                    <!-- Address -->
                    <div class="col-md-12 mb-3">

                        <label class="form-label">
                            Address
                        </label>

                        <textarea name="address"
                                  class="form-control"
                                  rows="3"
                                  placeholder="Enter address"></textarea>

                    </div>

                </div>


                <div class="mt-3">

                    <button type="submit"
                            class="btn btn-primary">

                        <i class="bi bi-check-circle"></i>
                        Save Doctor

                    </button>

                    <a href="{{ route('doctors.index') }}"
                       class="btn btn-secondary">

                        Cancel

                    </a>

                </div>

            </form>

        </div>

    </div>

</div>

@endsection