@extends('layouts.admin')

@section('title', 'Gérer les classes')
@section('page_title', '🏫 Gestion des classes')

@section('content')
<div class="mb-6 flex justify-between items-center">
    <h2 class="text-lg font-bold text-gray-800">Liste des classes</h2>
    <a href="{{ route('admin.classes.create') }}" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded-xl transition shadow-sm flex items-center gap-2">
        <i class="fas fa-plus"></i> Ajouter une classe
    </a>
</div>

@if(session('success'))
    <div class="bg-green-100 text-green-700 p-4 rounded-xl mb-6">{{ session('success') }}</div>
@endif
@if(session('error'))
    <div class="bg-red-100 text-red-700 p-4 rounded-xl mb-6">{{ session('error') }}</div>
@endif

<div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
    <table class="w-full text-sm text-left">
        <thead class="text-xs text-gray-500 uppercase bg-gray-50 border-b border-gray-100">
            <tr>
                <th class="px-6 py-4">Nom de la classe</th>
                <th class="px-6 py-4">Département</th>
                <th class="px-6 py-4">Niveau</th>
                <th class="px-6 py-4">Campus</th>
                <th class="px-6 py-4 text-right">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($classes as $class)
            <tr class="border-b hover:bg-gray-50">
                <td class="px-6 py-4 font-bold text-gray-900">{{ $class->name }}</td>
                <td class="px-6 py-4 text-gray-600">{{ $class->department }}</td>
                <td class="px-6 py-4 text-gray-600">{{ $class->level }}</td>
                <td class="px-6 py-4">
                    <span class="px-2 py-1 rounded text-xs font-bold {{ $class->campus === 'ons' ? 'bg-blue-100 text-blue-700' : 'bg-purple-100 text-purple-700' }}">
                        {{ $class->campus === 'ons' ? 'ONS' : 'Mharza' }}
                    </span>
                </td>
                <td class="px-6 py-4 text-right">
                    <a href="{{ route('admin.classes.edit', $class->id) }}" class="text-indigo-600 hover:text-indigo-900 mr-3"><i class="fas fa-edit"></i></a>
                    <form action="{{ route('admin.classes.destroy', $class->id) }}" method="POST" class="inline" onsubmit="return confirm('Supprimer cette classe ?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-red-500 hover:text-red-700"><i class="fas fa-trash"></i></button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="px-6 py-10 text-center text-gray-400">Aucune classe enregistrée.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection