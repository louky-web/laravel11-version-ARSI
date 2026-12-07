<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Session;
use App\Models\Student;
use App\Models\Certificate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class StudentController extends Controller
{
    public function dashboard()
    {
        $user = Auth::user();
        $student = $user->student;

        if (!$student) {
            return redirect()->route('home')->with('error', 'Profil étudiant introuvable.');
        }

        $totalPresence = $student->total_presence ?? 0;
        $totalAbsence = $student->total_absence ?? 0;
        $totalSessions = $totalPresence + $totalAbsence;
        $attendanceRate = $totalSessions > 0 ? round(($totalPresence / $totalSessions) * 100) : 0;

        $recentAttendances = Attendance::where('student_id', $student->id)
            ->with(['session.subject', 'session.classe'])
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        return view('student.dashboard', compact(
            'student', 'totalPresence', 'totalAbsence', 'attendanceRate', 'recentAttendances'
        ));
    }

    public function attendanceHistory(Request $request)
    {
        $user = Auth::user();
        $student = $user->student;

        if (!$student) {
            return redirect()->route('home')->with('error', 'Profil étudiant introuvable.');
        }

        $totalPresence = $student->total_presence ?? 0;
        $totalAbsence = $student->total_absence ?? 0;
        $totalSessions = $totalPresence + $totalAbsence;
        $globalRate = $totalSessions > 0 ? round(($totalPresence / $totalSessions) * 100) : 0;
        
        $circumference = 2 * pi() * 50;

        $query = Attendance::where('student_id', $student->id)
            ->with(['session.subject', 'session.classe']);

        if ($request->filled('date_from')) {
            $query->whereHas('session', function($q) use ($request) {
                $q->whereDate('date', '>=', $request->date_from);
            });
        }
        if ($request->filled('date_to')) {
            $query->whereHas('session', function($q) use ($request) {
                $q->whereDate('date', '<=', $request->date_to);
            });
        }

        $attendances = $query->orderBy('created_at', 'desc')->paginate(15)->withQueryString();

        return view('student.history', compact('student', 'attendances', 'globalRate', 'circumference'));
    }

    public function certificates()
    {
        $user = Auth::user();
        $student = $user->student;

        if (!$student) {
            return redirect()->route('home')->with('error', 'Profil étudiant introuvable.');
        }

        $externalCertificates = Certificate::all(); 
        
        $unlockedIds = DB::table('student_certificates')
            ->where('student_id', $student->id)
            ->pluck('certificate_id');

        $totalCertificates = $externalCertificates->count();
        $unlockedCount = $unlockedIds->count();

        $nextCertificate = $externalCertificates
            ->where('min_score', '>', $student->score ?? 0)
            ->sortBy('min_score')
            ->first();

        return view('student.certificates', compact(
            'student',
            'externalCertificates',
            'unlockedIds',
            'totalCertificates',
            'unlockedCount',
            'nextCertificate'
        ));
    }

    public function certificateShow($id)
    {
        $user = Auth::user();
        $student = $user->student;
        
        $certificate = Certificate::findOrFail($id);
        
        $isUnlocked = DB::table('student_certificates')
            ->where('student_id', $student->id)
            ->where('certificate_id', $id)
            ->exists();

        return view('student.certificates_show', compact('student', 'certificate', 'isUnlocked'));
    }

    public function claimCertificate($id)
    {
        $user = Auth::user();
        $student = $user->student;
        $certificate = Certificate::findOrFail($id);

        if ($student->score < $certificate->min_score) {
            return back()->with('error', 'Vous n\'avez pas assez de points pour ce certificat.');
        }

        $alreadyClaimed = DB::table('student_certificates')
            ->where('student_id', $student->id)
            ->where('certificate_id', $id)
            ->exists();

        if ($alreadyClaimed) {
            return back()->with('error', 'Vous avez déjà réclamé ce certificat.');
        }

        DB::transaction(function () use ($student, $certificate) {
            $student->decrement('score', $certificate->min_score);
            
            DB::table('student_certificates')->insert([
                'student_id' => $student->id,
                'certificate_id' => $certificate->id,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        });

        return back()->with('success', 'Félicitations ! Vous avez réclamé le certificat : ' . $certificate->name);
    }

    // ⚠️ FONCTION RANKING CORRIGÉE ICI
    public function ranking()
    {
        $user = Auth::user();
        $student = $user->student;

        if (!$student) {
            return redirect()->route('home')->with('error', 'Profil étudiant introuvable.');
        }

        // Récupérer tous les étudiants de la même classe, triés par score décroissant
        $classmates = Student::where('class_id', $student->class_id)
            ->orderBy('score', 'desc')
            ->get();

        // Trouver le rang de l'étudiant connecté
        $myRank = $classmates->search(function($item) use ($student) {
            return $item->id === $student->id;
        }) + 1;

        // Extraire le top 3 (le podium)
        $podium = $classmates->take(3);

        // Extraire les autres étudiants (à partir de la 4ème place)
        $others = $classmates->slice(3)->values();

        // Définir les réductions (ex: -50% pour le 1er, -30% pour le 2ème, -20% pour le 3ème)
        $discounts = [
            1 => 50,
            2 => 30,
            3 => 20
        ];

        return view('student.ranking', compact('student', 'classmates', 'myRank', 'podium', 'others', 'discounts'));
    }
}