<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>403 - Accès Refusé</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-[#0f172a] min-h-screen flex items-center justify-center p-4">

    <div class="text-center max-w-lg">
        <!-- Icône -->
        <div class="w-24 h-24 bg-red-500/10 border border-red-500/20 text-red-500 rounded-full flex items-center justify-center mx-auto mb-6 shadow-lg shadow-red-500/10">
            <i class="fas fa-shield-alt text-4xl"></i>
        </div>
        
        <!-- Texte -->
        <h1 class="text-6xl font-extrabold text-transparent bg-clip-text bg-gradient-to-r from-red-400 to-red-600 mb-2">403</h1>
        <h2 class="text-2xl font-bold text-white mb-4">Accès Refusé</h2>
        <p class="text-slate-400 mb-8">
            Oups... Il semblerait que vous n'ayez pas les permissions nécessaires pour accéder à cette page. Veuillez contacter l'administrateur si vous pensez qu'il s'agit d'une erreur.
        </p>

        <!-- Boutons -->
        <div class="flex justify-center gap-4">
            <a href="{{ url()->previous() }}" class="px-6 py-3 rounded-xl bg-slate-800 text-white font-semibold hover:bg-slate-700 transition">
                <i class="fas fa-arrow-left mr-2"></i> Retour
            </a>
            <a href="{{ url('/') }}" class="px-6 py-3 rounded-xl bg-indigo-600 text-white font-semibold hover:bg-indigo-700 transition shadow-lg shadow-indigo-500/30">
                <i class="fas fa-home mr-2"></i> Accueil
            </a>
        </div>
    </div>

</body>
</html>