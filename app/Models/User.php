<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'profile_photo',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // Nilai role yang dipakai di seluruh aplikasi
    public const ROLE_ADMIN = 'admin';
    public const ROLE_COUNSELOR = 'counselor';
    public const ROLE_STAFF = 'staff';
    public const ROLE_OSIS = 'osis';

    public function hasRole(string ...$roles): bool
    {
        return in_array($this->role, $roles, true);
    }

    public function violationsRecorded()
    {
        return $this->hasMany(Violation::class, 'recorded_by');
    }

    public function osisReports()
    {
        return $this->hasMany(OsisReport::class, 'reported_by');
    }

    public function getRoleLabelAttribute(): string
    {
        return match ($this->role) {
            self::ROLE_ADMIN => 'Admin',
            self::ROLE_COUNSELOR => 'Guru BK',
            self::ROLE_STAFF => 'Staf Sekolah',
            self::ROLE_OSIS => 'OSIS Kedisiplinan',
            default => '-',
        };
    }
}
