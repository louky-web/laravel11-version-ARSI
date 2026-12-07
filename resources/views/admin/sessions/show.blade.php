@extends('layouts.admin')

@section('title', 'Détails de la séance')
@section('page_title', '🔍 Détails de la séance')

@section('content')
<div class="mb-6">
    <a href="{{ route('admin.sessions.index') }}" class="text-sm font-semibold text-gray-500 hover:text-indigo-600"><i class="fas fa-arrow-left mr-1"></i> Retour aux séances</a>
</div>

<div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 mb-6">
    <div class="flex justify-between items-start border-b pb-4 mb-4">
        <div>
            <h2 class="text-2xl font-bold text-gray-900">{{ $session->subject->name ?? 'Matière' }}</h2>
            <p class="text-sm text-gray-500">{{ $session->classe->name ?? 'Classe' }} • Salle {{ $session->room }}</p>
            <p class="text-sm text-gray-500 mt-1"><i class="fas fa-chalkboard-teacher mr-1"></i> {{ $session->professor->first_name ?? '' }} {{ $session->professor->last_name ?? '' }}</p>
        </div>
        <div class="text-right">
            <p class="text-lg font-bold text-indigo-600">{{ \Carbon\Carbon::parse($session->date)->format('d/m/Y') }}</p>
            <p class="text-sm text-gray-500">{{ \Carbon\Carbon::parse($session->start_time)->format('H:i') }} - {{ \Carbon\Carbon::parse($session->end_time)->format('H:i') }}</p>
        </div>
    </div>

    <h3 class="font-bold text-gray-800 mb-4"><i class="fas fa-users text-indigo-500 mr-2"></i> Liste des présences</h3>
    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="text-xs text-gray-500 uppercase bg-gray-50 rounded-lg">
                <tr>
                    <th class="px-4 py-3 rounded-l-lg">Étudiant</th>
                    <th class="px-4 py-3">Statut</th>
                    <th class="px-4 py-3 text-right rounded-r-lg">Points</th>
                </tr>
            </thead>
            <tbody>
                @forelse($session->attendances as $attendance)
                <tr class="border-b hover:bg-gray-50">
                    <td class="px-4 py-3 font-semibold text-gray-800">
                        {{ $attendance->student->first_name ?? '' }} {{ $attendance->student->last_name ?? '' }}
                    </td>
                    <td class="px-4 py-3">
                        @if($attendance->status === 'present')
                            <span class="text-green-600 font-bold"><i class="fas fa-check-circle mr-1"></i> Présent</span>
                        @else
                            <span class="text-red-600 font-bold"><i class="fas fa-times-circle mr-1"></i> Absent</span>
                        @endif
                    </td>
                    <td class="px-4 py-3 text-right font-bold {{ $attendance->points_earned >= 0 ? 'text-green-600' : 'text-red-600' }}">
                        {{ $attendance->points_earned >= 0 ? '+' : '' }}{{ $attendance->points_earned }}
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="3" class="px-4 py-8 text-center text-gray-400">Aucune présence enregistrée pour cette séance.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection