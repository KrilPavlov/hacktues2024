<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [
        'password',
    ];

    /**
     * Indicates if the model should be timestamped.
     *
     * @var bool
     */
    public $timestamps = false;

    // Relations
    public function favoriteItems()
    {
        return $this->belongsToMany(Item::class, 'users_likes', 'user', 'item');
    }

    public function roles()
    {
        return $this->belongsToMany(Role::class);
    }

    public function orders()
    {
        return $this->hasMany(Order::class, 'user');
    }

    public function shippings()
    {
        return $this->hasMany(UserShipping::class, 'user');
    }

    public function billings()
    {
        return $this->hasMany(UserBilling::class, 'user');
    }

    public function operatorRelation()
    {
        return $this->belongsTo(User::class, 'responsible');
    }

    // Helper functions
    public function getFullName()
    {
        return "{$this->name} {$this->surname}";
    }

    public function isB2b()
    {
        if ($this->admin) {
            return false;
        }

        return $this->wholesale;
    }

    //To do have to remove $this->admin from here
    public function hasRole($role)
    {
        return $this->roles->contains('alias', $role) || $this->admin;
    }

    
}
