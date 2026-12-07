@extends('layouts.student')

@section('title', 'Dashboard - Étudiant')
@section('page_title', '🎓 Espace Étudiant')
@section('page_subtitle', 'Suivez vos présences et vos performances')
@section('active_dashboard', 'active')

@section('content')

<style>
    .student-hero {
        background: linear-gradient(135deg, #0F172A 0%, #0369A1 55%, #0EA5E9 100%);
        border-radius: 24px;
        padding: 34px 36px;
        position: relative;
        overflow: hidden;
        color: white;
        margin-bottom: 32px;
    }
    .student-hero::before {
        content: '';
        position: absolute; top: -70px; right: -50px; width: 260px; height: 260px;
        background: radial-gradient(circle, rgba(255,255,255,0.13) 0%, transparent 70%);
        border-radius: 50%;
    }
    .student-avatar {
        width: 84px; height: 84px; border-radius: 22px;
        background: rgba(255,255,255,0.12); backdrop-filter: blur(6px);
        border: 1px solid rgba(255,255,255,0.25);
        display: flex; align-items: center; justify-content: center;
        font-size: 30px; font-weight: 800; color: white; flex-shrink: 0;
        box-shadow: 0 8px 24px rgba(0,0,0,0.2);
    }
    .stat-card {
        border-radius: 20px; padding: 24px; border: 1px solid #F1F5F9;
        background: white; display: flex; flex-direction: column; align-items: center;
        justify-content: center; text-align: center;
    }
    .stat-value { font-size: 32px; font-weight: 800; line-height: 1; margin-bottom: 8px; }
    .stat-label { font-size: 13px; font-weight: 600; color: #64748B; text-transform: uppercase; letter-spacing: 0.05em; }
</style>

@php
    $studentName = trim(($student->first_name ?? '') . ' ' . ($student->last_name ?? '')) ?: 'Étudiant';
    $initials = strtoupper(substr($student->first_name ?? 'E', 0, 1) . substr($student->last_name ?? 'T', 0, 1));
@endphp

<div class="student-hero">
    <div class="relative z-10 flex flex-col md:flex-row items-center md:items-start gap-6">
        <div class="student-avatar">{{ $initials }}</div>
        <div class="text-center md:text-left flex-1">
            <p class="text-sky-300 text-xs font-bold uppercase tracking-wide mb-1">Espace Personnel</p>
            <h3 class="text-2xl font-extrabold mb-2">Bienvenue, {{ $studentName }} 👋</h3>
            <div class="flex flex-wrap justify-center md:justify-start gap-2 mb-3">
                <span class="bg-white/10 border border-white/20 px-3 py-1 rounded-full text-xs font-semibold"><i class="fas fa-id-card mr-1"></i> {{ $student->matricule }}</span>
                <span class="bg-white/10 border border-white/20 px-3 py-1 rounded-full text-xs font-semibold"><i class="fas fa-users mr-1"></i> {{ $student->classe->name ?? 'Sans classe' }}</span>
            </div>
            <p class="text-sky-100 text-sm">
                <i class="fas fa-envelope mr-1"></i> {{ Auth::user()->email }}
            </p>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
    <div class="stat-card">
        <div class="w-12 h-12 rounded-full bg-green-100 text-green-600 flex items-center justify-center mb-4">
            <i class="fas fa-check-circle text-xl"></i>
        </div>
        <p class="stat-value text-green-600">{{ $totalPresence }}</p>
        <p class="stat-label">Présences</p>
    </div>
    <div class="stat-card">
        <div class="w-12 h-12 rounded-full bg-red-100 text-red-600 flex items-center justify-center mb-4">
            <i class="fas fa-times-circle text-xl"></i>
        </div>
        <p class="stat-value text-red-600">{{ $totalAbsence }}</p>
        <p class="stat-label">Absences</p>
    </div>
    <div class="stat-card">
        <div class="w-12 h-12 rounded-full bg-sky-100 text-sky-600 flex items-center justify-center mb-4">
            <i class="fas fa-star text-xl"></i>
        </div>
        <p class="stat-value text-sky-600">{{ $student->score ?? 0 }}</p>
        <p class="stat-label">Score Total</p>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 flex flex-col items-center justify-center text-center">
        <h4 class="text-lg font-bold text-gray-800 mb-6">Taux de Présence</h4>
        <div class="relative w-40 h-40 mb-4">
            <svg class="w-full h-full" viewBox="0 0 100 100">
                <circle class="text-gray-200 stroke-current" stroke-width="10" cx="50" cy="50" r="40" fill="transparent"></circle>
                <circle class="text-sky-500 stroke-current" stroke-width="10" stroke-linecap="round" cx="50" cy="50" r="40" fill="transparent" 
                        stroke-dasharray="251.2" stroke-dashoffset="{{ 251.2 - (251.2 * $attendanceRate / 100) }}"></circle>
            </svg>
            <div class="absolute inset-0 flex flex-col items-center justify-center">
                <span class="text-3xl font-extrabold text-gray-800">{{ $attendanceRate }}%</span>
            </div>
        </div>
        <p class="text-sm text-gray-500">Sur l'ensemble de vos séances</p>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 lg:col-span-2">
        <div class="flex justify-between items-center mb-4">
            <h4 class="text-lg font-bold text-gray-800">Dernières séances</h4>
            <a href="{{ route('student.history') }}" class="text-sm text-sky-600 hover:text-sky-800 font-semibold">Voir tout <i class="fas fa-arrow-right ml-1"></i></a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="text-xs text-gray-500 uppercase bg-gray-50 rounded-lg">
                    <tr>
                        <th class="px-4 py-3 rounded-l-lg">Date</th>
                        <th class="px-4 py-3">Matière</th>
                        <th class="px-4 py-3 text-center">Statut</th>
                        <th class="px-4 py-3 text-right rounded-r-lg">Points</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recentAttendances as $att)
                    <tr class="bg-white border-b hover:bg-gray-50 transition">
                        <td class="px-4 py-3 font-medium text-gray-800">
                            {{ \Carbon\Carbon::parse($att->session->date)->format('d/m/Y') }}
                        </td>
                        <td class="px-4 py-3 text-gray-600">
                            {{ $att->session->subject->name ?? 'N/A' }}
                        </td>
                        <td class="px-4 py-3 text-center">
                            <!-- SUPPRESSION DU BADGE RETARD -->
                            @if($att->status === 'present')
                                <span class="bg-green-100 text-green-700 px-2.5 py-1 rounded-full text-xs font-bold">Présent</span>
                            @else
                                <span class="bg-red-100 text-red-700 px-2.5 py-1 rounded-full text-xs font-bold">Absent</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-right font-bold {{ $att->points_earned >= 0 ? 'text-green-600' : 'text-red-600' }}">
                            {{ $att->points_earned >= 0 ? '+' : '' }}{{ $att->points_earned }}
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="px-4 py-8 text-center text-gray-400">Aucune séance enregistrée.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@endsection