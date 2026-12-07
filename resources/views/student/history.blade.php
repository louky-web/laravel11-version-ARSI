@extends('layouts.student')

@section('title', 'Mon Historique - Étudiant')
@section('page_title', '📜 Mon Historique')
@section('page_subtitle', 'Consultez toutes vos présences depuis le début de l\'année')
@section('active_history', 'active')

@section('content')

<style>
    .hist-header-card {
        background: linear-gradient(135deg, #0F172A 0%, #312E81 100%);
        border-radius: 24px; padding: 30px; color: white;
        display: flex; align-items: center; justify-content: space-between;
        margin-bottom: 24px; position: relative; overflow: hidden;
    }
    .hist-header-card::before {
        content: ''; position: absolute; top: -50px; right: -30px; width: 160px; height: 160px;
        background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
        border-radius: 50%;
    }
    .hist-ring { position: relative; display: flex; align-items: center; justify-content: center; }
    .hist-ring-inner {
        position: absolute; text-align: center; display: flex; flex-direction: column;
        align-items: center; justify-content: center;
    }
</style>

<!-- En-tête avec le graphique SVG -->
<div class="hist-header-card">
    <div class="relative z-10">
        <h3 class="text-2xl font-extrabold mb-2">Bilan de présence</h3>
        <p class="text-indigo-200 text-sm max-w-md">Retrouvez ici le détail de chaque séance. Votre assiduité est calculée automatiquement.</p>
    </div>
    
    <div class="hist-ring relative z-10">
        <svg width="120" height="120" class="transform -rotate-90">
            <!-- Cercle de fond -->
            <circle cx="60" cy="60" r="50" stroke="rgba(255,255,255,0.15)" stroke-width="9" fill="none" />
            <!-- Cercle de progression -->
            <circle cx="60" cy="60" r="50" stroke="#818CF8" stroke-width="9" fill="none"
                stroke-dasharray="{{ $circumference }}"
                stroke-dashoffset="{{ $circumference - ($circumference * $globalRate / 100) }}"
                stroke-linecap="round" class="transition-all duration-1000 ease-out" />
        </svg>
        <div class="hist-ring-inner">
            <span class="text-2xl font-extrabold text-white">{{ $globalRate }}%</span>
            <span class="text-[10px] text-indigo-200 uppercase tracking-wider font-bold">Assiduité</span>
        </div>
    </div>
</div>

<!-- Filtres -->
<div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5 mb-6 flex flex-wrap items-end gap-4">
    <form method="GET" action="{{ route('student.history') }}" class="flex flex-wrap items-end gap-4 w-full">
        <div>
            <label class="block text-xs font-semibold text-gray-500 mb-1.5">Date de début</label>
            <input type="date" name="date_from" value="{{ request('date_from') }}" class="border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-sky-500 outline-none">
        </div>
        <div>
            <label class="block text-xs font-semibold text-gray-500 mb-1.5">Date de fin</label>
            <input type="date" name="date_to" value="{{ request('date_to') }}" class="border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-sky-500 outline-none">
        </div>
        <button type="submit" class="bg-sky-600 hover:bg-sky-700 text-white font-medium py-2 px-5 rounded-lg text-sm transition flex items-center gap-2">
            <i class="fas fa-search"></i> Filtrer
        </button>
        @if(request()->has('date_from') || request()->has('date_to'))
            <a href="{{ route('student.history') }}" class="text-gray-500 hover:text-red-500 text-sm underline mb-2">Réinitialiser</a>
        @endif
    </form>
</div>

<!-- Tableau de l'historique -->
<div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="text-xs text-gray-500 uppercase bg-gray-50 border-b border-gray-100">
                <tr>
                    <th class="px-6 py-4 font-semibold">Date</th>
                    <th class="px-6 py-4 font-semibold">Matière</th>
                    <th class="px-6 py-4 font-semibold">Classe</th>
                    <th class="px-6 py-4 font-semibold text-center">Statut</th>
                    <th class="px-6 py-4 font-semibold text-right">Points</th>
                </tr>
            </thead>
            <tbody>
                @forelse($attendances as $att)
                <tr class="bg-white border-b hover:bg-gray-50 transition">
                    <td class="px-6 py-4">
                        <div class="font-bold text-gray-800">{{ \Carbon\Carbon::parse($att->session->date)->format('d/m/Y') }}</div>
                        <div class="text-xs text-gray-400">{{ \Carbon\Carbon::parse($att->session->start_time)->format('H:i') }}</div>
                    </td>
                    <td class="px-6 py-4 font-medium text-gray-800">
                        {{ $att->session->subject->name ?? 'N/A' }}
                    </td>
                    <td class="px-6 py-4 text-gray-600">
                        {{ $att->session->classe->name ?? 'N/A' }}
                    </td>
                    <td class="px-6 py-4 text-center">
                        <!-- SUPPRESSION DU RETARD : Seulement Présent ou Absent -->
                        @if($att->status === 'present')
                            <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-xs font-bold inline-flex items-center gap-1">
                                <i class="fas fa-check-circle"></i> Présent
                            </span>
                        @else
                            <span class="bg-red-100 text-red-700 px-3 py-1 rounded-full text-xs font-bold inline-flex items-center gap-1">
                                <i class="fas fa-times-circle"></i> Absent
                            </span>
                        @endif
                    </td>
                    <td class="px-6 py-4 text-right font-bold {{ $att->points_earned >= 0 ? 'text-green-600' : 'text-red-600' }}">
                        {{ $att->points_earned >= 0 ? '+' : '' }}{{ $att->points_earned }}
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-6 py-12 text-center text-gray-500">
                        <i class="fas fa-calendar-times text-4xl text-gray-300 mb-3 block"></i>
                        Aucune séance trouvée pour cette période.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Pagination -->
@if($attendances->hasPages())
    <div class="mt-6">
        {{ $attendances->links() }}
    </div>
@endif

@endsection