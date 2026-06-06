<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Vehicle extends Model
{
    use HasFactory;

    protected $fillable = ['code', 'name', 'driver_name'];

    public function complaints(): HasMany
    {
        return $this->hasMany(Complaint::class);
    }

    public function getComplaintCountAttribute(): int
    {
        return $this->complaints()->count();
    }

    public function getPublicUrlAttribute(): string
    {
        return url('/reclamation/' . $this->code);
    }
}
