<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CRM - @yield('title')</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Custom CSS -->
    <style>
        :root {
            --primary-color: #4361ee;
            --secondary-color: #3f37c9;
            --success-color: #4cc9f0;
            --light-color: #f8f9fa;
            --dark-color: #212529;
            --danger-color: #e63946;
            --warning-color: #ffbe0b;
            --sidebar-width: 280px;
            --header-height: 70px;
            --sidebar-collapsed-width: 70px;
        }
        
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f5f7fa;
            overflow-x: hidden;
        }
        
        /* Header Styles */
        .app-header {
            height: var(--header-height);
            background: #fff;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            position: fixed;
            top: 0;
            right: 0;
            left: var(--sidebar-width);
            z-index: 100;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            padding: 0 20px;
        }
        
        .sidebar-toggled .app-header {
            left: var(--sidebar-collapsed-width);
        }
        
        .header-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
            width: 100%;
        }
        
        .search-bar {
            position: relative;
            width: 350px;
        }
        
        .search-bar input {
            padding-left: 40px;
            border-radius: 50px;
            background-color: #f5f7fa;
            border: none;
            height: 45px;
        }
        
        .search-bar i {
            position: absolute;
            left: 15px;
            top: 15px;
            color: #6c757d;
        }
        
        .user-menu {
            display: flex;
            align-items: center;
        }
        
        .notification-bell {
            position: relative;
            margin-right: 20px;
            cursor: pointer;
        }
        
        .notification-bell .badge {
            position: absolute;
            top: -5px;
            right: -5px;
            font-size: 0.6rem;
        }
        
        .user-profile {
            display: flex;
            align-items: center;
            cursor: pointer;
        }
        
        .user-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            overflow: hidden;
            margin-right: 10px;
            background-color: var(--primary-color);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: bold;
        }
        
        .user-name {
            font-weight: 500;
            margin-right: 5px;
        }
        
        /* Sidebar Styles */
        .app-sidebar {
            width: var(--sidebar-width);
            height: 100vh;
            background: linear-gradient(180deg, var(--primary-color) 0%, var(--secondary-color) 100%);
            position: fixed;
            left: 0;
            top: 0;
            z-index: 1000;
            transition: all 0.3s ease;
            box-shadow: 0 0 15px rgba(0,0,0,0.1);
            color: white;
        }
        
        .sidebar-toggled .app-sidebar {
            width: var(--sidebar-collapsed-width);
        }
        
        .logo-container {
            height: var(--header-height);
            display: flex;
            align-items: center;
            padding: 0 20px;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }
        
        .logo {
            font-size: 1.8rem;
            font-weight: 700;
            color: white;
            text-decoration: none;
            white-space: nowrap;
        }
        
        .logo-text {
            margin-left: 10px;
            transition: opacity 0.3s;
        }
        
        .sidebar-toggled .logo-text {
            opacity: 0;
            width: 0;
            overflow: hidden;
        }
        
        .nav-section {
            padding: 20px 0;
        }
        
        .nav-header {
            padding: 10px 20px;
            font-size: 0.8rem;
            opacity: 0.6;
            text-transform: uppercase;
            letter-spacing: 1px;
            white-space: nowrap;
            transition: all 0.3s;
        }
        
        .sidebar-toggled .nav-header {
            opacity: 0;
        }
        
        .nav-link {
            display: flex;
            align-items: center;
            padding: 12px 20px;
            color: rgba(255,255,255,0.8);
            text-decoration: none;
            transition: all 0.3s;
            white-space: nowrap;
            border-left: 3px solid transparent;
        }
        
        .nav-link:hover, .nav-link.active {
            color: white;
            background: rgba(255,255,255,0.1);
            border-left-color: white;
        }
        
        .nav-icon {
            font-size: 1.1rem;
            width: 30px;
            text-align: center;
        }
        
        .nav-text {
            transition: opacity 0.3s;
        }
        
        .sidebar-toggled .nav-text {
            opacity: 0;
            width: 0;
            overflow: hidden;
        }
        
        .sidebar-toggle {
            background: rgba(255,255,255,0.1);
            border: none;
            color: white;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            position: absolute;
            bottom: 20px;
            left: 50%;
            transform: translateX(-50%);
            transition: all 0.3s;
        }
        
        .sidebar-toggled .sidebar-toggle {
            transform: translateX(-50%) rotate(180deg);
        }
        
        /* Main Content Styles */
        .app-content {
            margin-left: var(--sidebar-width);
            margin-top: var(--header-height);
            padding: 30px;
            min-height: calc(100vh - var(--header-height));
            transition: all 0.3s ease;
        }
        
        .sidebar-toggled .app-content {
            margin-left: var(--sidebar-collapsed-width);
        }
        
        .page-header {
            margin-bottom: 30px;
        }
        
        .page-title {
            font-weight: 600;
            color: var(--dark-color);
            margin-bottom: 0;
        }
        
        .breadcrumb-item a {
            color: var(--primary-color);
            text-decoration: none;
        }
        
        /* Dashboard Cards & Elements */
        .card {
            border: none;
            border-radius: 10px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
            margin-bottom: 20px;
            transition: transform 0.3s, box-shadow 0.3s;
        }
        
        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        }
        
        .card-header {
            background-color: white;
            border-bottom: 1px solid rgba(0,0,0,0.05);
            padding: 1.25rem 1.5rem;
            font-weight: 600;
        }
        
        .card-dashboard {
            height: 100%;
        }
        
        .stat-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 60px;
            height: 60px;
            border-radius: 50%;
            margin-bottom: 15px;
            font-size: 1.5rem;
        }
        
        .bg-gradient-primary {
            background: linear-gradient(45deg, #4361ee, #3a0ca3);
            color: white;
        }
        
        .bg-gradient-success {
            background: linear-gradient(45deg, #4cc9f0, #4895ef);
            color: white;
        }
        
        .bg-gradient-info {
            background: linear-gradient(45deg, #4361ee, #3a0ca3);
            color: white;
        }
        
        .bg-gradient-warning {
            background: linear-gradient(45deg, #ffbe0b, #fb8500);
            color: white;
        }
        
        .bg-gradient-danger {
            background: linear-gradient(45deg, #e63946, #d90429);
            color: white;
        }
        
        .stat-value {
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 5px;
        }
        
        .stat-label {
            color: #6c757d;
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        
        /* Responsive styles */
        @media (max-width: 992px) {
            :root {
                --sidebar-width: 0px;
            }
            
            .app-header {
                left: 0;
            }
            
            .app-sidebar {
                transform: translateX(-100%);
            }
            
            .sidebar-toggled .app-sidebar {
                transform: translateX(0);
                width: var(--sidebar-width);
            }
            
            .app-content {
                margin-left: 0;
            }
            
            .sidebar-toggled .app-content {
                margin-left: 0;
            }
            
            .search-bar {
                width: 200px;
            }
        }
        
        /* Additional utilities */
        .badge-pulse {
            animation: pulse 2s infinite;
        }
        
        @keyframes pulse {
            0% {
                transform: scale(0.95);
                box-shadow: 0 0 0 0 rgba(220, 53, 69, 0.7);
            }
            
            70% {
                transform: scale(1);
                box-shadow: 0 0 0 10px rgba(220, 53, 69, 0);
            }
            
            100% {
                transform: scale(0.95);
                box-shadow: 0 0 0 0 rgba(220, 53, 69, 0);
            }
        }
    </style>
    @yield('styles')
</head>
<body>
    <!-- Sidebar -->
    <aside class="app-sidebar">
        <div class="logo-container">
            <a href="{{ route('dashboard') }}" class="logo">
                <i class="fas fa-bolt"></i>
                <span class="logo-text">CRM System</span>
            </a>
        </div>
        
        <div class="nav-section">
            <div class="nav-header">Menu principal</div>
            
            <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <div class="nav-icon">
                    <i class="fas fa-tachometer-alt"></i>
                </div>
                <span class="nav-text">Tableau de bord</span>
            </a>
            
            <a href="{{ route('employees.index') }}" class="nav-link {{ request()->routeIs('employees.*') ? 'active' : '' }}">
                <div class="nav-icon">
                    <i class="fas fa-users"></i>
                </div>
                <span class="nav-text">Employés</span>
            </a>
            
            <a href="{{ route('departments.index') }}" class="nav-link {{ request()->routeIs('departments.*') ? 'active' : '' }}">
                <div class="nav-icon">
                    <i class="fas fa-building"></i>
                </div>
                <span class="nav-text">Départements</span>
            </a>
            
            <div class="nav-header">Gestion RH</div>
            
            <a href="{{ route('attendances.index') }}" class="nav-link {{ request()->routeIs('attendances.*') ? 'active' : '' }}">
                <div class="nav-icon">
                    <i class="fas fa-calendar-check"></i>
                </div>
                <span class="nav-text">Présences</span>
            </a>
            
            <a href="{{ route('salaries.index') }}" class="nav-link {{ request()->routeIs('salaries.*') ? 'active' : '' }}">
                <div class="nav-icon">
                    <i class="fas fa-money-bill-wave"></i>
                </div>
                <span class="nav-text">Salaires</span>
            </a>
            
            <div class="nav-header">Recrutement</div>
            
            <a href="{{ route('interviews.index') }}" class="nav-link {{ request()->routeIs('interviews.*') ? 'active' : '' }}">
                <div class="nav-icon">
                    <i class="fas fa-comments"></i>
                </div>
                <span class="nav-text">Entretiens</span>
            </a>
            
            <a href="{{ route('jobs.index') }}" class="nav-link {{ request()->routeIs('jobs.*') ? 'active' : '' }}">
                <div class="nav-icon">
                    <i class="fas fa-briefcase"></i>
                </div>
                <span class="nav-text">Offres d'emploi</span>
            </a>
        </div>
        
        <button class="sidebar-toggle" id="sidebarToggle">
            <i class="fas fa-chevron-left"></i>
        </button>
    </aside>
    
    <!-- Header -->
    <header class="app-header">
        <div class="header-content">
            <div class="d-flex align-items-center">
                <button class="btn btn-link d-lg-none me-3" id="mobileToggle">
                    <i class="fas fa-bars"></i>
                </button>
                
                <div class="search-bar d-none d-md-block">
                    <i class="fas fa-search"></i>
                    <input type="text" class="form-control" placeholder="Rechercher...">
                </div>
            </div>
            
            <div class="user-menu">
                <div class="notification-bell">
                    <i class="fas fa-bell fa-lg"></i>
                    <span class="badge bg-danger badge-pulse rounded-pill">3</span>
                </div>
                
                <div class="dropdown">
                    <div class="user-profile" id="userDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                        <div class="user-avatar">
                            {{ auth()->user() ? substr(auth()->user()->name, 0, 1) : 'U' }}
                        </div>
                        <div class="user-name d-none d-md-block">
                            {{ auth()->user() ? auth()->user()->name : 'Utilisateur' }}
                            <i class="fas fa-chevron-down ms-1 small"></i>
                        </div>
                    </div>
                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userDropdown">
                        <li>
                            <a class="dropdown-item" href="#">
                                <i class="fas fa-user me-2"></i>Mon profil
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item" href="#">
                                <i class="fas fa-cog me-2"></i>Paramètres
                            </a>
                        </li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <form action="{{ route('logout') }}" method="POST" class="d-inline w-100">
                                @csrf
                                <button type="submit" class="dropdown-item text-danger">
                                    <i class="fas fa-sign-out-alt me-2"></i>Se déconnecter
                                </button>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </header>
    
    <!-- Main Content -->
    <main class="app-content">
        @if(isset($breadcrumb))
        <div class="page-header d-flex justify-content-between align-items-center">
            <div>
                <h1 class="page-title">@yield('title')</h1>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Tableau de bord</a></li>
                        @foreach($breadcrumb as $item)
                            @if($loop->last)
                                <li class="breadcrumb-item active" aria-current="page">{{ $item['text'] }}</li>
                            @else
                                <li class="breadcrumb-item"><a href="{{ $item['url'] }}">{{ $item['text'] }}</a></li>
                            @endif
                        @endforeach
                    </ol>
                </nav>
            </div>
            
            @if(isset($actionButton))
                <div>
                    <a href="{{ $actionButton['url'] }}" class="btn btn-primary">
                        <i class="{{ $actionButton['icon'] ?? 'fas fa-plus' }} me-1"></i>
                        {{ $actionButton['text'] }}
                    </a>
                </div>
            @endif
        </div>
        @else
        <div class="page-header">
            <h1 class="page-title">@yield('title')</h1>
        </div>
        @endif
        
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle me-2"></i>
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fermer"></button>
            </div>
        @endif
        
        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="fas fa-exclamation-circle me-2"></i>
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fermer"></button>
            </div>
        @endif
        
        @yield('content')
    </main>
    
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
    <script>
        // Sidebar toggle functionality
        document.addEventListener('DOMContentLoaded', function() {
            const sidebarToggle = document.getElementById('sidebarToggle');
            const mobileToggle = document.getElementById('mobileToggle');
            const body = document.body;
            
            // Check local storage for sidebar state
            if(localStorage.getItem('sidebarToggled') === 'true') {
                body.classList.add('sidebar-toggled');
            }
            
            if(sidebarToggle) {
                sidebarToggle.addEventListener('click', function() {
                    body.classList.toggle('sidebar-toggled');
                    // Save state to local storage
                    localStorage.setItem('sidebarToggled', body.classList.contains('sidebar-toggled'));
                });
            }
            
            if(mobileToggle) {
                mobileToggle.addEventListener('click', function() {
                    body.classList.toggle('sidebar-toggled');
                });
            }
            
            // Close sidebar when clicking on content in mobile view
            document.querySelector('.app-content').addEventListener('click', function() {
                if(window.innerWidth < 992 && body.classList.contains('sidebar-toggled')) {
                    body.classList.remove('sidebar-toggled');
                }
            });
        });
    </script>
    
    @yield('scripts')
</body>
</html>