<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Intégrité des présences - Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-50 min-h-screen p-8" style="font-family: Inter, sans-serif;">
    <div class="max-w-4xl mx-auto">
        <div class="flex items-center gap-3 mb-8">
            <div class="w-12 h-12 bg-slate-900 rounded-2xl flex items-center justify-center text-white text-xl">
                <i class="fas fa-link"></i>
            </div>
            <div>
                <h1 class="text-2xl font-extrabold text-gray-900">Intégrité de la chaîne de présences</h1>
                <p class="text-sm text-gray-500">Vérification cryptographique par chaînage de hash (SHA-256)</p>
            </div>
        </div>

        @if($report['total_checked'] === 0)
            <div class="bg-white rounded-2xl border border-gray-100 p-10 text-center text-gray-400">
                <i class="fas fa-inbox text-4xl mb-3"></i>
                <p>Aucun enregistrement de présence à vérifier pour le moment.</p>
            </div>
        @elseif($report['is_valid'])
            <div class="bg-green-50 border border-green-200 rounded-2xl p-8 text-center">
                <i class="fas fa-shield-alt text-5xl text-green-600 mb-4"></i>
                <h2 class="text-xl font-extrabold text-green-800 mb-1">Chaîne intègre ✅</h2>
                <p class="text-green-700">{{ $report['total_checked'] }} présences vérifiées — aucune anomalie détectée.</p>
            </div>
        @else
            <div class="bg-red-50 border border-red-200 rounded-2xl p-8 text-center mb-6">
                <i class="fas fa-triangle-exclamation text-5xl text-red-600 mb-4"></i>
                <h2 class="text-xl font-extrabold text-red-800 mb-1">Anomalies détectées ⚠️</h2>
                <p class="text-red-700">
                    {{ count($report['anomalies']) }} sur {{ $report['total_checked'] }} présences présentent une incohérence.
                </p>
            </div>

            <div class="bg-white rounded-2xl border border-gray-100 divide-y divide-gray-100">
                @foreach($report['anomalies'] as $anomaly)
                    <div class="p-5 flex items-start gap-4">
                        <div class="w-9 h-9 bg-red-100 text-red-600 rounded-lg flex items-center justify-center flex-shrink-0">
                            <i class="fas fa-times"></i>
                        </div>
                        <div>
                            <p class="font-semibold text-gray-900">
                                Présence #{{ $anomaly['attendance_id'] }}
                                <span class="text-gray-400 font-normal">
                                    (étudiant #{{ $anomaly['student_id'] }} • séance #{{ $anomaly['session_id'] }})
                                </span>
                            </p>
                            <ul class="text-sm text-red-600 mt-1 list-disc list-inside">
                                @foreach($anomaly['issues'] as $issue)
                                    <li>{{ $issue }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif

        <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center gap-2 text-sm text-gray-500 hover:text-gray-900 mt-6">
            <i class="fas fa-arrow-left"></i> Retour au tableau de bord admin
        </a>
    </div>
</body>
</html>