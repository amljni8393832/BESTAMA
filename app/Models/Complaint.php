<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Complaint extends Model
{
    use HasFactory;

    protected $fillable = [
        'reference_number',
        'vehicle_id',
        'full_name',
        'passenger_code',
        'complaint_type',
        'incident_date',
        'incident_time',
        'description',
        'status',
        'internal_note',
        'status_updated_at',
    ];

    protected $casts = [
        'incident_date' => 'date',
        'status_updated_at' => 'datetime',
    ];

    public function vehicle(): BelongsTo
    {
        return $this->belongsTo(Vehicle::class);
    }

    public function getStatusBadgeClassAttribute(): string
    {
        return match ($this->status) {
            'En attente' => 'warning',
            'En cours'   => 'info',
            'Résolu'     => 'success',
            default      => 'secondary',
        };
    }

    public static function getComplaintTypes(): array
    {
        return [
            'Comportement de conducteur',
            'Retard',
            'État de la voiture',
            'Point de ramassage',
            'GPS / Géolocalisation',
        ];
    }

    public static function getStatuses(): array
    {
        return ['En attente', 'En cours', 'Résolu'];
    }
}
