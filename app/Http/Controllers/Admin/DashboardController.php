<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Student;
use App\Models\Professor;
use App\Models\Session;
use App\Models\Attendance;

class DashboardController extends Controller
{
    public function index()
    {
        $totalStudents = Student::count();
        $totalProfessors = Professor::count();
        $totalSessions = Session::count();
        
        $totalAttendances = Attendance::count();
        $totalPresent = Attendance::where('status', 'present')->count();
        $globalRate = $totalAttendances > 0 ? round(($totalPresent / $totalAttendances) * 100, 1) : 0;

        $recentSessions = Session::where('status', 'completed')
            ->with(['professor', 'classe', 'subject'])
            ->orderBy('updated_at', 'desc')
            ->limit(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalStudents', 'totalProfessors', 'totalSessions', 'globalRate', 'recentSessions'
        ));
    }
}