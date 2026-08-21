<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Clinic Management System</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background-color: #f4f6f9;
        }

        /* =========================
           SIDEBAR
        ========================= */

        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            width: 250px;
            height: 100vh;
            background-color: #343a40;
            color: white;
            z-index: 1000;
        }

        .sidebar-header {
            height: 65px;
            display: flex;
            align-items: center;
            padding: 0 20px;
            background-color: #212529;
        }

        .sidebar-brand {
            color: white;
            text-decoration: none;
            font-size: 19px;
            font-weight: bold;
        }

        .sidebar-brand:hover {
            color: white;
        }

        .sidebar-brand i {
            margin-right: 8px;
        }

        .sidebar-menu {
            padding: 15px 10px;
        }

        .sidebar-menu a {
            display: flex;
            align-items: center;
            color: #dddddd;
            text-decoration: none;
            padding: 12px 15px;
            margin-bottom: 5px;
            border-radius: 6px;
            transition: 0.2s;
        }

        .sidebar-menu a:hover {
            background-color: #495057;
            color: white;
        }

        .sidebar-menu a.active {
            background-color: #007bff;
            color: white;
        }

        .sidebar-menu i {
            width: 30px;
            font-size: 18px;
        }


        /* =========================
           MAIN CONTENT
        ========================= */

        .main-content {
            margin-left: 250px;
            min-height: 100vh;
        }


        /* =========================
           TOP NAVBAR
        ========================= */

        .top-navbar {
            height: 65px;
            background-color: white;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 25px;
            box-shadow: 0 1px 5px rgba(0, 0, 0, 0.1);
        }

        .top-navbar h5 {
            margin: 0;
            font-weight: 600;
        }


        /* =========================
           PAGE CONTENT
        ========================= */

        .page-content {
            padding: 25px;
        }


        /* =========================
           PAGINATION ARROWS
        ========================= */

        .pagination .page-link {
            font-size: 12px !important;
            padding: 4px 8px !important;
            line-height: 1 !important;
        }

        .pagination .page-link svg {
            width: 12px !important;
            height: 12px !important;
        }


        /* =========================
           MOBILE
        ========================= */

        @media (max-width: 768px) {

            .sidebar {
                width: 220px;
            }

            .main-content {
                margin-left: 220px;
            }

        }
    </style>

</head>


<body>


    <!-- =====================================================
         SIDEBAR
    ====================================================== -->

    <aside class="sidebar">

        <!-- Sidebar Header -->
        <div class="sidebar-header">

            <a href="{{ route('dashboard') }}"
               class="sidebar-brand">

                <i class="bi bi-hospital"></i>

                Clinic Management

            </a>

        </div>


        <!-- Sidebar Menu -->
        <nav class="sidebar-menu">


            <!-- ================= DASHBOARD ================= -->

            <a href="{{ route('dashboard') }}"
               class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">

                <i class="bi bi-speedometer2"></i>

                <span>Dashboard</span>

            </a>


            <!-- ================= PATIENTS ================= -->

            <a href="{{ route('patients.index') }}"
               class="{{ request()->routeIs('patients.*') ? 'active' : '' }}">

                <i class="bi bi-people"></i>

                <span>Patients</span>

            </a>


            <!-- ================= DOCTORS ================= -->

            <a href="{{ route('doctors.index') }}"
               class="{{ request()->routeIs('doctors.*') ? 'active' : '' }}">

                <i class="bi bi-person-badge"></i>

                <span>Doctors</span>

            </a>


            <!-- ================= APPOINTMENTS ================= -->

            <a href="{{ route('appointments.index') }}"
               class="{{ request()->routeIs('appointments.*') ? 'active' : '' }}">

                <i class="bi bi-calendar-check"></i>

                <span>Appointments</span>

            </a>


        </nav>

    </aside>



    <!-- =====================================================
         MAIN CONTENT
    ====================================================== -->

    <div class="main-content">


        <!-- ================= TOP NAVBAR ================= -->

        <div class="top-navbar">

            <h5>
                Clinic Management System
            </h5>

            <div>

                <i class="bi bi-person-circle fs-4"></i>

            </div>

        </div>


        <!-- ================= PAGE CONTENT ================= -->

        <main class="page-content">

            @yield('content')

        </main>


    </div>



    <!-- Bootstrap JS -->

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js">
    </script>


</body>

</html>