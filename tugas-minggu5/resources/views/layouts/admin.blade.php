<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin POS Toko Kue')</title>
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root {
            --primary: #c47a8d;
            --primary-light: #e6a4b4;
            --secondary: #f3d7ca;
            --accent: #7a9e9f;
            --dark: #2d3436;
            --light: #f8f9fa;
            --success: #55efc4;
            --danger: #ff7675;
            --sidebar-width: 280px;
            --glass: rgba(255, 255, 255, 0.85);
            --shadow: 0 8px 32px 0 rgba(196, 122, 141, 0.1);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Outfit', sans-serif;
        }

        body {
            background-color: #fff9f9;
            color: var(--dark);
            overflow-x: hidden;
        }

        /* Sidebar Styling */
        .sidebar {
            width: var(--sidebar-width);
            height: 100vh;
            background: linear-gradient(180deg, var(--primary) 0%, #a35d70 100%);
            position: fixed;
            left: 0;
            top: 0;
            color: white;
            padding: 2rem 1.5rem;
            box-shadow: 4px 0 15px rgba(0,0,0,0.05);
            z-index: 1000;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 1rem;
            margin-bottom: 3rem;
            padding-left: 0.5rem;
        }

        .brand i {
            font-size: 2rem;
            color: var(--secondary);
        }

        .brand h2 {
            font-weight: 700;
            letter-spacing: -0.5px;
        }

        .nav-links {
            list-style: none;
        }

        .nav-item {
            margin-bottom: 0.5rem;
        }

        .nav-link {
            display: flex;
            align-items: center;
            gap: 1rem;
            padding: 1rem 1.25rem;
            color: rgba(255, 255, 255, 0.8);
            text-decoration: none;
            border-radius: 12px;
            transition: all 0.3s ease;
            font-weight: 500;
        }

        .nav-link:hover, .nav-link.active {
            background: rgba(255, 255, 255, 0.15);
            color: white;
            backdrop-filter: blur(5px);
        }

        .nav-link.active {
            background: var(--secondary);
            color: var(--primary);
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* Main Content */
        .main-content {
            margin-left: var(--sidebar-width);
            padding: 2.5rem;
            min-height: 100vh;
            animation: fadeIn 0.8s ease-out;
        }

        header {
            margin-bottom: 2.5rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        header h1 {
            font-size: 1.8rem;
            font-weight: 700;
            color: var(--primary);
        }

        /* Mode Selector */
        .mode-selector {
            background: white;
            padding: 0.5rem;
            border-radius: 50px;
            display: flex;
            gap: 0.5rem;
            box-shadow: var(--shadow);
            border: 1px solid var(--secondary);
        }

        .mode-btn {
            padding: 0.5rem 1.5rem;
            border-radius: 50px;
            border: none;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.3s ease;
            background: transparent;
            color: #999;
        }

        .mode-btn.active {
            background: var(--primary);
            color: white;
        }

        /* Tables & Cards */
        .card {
            background: var(--glass);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            padding: 1.5rem;
            box-shadow: var(--shadow);
            border: 1px solid rgba(255, 255, 255, 0.5);
            margin-bottom: 2rem;
        }

        .action-bar {
            display: flex;
            justify-content: flex-end;
            margin-bottom: 1.5rem;
        }

        .btn {
            padding: 0.75rem 1.5rem;
            border-radius: 12px;
            border: none;
            cursor: pointer;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            transition: all 0.3s ease;
        }

        .btn-primary {
            background: var(--primary);
            color: white;
        }

        .btn-primary:hover {
            background: #a35d70;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(196, 122, 141, 0.3);
        }

        .btn-secondary {
            background: var(--secondary);
            color: var(--primary);
        }

        table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0 10px;
        }

        th {
            text-align: left;
            padding: 1rem;
            color: #999;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.8rem;
        }

        td {
            padding: 1.25rem 1rem;
            background: white;
            vertical-align: middle;
        }

        tr td:first-child { border-radius: 15px 0 0 15px; }
        tr td:last-child { border-radius: 0 15px 15px 0; }

        .badge {
            padding: 0.4rem 1rem;
            border-radius: 50px;
            font-size: 0.8rem;
            font-weight: 600;
        }

        .badge-success { background: #e3faf3; color: #00b894; }
        .badge-danger { background: #fff0f0; color: #ff7675; }

        /* Modals */
        .modal-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.5);
            backdrop-filter: blur(5px);
            display: none;
            z-index: 2000;
        }

        .modal {
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            background: white;
            padding: 2rem;
            border-radius: 25px;
            z-index: 2001;
            display: none;
            max-width: 90%;
            width: 700px;
            max-height: 90vh;
            overflow-y: auto;
        }

        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
        }

        .modal-header h3 {
            color: var(--primary);
            font-weight: 700;
        }

        .form-group { margin-bottom: 1.25rem; }
        .form-group label { display: block; margin-bottom: 0.5rem; font-weight: 600; color: var(--dark); }
        .form-group input, .form-group select, .form-group textarea {
            width: 100%;
            padding: 0.75rem 1rem;
            border-radius: 12px;
            border: 1px solid #eee;
            background: #fdfdfd;
            outline: none;
            transition: all 0.3s ease;
        }

        .form-group input:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 4px rgba(196, 122, 141, 0.1);
        }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1rem;
        }

        /* Toast / Notification */
        #notification {
            position: fixed;
            bottom: 2rem;
            right: 2.5rem;
            padding: 1rem 2rem;
            border-radius: 15px;
            background: var(--dark);
            color: white;
            box-shadow: var(--shadow);
            transform: translateY(100px);
            transition: all 0.5s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            z-index: 3000;
        }

        #notification.show { transform: translateY(0); }

        @yield('styles')
    </style>
</head>
<body>
    <aside class="sidebar">
        <div class="brand">
            <i class="fas fa-mortar-pestle"></i>
            <h2>BahanKue</h2>
        </div>
        
        <ul class="nav-links">
            <li class="nav-item">
                <a href="{{ route('admin.diskon.index') }}" class="nav-link {{ request()->routeIs('admin.diskon.*') ? 'active' : '' }}">
                    <i class="fas fa-tag"></i>
                    Manajemen Diskon
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('admin.kerugian.index') }}" class="nav-link {{ request()->routeIs('admin.kerugian.*') ? 'active' : '' }}">
                    <i class="fas fa-exclamation-triangle"></i>
                    Produk Kerugian
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('admin.outlet.index') }}" class="nav-link {{ request()->routeIs('admin.outlet.*') ? 'active' : '' }}">
                    <i class="fas fa-store"></i>
                    Manajemen Outlet
                </a>
            </li>
        </ul>
    </aside>

    <main class="main-content">
        <header>
            <h1>@yield('header_title')</h1>
            <div class="mode-selector">
                <button class="mode-btn active" onclick="setMode('eloquent')">Eloquent</button>
                <button class="mode-btn" onclick="setMode('qb')">Query Builder</button>
            </div>
        </header>

        @yield('content')
    </main>

    <div id="notification">Pesan berhasil disimpan!</div>

    <script>
        let currentMode = 'eloquent';

        function setMode(mode) {
            currentMode = mode;
            document.querySelectorAll('.mode-btn').forEach(btn => btn.classList.remove('active'));
            event.target.classList.add('active');
            
            // Re-fetch data based on mode
            if (typeof loadData === 'function') {
                loadData();
            }

            showNotification(`Berpindah ke mode: ${mode.toUpperCase()}`);
        }

        function showNotification(msg) {
            const toast = document.getElementById('notification');
            toast.innerText = msg;
            toast.classList.add('show');
            setTimeout(() => toast.classList.remove('show'), 3000);
        }

        function openModal(id) {
            document.getElementById(id + 'Overlay').style.display = 'block';
            document.getElementById(id).style.display = 'block';
        }

        function closeModal(id) {
            document.getElementById(id + 'Overlay').style.display = 'none';
            document.getElementById(id).style.display = 'none';
        }
    </script>
    @yield('scripts')
</body>
</html>
