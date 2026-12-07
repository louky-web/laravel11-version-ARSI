@extends('layouts.professor')

@section('title', 'Historique des séances')
@section('page_title', '📅 Historique des séances')
@section('page_subtitle', 'Consultez et exportez l\'historique de vos séances')
@section('active_sessions', 'active')

@section('content')
<div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">

    <!-- Barre de filtres et Export -->
    <div class="flex flex-wrap justify-between items-end gap-4 mb-6">
        <form action="{{ route('professor.sessions') }}" method="GET" class="flex flex-wrap items-end gap-3">
            <div>
                <label class="text-xs text-gray-500 font-semibold block mb-1">Date de début</label>
                <input type="date" name="date_from" value="{{ request('date_from') }}" class="border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-emerald-500 outline-none">
            </div>
            <div>
                <label class="text-xs text-gray-500 font-semibold block mb-1">Date de fin</label>
                <input type="date" name="date_to" value="{{ request('date_to') }}" class="border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-emerald-500 outline-none">
            </div>
            <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white font-medium py-2 px-4 rounded-lg text-sm transition flex items-center gap-2">
                <i class="fas fa-filter"></i> Filtrer
            </button>
            @if(request()->has('date_from') || request()->has('date_to'))
                <a href="{{ route('professor.sessions') }}" class="text-gray-500 hover:text-red-500 text-sm underline ml-2">Réinitialiser</a>
            @endif
        </form>

        <a href="{{ route('professor.sessions.export', request()->all()) }}" class="bg-emerald-50 border border-emerald-200 text-emerald-700 hover:bg-emerald-100 font-medium py-2 px-4 rounded-lg text-sm transition flex items-center gap-2">
            <i class="fas fa-file-csv"></i> Exporter en CSV
        </a>
    </div>

    <!-- Tableau de l'historique -->
    <div class="overflow-x-auto rounded-xl border border-gray-200">
        <table class="w-full text-sm text-left">
            <thead class="text-xs text-gray-500 uppercase bg-gray-50 border-b border-gray-200">
                <tr>
                    <th class="px-4 py-3 font-semibold">Date</th>
                    <th class="px-4 py-3 font-semibold">Matière</th>
                    <th class="px-4 py-3 font-semibold">Classe</th>
                    <th class="px-4 py-3 font-semibold">Campus / Salle</th>
                    <th class="px-4 py-3 font-semibold">Début</th>
                    <th class="px-4 py-3 font-semibold">Fin</th>
                    <th class="px-4 py-3 font-semibold">Présence</th>
                    <th class="px-4 py-3 font-semibold text-center">Statut</th>
                </tr>
            </thead>
            <tbody>
                @forelse($sessions as $session)
                <tr class="bg-white border-b hover:bg-gray-50 transition">
                    <td class="px-4 py-3">
                        <div class="font-bold text-gray-900">{{ $session->date ? \Carbon\Carbon::parse($session->date)->format('d/m/Y') : '-' }}</div>
                        <div class="text-xs text-gray-400">{{ $session->date ? \Carbon\Carbon::parse($session->date)->translatedFormat('l') : '' }}</div>
                    </td>
                    <td class="px-4 py-3 font-medium text-gray-800">
                        {{ $session->subject->name ?? 'N/A' }}
                    </td>
                    <td class="px-4 py-3 text-gray-600">
                        {{ $session->classe->name ?? 'N/A' }}
                    </td>
                    <td class="px-4 py-3">
                        <div class="text-gray-800 font-medium">{{ $session->campus === 'ons' ? 'ONS' : 'Mharza' }}</div>
                        <div class="text-xs text-gray-400">Salle {{ $session->room }}</div>
                    </td>
                    <td class="px-4 py-3 font-medium text-gray-700">
                        {{ $session->start_time ? \Carbon\Carbon::parse($session->start_time)->format('H:i') : '-' }}
                    </td>
                    <td class="px-4 py-3 font-medium text-gray-700">
                        {{ $session->end_time ? \Carbon\Carbon::parse($session->end_time)->format('H:i') : '-' }}
                    </td>
                    <td class="px-4 py-3">
                        @php
                            $total = $session->total_attendances ?? 0;
                            $present = $session->present_count ?? 0;
                            $rate = $total > 0 ? round(($present / $total) * 100) : 0;
                        @endphp
                        <div class="flex items-center gap-2">
                            <span class="text-xs font-semibold text-gray-600">{{ $present }}/{{ $total }}</span>
                            <div class="w-16 bg-gray-200 rounded-full h-1.5">
                                <div class="bg-emerald-500 h-1.5 rounded-full" style="width: {{ $rate }}%"></div>
                            </div>
                            <span class="text-xs text-gray-400">{{ $rate }}%</span>
                        </div>
                    </td>
                    <td class="px-4 py-3 text-center">
                        @if($session->status === 'completed')
                            <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-xs font-bold">TERMINÉE</span>
                        @elseif($session->status === 'active')
                            <span class="bg-blue-100 text-blue-700 px-3 py-1 rounded-full text-xs font-bold animate-pulse">EN COURS</span>
                        @else
                            <span class="bg-yellow-100 text-yellow-700 px-3 py-1 rounded-full text-xs font-bold">PLANIFIÉE</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="px-4 py-10 text-center text-gray-500">
                        <i class="fas fa-folder-open text-4xl text-gray-300 mb-3 block"></i>
                        Aucune séance trouvée.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div class="mt-4">
        {{ $sessions->links() }}
    </div>
</div>
@endsection