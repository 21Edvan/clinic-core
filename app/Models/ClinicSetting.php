<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class ClinicSetting extends Model
{
    protected $fillable = [
        'name',
        'short_name',
        'specialty',
        'professional_label',
        'professionals_label',
        'service_label',
        'services_label',
        'logo_path',
        'favicon_path',
        'phone',
        'email',
        'whatsapp',
        'address',
        'currency',
        'timezone',
    ];

    public function getLogoUrlAttribute(): ?string
    {
        return $this->logo_path
            ? Storage::disk('public')->url($this->logo_path)
            : null;
    }

    public function getFaviconUrlAttribute(): ?string
    {
        return $this->favicon_path
            ? Storage::disk('public')->url($this->favicon_path)
            : null;
    }
}