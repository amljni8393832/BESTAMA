<?php

namespace App\Services;

use App\Models\Complaint;
use App\Mail\ComplaintNotification;
use Illuminate\Support\Facades\Mail;

class ComplaintService
{
    public function generateReference(): string
    {
        $date = now()->format('Ymd');
        $random = strtoupper(substr(str_shuffle('ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789'), 0, 6));
        return "REC-{$date}-{$random}";
    }

    public function getEmailForType(string $type): string
    {
        return match ($type) {
            'Point de ramassage'   => env('MAIL_DEPT_RAMASSAGE', 'sewa-cavalo@gmail.com'),
            'GPS / Géolocalisation' => env('MAIL_DEPT_GPS', 'bestama-cavalo@gmail.com'),
            default                => env('MAIL_DEPT_OPERATIONS', 'cavalo-sews@gmail.com'),
        };
    }

    public function sendNotification(Complaint $complaint): void
    {
        $recipient = $this->getEmailForType($complaint->complaint_type);
        Mail::to($recipient)->send(new ComplaintNotification($complaint));
    }

    public function getDashboardStats(): array
    {
        $total = Complaint::count();
        $thisWeek = Complaint::whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()])->count();
        $pending = Complaint::where('status', 'En attente')->count();
        $resolved = Complaint::where('status', 'Résolu')->count();
        $resolutionRate = $total > 0 ? round(($resolved / $total) * 100) : 0;

        $byType = Complaint::selectRaw('complaint_type, COUNT(*) as count')
            ->groupBy('complaint_type')
            ->pluck('count', 'complaint_type')
            ->toArray();

        $recent = Complaint::with('vehicle')
            ->latest()
            ->take(8)
            ->get();

        return compact('total', 'thisWeek', 'pending', 'resolutionRate', 'byType', 'recent');
    }

    public function getChartData(): array
    {
        // Monthly trend (last 6 months)
        $monthly = [];
        for ($i = 5; $i >= 0; $i--) {
            $month = now()->subMonths($i);
            $monthly['labels'][] = $month->format('M Y');
            $monthly['data'][] = Complaint::whereYear('created_at', $month->year)
                ->whereMonth('created_at', $month->month)
                ->count();
        }

        // By type
        $byType = Complaint::selectRaw('complaint_type, COUNT(*) as count')
            ->groupBy('complaint_type')
            ->get();

        // By status
        $byStatus = Complaint::selectRaw('status, COUNT(*) as count')
            ->groupBy('status')
            ->get();

        // Top 5 vehicles
        $topVehicles = Complaint::selectRaw('vehicle_id, COUNT(*) as count')
            ->with('vehicle:id,code,name')
            ->groupBy('vehicle_id')
            ->orderByDesc('count')
            ->take(5)
            ->get();

        return compact('monthly', 'byType', 'byStatus', 'topVehicles');
    }
}
