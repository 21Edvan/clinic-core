<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Service extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'default_price',
        'active',
    ];

    protected function casts(): array
    {
        return [
            'default_price' => 'decimal:2',
            'active' => 'boolean',
        ];
    }

    public function consultations(): BelongsToMany
    {
        return $this
            ->belongsToMany(Consultation::class)
            ->withPivot([
                'quantity',
                'unit_price',
            ])
            ->withTimestamps();
    }
}