<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Appointment Details - Clinic Management System</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">

    <link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>

        body {
            background-color: #f8f9fa;
        }

        .card {
            border: none;
            border-radius: 12px;
        }

        .detail-box {
            background-color: #f8f9fa;
            border: 1px solid #dee2e6;
            border-radius: 8px;
            padding: 12px;
        }

        .detail-label {
            font-weight: 600;
            color: #495057;
        }

    </style>

</head>


<body>

<div class="container mt-5">

    <div class="card shadow">

        <!-- Header -->

        <div class="card-header bg-primary text-white">

            <h4 class="mb-0">

                <i class="bi bi-calendar-check"></i>

                Appointment Details

            </h4>

        </div>


        <div class="card-body">


            <!-- Appointment IDs -->

            <h5 class="mb-3">

                <i class="bi bi-hash"></i>

                Appointment Information

            </h5>


            <div class="row mb-4">

                <!-- Appointment ID -->

                <div class="col-md-4 mb-3">

                    <div class="detail-box">

                        <div class="detail-label">
                            Appointment ID
                        </div>

                        <div>
                            {{ $appointment->id }}
                        </div>

                    </div>

                </div>


                <!-- Patient ID -->

                <div class="col-md-4 mb-3">

                    <div class="detail-box">

                        <div class="detail-label">
                            Patient ID
                        </div>

                        <div>
                            {{ $appointment->patient_id }}
                        </div>

                    </div>

                </div>


                <!-- Doctor ID -->

                <div class="col-md-4 mb-3">

                    <div class="detail-box">

                        <div class="detail-label">
                            Doctor ID
                        </div>

                        <div>
                            {{ $appointment->doctor_id }}
                        </div>

                    </div>

                </div>

            </div>


            <!-- Patient & Doctor -->

            <h5 class="mb-3">

                <i class="bi bi-people"></i>

                Patient & Doctor

            </h5>


            <div class="row mb-4">

                <!-- Patient -->

                <div class="col-md-6 mb-3">

                    <div class="detail-box">

                        <div class="detail-label">
                            Patient
                        </div>

                        <div>
                            {{ $appointment->patient->name ?? 'N/A' }}
                        </div>

                    </div>

                </div>


                <!-- Doctor -->

                <div class="col-md-6 mb-3">

                    <div class="detail-box">

                        <div class="detail-label">
                            Doctor
                        </div>

                        <div>
                            {{ $appointment->doctor->name ?? 'N/A' }}
                        </div>

                    </div>

                </div>

            </div>


            <!-- Date & Time -->

            <h5 class="mb-3">

                <i class="bi bi-clock"></i>

                Appointment Schedule

            </h5>


            <div class="row mb-4">

                <!-- Date -->

                <div class="col-md-6 mb-3">

                    <div class="detail-box">

                        <div class="detail-label">
                            Appointment Date
                        </div>

                        <div>

                            {{ \Carbon\Carbon::parse($appointment->appointment_date)->format('d-m-Y') }}

                        </div>

                    </div>

                </div>


                <!-- Time -->

                <div class="col-md-6 mb-3">

                    <div class="detail-box">

                        <div class="detail-label">
                            Appointment Time
                        </div>

                        <div>

                            {{ \Carbon\Carbon::parse($appointment->appointment_time)->format('h:i A') }}

                        </div>

                    </div>

                </div>

            </div>


            <!-- Appointment Type & Status -->

            <h5 class="mb-3">

                <i class="bi bi-clipboard-check"></i>

                Appointment Details

            </h5>


            <div class="row mb-4">

                <!-- Appointment Type -->

                <div class="col-md-6 mb-3">

                    <div class="detail-box">

                        <div class="detail-label">
                            Appointment Type
                        </div>

                        <div>

                            {{ $appointment->appointment_type ?? 'N/A' }}

                        </div>

                    </div>

                </div>


                <!-- Status -->

                <div class="col-md-6 mb-3">

                    <div class="detail-box">

                        <div class="detail-label">
                            Status
                        </div>

                        <div class="mt-1">

                            @if($appointment->status == 'Pending')

                                <span class="badge bg-warning text-dark">
                                    Pending
                                </span>

                            @elseif($appointment->status == 'Confirmed')

                                <span class="badge bg-primary">
                                    Confirmed
                                </span>

                            @elseif($appointment->status == 'Completed')

                                <span class="badge bg-success">
                                    Completed
                                </span>

                            @elseif($appointment->status == 'Cancelled')

                                <span class="badge bg-danger">
                                    Cancelled
                                </span>

                            @else

                                <span class="badge bg-secondary">
                                    {{ $appointment->status }}
                                </span>

                            @endif

                        </div>

                    </div>

                </div>

            </div>


            <!-- Reason / Symptoms -->

            <div class="mb-4">

                <h5 class="mb-3">

                    <i class="bi bi-activity"></i>

                    Reason / Symptoms

                </h5>


                <div class="detail-box">

                    @if($appointment->reason)

                        {{ $appointment->reason }}

                    @else

                        <span class="text-muted">
                            No reason/symptoms provided.
                        </span>

                    @endif

                </div>

            </div>


            <!-- Notes -->

            <div class="mb-4">

                <h5 class="mb-3">

                    <i class="bi bi-journal-text"></i>

                    Notes

                </h5>


                <div class="detail-box">

                    @if($appointment->notes)

                        {{ $appointment->notes }}

                    @else

                        <span class="text-muted">
                            No notes available.
                        </span>

                    @endif

                </div>

            </div>


            <!-- Created & Updated -->

            <h5 class="mb-3">

                <i class="bi bi-clock-history"></i>

                Record Information

            </h5>


            <div class="row mb-4">

                <!-- Created At -->

                <div class="col-md-6 mb-3">

                    <div class="detail-box">

                        <div class="detail-label">
                            Created At
                        </div>

                        <div>

                            {{ $appointment->created_at?->format('d-m-Y h:i A') }}

                        </div>

                    </div>

                </div>


                <!-- Updated At -->

                <div class="col-md-6 mb-3">

                    <div class="detail-box">

                        <div class="detail-label">
                            Updated At
                        </div>

                        <div>

                            {{ $appointment->updated_at?->format('d-m-Y h:i A') }}

                        </div>

                    </div>

                </div>

            </div>


            <!-- Buttons -->

            <div class="mt-4">

                <!-- Back -->

                <a
                    href="{{ route('appointments.index') }}"
                    class="btn btn-secondary"
                >

                    <i class="bi bi-arrow-left"></i>

                    Back to Appointments

                </a>


                <!-- Edit -->

                <a
                    href="{{ route('appointments.edit', $appointment->id) }}"
                    class="btn btn-warning"
                >

                    <i class="bi bi-pencil"></i>

                    Edit Appointment

                </a>


                <!-- Delete -->

                <form
                    action="{{ route('appointments.destroy', $appointment->id) }}"
                    method="POST"
                    class="d-inline"
                    onsubmit="return confirm('Are you sure you want to delete this appointment?');"
                >

                    @csrf

                    @method('DELETE')

                    <button
                        type="submit"
                        class="btn btn-danger"
                    >

                        <i class="bi bi-trash"></i>

                        Delete Appointment

                    </button>

                </form>

            </div>


        </div>

    </div>

</div>


<!-- Bootstrap JS -->

<script
    src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js">
</script>

</body>

</html>