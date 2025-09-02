<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;

/**
 * App\Models\User
 *
 * @property int $id
 * @property string $name
 * @property string $email
 * @property \Illuminate\Support\Carbon|null $email_verified_at
 * @property string $password
 * @property string|null $remember_token
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 *
 * --- Spatie Permission Helper Methods ---
 * @method bool hasRole(string|array $roles, ?string $guard = null)
 * @method bool hasAnyRole(string|array $roles, ?string $guard = null)
 * @method bool hasAllRoles(array|string $roles, ?string $guard = null)
 * @method bool hasPermissionTo(string $permission, ?string $guardName = null)
 * @method \Illuminate\Database\Eloquent\Relations\MorphToMany roles()
 * @method \Illuminate\Support\Collection getRoleNames()
 * @method $this assignRole(...$roles)
 * @method $this removeRole(string $role)
 * @method $this syncRoles(...$roles)
 */
class User extends Authenticatable
{
    use HasFactory, Notifiable, HasRoles; // ✅ trait dipanggil di sini

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'username',
        'password',
    ];

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];
}
