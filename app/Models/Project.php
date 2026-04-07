<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'owner_id',
        'title',
        'description',
        'deadline',
        'max_members',
        'status', // open, closed, completed
        'category',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'deadline' => 'datetime',
    ];

    /**
     * Relasi: Project dimiliki oleh satu user (owner)
     */
    public function owner()
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    /**
     * Relasi: Project membutuhkan banyak skill
     */
    public function skills()
    {
        return $this->belongsToMany(Skill::class, 'project_skills')
            ->withTimestamps();
    }

    /**
     * Relasi: Project memiliki banyak anggota
     */
    public function members()
    {
        return $this->belongsToMany(User::class, 'project_members')
            ->withPivot('status', 'role')
            ->withTimestamps();
    }

    /**
     * Relasi: Project member requests
     */
    public function projectMembers()
    {
        return $this->hasMany(ProjectMember::class);
    }

    /**
     * Relasi: Project memiliki banyak tugas (Tasks)
     * Ditambahkan untuk mendukung fitur Workspace
     */
    public function tasks()
    {
        return $this->hasMany(Task::class);
    }

    /**
     * Relasi: Project memiliki banyak pesan chat
     * Ditambahkan untuk mendukung fitur Workspace
     */
    public function chats()
    {
        return $this->hasMany(Chat::class);
    }

    /**
     * Get accepted members only
     */
    public function acceptedMembers()
    {
        return $this->members()->wherePivot('status', 'accepted');
    }

    /**
     * Get pending members only
     */
    public function pendingMembers()
    {
        return $this->belongsToMany(User::class, 'project_members')
            ->wherePivot('status', 'pending')
            ->withPivot('role', 'contribution', 'commitment_hours');
    }

    /**
     * Check if project is full
     */
    public function isFull()
    {
        return $this->acceptedMembers()->count() >= $this->max_members;
    }

    /**
     * Calculate skill match percentage with user
     */
    public function calculateMatchPercentage(User $user)
    {
        $projectSkills = $this->skills->pluck('id')->toArray();
        $userSkills = $user->skills->pluck('id')->toArray();

        if (empty($projectSkills)) {
            return 0;
        }

        $matchedSkills = array_intersect($projectSkills, $userSkills);
        return (count($matchedSkills) / count($projectSkills)) * 100;
    }

    /**
     * Method Baru: Cek apakah user adalah owner project
     */
    public function isOwner($userId)
    {
        return $this->owner_id == $userId;
    }

    /**
     * Method Baru: Cek apakah user adalah anggota yang sudah diterima (accepted)
     */
    public function isAcceptedMember($userId)
    {
        return $this->acceptedMembers()->where('users.id', $userId)->exists();
    }
}
