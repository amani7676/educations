<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Info extends Model
{
    use HasFactory;

    protected $fillable = ['language_id', 'title', 'description', 'type', 'priority', 'status'];

    public function language()
    {
        return $this->belongsTo(Language::class);
    }


    public function getStatusBadgeColorAttribute(): string
    {
        return match($this->status) {
            'active' => 'success',
            'completion' => 'primary',
            'effort' => 'warning',
            default => 'secondary'
        };
    }

    public function getTypeLabelAttribute(): string
    {
        return $this->type === 'education' ? 'آموزشی' : 'پروژه';
    }
}
