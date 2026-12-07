<?php

namespace App\Http\Controllers;

use App\Models\Professor;
use App\Models\Session;
use App\Models\Classe;
use App\Models\Subject;
use App\Models\Room;
use App\Models\Attendance;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ProfessorController extends Controller
{
    public function dashboard()
    {
        $user = Auth::user();
        $professor = $user->professor;
        
        $activeSession = Session::where('professor_id', $professor->id)
            ->where('status', 'active')
            ->with(['classe', 'subject'])
            ->first();
        
        $sessionStats = null;
        $attendances = collect();
        if ($activeSession) {
            $attendances = Attendance::where('session_id', $activeSession->id)->with('student')->get();
            $total = $attendances->count();
            $present = $attendances->where('status', 'present')->count();
            $absent = $attendances->where('status', 'absent')->count();
            
            $sessionStats = [
                'total' => $total,
                'present' => $present,
                'absent' => $absent,
                'rate' => $total > 0 ? round(($present / $total) * 100, 1) : 0
            ];
        }
        
        $history = Session::where('professor_id', $professor->id)
            ->whereIn('status', ['completed', 'cancelled'])
            ->with(['classe', 'subject'])
            ->orderBy('date', 'desc')
            ->orderBy('start_time', 'desc')
            ->limit(10)
            ->get();
        
        $classes = Classe::all();
        $subjects = Subject::all();
        $rooms = Room::orderBy('campus')->orderBy('name')->get();
        
        return view('professor.dashboard', compact(
            'professor', 'activeSession', 'attendances', 'sessionStats', 'history', 'classes', 'subjects', 'rooms'
        ));
    }

    public function getStudentsByClass($classId)
    {
        $classe = Classe::with('students')->find($classId);
        if (!$classe) return response()->json([]);
        return response()->json($classe->students);
    }

    public function createSession(Request $request)
    {
        $validator = \Illuminate\Support\Facades\Validator::make($request->all(), [
            'campus' => 'required|in:ons,mharza',
            'room' => 'required|string|max:50|exists:rooms,name',
            'subject_id' => 'required|exists:subjects,id',
            'class_id' => 'required|exists:classes,id',
            'date' => 'required|date|after_or_equal:today',
            'start_time' => 'required',
            'duration' => 'required|in:45,60,90,120,180'
        ]);

        if ($validator->fails()) {
            return response()->json(['success' => false, 'message' => 'Formulaire invalide.', 'errors' => $validator->errors()], 422);
        }

        $professor = Auth::user()->professor;
        $start = \Carbon\Carbon::parse($request->date . ' ' . $request->start_time);
        $end = $start->copy()->addMinutes((int) $request->duration);

        $session = Session::create([
            'professor_id' => $professor->id,
            'class_id' => $request->class_id,
            'subject_id' => $request->subject_id,
            'room' => $request->room,
            'campus' => $request->campus,
            'date' => $request->date,
            'start_time' => $start,
            'end_time' => $end,
            'duration' => $request->duration,
            'status' => 'pending'
        ]);

        return response()->json(['success' => true, 'message' => 'Séance créée avec succès', 'session' => $session]);
    }

    public function startSession(Request $request, $id)
    {
        $session = Session::findOrFail($id);
        $professor = Auth::user()->professor;
        
        if ($session->professor_id !== $professor->id) return response()->json(['error' => 'Non autorisé'], 403);
        if ($session->status !== 'pending') return response()->json(['error' => 'Statut invalide'], 422);

        $alreadyActive = Session::where('professor_id', $professor->id)->where('status', 'active')->where('id', '!=', $session->id)->first();
        if ($alreadyActive) return response()->json(['error' => 'Vous avez déjà une séance en cours.'], 422);

        try {
            DB::transaction(function () use ($session, $request) {
                $session->update(['status' => 'completed']);

                $attendancesData = $request->input('attendances', []);
                $statusMap = [];
                foreach ($attendancesData as $att) {
                    $statusMap[$att['student_id']] = $att['status'];
                }

                $students = $session->classe->students;
                foreach ($students as $student) {
                    $status = $statusMap[$student->id] ?? 'absent';
                    
                    // NOUVELLE RÈGLE : Présent = +5, Absent = -2
                    $points = $status === 'present' ? 5 : -2;

                    Attendance::create([
                        'student_id' => $student->id,
                        'session_id' => $session->id,
                        'status' => $status,
                        'points_earned' => $points,
                        'arrival_time' => $status === 'present' ? now() : null
                    ]);

                    $student->increment('score', $points);
                    if ($status === 'present') $student->increment('total_presence');
                    if ($status === 'absent') $student->increment('total_absence');
                }
            });
        } catch (\Throwable $e) {
            return response()->json(['error' => 'Impossible de valider.', 'debug' => $e->getMessage()], 500);
        }

        return response()->json(['success' => true, 'session' => $session]);
    }

    public function updateAttendance(Request $request, $sessionId)
    {
        // On accepte uniquement present ou absent
        $request->validate([
            'student_id' => 'required|exists:students,id',
            'status' => 'required|in:present,absent'
        ]);

        $session = Session::findOrFail($sessionId);
        $professor = Auth::user()->professor;
        
        if ($session->professor_id !== $professor->id) return response()->json(['error' => 'Non autorisé'], 403);

        $attendance = Attendance::where('session_id', $sessionId)->where('student_id', $request->student_id)->first();
        if (!$attendance) return response()->json(['error' => 'Présence non trouvée'], 404);

        // NOUVELLE RÈGLE : Présent = +5, Absent = -2
        $pointsMap = ['present' => 5, 'absent' => -2];
        $newPoints = $pointsMap[$request->status] ?? 0;

        DB::transaction(function () use ($attendance, $newPoints, $request) {
            $student = $attendance->student;
            $oldPoints = $attendance->points_earned ?? 0;
            $student->decrement('score', $oldPoints);
            $student->increment('score', $newPoints);
            
            $this->updateStudentStats($student, $request->status, $attendance->status);
            
            $attendance->update([
                'status' => $request->status,
                'points_earned' => $newPoints,
                'arrival_time' => now()
            ]);
        });

        return response()->json(['success' => true, 'attendance' => $attendance->refresh()]);
    }

    private function updateStudentStats($student, $newStatus, $oldStatus)
    {
        if ($oldStatus === 'present') $student->decrement('total_presence');
        if ($oldStatus === 'absent') $student->decrement('total_absence');
        
        if ($newStatus === 'present') $student->increment('total_presence');
        if ($newStatus === 'absent') $student->increment('total_absence');
    }

    private function filteredSessionsQuery(Request $request, $professorId)
    {
        $query = Session::where('professor_id', $professorId)
            ->where('status', 'completed') 
            ->with(['subject', 'classe'])
            ->withCount([
                'attendances as total_attendances',
                'attendances as present_count' => function ($q) { $q->where('status', 'present'); } // Uniquement présent maintenant
            ]);

        if ($request->filled('date_from')) $query->whereDate('date', '>=', $request->date_from);
        if ($request->filled('date_to')) $query->whereDate('date', '<=', $request->date_to);

        return $query->orderBy('date', 'desc')->orderBy('start_time', 'desc');
    }

    public function mySessions(Request $request)
    {
        $professor = Auth::user()->professor;
        if (!$professor) return redirect()->route('home')->with('error', 'Profil professeur introuvable.');

        $sessions = $this->filteredSessionsQuery($request, $professor->id)->paginate(10)->withQueryString();
        return view('professor.sessions', compact('sessions'));
    }

    public function exportSessionsCsv(Request $request)
    {
        $professor = Auth::user()->professor;
        if (!$professor) return redirect()->route('home')->with('error', 'Profil professeur introuvable.');

        $sessions = $this->filteredSessionsQuery($request, $professor->id)->get();
        $filename = 'mes_seances_' . now()->format('Y-m-d_His') . '.csv';

        return response()->streamDownload(function () use ($sessions) {
            $handle = fopen('php://output', 'w');
            fwrite($handle, "\xEF\xBB\xBF");
            fputcsv($handle, ['Matière','Classe','Date','Campus','Salle','Heure de début','Heure de fin','Durée (min)','Étudiants présents','Total étudiants','Taux de présence (%)','Statut']);

            foreach ($sessions as $session) {
                $total = $session->total_attendances;
                $present = $session->present_count;
                $rate = $total > 0 ? round(($present / $total) * 100, 1) : 0;
                fputcsv($handle, [
                    $session->subject->name ?? 'N/A', $session->classe->name ?? 'N/A', optional($session->date)->format('d/m/Y'),
                    $session->campus === 'ons' ? 'ONS' : 'Mharza', $session->room, optional($session->start_time)->format('H:i'),
                    optional($session->end_time)->format('H:i'), $session->duration, $present, $total, $rate, ucfirst($session->status)
                ]);
            }
            fclose($handle);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    public function studentsBySession(Request $request)
    {
        $professor = Auth::user()->professor;
        if (!$professor) return redirect()->route('home')->with('error', 'Profil professeur introuvable.');

        $query = Session::where('professor_id', $professor->id)
            ->where('status', 'completed')
            ->with(['subject', 'classe', 'attendances.student']);

        if ($request->filled('class_id')) $query->where('class_id', $request->class_id);
        if ($request->filled('date_from')) $query->whereDate('date', '>=', $request->date_from);
        if ($request->filled('date_to')) $query->whereDate('date', '<=', $request->date_to);

        $sessions = $query->orderBy('date', 'desc')->orderBy('start_time', 'desc')->paginate(5)->withQueryString();

        $sessions->getCollection()->transform(function ($session) {
            $grouped = ['present' => collect(), 'absent' => collect()];
            foreach ($session->attendances as $attendance) {
                if (!$attendance->student) continue;
                $entry = (object) ['id' => $attendance->student->id, 'name' => trim(($attendance->student->first_name ?? '') . ' ' . ($attendance->student->last_name ?? '')), 'matricule' => $attendance->student->matricule, 'arrival_time' => $attendance->arrival_time];
                $status = $attendance->status === 'present' ? 'present' : 'absent'; // Tout ce qui n'est pas présent est absent
                $grouped[$status]->push($entry);
            }
            $session->present_list = $grouped['present']->sortBy('name')->values();
            $session->absent_list = $grouped['absent']->sortBy('name')->values();
            $session->total_students = $session->attendances->count();
            return $session;
        });

        $professorClasses = Classe::whereIn('id', Session::where('professor_id', $professor->id)->pluck('class_id')->unique())->orderBy('name')->get();
        return view('professor.students', compact('sessions', 'professorClasses'));
    }
}