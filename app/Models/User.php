<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'nim',
        'prodi',
        'bio',
        'phone',
        'github_username',
        'linkedin_url',
        'avatar',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    // ============================================
    // RELASI YANG SUDAH ADA
    // ============================================

    public function skills()
    {
        return $this->belongsToMany(Skill::class, 'user_skills')->withTimestamps();
    }

    public function ownedProjects()
    {
        return $this->hasMany(Project::class, 'owner_id');
    }

    public function joinedProjects()
    {
        return $this->belongsToMany(Project::class, 'project_members')
            ->withPivot('status', 'role', 'joined_at', 'contribution', 'commitment_hours')
            ->withTimestamps();
    }

    // ============================================
    // RELASI BARU (UPGRADE)
    // ============================================

    public function portfolios()
    {
        return $this->hasMany(Portfolio::class);
    }

    public function experiences()
    {
        return $this->hasMany(Experience::class)->orderBy('start_date', 'desc');
    }

    public function interests()
    {
        return $this->belongsToMany(Interest::class, 'user_interests')->withTimestamps();
    }

    public function assignedTasks()
    {
        return $this->hasMany(Task::class, 'assigned_to');
    }

    public function createdTasks()
    {
        return $this->hasMany(Task::class, 'assigned_by');
    }

    public function chats()
    {
        return $this->hasMany(Chat::class);
    }

    public function notifications()
    {
        return $this->hasMany(Notification::class)->orderBy('created_at', 'desc');
    }

    public function ratingsGiven()
    {
        return $this->hasMany(Rating::class, 'from_user_id');
    }

    public function ratingsReceived()
    {
        return $this->hasMany(Rating::class, 'to_user_id');
    }

    public function badges()
    {
        return $this->belongsToMany(Badge::class, 'user_badges')
            ->withPivot('awarded_at')
            ->withTimestamps();
    }

    // ============================================
    // HELPER METHODS
    // ============================================

    public function getAverageRatingAttribute()
    {
        return $this->ratingsReceived()->avg('rating') ?? 0;
    }

    public function getCompletedProjectsCountAttribute()
    {
        return $this->joinedProjects()
            ->wherePivot('status', 'accepted')
            ->where('projects.status', 'completed')
            ->count();
    }

    public function getUnreadNotificationsCountAttribute()
    {
        return $this->notifications()->unread()->count();
    }

    public function checkAndAwardBadges()
    {
        $badges = Badge::all();

        foreach ($badges as $badge) {
            if ($this->badges->contains($badge->id)) {
                continue;
            }

            $shouldAward = false;

            switch ($badge->criteria) {
                case 'first_project':
                    $shouldAward = $this->joinedProjects()->count() >= 1;
                    break;

                case 'join_5_projects':
                    $shouldAward = $this->joinedProjects()->count() >= 5;
                    break;

                case 'complete_10_projects':
                    $shouldAward = $this->completed_projects_count >= 10;
                    break;

                case 'perfect_rating':
                    $shouldAward = $this->average_rating >= 4.5 && $this->ratingsReceived()->count() >= 5;
                    break;

                case 'complete_50_tasks':
                    $shouldAward = $this->assignedTasks()->where('status', 'done')->count() >= 50;
                    break;

                case 'send_100_messages':
                    $shouldAward = $this->chats()->count() >= 100;
                    break;
            }

            if ($shouldAward) {
                $this->badges()->attach($badge->id, ['awarded_at' => now()]);

                Notification::createNotification(
                    $this->id,
                    'badge_awarded',
                    'Badge Baru!',
                    "Selamat! Kamu mendapatkan badge: {$badge->name}",
                    route('profile.edit')
                );
            }
        }
    }
}
