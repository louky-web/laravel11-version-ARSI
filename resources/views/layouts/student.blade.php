<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Espace Étudiant - IIT')</title>
    
    <!-- ⚠️ FAVICONS AJOUTÉS ICI -->
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('apple-touch-icon.png') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon-32x32.png') }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('favicon-16x16.png') }}">
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    <link rel="manifest" href="{{ asset('site.webmanifest') }}">
    
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    
    <style>
        * { font-family: 'Inter', sans-serif; }
        
        .sidebar-student {
            background: linear-gradient(180deg, #0F172A 0%, #0369A1 100%); /* Dégradé bleu pour l'étudiant */
            width: 280px;
            min-height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            z-index: 50;
            padding: 24px 16px;
            overflow-y: auto;
        }
        
        .sidebar-student .nav-item {
            padding: 12px 16px;
            border-radius: 12px;
            transition: all 0.3s ease;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 14px;
            color: rgba(255,255,255,0.6);
            text-decoration: none;
        }
        
        .sidebar-student .nav-item:hover {
            background: rgba(255,255,255,0.08);
            color: white;
        }
        
        .sidebar-student .nav-item.active {
            background: rgba(14,165,233,0.2);
            color: #38BDF8;
        }
        
        .main-content-student {
            margin-left: 280px;
            min-height: 100vh;
            background: #F8FAFC;
        }
        
        @media (max-width: 1024px) {
            .sidebar-student { width: 80px; padding: 16px 8px; }
            .sidebar-student .nav-item span { display: none; }
            .main-content-student { margin-left: 80px; }
            .sidebar-student .logo-text { display: none; }
        }
    </style>
</head>
<body>
    <aside class="sidebar-student flex flex-col justify-between">
        <div>
            <div class="flex items-center gap-3 mb-8 px-2">
                <div class="w-10 h-10 bg-sky-600 rounded-xl flex items-center justify-center shadow-lg shadow-sky-500/30">
                    <i class="fas fa-graduation-cap text-white text-lg"></i>
                </div>
                <span class="text-white font-extrabold text-lg logo-text">IIT Étudiant</span>
            </div>
            
            <nav class="space-y-1">
                <a href="{{ route('student.dashboard') }}" class="nav-item @yield('active_dashboard', '')">
                    <i class="fas fa-home"></i>
                    <span>Tableau de bord</span>
                </a>
                <a href="{{ route('student.history') }}" class="nav-item @yield('active_history', '')">
                    <i class="fas fa-clock"></i>
                    <span>Mes présences</span>
                </a>
                <a href="{{ route('student.certificates') }}" class="nav-item @yield('active_certificates', '')">
                    <i class="fas fa-certificate"></i>
                    <span>Mes certificats</span>
                </a>
                <a href="{{ route('student.ranking') }}" class="nav-item @yield('active_ranking', '')">
                    <i class="fas fa-trophy"></i>
                    <span>Classement</span>
                </a>

                <div class="border-t border-white/10 my-4"></div>
                
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="nav-item w-full text-red-400 hover:bg-red-500/10">
                        <i class="fas fa-sign-out-alt"></i>
                        <span>Déconnexion</span>
                    </button>
                </form>
            </nav>
        </div>
        
        <div>
            <div class="bg-white/5 rounded-2xl p-4 text-center">
                <p class="text-white text-sm font-semibold">👤 {{ Auth::user()->name ?? 'Étudiant' }}</p>
                <p class="text-gray-400 text-xs">Étudiant</p>
            </div>
        </div>
    </aside>

    <main class="main-content-student">
        <header class="bg-white border-b border-gray-200 px-8 py-4 sticky top-0 z-40">
            <div class="flex flex-wrap items-center justify-between gap-4">
                <div>
                    <h2 class="text-2xl font-extrabold text-gray-900">@yield('page_title', 'Espace Étudiant')</h2>
                    <p class="text-sm text-gray-500">@yield('page_subtitle', 'Suivez vos présences et performances')</p>
                </div>
                <div class="flex items-center gap-4">
                    <span class="text-sm text-gray-500 hidden md:block">📅 {{ now()->locale('fr')->isoFormat('dddd, D MMMM YYYY') }}</span>
                    <div class="flex items-center gap-2">
                        <span class="w-2 h-2 bg-green-500 rounded-full animate-pulse"></span>
                        <span class="text-sm font-medium text-gray-700">Système en ligne</span>
                    </div>
                </div>
            </div>
        </header>

        <div class="p-8">
            @yield('content')
        </div>
    </main>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    @yield('scripts')
</body>
</html>