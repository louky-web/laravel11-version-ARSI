@extends('layouts.admin')

@section('title', 'Gérer les certificats')
@section('page_title', '🏅 Gestion des certificats')

@section('content')
<div class="mb-6 flex justify-between items-center">
    <h2 class="text-lg font-bold text-gray-800">Catalogue des certificats</h2>
    <a href="{{ route('admin.certificates.create') }}" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded-xl transition shadow-sm flex items-center gap-2">
        <i class="fas fa-plus"></i> Ajouter un certificat
    </a>
</div>

@if(session('success'))
    <div class="bg-green-100 text-green-700 p-4 rounded-xl mb-6">{{ session('success') }}</div>
@endif

<div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
    <table class="w-full text-sm text-left">
        <thead class="text-xs text-gray-500 uppercase bg-gray-50 border-b border-gray-100">
            <tr>
                <th class="px-6 py-4">Icône</th>
                <th class="px-6 py-4">Nom du certificat</th>
                <th class="px-6 py-4">Score requis</th>
                <th class="px-6 py-4">Niveau</th>
                <th class="px-6 py-4 text-right">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($certificates as $cert)
            <tr class="border-b hover:bg-gray-50">
                <td class="px-6 py-4">
                    <div class="w-10 h-10 rounded-lg flex items-center justify-center text-white shadow-sm" style="background-color: {{ $cert->color ?? '#4F46E5' }};">
                        <i class="fas {{ $cert->icon ?? 'fa-award' }}"></i>
                    </div>
                </td>
                <td class="px-6 py-4">
                    <p class="font-bold text-gray-900">{{ $cert->name }}</p>
                    <p class="text-xs text-gray-500 truncate max-w-xs">{{ $cert->description }}</p>
                </td>
                <td class="px-6 py-4 font-bold text-indigo-600">{{ $cert->min_score }} pts</td>
                <td class="px-6 py-4 text-gray-600">{{ $cert->level ?? '-' }}</td>
                <td class="px-6 py-4 text-right">
                    <a href="{{ route('admin.certificates.edit', $cert->id) }}" class="text-indigo-600 hover:text-indigo-900 mr-3"><i class="fas fa-edit"></i></a>
                    <form action="{{ route('admin.certificates.destroy', $cert->id) }}" method="POST" class="inline" onsubmit="return confirm('Supprimer ce certificat ?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-red-500 hover:text-red-700"><i class="fas fa-trash"></i></button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="px-6 py-10 text-center text-gray-400">Aucun certificat enregistré.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection