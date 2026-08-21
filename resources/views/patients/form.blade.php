@extends('adminlte::page')

@section('title', $patient->exists ? 'Edit Patient' : 'Add Patient')

@section('content_header')
    <h1>{{ $patient->exists ? 'Edit Patient' : 'Add Patient' }}</h1>
@stop

@section('content')

<div class="card">

    <div class="card-header">
        <h3 class="card-title">
            {{ $patient->exists ? 'Edit Patient Information' : 'Add New Patient' }}
        </h3>
    </div>

    <form
        action="{{ $patient->exists ? route('patients.update', $patient->id) : route('patients.store') }}"
        method="POST"
    >

        @csrf

        @if($patient->exists)
            @method('PUT')
        @endif

        <div class="card-body">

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

            {{-- Success Message --}}
            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif


            {{-- Name --}}
            <div class="form-group">
                <label for="name">Patient Name</label>

                <input
                    type="text"
                    name="name"
                    id="name"
                    class="form-control @error('name') is-invalid @enderror"
                    value="{{ old('name', $patient->name) }}"
                    placeholder="Enter patient name"
                >

                @error('name')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>


            {{-- Father Name --}}
            <div class="form-group">
                <label for="father_name">Father Name</label>

                <input
                    type="text"
                    name="father_name"
                    id="father_name"
                    class="form-control @error('father_name') is-invalid @enderror"
                    value="{{ old('father_name', $patient->father_name) }}"
                    placeholder="Enter father name"
                >

                @error('father_name')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>


            {{-- Gender --}}
            <div class="form-group">
                <label for="gender">Gender</label>

                <select
                    name="gender"
                    id="gender"
                    class="form-control @error('gender') is-invalid @enderror"
                >
                    <option value="">Select Gender</option>

                    <option value="Male"
                        {{ old('gender', $patient->gender) == 'Male' ? 'selected' : '' }}>
                        Male
                    </option>

                    <option value="Female"
                        {{ old('gender', $patient->gender) == 'Female' ? 'selected' : '' }}>
                        Female
                    </option>

                    <option value="Other"
                        {{ old('gender', $patient->gender) == 'Other' ? 'selected' : '' }}>
                        Other
                    </option>
                </select>

                @error('gender')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>


            {{-- CNIC --}}
            <div class="form-group">
                <label for="cnic">CNIC</label>

                <input
                    type="text"
                    name="cnic"
                    id="cnic"
                    class="form-control @error('cnic') is-invalid @enderror"
                    value="{{ old('cnic', $patient->cnic) }}"
                    placeholder="e.g. 35202-1234567-1"
                >

                @error('cnic')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>


            {{-- Age --}}
            <div class="form-group">
                <label for="age">Age</label>

                <input
                    type="number"
                    name="age"
                    id="age"
                    class="form-control @error('age') is-invalid @enderror"
                    value="{{ old('age', $patient->age) }}"
                    min="1"
                    max="120"
                    placeholder="Enter age"
                >

                @error('age')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>


            {{-- Contact Number --}}
            <div class="form-group">
                <label for="phone">Contact Number</label>

                <input
                    type="text"
                    name="phone"
                    id="phone"
                    class="form-control @error('phone') is-invalid @enderror"
                    value="{{ old('phone', $patient->phone) }}"
                    placeholder="Enter contact number"
                >

                @error('phone')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>


            {{-- Address --}}
            <div class="form-group">
                <label for="address">Address</label>

                <textarea
                    name="address"
                    id="address"
                    rows="3"
                    class="form-control @error('address') is-invalid @enderror"
                    placeholder="Enter patient address"
                >{{ old('address', $patient->address) }}</textarea>

                @error('address')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>

        </div>


        <div class="card-footer">

            <button type="submit" class="btn btn-primary">
                {{ $patient->exists ? 'Update Patient' : 'Save Patient' }}
            </button>

            <a href="{{ route('patients.index') }}" class="btn btn-secondary">
                Cancel
            </a>

        </div>

    </form>

</div>

@stop