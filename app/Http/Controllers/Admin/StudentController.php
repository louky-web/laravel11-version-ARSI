<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Student;
use App\Models\Classe;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class StudentController extends Controller
{
    public function index()
    {
        $students = Student::with(['user', 'classe'])->orderBy('last_name')->get();
        return view('admin.students.index', compact('students'));
    }

    public function create()
    {
        $classes = Classe::orderBy('name')->get();
        return view('admin.students.create', compact('classes'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'matricule' => 'required|string|unique:students,matricule',
            'email' => 'required|email|unique:users,email',
            'class_id' => 'required|exists:classes,id',
        ]);

        // 1. Créer le compte utilisateur (Mot de passe par défaut : "password")
        $user = User::create([
            'name' => $request->first_name . ' ' . $request->last_name,
            'email' => $request->email,
            'password' => Hash::make('password'),
            'role' => 'student'
        ]);

        // 2. Créer le profil étudiant
        Student::create([
            'user_id' => $user->id,
            'class_id' => $request->class_id,
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'matricule' => $request->matricule,
            'score' => 0,
        ]);

        return redirect()->route('admin.students.index')->with('success', 'Étudiant ajouté avec succès. Mot de passe : password');
    }

    public function edit(Student $student)
    {
        $classes = Classe::orderBy('name')->get();
        return view('admin.students.edit', compact('student', 'classes'));
    }

    public function update(Request $request, Student $student)
    {
        $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'matricule' => 'required|string|unique:students,matricule,' . $student->id,
            'class_id' => 'required|exists:classes,id',
        ]);

        // Mettre à jour l'étudiant
        $student->update([
            'class_id' => $request->class_id,
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'matricule' => $request->matricule,
        ]);

        // Mettre à jour le nom sur le compte utilisateur lié
        $student->user->update([
            'name' => $request->first_name . ' ' . $request->last_name
        ]);

        return redirect()->route('admin.students.index')->with('success', 'Étudiant modifié avec succès.');
    }

    public function destroy(Student $student)
    {
        // ⚠️ SÉCURITÉ : On supprime d'abord toutes les dépendances pour éviter l'erreur SQL
        
        // 1. Supprimer les présences liées à cet étudiant
        if (method_exists($student, 'attendances')) {
            $student->attendances()->delete();
        } else {
            // Fallback au cas où la relation n'est pas définie dans le modèle
            \App\Models\Attendance::where('student_id', $student->id)->delete();
        }

        // 2. Retirer ses certificats (supprime les lignes dans la table pivot)
        if (method_exists($student, 'certificates')) {
            $student->certificates()->detach();
        } else {
            \Illuminate\Support\Facades\DB::table('student_certificates')->where('student_id', $student->id)->delete();
        }

        // 3. On garde l'utilisateur lié en mémoire
        $user = $student->user;

        // 4. Supprimer le profil étudiant
        $student->delete();

        // 5. Supprimer le compte utilisateur
        if ($user) {
            $user->delete();
        }

        return redirect()->route('admin.students.index')->with('success', 'Étudiant et toutes ses données ont été supprimés avec succès.');
    }
}