<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Session;
use Illuminate\Http\Request;

class SessionController extends Controller
{
    // Afficher la liste de toutes les séances de l'université
    public function index()
    {
        $sessions = Session::with(['professor', 'classe', 'subject'])
            ->orderBy('date', 'desc')
            ->orderBy('start_time', 'desc')
            ->paginate(15);
            
        return view('admin.sessions.index', compact('sessions'));
    }

    // Afficher les détails d'une séance (pour voir l'appel)
    public function show(Session $session)
    {
        $session->load(['professor', 'classe', 'subject', 'attendances.student']);
        return view('admin.sessions.show', compact('session'));
    }

    // Supprimer une séance (si erreur grave du prof)
    public function destroy(Session $session)
    {
        // On supprime d'abord les présences liées à cette séance
        $session->attendances()->delete();
        $session->delete();

        return redirect()->route('admin.sessions.index')->with('success', 'Séance supprimée avec succès.');
    }
}