<style>
    .sidebar {
        position: fixed;
        top: 0;
        left: 0;
        bottom: 0;
        height: 100vh;
        width: 270px;
        background: linear-gradient(180deg, #092247 0%, #0F346B 100%);
        padding: 20px 14px;
        overflow-y: auto;
        transition: transform 0.3s ease;
        z-index: 1030;
        box-shadow: 4px 0 20px rgba(9, 34, 71, 0.15);
    }

    .sidebar-brand {
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 12px 16px;
        background: rgba(255, 255, 255, 0.08);
        border: 1px solid rgba(255, 255, 255, 0.12);
        border-radius: 14px;
        margin-bottom: 24px;
        text-decoration: none;
    }

    .sidebar-section-label {
        font-size: 0.7rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.08em;
        color: #93C5FD;
        padding: 12px 14px 6px;
        opacity: 0.85;
    }

    .sidebar .nav-link {
        padding: 10px 14px;
        text-decoration: none;
        font-size: 0.875rem;
        font-weight: 500;
        color: #E2E8F0;
        display: flex;
        align-items: center;
        border-radius: 10px;
        margin-bottom: 4px;
        transition: all 0.2s ease;
    }

    .sidebar .nav-link:hover {
        background-color: rgba(255, 255, 255, 0.1);
        color: #FFFFFF;
    }

    .sidebar .nav-link.active {
        background: linear-gradient(90deg, #F59E0B 0%, #D97706 100%);
        color: #FFFFFF;
        font-weight: 700;
        box-shadow: 0 4px 12px rgba(245, 158, 11, 0.35);
    }

    .sidebar .nav-icon {
        width: 20px;
        text-align: center;
        margin-right: 10px;
        font-size: 0.95rem;
    }

    .sidebar-submenu {
        padding-left: 14px;
        margin-left: 10px;
        border-left: 1px solid rgba(255, 255, 255, 0.15);
        margin-bottom: 6px;
    }

    .sidebar-submenu .nav-link {
        font-size: 0.82rem;
        padding: 8px 12px;
    }

    .toggle-sidebar {
        position: fixed;
        bottom: 20px;
        right: 20px;
        z-index: 1040;
        background-color: #0B2A59;
        color: white;
        border: none;
        border-radius: 50%;
        width: 48px;
        height: 48px;
        box-shadow: 0 4px 14px rgba(0, 0, 0, 0.25);
        display: none;
    }

    @media (max-width: 991.98px) {
        .sidebar {
            transform: translateX(-100%);
        }

        .sidebar.show-mobile {
            transform: translateX(0);
        }

        .toggle-sidebar {
            display: flex;
            align-items: center;
            justify-content: center;
        }
    }
</style>

<button class="toggle-sidebar" id="mobileSidebarToggle">
    <i class="fas fa-bars"></i>
</button>

<div class="sidebar" id="sidebar">
    <!-- Brand Logo -->
    <a href="{{ url('/dashboard') }}" class="sidebar-brand">
        <img src="{{ asset('dist/img/logoqlheader.png') }}" alt="RSU Queen Latifa"
            style="height: 40px; object-fit: contain;">
    </a>

    <nav>
        <div class="sidebar-section-label">Menu Utama</div>
        <a href="{{ url('/dashboard') }}"
            class="nav-link {{ Request::is('/') || Request::is('dashboard') ? 'active' : '' }}">
            <i class="fas fa-chart-pie nav-icon"></i>
            <span>Dashboard Overview</span>
        </a>

        <div class="sidebar-section-label">Monitoring Cabang</div>

        <!-- Yogyakarta -->
        <a href="#" class="nav-link" data-bs-toggle="collapse" data-bs-target="#dropdownMenuJogja"
            aria-expanded="{{ Request::is('data_kodebooking*') || Request::is('rekap_kodebooking*') || Request::is('TaskID*') || Request::is('rekap_taskid*') ? 'true' : 'false' }}">
            <i class="fas fa-hospital nav-icon text-warning"></i>
            <span>QL Yogyakarta</span>
            <i class="fas fa-chevron-down ms-auto" style="font-size: 0.75rem;"></i>
        </a>
        <div class="collapse sidebar-submenu {{ Request::is('data_kodebooking*') || Request::is('rekap_kodebooking*') || Request::is('TaskID*') || Request::is('rekap_taskid*') ? 'show' : '' }}"
            id="dropdownMenuJogja">
            <!-- Kode Booking -->
            <a href="#" class="nav-link" data-bs-toggle="collapse" data-bs-target="#dropdownMenuKodeBookingJogja">
                <i class="fas fa-ticket-alt nav-icon"></i> Kode Booking
                <i class="fas fa-angle-down ms-auto"></i>
            </a>
            <div class="collapse sidebar-submenu {{ Request::is('data_kodebooking*') || Request::is('rekap_kodebooking*') ? 'show' : '' }}"
                id="dropdownMenuKodeBookingJogja">
                <a href="{{ url('/data_kodebooking') }}"
                    class="nav-link {{ Request::is('data_kodebooking') ? 'active' : '' }}">
                    <i class="fas fa-table nav-icon"></i> Data Booking
                </a>
                <a href="{{ url('/rekap_kodebooking') }}"
                    class="nav-link {{ Request::is('rekap_kodebooking') ? 'active' : '' }}">
                    <i class="fas fa-clipboard-list nav-icon"></i> Rekap Booking
                </a>
            </div>

            <!-- Task ID -->
            <a href="#" class="nav-link" data-bs-toggle="collapse" data-bs-target="#dropdownMenuTaskIDJogja">
                <i class="fas fa-tasks nav-icon"></i> Task ID
                <i class="fas fa-angle-down ms-auto"></i>
            </a>
            <div class="collapse sidebar-submenu {{ Request::is('TaskID*') || Request::is('rekap_taskid*') ? 'show' : '' }}"
                id="dropdownMenuTaskIDJogja">
                <a href="{{ url('/TaskID') }}" class="nav-link {{ Request::is('TaskID') ? 'active' : '' }}">
                    <i class="fas fa-stream nav-icon"></i> Data Task ID
                </a>
                <a href="{{ url('/rekap_taskid') }}" class="nav-link {{ Request::is('rekap_taskid') ? 'active' : '' }}">
                    <i class="fas fa-chart-bar nav-icon"></i> Rekap Task ID
                </a>
            </div>
        </div>

        <!-- Kulon Progo -->
        <a href="#" class="nav-link" data-bs-toggle="collapse" data-bs-target="#dropdownMenuKulonProgo"
            aria-expanded="{{ Request::is('qlkp_data_kodebooking*') || Request::is('qlkp_rekap_kodebooking*') || Request::is('qlkp_TaskID*') || Request::is('qlkp_rekap_taskid*') ? 'true' : 'false' }}">
            <i class="fas fa-hospital-alt nav-icon text-info"></i>
            <span>QL Kulon Progo</span>
            <i class="fas fa-chevron-down ms-auto" style="font-size: 0.75rem;"></i>
        </a>
        <div class="collapse sidebar-submenu {{ Request::is('qlkp_data_kodebooking*') || Request::is('qlkp_rekap_kodebooking*') || Request::is('qlkp_TaskID*') || Request::is('qlkp_rekap_taskid*') ? 'show' : '' }}"
            id="dropdownMenuKulonProgo">
            <!-- Kode Booking -->
            <a href="#" class="nav-link" data-bs-toggle="collapse" data-bs-target="#dropdownMenuKodeBookingKulonProgo">
                <i class="fas fa-ticket-alt nav-icon"></i> Kode Booking
                <i class="fas fa-angle-down ms-auto"></i>
            </a>
            <div class="collapse sidebar-submenu {{ Request::is('qlkp_data_kodebooking*') || Request::is('qlkp_rekap_kodebooking*') ? 'show' : '' }}"
                id="dropdownMenuKodeBookingKulonProgo">
                <a href="{{ url('/qlkp_data_kodebooking') }}"
                    class="nav-link {{ Request::is('qlkp_data_kodebooking') ? 'active' : '' }}">
                    <i class="fas fa-table nav-icon"></i> Data Booking
                </a>
                <a href="{{ url('/qlkp_rekap_kodebooking') }}"
                    class="nav-link {{ Request::is('qlkp_rekap_kodebooking') ? 'active' : '' }}">
                    <i class="fas fa-clipboard-list nav-icon"></i> Rekap Booking
                </a>
            </div>

            <!-- Task ID -->
            <a href="#" class="nav-link" data-bs-toggle="collapse" data-bs-target="#dropdownMenuTaskIDKulonProgo">
                <i class="fas fa-tasks nav-icon"></i> Task ID
                <i class="fas fa-angle-down ms-auto"></i>
            </a>
            <div class="collapse sidebar-submenu {{ Request::is('qlkp_TaskID*') || Request::is('qlkp_rekap_taskid*') ? 'show' : '' }}"
                id="dropdownMenuTaskIDKulonProgo">
                <a href="{{ url('/qlkp_TaskID') }}" class="nav-link {{ Request::is('qlkp_TaskID') ? 'active' : '' }}">
                    <i class="fas fa-stream nav-icon"></i> Data Task ID
                </a>
                <a href="{{ url('/qlkp_rekap_taskid') }}"
                    class="nav-link {{ Request::is('qlkp_rekap_taskid') ? 'active' : '' }}">
                    <i class="fas fa-chart-bar nav-icon"></i> Rekap Task ID
                </a>
            </div>
        </div>

        <div class="sidebar-section-label">Layanan Pasien</div>
        <a href="{{ route('wablast.index') }}" class="nav-link {{ Request::is('wablast') ? 'active' : '' }}">
            <i class="fab fa-whatsapp nav-icon text-success"></i>
            <span>Notifikasi WA Blast</span>
        </a>
        <a href="{{ route('wablast.riwayat') }}" class="nav-link {{ Request::is('wablast/riwayat*') ? 'active' : '' }}">
            <i class="fas fa-history nav-icon text-info"></i>
            <span>Riwayat & Monitoring WA</span>
        </a>
        <div class="sidebar-section-label">Keamanan Sistem</div>
        <a href="{{ route('security.index') }}"
            class="nav-link {{ Request::is('security-settings*') ? 'active' : '' }}">
            <i class="fas fa-user-shield nav-icon text-warning"></i>
            <span>Keamanan & Audit</span>
        </a>

        @auth
            <div class="mt-4 pt-3 border-top border-secondary-subtle px-2">
                <div class="small text-light opacity-75 mb-2" style="font-size: 0.75rem;">
                    <i class="fas fa-circle text-success me-1" style="font-size: 0.55rem;"></i> {{ Auth::user()->email }}
                </div>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-sm btn-outline-light w-100">
                        <i class="fas fa-sign-out-alt me-1"></i> Keluar Sistem
                    </button>
                </form>
            </div>
        @endauth
    </nav>
</div>

<script>
    document.getElementById('mobileSidebarToggle')?.addEventListener('click', function () {
        document.getElementById('sidebar').classList.toggle('show-mobile');
    });
</script>