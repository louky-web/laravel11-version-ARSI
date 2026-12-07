@extends('layouts.admin')

@section('title', 'Gérer les étudiants')
@section('page_title', '👨‍🎓 Gestion des étudiants')

@section('content')
<div class="mb-6 flex justify-between items-center">
    <h2 class="text-lg font-bold text-gray-800">Liste des étudiants ({{ $students->count() }})</h2>
    <a href="{{ route('admin.students.create') }}" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded-xl transition shadow-sm flex items-center gap-2">
        <i class="fas fa-plus"></i> Ajouter un étudiant
    </a>
</div>

@if(session('success'))
    <div class="bg-green-100 text-green-700 p-4 rounded-xl mb-6">{{ session('success') }}</div>
@endif

<div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
    <table class="w-full text-sm text-left">
        <thead class="text-xs text-gray-500 uppercase bg-gray-50 border-b border-gray-100">
            <tr>
                <th class="px-6 py-4">Matricule</th>
                <th class="px-6 py-4">Nom complet</th>
                <th class="px-6 py-4">Classe</th>
                <th class="px-6 py-4">Score</th>
                <th class="px-6 py-4 text-right">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($students as $student)
            <tr class="border-b hover:bg-gray-50">
                <td class="px-6 py-4 font-mono text-xs font-bold text-gray-500">{{ $student->matricule }}</td>
                <td class="px-6 py-4">
                    <p class="font-bold text-gray-900">{{ $student->first_name }} {{ $student->last_name }}</p>
                    <p class="text-xs text-gray-500">{{ $student->user->email ?? 'Pas d\'email' }}</p>
                </td>
                <td class="px-6 py-4 font-semibold text-indigo-600">{{ $student->classe->name ?? 'N/A' }}</td>
                <td class="px-6 py-4">
                    <span class="px-2 py-1 rounded text-xs font-bold bg-gray-100 text-gray-800">{{ $student->score }} pts</span>
                </td>
                <td class="px-6 py-4 text-right">
                    <a href="{{ route('admin.students.edit', $student->id) }}" class="text-indigo-600 hover:text-indigo-900 mr-3"><i class="fas fa-edit"></i></a>
                    <form action="{{ route('admin.students.destroy', $student->id) }}" method="POST" class="inline" onsubmit="return confirm('Supprimer cet étudiant ?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-red-500 hover:text-red-700"><i class="fas fa-trash"></i></button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="px-6 py-10 text-center text-gray-400">Aucun étudiant enregistré.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection