<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable, SoftDeletes;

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
        'remember_token',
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
    public function permissions()
    {
        return $this->belongsToMany(Permission::class);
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

    public function brandDiscount()
    {
        return $this->belongsToMany(Brand::class, 'brand_user_discount')->withPivot('discount');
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
        return $this->roles->contains('alias', $role) || ($role == 'admin' && $this->admin);
    }

    public function setRole($role)
    {
        if (!$this->hasRole($role)) {
            $role_id = Role::where('alias', $role)->first()->id;
            $this->roles()->attach($role_id);
        }
    }

    public function hasPermission($permission)
    {
        return $this->permissions->contains('alias', $permission);
    }

    public function setPermission($permission)
    {
        if (!$this->hasPermission($permission)) {
            $permision_id = Permission::where('alias', $permission)->first()->id;
            $this->permissions()->attach($permision_id);
        }
    }

    public function removePermission($permission)
    {
        if (!$this->hasPermission($permission)) {
            $permision_id = Permission::where('alias', $permission)->first()->id;
            $this->permissions()->detach($permision_id);
        }
    }

    public function getWarehouse()
    {
        if ($this->operatorRelation) {
            return $this->operatorRelation->warehouse;
        }

        return null;
    }

    public function hasDiscountToSpecificManufacturer($manufacturer_id): float
    {
        if (!$manufacturer_id) {
            return 0;
        }

        $manufacturerDiscount = $this->brandDiscount()
            ->where('brands.id', $manufacturer_id)
            ->first();

        return $manufacturerDiscount?->pivot?->discount ?? 0;
    }

    public function isAdmin()
    {
        return $this->admin;
    }

    // Get the quantity of related operator warehouse
    public function getRelatedWarehouseItemQuantity($item)
    {
        $warehouse_quantity = 0;
        if (!$item) {
            return $warehouse_quantity;
        }
        $user_related_warehouse = $this->operatorRelation;
        if ($user_related_warehouse) {
            $warehouse_quantity = $item->getWarehouseQuantity($user_related_warehouse->warehouse);
        }
        return $warehouse_quantity;
    }
}
