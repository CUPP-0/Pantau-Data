<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Azure Metrics Dashboard')</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=JetBrains+Mono:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        /* =========================================
           GLOBAL BLACK & WHITE MINIMALIST THEME
           ========================================= */
        :root {
            --bg: #ffffff;
            --surface: #ffffff;
            --surface-alt: #f4f4f5;
            --text: #000000;
            --text-muted: #71717a;
            --border: #000000;
            --border-light: #e4e4e7;
            
            --font-main: 'Inter', system-ui, -apple-system, sans-serif;
            --font-mono: 'JetBrains Mono', monospace;
        }

        /* ===== RESET & BASE ===== */
        * { box-sizing: border-box; margin: 0; padding: 0; }
        
        html, body {
            height: 100%;
            overflow: hidden;
        }

        body {
            font-family: var(--font-main);
            background-color: var(--bg);
            color: var(--text);
            line-height: 1.5;
            -webkit-font-smoothing: antialiased;
        }

        /* ===== LAYOUT STRUCTURE ===== */
        .dashboard-layout {
            display: flex;
            flex-direction: column;
            height: 100vh;
            overflow: hidden;
        }

        /* ===== TOP NAVBAR ===== */
        .top-navbar {
            height: 64px;
            background: var(--surface);
            border-bottom: 2px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 2rem;
            position: sticky;
            top: 0;
            z-index: 100;
            flex-shrink: 0;
        }

        .navbar-brand {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            font-weight: 800;
            font-size: 1.25rem;
            letter-spacing: -0.02em;
            text-transform: uppercase;
        }

        .brand-icon {
            width: 32px;
            height: 32px;
            background: var(--text);
            color: var(--bg);
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: var(--font-mono);
            font-size: 0.875rem;
            font-weight: 700;
        }

        .navbar-menu {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        /* ===== NAVBAR LINKS ===== */
        .nav-list {
            display: flex;
            list-style: none;
            gap: 0.5rem;
            margin: 0;
            padding: 0;
        }

        .nav-item {
            margin: 0;
        }

        .nav-link {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.5rem 1rem;
            background: transparent;
            color: var(--text);
            border: 1px solid transparent;
            text-decoration: none;
            font-family: var(--font-main);
            font-size: 0.875rem;
            font-weight: 600;
            transition: all 0.2s ease;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        .nav-link:hover {
            background: var(--surface-alt);
            border-color: var(--border);
        }

        .nav-link.active {
            background: var(--text);
            color: var(--bg);
            border-color: var(--border);
        }

        .nav-icon {
            width: 18px;
            height: 18px;
            flex-shrink: 0;
        }

        /* ===== LOGOUT BUTTON ===== */
        .nav-login {
            margin-left: 1rem;
            padding-left: 1rem;
            border-left: 2px solid var(--border-light);
        }

        .logout-form {
            margin: 0;
        }

        .logout-btn {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.5rem 1rem;
            background: transparent;
            color: var(--text);
            border: 1px solid var(--border);
            font-family: var(--font-main);
            font-size: 0.875rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s ease;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        .logout-btn:hover {
            background: var(--text);
            color: var(--bg);
            transform: translate(-2px, -2px);
            box-shadow: 4px 4px 0px var(--border);
        }

        /* ===== MAIN CONTENT AREA ===== */
        .main-content {
            flex: 1;
            padding: 2rem;
            background-color: var(--bg);
            overflow-y: auto;
            overflow-x: hidden;
            scroll-behavior: smooth;
        }

        /* Custom Scrollbar (Monochrome) */
        .main-content::-webkit-scrollbar { width: 8px; }
        .main-content::-webkit-scrollbar-track { background: var(--bg); }
        .main-content::-webkit-scrollbar-thumb { background: var(--border); }
        .main-content::-webkit-scrollbar-thumb:hover { background: var(--text-muted); }

        /* ===== GLOBAL TYPOGRAPHY ===== */
        h1, h2, h3, h4, h5, h6 {
            font-weight: 800;
            letter-spacing: -0.02em;
            color: var(--text);
        }

        .text-muted { color: var(--text-muted); }
        .font-mono { font-family: var(--font-mono); }

        /* ===== GLOBAL COMPONENTS (B&W OVERRIDE) ===== */
        
        /* Cards & Containers */
        .card, .iot-card, .device-monitor, .section-card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 0 !important;
            box-shadow: none;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .card:hover, .iot-card:hover {
            box-shadow: 4px 4px 0px var(--border);
            transform: translate(-2px, -2px);
        }

        /* Buttons */
        .btn, .btn-primary, .btn-ghost, .btn-danger, .btn-warning {
            border-radius: 0 !important;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            font-size: 0.75rem;
            transition: all 0.2s ease;
            border: 1px solid var(--border);
        }

        .btn-primary, .btn {
            background: var(--text);
            color: var(--bg);
        }

        .btn-primary:hover, .btn:hover {
            background: var(--bg);
            color: var(--text);
            transform: translate(-2px, -2px);
            box-shadow: 4px 4px 0px var(--border);
        }

        .btn-ghost {
            background: var(--bg);
            color: var(--text);
        }

        .btn-ghost:hover {
            background: var(--surface-alt);
        }

        /* Forms & Inputs */
        .form-input, .form-select, .form-textarea, .lcd-input {
            border-radius: 0 !important;
            border: 1px solid var(--border);
            background: var(--bg);
            color: var(--text);
            font-family: var(--font-main);
            transition: background 0.2s;
        }

        .form-input:focus, .form-select:focus, .form-textarea:focus, .lcd-input:focus {
            background: var(--surface-alt);
            box-shadow: none;
            border-color: var(--border);
        }

        .form-label {
            font-family: var(--font-mono);
            font-size: 0.75rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: var(--text);
        }

        /* Tables */
        .data-table {
            width: 100%;
            border-collapse: collapse;
        }

        .table-header, .data-table th {
            background: var(--surface-alt);
            border-bottom: 2px solid var(--border);
            text-transform: uppercase;
            font-family: var(--font-mono);
            font-size: 0.75rem;
            font-weight: 700;
            letter-spacing: 0.05em;
            color: var(--text);
            padding: 1rem 1.5rem;
            text-align: left;
        }

        .table-cell, .data-table td {
            padding: 1rem 1.5rem;
            border-bottom: 1px solid var(--border-light);
            font-size: 0.875rem;
        }

        .data-table tbody tr:hover {
            background: var(--surface-alt);
        }

        /* Status Badges (Monochrome) */
        .status-online, .device-status-online {
            color: var(--text) !important;
            font-weight: 700;
        }
        .status-online .status-dot, .device-status-online .status-dot {
            background: var(--text) !important;
            box-shadow: none !important;
        }

        .status-offline, .device-status-offline {
            color: var(--text-muted) !important;
        }
        .status-offline .status-dot, .device-status-offline .status-dot {
            background: var(--text-muted) !important;
        }

        /* ===== UTILITIES ===== */
        .d-flex { display: flex; }
        .justify-content-between { justify-content: space-between; }
        .align-items-center { align-items: center; }
        .overflow-x-auto { overflow-x: auto; }

        /* ===== RESPONSIVE ===== */
        @media (max-width: 768px) {
            .top-navbar { 
                padding: 0 1rem; 
                height: auto;
                min-height: 64px;
                flex-wrap: wrap;
            }
            
            .navbar-brand {
                font-size: 1rem;
            }
            
            .navbar-menu {
                width: 100%;
                justify-content: space-between;
                padding: 0.75rem 0;
                gap: 0.5rem;
            }
            
            .nav-list {
                flex-wrap: wrap;
                gap: 0.25rem;
            }
            
            .nav-link {
                font-size: 0.75rem;
                padding: 0.4rem 0.75rem;
            }
            
            .nav-login {
                margin-left: 0;
                padding-left: 0;
                border-left: none;
            }
            
            .logout-btn {
                font-size: 0.75rem;
                padding: 0.4rem 0.75rem;
            }
            
            .main-content { 
                padding: 1rem; 
            }
        }
    </style>

    @stack('styles')
</head>

<body>
    <div class="dashboard-layout">
        
        <!-- =========================================
             TOP NAVBAR
             ========================================= -->
        <nav class="top-navbar">
            <div class="navbar-brand">
                <div class="brand-icon">PD</div>
                <span>Pantau Data</span>
            </div>
            
            <div class="navbar-menu">
                <!-- Navigation Links -->
                <ul class="nav-list">
                    <li class="nav-item">
                        <a href="/dashboard" class="nav-link" data-match="/dashboard">
                            <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/>
                            </svg>
                            Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="/device" class="nav-link" data-match="/device">
                            <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 3v2m6-2v2M9 19v2m6-2v2M5 9H3m2 6H3m18-6h-2m2 6h-2M7 19h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2zM9 9h6v6H9V9z"/>
                            </svg>
                            Device
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="/sensor" class="nav-link" data-match="/sensor">
                            <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                            </svg>
                            Sensor
                        </a>
                    </li>
                </ul>
                
                <!-- Logout -->
                <div class="nav-login">
                    <form action="/logout" method="POST" class="logout-form">
                        @csrf
                        <button type="submit" class="logout-btn">
                            <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                            </svg>
                            Logout
                        </button>
                    </form>
                </div>
            </div>
        </nav>

        <!-- =========================================
             MAIN CONTENT
             ========================================= -->
        <main class="main-content">
            @yield('content')
        </main>

    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            // 1. Ambil path URL saat ini (contoh: "/dashboard" atau "/device")
            const currentPath = window.location.pathname;
            
            // 2. Pilih semua link navigasi
            const navLinks = document.querySelectorAll('.nav-link');
            
            // 3. Loop dan cocokkan dengan atribut data-match
            navLinks.forEach(link => {
                const matchPath = link.getAttribute('data-match');
                
                // Jika URL cocok, tambahkan class 'active'
                if (matchPath && currentPath.startsWith(matchPath)) {
                    link.classList.add('active');
                }
            });
        });
    </script>

    @stack('scripts')
</body>

</html>