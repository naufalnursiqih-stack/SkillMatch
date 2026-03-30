<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Skill extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'category', // Frontend, Backend, Design, etc.
        'description',
    ];

    /**
     * Relasi: Skill dimiliki banyak user
     */
    public function users()
    {
        return $this->belongsToMany(User::class, 'user_skills')
                    ->withTimestamps();
    }

    /**
     * Relasi: Skill dibutuhkan banyak project
     */
    public function projects()
    {
        return $this->belongsToMany(Project::class, 'project_skills')
                    ->withTimestamps();
    }
}
