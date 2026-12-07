@extends('layouts.admin')

@section('title', 'Modifier un certificat')
@section('page_title', '🏅 Modifier le certificat')

@section('content')
<div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8 max-w-3xl">
    <form action="{{ route('admin.certificates.update', $certificate->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-gray-700 mb-2">Nom du certificat</label>
                <input type="text" name="name" value="{{ $certificate->name }}" required class="w-full border border-gray-300 rounded-xl px-4 py-2 focus:ring-2 focus:ring-indigo-500 outline-none">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Score requis (Points)</label>
                <input type="number" name="min_score" value="{{ $certificate->min_score }}" required min="1" class="w-full border border-gray-300 rounded-xl px-4 py-2 focus:ring-2 focus:ring-indigo-500 outline-none">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Niveau (Optionnel)</label>
                <input type="text" name="level" value="{{ $certificate->level }}" class="w-full border border-gray-300 rounded-xl px-4 py-2 focus:ring-2 focus:ring-indigo-500 outline-none">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Couleur</label>
                <input type="color" name="color" value="{{ $certificate->color ?? '#4F46E5' }}" class="w-full h-11 border border-gray-300 rounded-xl px-2 py-1 focus:ring-2 focus:ring-indigo-500 outline-none cursor-pointer">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Icône FontAwesome</label>
                <input type="text" name="icon" value="{{ $certificate->icon ?? 'fa-award' }}" class="w-full border border-gray-300 rounded-xl px-4 py-2 focus:ring-2 focus:ring-indigo-500 outline-none">
            </div>
            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-gray-700 mb-2">Description</label>
                <textarea name="description" rows="3" class="w-full border border-gray-300 rounded-xl px-4 py-2 focus:ring-2 focus:ring-indigo-500 outline-none">{{ $certificate->description }}</textarea>
            </div>
        </div>
        <div class="flex justify-end gap-3 mt-8">
            <a href="{{ route('admin.certificates.index') }}" class="px-5 py-2 rounded-xl bg-gray-100 text-gray-600 font-semibold hover:bg-gray-200 transition">Annuler</a>
            <button type="submit" class="px-5 py-2 rounded-xl bg-indigo-600 text-white font-semibold hover:bg-indigo-700 transition shadow-md">Mettre à jour</button>
        </div>
    </form>
</div>
@endsection