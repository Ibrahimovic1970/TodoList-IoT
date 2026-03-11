<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Todo extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'title',
        'category',
        'is_completed',
        'is_bookmarked',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'is_completed' => 'boolean',
        'is_bookmarked' => 'boolean',
    ];

    /**
     * Get category name in Indonesian
     */
    public function getCategoryNameAttribute(): string
    {
        $names = [
            'personal' => 'Pribadi',
            'work' => 'Kerja',
            'urgent' => 'Penting',
        ];
        return $names[$this->category] ?? $this->category;
    }

    /**
     * Get category color
     */
    public function getCategoryColorAttribute(): string
    {
        $colors = [
            'personal' => 'emerald',
            'work' => 'blue',
            'urgent' => 'rose',
        ];
        return $colors[$this->category] ?? 'gray';
    }
}