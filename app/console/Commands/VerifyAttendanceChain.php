<?php

namespace App\Console\Commands;

use App\Models\Attendance;
use Illuminate\Console\Command;

class VerifyAttendanceChain extends Command
{
    protected $signature = 'attendance:verify-chain';
    protected $description = 'Vérifie l\'intégrité de la chaîne de hash des présences (détecte les modifications directes en base)';

    public function handle(): int
    {
        $this->info('🔗 Vérification de la chaîne de présences...');
        $this->newLine();

        $report = Attendance::verifyChain();

        if ($report['total_checked'] === 0) {
            $this->warn('Aucun enregistrement à vérifier pour le moment.');
            return self::SUCCESS;
        }

        foreach ($report['anomalies'] as $anomaly) {
            $this->error(
                "❌ Présence #{$anomaly['attendance_id']} (étudiant #{$anomaly['student_id']}, séance #{$anomaly['session_id']}) : "
                . implode(' + ', $anomaly['issues'])
            );
        }

        $this->newLine();

        if ($report['is_valid']) {
            $this->info("✅ Chaîne intègre — {$report['total_checked']} présences vérifiées, aucune anomalie détectée.");
            return self::SUCCESS;
        }

        $count = count($report['anomalies']);
        $this->error("⚠️  {$count} anomalie(s) détectée(s) sur {$report['total_checked']} présences vérifiées.");
        return self::FAILURE;
    }
}