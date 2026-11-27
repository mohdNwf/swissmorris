<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\Traits\FileTrait;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Storage;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use FileTrait, HasFactory, HasRoles, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'image',
        'phone',
        'country_code',
        'address',
        'status',
        'alt',
    ];

    protected $fileDirectory = 'users';

    public function fileDirectory(): string
    {
        return $this->fileDirectory;
    }

    public static function fileFields(): array
    {
        return [
            'image',
        ];
    }

    /**
     * Get avatar URL (used by the admin header)
     */
    public function getAvatarAttribute()
    {
        return $this->image && Storage::disk('uploads')->exists($this->image)
            ? Storage::disk('uploads')->url($this->image)
            : null;
    }

    public function getPhotoAttribute()
    {
        return $this->image;
    }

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

    /**
     * The "booted" method of the model.
     */
    protected static function booted(): void
    {
        static::updating(function (User $user) {
            if ($user->isRoot()) {
                $user->role = 'admin';
                $user->status = 1;
            }
        });

        static::deleting(function (User $user) {
            if ($user->isRoot()) {
                throw new \Exception('The Root Super Admin user cannot be deleted.');
            }
        });
    }

    /**
     * Check if the user is the primary Root Super Admin
     */
    public function isRoot(): bool
    {
        return $this->id === 1;
    }

    /**
     * Synchronize user roles safely
     */
    public function syncUserRole(?int $roleId, string $type): void
    {
        if ($type !== 'admin') {
            return;
        }

        if ($this->isRoot()) {
            $this->syncRoles(['administrator']);

            return;
        }

        if ($roleId) {
            $role = \Spatie\Permission\Models\Role::find($roleId);
            if ($role) {
                $this->syncRoles([$role->name]);
            }
        } else {
            $this->syncRoles([]);
        }
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isActive(): bool
    {
        return (int) $this->status === 1;
    }

    /**
     * Scope a query to only include admins.
     */
    public function scopeAdmin($query)
    {
        return $query->where('role', 'admin');
    }
}
