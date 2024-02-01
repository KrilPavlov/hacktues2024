<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class OperatorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $operator = new User;
        $operator->name = "Администратор";
        $operator->surname = "склад Пловдив";
        $operator->email = "admin_plovdiv@weband.bg";
        $operator->phone = "0886105090";
        $operator->operator = 1;
        $operator->admin = 1;
        $operator->wholesale = 1;
        $operator->warehouse = 3;
        $operator->see_vat = 1;
        $operator->password = bcrypt(123456);
        $operator->save();
        $operator->responsible = $operator->id;
        $operator->save();
        DB::table('role_user')->insert([
            'role_id' => 1,
            'user_id' => $operator->id,
        ]);
    }
}
