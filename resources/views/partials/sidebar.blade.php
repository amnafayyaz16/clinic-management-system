```blade
<style>
    .sidebar {
        position: fixed;
        top: 0;
        left: 0;
        width: 280px;
        height: 100vh;
        background: #212529;
        z-index: 1000;
        overflow-y: auto;
        box-shadow: 2px 0 8px rgba(0, 0, 0, 0.12);
    }

    .sidebar-header {
        height: 70px;
        display: flex;
        align-items: center;
        padding: 0 20px;
        border-bottom: 1px solid rgba(255,255,255,0.1);
    }

    .sidebar-brand {
        display: flex;
        align-items: center;
        gap: 12px;
        color: #ffffff;
        text-decoration: none;
        font-size: 18px;
        font-weight: 600;
    }

    .sidebar-brand:hover {
        color: #ffffff;
    }

    .sidebar-brand i {
        font-size: 25px;
    }

    .sidebar-menu {
        padding: 20px 12px;
    }

    .sidebar-link {
        display: flex;
        align-items: center;
        gap: 14px;
        padding: 13px 16px;
        margin-bottom: 6px;
        border-radius: 7px;
        color: #ced4da;
        text-decoration: none;
        font-size: 15px;
        transition: 0.2s;
    }

    .sidebar-link i {
        font-size: 19px;
        width: 24px;
        text-align: center;
    }

    .sidebar-link:hover {
        background: rgba(255,255,255,0.08);
        color: #ffffff;
    }

    .sidebar-link.active {
        background: #0d6efd;
        color: #ffffff;
    }

    @media (max-width: 768px) {
        .sidebar {
            width: 230px;
        }
    }
</style>


<div class="sidebar">

    <div class="sidebar-header">
        <a href="{{ route('dashboard') }}" class="sidebar-brand">
            <i class="bi bi-hospital"></i>
            <span>Clinic Management</span>
        </a>
    </div>


    <nav class="sidebar-menu">

        {{-- Dashboard --}}
        <a href="{{ route('dashboard') }}"
           class="sidebar-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">

            <i class="bi bi-speedometer2"></i>
            <span>Dashboard</span>

        </a>


        {{-- Patients --}}
        <a href="{{ route('patients.index') }}"
           class="sidebar-link {{ request()->routeIs('patients.*') ? 'active' : '' }}">

            <i class="bi bi-people"></i>
            <span>Patients</span>

        </a>


        {{-- Doctors --}}
        <a href="{{ route('doctors.index') }}"
           class="sidebar-link {{ request()->routeIs('doctors.*') ? 'active' : '' }}">

            <i class="bi bi-person-badge"></i>
            <span>Doctors</span>

        </a>


        {{-- Appointments --}}
        <a href="{{ route('appointments.index') }}"
           class="sidebar-link {{ request()->routeIs('appointments.*') ? 'active' : '' }}">

            <i class="bi bi-calendar-check"></i>
            <span>Appointments</span>

        </a>

    </nav>

</div>
```
