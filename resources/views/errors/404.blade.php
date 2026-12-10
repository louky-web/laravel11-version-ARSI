<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>404 - Page Introuvable</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-[#0f172a] min-h-screen flex items-center justify-center p-4">

    <div class="text-center max-w-lg">
        <!-- Icône -->
        <div class="w-24 h-24 bg-amber-500/10 border border-amber-500/20 text-amber-500 rounded-full flex items-center justify-center mx-auto mb-6 shadow-lg shadow-amber-500/10">
            <i class="fas fa-exclamation-triangle text-4xl"></i>
        </div>
        
        <!-- Texte -->
        <h1 class="text-6xl font-extrabold text-transparent bg-clip-text bg-gradient-to-r from-amber-400 to-orange-500 mb-2">404</h1>
        <h2 class="text-2xl font-bold text-white mb-4">Page Introuvable</h2>
        <p class="text-slate-400 mb-8">
            Oups... Il semblerait que la page que vous recherchez n'existe pas ou a été déplacée. Vérifiez l'URL et réessayez.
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