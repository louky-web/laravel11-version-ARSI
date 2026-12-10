<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>500 - Erreur Serveur</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-[#0f172a] min-h-screen flex items-center justify-center p-4">

    <div class="text-center max-w-lg">
        <!-- Icône -->
        <div class="w-24 h-24 bg-red-500/10 border border-red-500/20 text-red-500 rounded-full flex items-center justify-center mx-auto mb-6 shadow-lg shadow-red-500/10">
            <i class="fas fa-bug text-4xl"></i>
        </div>
        
        <!-- Texte -->
        <h1 class="text-6xl font-extrabold text-transparent bg-clip-text bg-gradient-to-r from-red-400 to-red-600 mb-2">500</h1>
        <h2 class="text-2xl font-bold text-white mb-4">Erreur Interne du Serveur</h2>
        <p class="text-slate-400 mb-8">
            Oups... Une erreur inattendue s'est produite de notre côté. Nos techniciens font de leur mieux pour résoudre le problème. Veuillez réessayer plus tard.
        </p>

        <!-- Boutons -->
        <div class="flex justify-center gap-4">
            <a href="{{ url('/') }}" class="px-6 py-3 rounded-xl bg-indigo-600 text-white font-semibold hover:bg-indigo-700 transition shadow-lg shadow-indigo-500/30">
                <i class="fas fa-home mr-2"></i> Retour à l'accueil
            </a>
        </div>
    </div>

</body>
</html>