<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion - IIT</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-[#0f172a] min-h-screen flex items-center justify-center p-4">

    <div class="max-w-md w-full bg-[#1e293b] rounded-2xl p-8 border border-slate-700 shadow-2xl relative overflow-hidden">
        
        <!-- En-tête -->
        <div class="text-center mb-8 relative z-10">
            <!-- Icône dynamique selon le rôle -->
            <div class="w-16 h-16 mx-auto rounded-2xl flex items-center justify-center mb-4 shadow-lg 
                {{ $role === 'admin' ? 'bg-rose-600 shadow-rose-500/30' : ($role === 'professor' ? 'bg-emerald-600 shadow-emerald-500/30' : 'bg-indigo-600 shadow-indigo-500/30') }}">
                
                @if($role === 'admin')
                    <i class="fas fa-user-shield text-white text-3xl"></i>
                @elseif($role === 'professor')
                    <i class="fas fa-chalkboard-teacher text-white text-3xl"></i>
                @else
                    <i class="fas fa-graduation-cap text-white text-3xl"></i>
                @endif
            </div>
            
            <h1 class="text-2xl font-bold text-white mb-2">Connexion</h1>
            
            <!-- Badge UNIQUE selon le rôle (sans les onglets) -->
            @if($role === 'admin')
                <div class="inline-flex items-center gap-2 bg-rose-500/20 text-rose-400 px-4 py-1.5 rounded-full text-sm font-bold border border-rose-500/30">
                    <i class="fas fa-shield-alt"></i> Espace Administrateur
                </div>
            @elseif($role === 'professor')
                <div class="inline-flex items-center gap-2 bg-emerald-500/20 text-emerald-400 px-4 py-1.5 rounded-full text-sm font-bold border border-emerald-500/30">
                    <i class="fas fa-chalkboard-teacher"></i> Espace Professeur
                </div>
            @else
                <div class="inline-flex items-center gap-2 bg-indigo-500/20 text-indigo-400 px-4 py-1.5 rounded-full text-sm font-bold border border-indigo-500/30">
                    <i class="fas fa-user-graduate"></i> Espace Étudiant
                </div>
            @endif
        </div>

        <!-- Formulaire -->
        <form method="POST" action="{{ route('login') }}">
            @csrf
            
            <!-- Champ caché : il envoie automatiquement le bon rôle au serveur -->
            <input type="hidden" name="role" value="{{ $role }}">

            <!-- Email -->
            <div class="mb-4">
                <label class="block text-sm font-medium text-slate-300 mb-2">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" required autofocus
                    class="w-full bg-[#0f172a] border border-slate-600 rounded-xl px-4 py-3 text-white placeholder-slate-500 focus:outline-none focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 transition">
                @error('email') <span class="text-red-400 text-xs mt-1 block">{{ $message }}</span> @enderror
            </div>

            <!-- Mot de passe -->
            <div class="mb-6">
                <label class="block text-sm font-medium text-slate-300 mb-2">Mot de passe</label>
                <input type="password" name="password" required
                    class="w-full bg-[#0f172a] border border-slate-600 rounded-xl px-4 py-3 text-white placeholder-slate-500 focus:outline-none focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 transition">
                @error('role') <span class="text-red-400 text-xs mt-2 block text-center">{{ $message }}</span> @enderror
                @error('password') <span class="text-red-400 text-xs mt-1 block">{{ $message }}</span> @enderror
            </div>

            <!-- Bouton -->
            <button type="submit" class="w-full text-white font-bold py-3 px-4 rounded-xl transition shadow-lg 
                {{ $role === 'admin' ? 'bg-gradient-to-r from-rose-600 to-red-600 hover:from-rose-500 hover:to-red-500 shadow-rose-500/30' : ($role === 'professor' ? 'bg-gradient-to-r from-emerald-600 to-green-600 hover:from-emerald-500 hover:to-green-500 shadow-emerald-500/30' : 'bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-500 hover:to-purple-500 shadow-indigo-500/30') }}">
                
                <i class="fas fa-sign-in-alt mr-2"></i> Se connecter
            </button>
        </form>

        <div class="mt-6 text-center">
            <a href="{{ route('home') }}" class="text-sm text-slate-400 hover:text-white transition">
                <i class="fas fa-arrow-left mr-1"></i> Retour à l'accueil
            </a>
        </div>
    </div>

</body>
</html>