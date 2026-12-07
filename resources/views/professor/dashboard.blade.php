@extends('layouts.professor')

@section('title', 'Dashboard - Professeur')
@section('page_title', '👨‍🏫 Tableau de bord Professeur')
@section('page_subtitle', 'Gérez vos séances et suivez les présences en temps réel')
@section('active_dashboard', 'active')

@section('content')

<style>
    .prof-hero {
        background: linear-gradient(135deg, #0F172A 0%, #064E3B 55%, #059669 100%);
        border-radius: 24px;
        padding: 34px 36px;
        position: relative;
        overflow: hidden;
        color: white;
        margin-bottom: 32px;
    }
    .prof-hero::before {
        content: '';
        position: absolute; top: -70px; right: -50px; width: 260px; height: 260px;
        background: radial-gradient(circle, rgba(255,255,255,0.13) 0%, transparent 70%);
        border-radius: 50%;
    }
    .prof-hero::after {
        content: '';
        position: absolute; bottom: -90px; left: 20%; width: 220px; height: 220px;
        background: radial-gradient(circle, rgba(52,211,153,0.18) 0%, transparent 70%);
        border-radius: 50%;
    }
    .prof-avatar {
        width: 84px; height: 84px; border-radius: 22px;
        background: rgba(255,255,255,0.12); backdrop-filter: blur(6px);
        border: 1px solid rgba(255,255,255,0.25);
        display: flex; align-items: center; justify-content: center;
        font-size: 30px; font-weight: 800; color: white; flex-shrink: 0;
        box-shadow: 0 8px 24px rgba(0,0,0,0.2);
    }
    .prof-info-chip {
        display: inline-flex; align-items: center; gap: 6px;
        background: rgba(255,255,255,0.1); border: 1px solid rgba(255,255,255,0.15);
        padding: 5px 13px; border-radius: 999px; font-size: 12px; font-weight: 600;
    }
    .section-header-pro { display: flex; align-items: center; gap: 12px; margin-bottom: 24px; }
    .section-icon-badge {
        width: 42px; height: 42px; border-radius: 13px;
        display: flex; align-items: center; justify-content: center;
        font-size: 17px; flex-shrink: 0;
    }
</style>

@php
    $profFullName = trim(($professor->first_name ?? '') . ' ' . ($professor->last_name ?? '')) ?: 'Professeur';
    $profInitials = strtoupper(substr($professor->first_name ?? 'P', 0, 1) . substr($professor->last_name ?? 'R', 0, 1));
@endphp

<div class="prof-hero">
    <div class="relative z-10 flex flex-col md:flex-row items-center md:items-start gap-6">
        <div class="prof-avatar">{{ $profInitials }}</div>
        <div class="text-center md:text-left flex-1">
            <p class="text-emerald-300 text-xs font-bold uppercase tracking-wide mb-1">Espace professeur</p>
            <h3 class="text-2xl font-extrabold mb-2">Bonjour, {{ $profFullName }} 👋</h3>
            <div class="flex flex-wrap justify-center md:justify-start gap-2 mb-3">
                @if($professor->specialty)
                    <span class="prof-info-chip"><i class="fas fa-chalkboard-teacher"></i> {{ $professor->specialty }}</span>
                @endif
                @if($professor->department)
                    <span class="prof-info-chip"><i class="fas fa-building"></i> {{ $professor->department }}</span>
                @endif
            </div>
            <p class="text-emerald-100 text-sm">
                <i class="fas fa-envelope mr-1"></i> {{ Auth::user()->email }}
            </p>
        </div>
    </div>
</div>

<!-- Section: Création de Séance -->
<div class="card-prof mb-8 bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
    <div class="section-header-pro">
        <div class="section-icon-badge bg-emerald-50 text-emerald-600">
            <i class="fas fa-plus-circle"></i>
        </div>
        <div>
            <h3 class="text-lg font-bold text-gray-900">Créer une nouvelle séance</h3>
            <p class="text-sm text-gray-400">Planifiez, faites l'appel et validez la séance</p>
        </div>
    </div>
    
    <form id="sessionForm" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
        @csrf
        <div>
            <label class="text-sm font-medium text-gray-700 block mb-1.5">Campus</label>
            <div class="campus-selector flex gap-2">
                <button type="button" class="campus-btn active px-4 py-2 rounded-lg bg-emerald-600 text-white font-medium text-sm transition" data-campus="ons" onclick="selectCampus(this, 'ons')">
                    <i class="fas fa-university mr-1"></i> ONS
                </button>
                <button type="button" class="campus-btn px-4 py-2 rounded-lg bg-gray-200 text-gray-700 font-medium text-sm hover:bg-gray-300 transition" data-campus="mharza" onclick="selectCampus(this, 'mharza')">
                    <i class="fas fa-school mr-1"></i> Mharza
                </button>
            </div>
            <input type="hidden" name="campus" id="campusInput" value="ons">
        </div>
        
        <div>
            <label class="text-sm font-medium text-gray-700 block mb-1.5">Salle</label>
            <select name="room" id="roomSelect" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-emerald-500 focus:outline-none bg-white" required>
                <option value="">-- Choisir une salle --</option>
                @foreach($rooms ?? [] as $room)
                    <option value="{{ $room->name }}" data-campus="{{ $room->campus }}">{{ $room->name }}</option>
                @endforeach
            </select>
        </div>
        
        <div>
            <label class="text-sm font-medium text-gray-700 block mb-1.5">Matière</label>
            <select name="subject_id" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-emerald-500 focus:outline-none bg-white" required>
                <option value="">-- Sélectionner une matière --</option>
                @foreach($subjects ?? [] as $subject)
                    <option value="{{ $subject->id }}">{{ $subject->name }}</option>
                @endforeach
            </select>
        </div>
        
        <div>
            <label class="text-sm font-medium text-gray-700 block mb-1.5">Classe</label>
            <select name="class_id" id="classSelect" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-emerald-500 focus:outline-none bg-white" required>
                <option value="">-- Sélectionner une classe --</option>
                @foreach($classes ?? [] as $class)
                    <option value="{{ $class->id }}">{{ $class->name }}</option>
                @endforeach
            </select>
        </div>
        
        <div>
            <label class="text-sm font-medium text-gray-700 block mb-1.5">Date</label>
            <input type="date" name="date" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-emerald-500 focus:outline-none bg-white" required>
        </div>
        
        <div>
            <label class="text-sm font-medium text-gray-700 block mb-1.5">Heure début</label>
            <input type="time" name="start_time" step="60" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-emerald-500 focus:outline-none bg-white" required>
        </div>
        
        <div>
            <label class="text-sm font-medium text-gray-700 block mb-1.5">Durée (minutes)</label>
            <select name="duration" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-emerald-500 focus:outline-none bg-white">
                <option value="45">45 min</option>
                <option value="60">1h</option>
                <option value="90">1h30</option>
                <option value="120" selected>2h</option>
                <option value="180">3h</option>
            </select>
        </div>
        
        <div class="flex items-end">
            <button type="submit" class="btn-start-session w-full bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-2 px-4 rounded-lg transition flex items-center justify-center gap-2">
                <i class="fas fa-check"></i> Valider
            </button>
        </div>
    </form>

    <div id="studentsContainer" class="hidden mt-8 pt-6 border-t border-gray-100">
        <h4 class="text-md font-bold text-gray-800 mb-4 flex items-center gap-2">
            <i class="fas fa-users text-emerald-500"></i> Faites l'appel pour cette classe
        </h4>
        <div class="overflow-x-auto rounded-xl border border-gray-200">
            <table class="w-full text-sm text-left">
                <thead class="text-xs text-gray-700 uppercase bg-gray-50">
                    <tr>
                        <th class="px-4 py-3">Étudiant</th>
                        <th class="px-4 py-3 text-center">Statut</th>
                    </tr>
                </thead>
                <tbody id="studentsTableBody"></tbody>
            </table>
        </div>
    </div>
</div>

<!-- Section: Séance en Cours (Affichage conditionnel si le prof est sur la page) -->
@if(isset($activeSession) && $activeSession)
<div class="card-prof mb-8 bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
    <div class="flex flex-wrap items-center justify-between mb-6">
        <div class="flex items-center gap-4">
            <div class="section-icon-badge bg-red-50 text-red-600"><i class="fas fa-satellite-dish"></i></div>
            <h3 class="text-lg font-bold text-gray-900">Séance en cours</h3>
            <span class="inline-flex items-center gap-2 bg-red-100 text-red-600 px-3 py-1 rounded-full text-xs font-bold">
                <span class="w-2 h-2 bg-red-600 rounded-full animate-pulse"></span> En direct
            </span>
        </div>
        <div class="flex items-center gap-3">
            <span class="text-sm text-gray-500">{{ $activeSession->subject->name ?? 'Matière' }} • Salle {{ $activeSession->room }}</span>
            <button type="button" onclick="endActiveSession({{ $activeSession->id }})" class="btn-end-session px-4 py-2 rounded-xl bg-red-50 text-red-600 font-semibold text-sm hover:bg-red-100 transition inline-flex items-center gap-2">
                <i class="fas fa-stop"></i> Terminer
            </button>
        </div>
    </div>

    <!-- Statistiques : 3 cartes au lieu de 4 -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
        <div class="bg-gray-50 rounded-2xl p-4 text-center">
            <p class="text-2xl font-bold text-gray-900">{{ $sessionStats['total'] ?? 0 }}</p>
            <p class="text-xs text-gray-500">👥 Total</p>
        </div>
        <div class="bg-green-50 rounded-2xl p-4 text-center">
            <p class="text-2xl font-bold text-green-600">{{ $sessionStats['present'] ?? 0 }}</p>
            <p class="text-xs text-gray-500">✅ Présents</p>
        </div>
        <div class="bg-red-50 rounded-2xl p-4 text-center">
            <p class="text-2xl font-bold text-red-600">{{ $sessionStats['absent'] ?? 0 }}</p>
            <p class="text-xs text-gray-500">❌ Absents</p>
        </div>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="text-xs text-gray-700 uppercase bg-gray-50">
                <tr>
                    <th class="px-6 py-3">#</th>
                    <th class="px-6 py-3">Étudiant</th>
                    <th class="px-6 py-3">Classe</th>
                    <th class="px-6 py-3">Statut</th>
                    <th class="px-6 py-3">Heure d'arrivée</th>
                    <th class="px-6 py-3">Points</th>
                </tr>
            </thead>
            <tbody id="attendanceBody">
                @forelse($attendances ?? [] as $attendance)
                <tr class="bg-white border-b hover:bg-gray-50">
                    <td class="px-6 py-4">{{ $loop->iteration }}</td>
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 bg-emerald-100 text-emerald-600 rounded-full flex items-center justify-center font-bold text-xs">{{ $attendance->student->initials ?? 'XX' }}</div>
                            <div>
                                <p class="font-medium text-gray-900">{{ $attendance->student->full_name ?? 'N/A' }}</p>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4">{{ $attendance->student->classe->name ?? 'N/A' }}</td>
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-2">
                            <!-- Suppression du bouton Retard ici -->
                            <button onclick="markAttendance({{ $activeSession->id }}, {{ $attendance->student_id }}, 'present')"
                                class="px-3 py-1.5 rounded-lg text-xs font-bold transition border-2
                                {{ $attendance->status === 'present' ? 'bg-green-500 text-white border-green-500' : 'bg-white text-green-600 border-green-300 hover:bg-green-50' }}">
                                ✅ Présent
                            </button>
                            <button onclick="markAttendance({{ $activeSession->id }}, {{ $attendance->student_id }}, 'absent')"
                                class="px-3 py-1.5 rounded-lg text-xs font-bold transition border-2
                                {{ $attendance->status === 'absent' ? 'bg-red-500 text-white border-red-500' : 'bg-white text-red-600 border-red-300 hover:bg-red-50' }}">
                                ❌ Absent
                            </button>
                        </div>
                    </td>
                    <td class="px-6 py-4">{{ $attendance->arrival_time ? \Carbon\Carbon::parse($attendance->arrival_time)->format('H:i:s') : '-' }}</td>
                    <td class="px-6 py-4 font-bold {{ $attendance->points_earned >= 0 ? 'text-green-600' : 'text-red-600' }}">
                        {{ $attendance->points_earned >= 0 ? '+' : '' }}{{ $attendance->points_earned }}
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="px-6 py-8 text-center text-gray-500">Aucun étudiant.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endif

@endsection

@section('scripts')
<script>
    document.querySelector('select[name="class_id"]').addEventListener('change', function() {
        const classId = this.value;
        const container = document.getElementById('studentsContainer');
        const tbody = document.getElementById('studentsTableBody');

        if (!classId) {
            container.classList.add('hidden');
            return;
        }

        tbody.innerHTML = '<tr><td colspan="2" class="text-center py-4 text-gray-500"><i class="fas fa-spinner fa-spin mr-2"></i> Chargement...</td></tr>';
        container.classList.remove('hidden');

        fetch(`/professor/classes/${classId}/students`)
            .then(response => response.json())
            .then(students => {
                tbody.innerHTML = '';
                if(students.length === 0) {
                    tbody.innerHTML = '<tr><td colspan="2" class="text-center py-4 text-gray-500">Aucun étudiant dans cette classe.</td></tr>';
                } else {
                    students.forEach(student => {
                        // Suppression du bouton Retard ici aussi
                        tbody.innerHTML += `
                            <tr class="bg-white border-b hover:bg-gray-50" id="student-row-${student.id}" data-status="absent">
                                <td class="px-4 py-3 font-medium text-gray-900">${student.first_name} ${student.last_name}</td>
                                <td class="px-4 py-3">
                                    <div class="flex justify-center gap-2">
                                        <button type="button" onclick="toggleStudentStatus(${student.id}, 'present')" 
                                            class="btn-present-${student.id} px-3 py-1.5 rounded-lg text-xs font-bold transition border-2 bg-white text-green-600 border-green-300 hover:bg-green-50">
                                            ✅ Présent
                                        </button>
                                        <button type="button" onclick="toggleStudentStatus(${student.id}, 'absent')" 
                                            class="btn-absent-${student.id} px-3 py-1.5 rounded-lg text-xs font-bold transition border-2 bg-red-500 text-white border-red-500">
                                            ❌ Absent
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        `;
                    });
                }
            })
            .catch(error => {
                tbody.innerHTML = '<tr><td colspan="2" class="text-center py-4 text-red-500">Erreur de chargement.</td></tr>';
            });
    });

    function toggleStudentStatus(studentId, status) {
        const row = document.getElementById(`student-row-${studentId}`);
        const btnPresent = document.querySelector(`.btn-present-${studentId}`);
        const btnAbsent = document.querySelector(`.btn-absent-${studentId}`);

        row.setAttribute('data-status', status);

        if (status === 'present') {
            btnPresent.className = `btn-present-${studentId} px-3 py-1.5 rounded-lg text-xs font-bold transition border-2 bg-green-500 text-white border-green-500`;
            btnAbsent.className = `btn-absent-${studentId} px-3 py-1.5 rounded-lg text-xs font-bold transition border-2 bg-white text-red-600 border-red-300 hover:bg-red-50`;
        } else {
            btnPresent.className = `btn-present-${studentId} px-3 py-1.5 rounded-lg text-xs font-bold transition border-2 bg-white text-green-600 border-green-300 hover:bg-green-50`;
            btnAbsent.className = `btn-absent-${studentId} px-3 py-1.5 rounded-lg text-xs font-bold transition border-2 bg-red-500 text-white border-red-500`;
        }
    }

    document.getElementById('sessionForm').addEventListener('submit', function(e) {
        e.preventDefault();
        const formData = new FormData(this);
        const btn = this.querySelector('.btn-start-session');
        btn.disabled = true;
        btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Validation...';

        let attendances = [];
        document.querySelectorAll('#studentsTableBody tr[id^="student-row-"]').forEach(row => {
            attendances.push({
                student_id: row.id.replace('student-row-', ''),
                status: row.getAttribute('data-status') || 'absent'
            });
        });
        
        fetch('{{ route("professor.session.create") }}', {
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content, 'Accept': 'application/json' },
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Démarrage...';
                return fetch(`/professor/session/${data.session.id}/start`, {
                    method: 'POST',
                    headers: { 
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content, 
                        'Accept': 'application/json', 
                        'Content-Type': 'application/json' 
                    },
                    body: JSON.stringify({ attendances: attendances })
                })
                .then(response => response.json())
                .then(startData => {
                    if (startData.success) {
                        btn.innerHTML = '<i class="fas fa-check"></i> Séance validée !';
                        setTimeout(() => window.location.href = '{{ route("professor.sessions") }}', 800);
                    } else {
                        alert(startData.error || 'Erreur.');
                        btn.disabled = false; btn.innerHTML = '<i class="fas fa-check"></i> Valider';
                    }
                });
            } else {
                alert(data.message || 'Vérifiez le formulaire');
                btn.disabled = false; btn.innerHTML = '<i class="fas fa-check"></i> Valider';
            }
        })
        .catch(error => {
            alert('Une erreur est survenue.');
            btn.disabled = false; btn.innerHTML = '<i class="fas fa-check"></i> Valider';
        });
    });

    function markAttendance(sessionId, studentId, status) {
        fetch(`/professor/session/${sessionId}/attendance`, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content, 'Accept': 'application/json' },
            body: JSON.stringify({ student_id: studentId, status: status })
        }).then(() => window.location.reload());
    }

    function endActiveSession(sessionId) {
        if (!confirm('Terminer cette séance ?')) return;
        fetch(`/professor/session/${sessionId}/end`, {
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content, 'Accept': 'application/json' }
        }).then(() => window.location.reload());
    }

    function selectCampus(btn, campus) {
        document.querySelectorAll('.campus-btn').forEach(b => {
            b.classList.remove('active', 'bg-emerald-600', 'text-white');
            b.classList.add('bg-gray-200', 'text-gray-700');
        });
        btn.classList.remove('bg-gray-200', 'text-gray-700');
        btn.classList.add('active', 'bg-emerald-600', 'text-white');
        document.getElementById('campusInput').value = campus;
        filterRoomsByCampus(campus);
    }

    function filterRoomsByCampus(campus) {
        const select = document.getElementById('roomSelect');
        if (!select) return;
        let hasVisibleSelection = false;
        Array.from(select.options).forEach(option => {
            if (!option.value) return;
            const matches = option.dataset.campus === campus;
            option.hidden = !matches;
            if (matches && option.selected) hasVisibleSelection = true;
        });
        if (!hasVisibleSelection) select.value = '';
    }

    filterRoomsByCampus(document.getElementById('campusInput').value);
    document.querySelector('input[name="date"]').valueAsDate = new Date();
</script>
@endsection