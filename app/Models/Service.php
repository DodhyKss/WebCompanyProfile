<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    public const PROFILE_ICONS = ['code' => 'Pengembangan', 'strategy' => 'Strategi', 'layers' => 'Integrasi', 'support' => 'Dukungan'];

    public function profileIcon(): string
    {
        return array_key_exists((string) $this->icon, self::PROFILE_ICONS) ? $this->icon : match ($this->icon) {
            'fas fa-code' => 'code',
            'fas fa-compass' => 'strategy',
            'fas fa-plug' => 'layers',
            'fas fa-life-ring' => 'support',
            default => 'strategy',
        };
    }

    protected $fillable = ['icon', 'title', 'description', 'order', 'is_active'];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}
