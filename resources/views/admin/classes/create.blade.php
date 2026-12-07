@extends('layouts.admin')

@section('title', 'Ajouter une classe')
@section('page_title', '🏫 Ajouter une classe')

@section('content')
<div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8 max-w-2xl">
    <form action="{{ route('admin.classes.store') }}" method="POST">
        @csrf
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Nom de la classe</label>
                <input type="text" name="name" required class="w-full border border-gray-300 rounded-xl px-4 py-2 focus:ring-2 focus:ring-indigo-500 outline-none">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Département</label>
                <input type="text" name="department" required class="w-full border border-gray-300 rounded-xl px-4 py-2 focus:ring-2 focus:ring-indigo-500 outline-none">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Niveau</label>
                <input type="text" name="level" required placeholder="Ex: Licence 1, Master 2..." class="w-full border border-gray-300 rounded-xl px-4 py-2 focus:ring-2 focus:ring-indigo-500 outline-none">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Campus</label>
                <select name="campus" required class="w-full border border-gray-300 rounded-xl px-4 py-2 focus:ring-2 focus:ring-indigo-500 outline-none">
                    <option value="ons">ONS</option>
                    <option value="mharza">Mharza</option>
                </select>
            </div>
        </div>
        <div class="flex justify-end gap-3 mt-8">
            <a href="{{ route('admin.classes.index') }}" class="px-5 py-2 rounded-xl bg-gray-100 text-gray-600 font-semibold hover:bg-gray-200 transition">Annuler</a>
            <button type="submit" class="px-5 py-2 rounded-xl bg-indigo-600 text-white font-semibold hover:bg-indigo-700 transition shadow-md">Enregistrer</button>
        </div>
    </form>
</div>
@endsection