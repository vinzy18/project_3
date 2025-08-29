<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;
use LdapRecord\Laravel\Auth\HasLdapUser;
use LdapRecord\Laravel\Auth\LdapAuthenticatable;
use LdapRecord\Laravel\Auth\AuthenticatesWithLdap;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\DB;

class User extends Authenticatable implements LdapAuthenticatable
{
    use HasApiTokens, HasFactory, Notifiable, HasRoles, AuthenticatesWithLdap, HasLdapUser, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'samaccountname',
        'email',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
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

    public function hocs()
    {
        return $this->hasMany(Hoc::class);
    }
    public function assigns()
    {
        return $this->hasMany(Hoc::class, 'assign_to');
    }

    public function isAdmin()
    {
        return Role::where('name', 'Super Admin')->first(); // Assuming there's a 'role' column in your users table.
    }

    protected static function booted()
    {
        static::creating(function ($user) {
            // Assign default role to user
            $defaultRole = Role::where('name', 'User')->first();
            if ($defaultRole) {
                $user->assignRole($defaultRole);
            } else {
                // If the default role doesn't exist, create it
                DB::transaction(function () {
                    Role::create(['name' => 'User']);
                });
                $user->assignRole('User');
            }
        });
    }

    protected $dates = ['deleted_at'];
}