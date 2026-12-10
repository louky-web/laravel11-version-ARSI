<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Illuminate\Http\Request;

class RoleController extends Controller
{
    public function index()
    {
        // On récupère les rôles avec leurs permissions et le nombre d'utilisateurs
        $roles = Role::with('permissions')->withCount('users')->get();
        $permissions = Permission::all();
        
        return view('admin.roles.index', compact('roles', 'permissions'));
    }

    public function update(Request $request, Role $role)
    {
        // On synchronise les permissions sélectionnées dans le formulaire
        // Si aucune n'est cochée, on envoie un tableau vide
        $role->syncPermissions($request->permissions ?? []);
        
        return redirect()->route('admin.roles.index')->with('success', 'Les permissions du rôle ' . $role->name . ' ont été mises à jour !');
    }
}