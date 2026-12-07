@extends('layouts.admin')

@section('title', 'Modifier une matière')
@section('page_title', '📚 Modifier la matière')

@section('content')
<div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8 max-w-2xl">
    <form action="{{ route('admin.subjects.update', $subject->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="space-y-6 mb-6">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Nom de la matière</label>
                <input type="text" name="name" value="{{ $subject->name }}" required class="w-full border border-gray-300 rounded-xl px-4 py-2 focus:ring-2 focus:ring-indigo-500 outline-none">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Code (Optionnel)</label>
                <input type="text" name="code" value="{{ $subject->code }}" class="w-full border border-gray-300 rounded-xl px-4 py-2 focus:ring-2 focus:ring-indigo-500 outline-none">
            </div>
        </div>
        <div class="flex justify-end gap-3 mt-8">
            <a href="{{ route('admin.subjects.index') }}" class="px-5 py-2 rounded-xl bg-gray-100 text-gray-600 font-semibold hover:bg-gray-200 transition">Annuler</a>
            <button type="submit" class="px-5 py-2 rounded-xl bg-indigo-600 text-white font-semibold hover:bg-indigo-700 transition shadow-md">Mettre à jour</button>
        </div>
    </form>
</div>
@endsection