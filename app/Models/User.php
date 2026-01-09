<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;

use App\Enums\Role;
use BezhanSalleh\FilamentShield\Traits\HasPanelShield;
use Filament\Models\Contracts\FilamentUser;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Models\Role as ModelsRole;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable implements FilamentUser
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable, HasRoles, HasPanelShield;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role'
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function studentDetail(): HasOne
    {
        return $this->hasOne(StudentDetail::class);
    }
    
    public function teacherDetail(): HasOne
    {
        return $this->hasOne(TeacherDetail::class);
    }

    /**
     * Determine if the user can access the Filament panel.
     * This method is required by FilamentUser interface and HasPanelShield trait.
     * Users with admin, teacher, or staff roles can access the panel.
     */
    public function canAccessPanel(\Filament\Panel $panel): bool
    {
        $superAdminName = config('filament-shield.super_admin.name', 'super_admin');
        if ($this->hasRole($superAdminName)) {
            return true;
        }

        return  $this->hasRole('teacher') || $this->hasRole('staff');
    }
    
}
