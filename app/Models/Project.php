<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Project extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'image',
        'start_date',
        'end_date',
        'timeline',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date'   => 'date',
    ];

    // A project can have many assigned employees
    public function users()
    {
        return $this->belongsToMany(User::class)
                    ->withPivot('remark')
                    ->withTimestamps();
    }

    // A project has many chat messages
    public function messages()
    {
        return $this->hasMany(Message::class);
    }

    // Calculate timeline automatically before creating/updating
    protected static function booted(): void
    {
        static::saving(function (Project $project) {
            if ($project->start_date && $project->end_date) {
                $project->timeline = $project->start_date->diffInDays($project->end_date);
            }
        });
    }
}
