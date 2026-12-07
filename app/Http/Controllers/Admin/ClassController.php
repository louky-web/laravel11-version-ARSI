<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Classe;
use Illuminate\Http\Request;

class ClassController extends Controller
{
    // 1. Afficher la liste des classes
    public function index()
    {
        $classes = Classe::orderBy('name')->get();
        return view('admin.classes.index', compact('classes'));
    }

    // 2. Afficher le formulaire de création
    public function create()
    {
        return view('admin.classes.create');
    }

    // 3. Enregistrer une nouvelle classe
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'department' => 'required|string|max:255',
            'level' => 'required|string|max:255',
            'campus' => 'required|in:ons,mharza',
        ]);

        Classe::create($request->all());

        return redirect()->route('admin.classes.index')->with('success', 'Classe créée avec succès.');
    }

    // 4. Afficher le formulaire de modification
    public function edit(Classe $class)
    {
        return view('admin.classes.edit', compact('class'));
    }

    // 5. Mettre à jour la classe
    public function update(Request $request, Classe $class)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'department' => 'required|string|max:255',
            'level' => 'required|string|max:255',
            'campus' => 'required|in:ons,mharza',
        ]);

        $class->update($request->all());

        return redirect()->route('admin.classes.index')->with('success', 'Classe modifiée avec succès.');
    }

    // 6. Supprimer une classe
    public function destroy(Classe $class)
    {
        // On vérifie s'il y a des étudiants dans cette classe avant de supprimer
        if ($class->students()->count() > 0) {
            return redirect()->route('admin.classes.index')->with('error', 'Impossible de supprimer cette classe car elle contient des étudiants.');
        }

        $class->delete();
        return redirect()->route('admin.classes.index')->with('success', 'Classe supprimée avec succès.');
    }
}