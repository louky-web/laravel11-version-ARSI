@extends('layouts.admin')

@section('title', 'Gérer les séances')
@section('page_title', '📅 Gestion des séances')

@section('content')
<div class="mb-6 flex justify-between items-center">
    <h2 class="text-lg font-bold text-gray-800">Toutes les séances</h2>
</div>

@if(session('success'))
    <div class="bg-green-100 text-green-700 p-4 rounded-xl mb-6">{{ session('success') }}</div>
@endif

<div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
    <table class="w-full text-sm text-left">
        <thead class="text-xs text-gray-500 uppercase bg-gray-50 border-b border-gray-100">
            <tr>
                <th class="px-6 py-4">Date / Heure</th>
                <th class="px-6 py-4">Professeur</th>
                <th class="px-6 py-4">Matière / Classe</th>
                <th class="px-6 py-4">Statut</th>
                <th class="px-6 py-4 text-right">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($sessions as $session)
            <tr class="border-b hover:bg-gray-50">
                <td class="px-6 py-4">
                    <p class="font-bold text-gray-900">{{ \Carbon\Carbon::parse($session->date)->format('d/m/Y') }}</p>
                    <p class="text-xs text-gray-500">{{ \Carbon\Carbon::parse($session->start_time)->format('H:i') }}</p>
                </td>
                <td class="px-6 py-4 text-gray-700">
                    {{ $session->professor->first_name ?? 'N/A' }} {{ $session->professor->last_name ?? '' }}
                </td>
                <td class="px-6 py-4">
                    <p class="font-bold text-indigo-600">{{ $session->subject->name ?? 'N/A' }}</p>
                    <p class="text-xs text-gray-500">{{ $session->classe->name ?? 'N/A' }}</p>
                </td>
                <td class="px-6 py-4">
                    @if($session->status === 'completed')
                        <span class="px-2 py-1 rounded text-xs font-bold bg-green-100 text-green-700">Terminée</span>
                    @elseif($session->status === 'active')
                        <span class="px-2 py-1 rounded text-xs font-bold bg-blue-100 text-blue-700">En cours</span>
                    @else
                        <span class="px-2 py-1 rounded text-xs font-bold bg-gray-100 text-gray-700">Planifiée</span>
                    @endif
                </td>
                <td class="px-6 py-4 text-right">
                    <a href="{{ route('admin.sessions.show', $session->id) }}" class="text-indigo-600 hover:text-indigo-900 mr-3 font-semibold text-xs bg-indigo-50 px-3 py-1.5 rounded-lg">Inspecter</a>
                    
                    <form action="{{ route('admin.sessions.destroy', $session->id) }}" method="POST" class="inline" onsubmit="return confirm('Supprimer cette séance et toutes ses présences ?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-red-500 hover:text-red-700"><i class="fas fa-trash"></i></button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="px-6 py-10 text-center text-gray-400">Aucune séance enregistrée.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-6">
    {{ $sessions->links() }}
</div>
@endsection