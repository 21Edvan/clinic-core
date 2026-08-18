<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Consultation extends Model
{
    use HasFactory;

    protected $fillable = [
        'appointment_id',
        'patient_id',
        'professional_id',
        'consultation_date',
        'chief_complaint',
        'clinical_evaluation',
        'diagnosis',
        'indications',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'consultation_date' => 'datetime',
        ];
    }

    public function appointment(): BelongsTo
    {
        return $this->belongsTo(
            Appointment::class
        );
    }

    public function patient(): BelongsTo
    {
        return $this->belongsTo(
            Patient::class
        )->withTrashed();
    }

    public function professional(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'professional_id'
        );
    }

    public function services(): BelongsToMany
    {
        return $this
            ->belongsToMany(Service::class)
            ->withPivot([
                'quantity',
                'unit_price',
            ])
            ->withTimestamps();
    }
}