<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>IIT Attendance - Accueil</title>
    <!-- On charge Tailwind via CDN pour être sûr que le design s'affiche même si Vite bug -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-[#0f172a] min-h-screen font-sans text-white">

    <!-- Barre de navigation (identique à ton design) -->
    <nav class="bg-white border-b border-gray-100 px-8 py-4 flex justify-between items-center">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 bg-indigo-600 rounded-xl flex items-center justify-center shadow-lg shadow-indigo-500/30">
                <i class="fas fa-graduation-cap text-white text-xl"></i>
            </div>
            <div>
                <h1 class="text-xl font-extrabold text-indigo-900 leading-tight">IIT Attendance</h1>
                <p class="text-xs text-gray-500 font-medium">Système Intelligent de Présence</p>
            </div>
        </div>
        <div class="text-sm font-semibold text-gray-400 hidden md:block">
            Université Internationale de Technologie
        </div>
    </nav>

    <!-- Contenu principal -->
    <main class="max-w-7xl mx-auto px-6 py-16 flex flex-col items-center">
        
        <!-- Titre -->
        <div class="text-center mb-16">
            <h2 class="text-4xl md:text-5xl font-extrabold text-white mb-4">
                Gérez vos présences <span class="text-transparent bg-clip-text bg-gradient-to-r from-indigo-400 to-purple-500">intelligemment</span>
            </h2>
            <p class="text-slate-400 text-lg">Choisissez votre rôle pour accéder à votre espace personnel</p>
        </div>

        <!-- Cartes des rôles (3 colonnes) -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 w-full max-w-6xl">
            
            <!-- Carte Étudiant -->
            <a href="{{ route('login', ['role' => 'student']) }}" class="group bg-[#1e293b] rounded-3xl p-8 border border-slate-700 hover:border-indigo-500 transition-all duration-300 hover:-translate-y-2 hover:shadow-2xl hover:shadow-indigo-500/10 flex flex-col items-center text-center">
                <div class="w-20 h-20 bg-gradient-to-br from-indigo-500 to-purple-600 rounded-2xl flex items-center justify-center mb-6 shadow-lg shadow-indigo-500/30 group-hover:scale-110 transition-transform duration-300">
                    <i class="fas fa-user-graduate text-white text-3xl"></i>
                </div>
                <h3 class="text-2xl font-bold text-white mb-2">Étudiant</h3>
                <p class="text-slate-400 text-sm mb-6">Suivez vos présences, points et certificats</p>
                <div class="mt-auto w-10 h-10 rounded-full bg-slate-800 flex items-center justify-center group-hover:bg-indigo-600 transition-colors">
                    <i class="fas fa-arrow-right text-indigo-400 group-hover:text-white transition-colors"></i>
                </div>
            </a>

            <!-- Carte Professeur -->
            <a href="{{ route('login', ['role' => 'professor']) }}" class="group bg-[#1e293b] rounded-3xl p-8 border border-slate-700 hover:border-emerald-500 transition-all duration-300 hover:-translate-y-2 hover:shadow-2xl hover:shadow-emerald-500/10 flex flex-col items-center text-center">
                <div class="w-20 h-20 bg-gradient-to-br from-emerald-500 to-green-600 rounded-2xl flex items-center justify-center mb-6 shadow-lg shadow-emerald-500/30 group-hover:scale-110 transition-transform duration-300">
                    <i class="fas fa-chalkboard-teacher text-white text-3xl"></i>
                </div>
                <h3 class="text-2xl font-bold text-white mb-2">Professeur</h3>
                <p class="text-slate-400 text-sm mb-6">Gérez vos séances et suivez vos étudiants</p>
                <div class="mt-auto w-10 h-10 rounded-full bg-slate-800 flex items-center justify-center group-hover:bg-emerald-600 transition-colors">
                    <i class="fas fa-arrow-right text-emerald-400 group-hover:text-white transition-colors"></i>
                </div>
            </a>

            <!-- Carte Admin (Nouvelle, avec le même design) -->
            <a href="{{ route('login', ['role' => 'admin']) }}" class="group bg-[#1e293b] rounded-3xl p-8 border border-slate-700 hover:border-rose-500 transition-all duration-300 hover:-translate-y-2 hover:shadow-2xl hover:shadow-rose-500/10 flex flex-col items-center text-center">
                <div class="w-20 h-20 bg-gradient-to-br from-rose-500 to-red-600 rounded-2xl flex items-center justify-center mb-6 shadow-lg shadow-rose-500/30 group-hover:scale-110 transition-transform duration-300">
                    <i class="fas fa-user-shield text-white text-3xl"></i>
                </div>
                <h3 class="text-2xl font-bold text-white mb-2">Administrateur</h3>
                <p class="text-slate-400 text-sm mb-6">Contrôlez le système, les utilisateurs et les données</p>
                <div class="mt-auto w-10 h-10 rounded-full bg-slate-800 flex items-center justify-center group-hover:bg-rose-600 transition-colors">
                    <i class="fas fa-arrow-right text-rose-400 group-hover:text-white transition-colors"></i>
                </div>
            </a>

        </div>
    </main>

</body>
</html>