<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasFactory, HasApiTokens, Notifiable;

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
        'badge_id',
        'qr_code',
        'is_active',
        'last_login',
        'permissions',
        'page_access',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
        'qr_code',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'is_active' => 'boolean',
        'last_login' => 'datetime',
        'permissions' => 'array',
        'page_access' => 'array',
    ];

    /**
     * Get the orders associated with the user.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function orders()
    {
        return $this->hasMany(Order::class, 'agent_id');
    }

    /**
     * Get the time tracking records associated with the user.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function timeTracking()
    {
        return $this->hasMany(AgentTimeTracking::class, 'agent_id');
    }

    /**
     * Find the user for passport authentication.
     *
     * @param string $identifier
     * @return \Illuminate\Database\Eloquent\Model|null
     */
    public function findForPassport($identifier)
    {
        return $this->where('email', $identifier)
            ->orWhere('badge_id', $identifier)
            ->orWhere('qr_code', $identifier)
            ->first();
    }
}
