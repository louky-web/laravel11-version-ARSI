<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Certificate;
use Illuminate\Http\Request;

class CertificateController extends Controller
{
    public function index()
    {
        $certificates = Certificate::orderBy('min_score', 'asc')->get();
        return view('admin.certificates.index', compact('certificates'));
    }

    public function create()
    {
        return view('admin.certificates.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'min_score' => 'required|integer|min:1',
            'description' => 'nullable|string',
            'level' => 'nullable|string|max:255',
            'color' => 'required|string|max:7',
            'icon' => 'required|string|max:50',
        ]);

        Certificate::create($request->all());

        return redirect()->route('admin.certificates.index')->with('success', 'Certificat créé avec succès.');
    }

    public function edit(Certificate $certificate)
    {
        return view('admin.certificates.edit', compact('certificate'));
    }

    public function update(Request $request, Certificate $certificate)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'min_score' => 'required|integer|min:1',
            'description' => 'nullable|string',
            'level' => 'nullable|string|max:255',
            'color' => 'required|string|max:7',
            'icon' => 'required|string|max:50',
        ]);

        $certificate->update($request->all());

        return redirect()->route('admin.certificates.index')->with('success', 'Certificat modifié avec succès.');
    }

    public function destroy(Certificate $certificate)
    {
        // On supprime d'abord les réclamations liées à ce certificat dans la table pivot
        $certificate->students()->detach();
        $certificate->delete();

        return redirect()->route('admin.certificates.index')->with('success', 'Certificat supprimé avec succès.');
    }
}