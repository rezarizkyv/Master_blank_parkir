<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Parking Management System</title>
    
    <!-- Google Fonts - Inter & Outfit -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Outfit:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- SweetAlert 2 -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    
    <style>
        :root {
            --primary-gradient: linear-gradient(135deg, #7928CA 0%, #B80075 100%);
            --sidebar-bg: #ffffff;
            --main-bg: #f8f9fa;
            --text-dark: #344767;
        }
        
        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--main-bg);
            color: var(--text-dark);
            overflow-x: hidden;
        }

        h1, h2, h3, h4, h5, h6, .brand-text {
            font-family: 'Outfit', sans-serif;
        }

        /* Layout Structure */
        #wrapper {
            display: flex;
            width: 100%;
            align-items: stretch;
        }

        #sidebar {
            min-width: 260px;
            max-width: 260px;
            background-color: var(--sidebar-bg);
            color: var(--text-dark);
            transition: all 0.3s;
            min-height: 100vh;
            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
            border-right: 1px solid #e9ecef;
        }

        #sidebar.active {
            margin-left: -260px;
        }

        #content {
            width: 100%;
            padding: 24px;
            min-height: 100vh;
            transition: all 0.3s;
        }

        /* Sidebar Styling */
        .sidebar-header {
            padding: 24px;
            background: #ffffff;
            border-bottom: 1px solid #e9ecef;
        }

        .sidebar-header .logo {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .sidebar-header .logo i {
            font-size: 24px;
            background: var(--primary-gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .sidebar-header .logo span {
            font-weight: 700;
            font-size: 18px;
            letter-spacing: 0.5px;
        }

        .sidebar-menu {
            padding: 20px 14px;
            list-style: none;
            margin: 0;
        }

        .sidebar-menu li {
            margin-bottom: 8px;
        }

        .sidebar-menu a {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 10px 16px;
            color: #67748e;
            text-decoration: none;
            border-radius: 10px;
            font-weight: 600;
            font-size: 14.5px;
            transition: all 0.2s;
            margin: 0 16px;
        }

        .sidebar-menu a:hover {
            background: rgba(255, 255, 255, 0.5);
            transform: translateX(4px);
        }

        .sidebar-menu li.active a {
            background: #fff;
            box-shadow: 0 4px 6px rgba(0,0,0,0.05);
            color: #344767;
        }

        .icon-box {
            width: 32px;
            height: 32px;
            background: #fff;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 6px rgba(0,0,0,0.05);
            color: #344767;
            transition: all 0.2s;
        }

        .sidebar-menu li.active .icon-box {
            background: #cb0c9f;
            color: #fff;
            box-shadow: 0 4px 10px rgba(203, 12, 159, 0.3);
        }

        .sidebar-menu a i {
            font-size: 14px;
        }

        .menu-header {
            padding: 16px 30px 8px;
            font-size: 12px;
            font-weight: 700;
            color: #8392ab;
            text-transform: uppercase;
        }

        /* Top Navbar */
        .top-navbar {
            background: #fff;
            border-radius: 15px;
            padding: 14px 24px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.02);
            margin-bottom: 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .btn-toggle-sidebar {
            background: #f8f9fa;
            border: none;
            width: 40px;
            height: 40px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--text-dark);
            cursor: pointer;
            transition: all 0.2s;
        }

        .btn-toggle-sidebar:hover {
            background: #e9ecef;
        }

        /* Card Custom Styling */
        .card-custom {
            background: #fff;
            border: none;
            border-radius: 16px;
            box-shadow: 0 4px 25px rgba(0,0,0,0.03);
            margin-bottom: 24px;
            transition: transform 0.2s, box-shadow 0.2s;
        }

        .card-custom-header {
            padding: 20px 24px;
            border-bottom: 1px solid #f1f3f5;
            background: transparent;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .card-custom-body {
            padding: 24px;
        }

        /* Premium Buttons */
        .btn-premium {
            background: var(--primary-gradient);
            border: none;
            color: #fff;
            padding: 10px 22px;
            font-weight: 600;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(121, 40, 202, 0.25);
            transition: all 0.2s;
        }

        .btn-premium:hover {
            color: #fff;
            opacity: 0.9;
            transform: translateY(-1px);
            box-shadow: 0 6px 20px rgba(121, 40, 202, 0.35);
        }

        /* Table Custom Styling */
        .table-custom {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0 8px;
        }

        .table-custom th {
            color: #8392ab;
            font-weight: 600;
            font-size: 12px;
            text-transform: uppercase;
            padding: 12px 20px;
            border: none;
        }

        .table-custom tr {
            background: #fff;
            box-shadow: 0 2px 8px rgba(0,0,0,0.01);
            transition: all 0.2s;
        }

        .table-custom td {
            padding: 16px 20px;
            vertical-align: middle;
            border-top: 1px solid #f8f9fa;
            border-bottom: 1px solid #f8f9fa;
            font-size: 14px;
        }

        .table-custom td:first-child {
            border-left: 1px solid #f8f9fa;
            border-radius: 10px 0 0 10px;
        }

        .table-custom td:last-child {
            border-right: 1px solid #f8f9fa;
            border-radius: 0 10px 10px 0;
        }

        /* Form Custom Styling */
        .form-control-custom {
            border: 1px solid #d2d6da;
            padding: 12px 16px;
            border-radius: 10px;
            font-size: 14px;
            transition: all 0.2s;
        }

        .form-control-custom:focus {
            border-color: #cb0c9f;
            box-shadow: 0 0 0 2px rgba(203, 12, 159, 0.15);
            outline: none;
        }

        .form-label-custom {
            font-size: 13px;
            font-weight: 600;
            color: #495057;
            margin-bottom: 6px;
        }

        /* Badge Custom */
        .badge-parked {
            background-color: #fff8e1;
            color: #f5b041;
            padding: 6px 12px;
            border-radius: 6px;
            font-weight: 600;
            font-size: 12px;
        }

        .badge-exited {
            background-color: #e8f8f5;
            color: #2ec4b6;
            padding: 6px 12px;
            border-radius: 6px;
            font-weight: 600;
            font-size: 12px;
        }

        /* Footer */
        .footer {
            margin-top: 40px;
            padding: 20px 0;
            color: #8392ab;
            font-size: 14px;
            text-align: center;
            border-top: 1px solid #e9ecef;
        }
    </style>
</head>
<body>

    <div id="wrapper">
        <!-- Sidebar -->
        <nav id="sidebar">
            <div class="sidebar-header">
                <div class="logo">
                    <i class="fa-solid fa-building-columns"></i>
                    <span>PARKING SIJA</span>
                </div>
            </div>

            <ul class="sidebar-menu">
                <li class="{{ Route::is('locations.*') ? 'active' : '' }}">
                    <a href="{{ route('locations.index') }}">
                        <div class="icon-box">
                            <i class="fa-solid fa-building"></i>
                        </div>
                        <span>Location</span>
                    </a>
                </li>
                <li class="{{ Route::is('transactions.index') ? 'active' : '' }}">
                    <a href="{{ route('transactions.index') }}">
                        <div class="icon-box">
                            <i class="fa-solid fa-credit-card"></i>
                        </div>
                        <span>Transaction</span>
                    </a>
                </li>
                <li class="{{ Route::is('vehicle-types.*') ? 'active' : '' }}">
                    <a href="{{ route('vehicle-types.index') }}">
                        <div class="icon-box">
                            <i class="fa-solid fa-rocket"></i>
                        </div>
                        <span>Vehicle Type</span>
                    </a>
                </li>
                
                <li class="menu-header">REPORTS</li>
                
                <li class="{{ Route::is('transactions.view-all') ? 'active' : '' }}">
                    <a href="{{ route('transactions.view-all') }}">
                        <div class="icon-box">
                            <i class="fa-solid fa-file-lines"></i>
                        </div>
                        <span>Transaction Report</span>
                    </a>
                </li>
            </ul>
        </nav>

        <!-- Page Content -->
        <div id="content">
            <!-- Top Navbar -->
            <div class="top-navbar">
                <button type="button" id="sidebarCollapse" class="btn-toggle-sidebar">
                    <i class="fa-solid fa-bars"></i>
                </button>
                <div class="d-flex align-items-center gap-3">
                    <span class="text-muted small"><i class="fa-regular fa-clock me-1"></i> {{ date('l, d F Y') }}</span>
                </div>
            </div>

            <!-- Main Content Area -->
            <div class="container-fluid p-0">
                @yield('content')
            </div>

            <!-- Footer -->
            <footer class="footer">
                <div class="container-fluid">
                    <p class="m-0">&copy; {{ date('Y') }} ASAT Praktek SMKN 1 Cibinong - Web & Mobile Development</p>
                </div>
            </footer>
        </div>
    </div>

    <!-- Bootstrap 5 Bundle JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- SweetAlert 2 JS -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <!-- jQuery for easier AJAX/DOM handling -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <script>
        $(document).ready(function () {
            $('#sidebarCollapse').on('click', function () {
                $('#sidebar').toggleClass('active');
            });
        });
    </script>

    @yield('scripts')

</body>
</html>
