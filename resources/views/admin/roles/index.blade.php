@extends('layouts.admin')

@section('title', 'Gérer les rôles')
@section('page_title', '🛡️ Rôles & Permissions')
@section('page_subtitle', 'Contrôlez les accès et les droits de chaque type d\'utilisateur')
@section('active_roles', 'active')

@section('content')

@if(session('success'))
    <div class="bg-green-100 text-green-700 p-4 rounded-xl mb-6 shadow-sm border border-green-200">
        <i class="fas fa-check-circle mr-2"></i> {{ session('success') }}
    </div>
@endif

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
    
    @foreach($roles as $role)
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 flex flex-col">
        
        <!-- Titre du rôle -->
        <div class="flex items-center justify-between mb-4 pb-4 border-b border-gray-100">
            <h3 class="text-xl font-extrabold text-indigo-600 capitalize flex items-center gap-2">
                @if($role->name === 'admin')
                    <i class="fas fa-user-shield text-indigo-500"></i>
                @elseif($role->name === 'professor')
                    <i class="fas fa-chalkboard-teacher text-emerald-500"></i>
                @else
                    <i class="fas fa-user-graduate text-sky-500"></i>
                @endif
                {{ $role->name }}
            </h3>
            <span class="bg-gray-100 text-gray-600 px-3 py-1 rounded-full text-xs font-bold">
                {{ $role->users->count() ?? 0 }} utilisateur(s)
            </span>
        </div>

        <!-- Formulaire de permissions -->
        <form action="{{ route('admin.roles.update', $role->id) }}" method="POST" class="flex-1 flex flex-col">
            @csrf
            @method('PUT')
            
            <p class="text-sm font-semibold text-gray-500 mb-3">Permissions accordées :</p>
            
            <div class="space-y-3 mb-6 flex-1">
                @foreach($permissions as $permission)
                    <label class="flex items-center gap-3 p-3 rounded-xl border border-gray-100 hover:bg-gray-50 cursor-pointer transition-colors">
                        <input type="checkbox" name="permissions[]" value="{{ $permission->name }}" 
                            class="w-5 h-5 text-indigo-600 rounded focus:ring-indigo-500 border-gray-300"
                            {{ $role->hasPermissionTo($permission->name) ? 'checked' : '' }}>
                        <span class="text-sm font-medium text-gray-700">
                            {{ ucfirst(str_replace('_', ' ', $permission->name)) }}
                        </span>
                    </label>
                @endforeach
            </div>

            <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-3 px-4 rounded-xl transition shadow-md flex items-center justify-center gap-2">
                <i class="fas fa-save"></i> Enregistrer les droits
            </button>
        </form>
    </div>
    @endforeach

</div>

<!-- Note d'information -->
<div class="mt-8 bg-blue-50 border border-blue-100 rounded-2xl p-5 flex items-start gap-4">
    <div class="w-10 h-10 bg-blue-100 text-blue-600 rounded-full flex items-center justify-center flex-shrink-0">
        <i class="fas fa-info-circle text-lg"></i>
    </div>
    <div>
        <h4 class="font-bold text-blue-900 mb-1">Comment ça marche ?</h4>
        <p class="text-sm text-blue-700 leading-relaxed">
            Les permissions déterminent ce que chaque rôle peut voir et faire dans l'application. 
            Par exemple, si vous décochez "Manage classes" pour le rôle "professor", les professeurs ne verront plus le lien vers la gestion des classes. 
            Les modifications sont appliquées immédiatement après l'enregistrement.
        </p>
    </div>
</div>

@endsection