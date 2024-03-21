<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;

class PermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $role = new Permission;
        $role->alias = "shop";
        $role->name = "Shop moderator";
        $role->save();

        $role = new Permission;
        $role->alias = "marketing";
        $role->name = "Marketing moderator";
        $role->save();

        $role = new Permission;
        $role->alias = "content";
        $role->name = "Content moderator";
        $role->save();

        $role = new Permission;
        $role->alias = "user";
        $role->name = "User moderator";
        $role->save();

        $admins = User::where('admin', 1)->get();
        $permissions = Permission::all();
        foreach($admins as $admin){
            foreach($permissions as $permission){
                $admin->permissions()->attach($permission->id);
            }
        }
    }
}
