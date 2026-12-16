<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Insight extends Model
{
    public const CATEGORIES = [
        'Accountancy Automation',
        'Workflow Optimisation',
        'Practice Management',
        'Business Productivity',
        'Client Onboarding',
        'Administrative Efficiency',
    ];

    protected $fillable = [
        'slug',
        'category',
        'title',
        'excerpt',
        'sections',
        'published_at',
        'is_published',
    ];

    protected function casts(): array
    {
        return [
            'sections' => 'array',
            'published_at' => 'date',
            'is_published' => 'boolean',
        ];
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true);
    }
}
