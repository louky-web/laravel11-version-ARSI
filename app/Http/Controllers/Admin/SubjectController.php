<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Subject;
use Illuminate\Http\Request;

class SubjectController extends Controller
{
    public function index()
    {
        $subjects = Subject::orderBy('name')->get();
        return view('admin.subjects.index', compact('subjects'));
    }

    public function create()
    {
        return view('admin.subjects.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'nullable|string|max:50',
        ]);

        Subject::create($request->all());

        return redirect()->route('admin.subjects.index')->with('success', 'Matière ajoutée avec succès.');
    }

    public function edit(Subject $subject)
    {
        return view('admin.subjects.edit', compact('subject'));
    }

    public function update(Request $request, Subject $subject)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'nullable|string|max:50',
        ]);

        $subject->update($request->all());

        return redirect()->route('admin.subjects.index')->with('success', 'Matière modifiée avec succès.');
    }

    public function destroy(Subject $subject)
    {
        // On vérifie s'il y a des séances liées à cette matière
        if ($subject->sessions()->count() > 0) {
            return redirect()->route('admin.subjects.index')->with('error', 'Impossible de supprimer cette matière car elle est liée à des séances.');
        }

        $subject->delete();
        return redirect()->route('admin.subjects.index')->with('success', 'Matière supprimée avec succès.');
    }
}