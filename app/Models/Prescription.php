<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Prescription extends Model
{
    protected $fillable = [
        'patient_id',
        'doctor_id',
        'medication',
        'dosage',
        'frequency',
        'duration',
        'instructions',
        'refills_remaining',
        'price',
        'status',
        'prescribed_date',
        'end_date',
    ];

    protected $casts = [
        'prescribed_date' => 'date',
        'end_date' => 'date',
        'price' => 'decimal:2',
    ];

    public function patient(): BelongsTo
    {
        return $this->belongsTo(User::class, 'patient_id');
    }

    public function doctor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'doctor_id');
    }
}
