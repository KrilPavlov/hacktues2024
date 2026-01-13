<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Validator;

class CreateB2bUser extends Command
{
    protected $signature = 'b2b:create-user';

    protected $description = 'Създава нов B2B потребител';

    public function handle()
    {
        $name = 'B2b';
        $surname = 'Weband';
        $email = 'b2bUser@weband.bg';
        $phone = '0888888888';
        $plainPassword = '20weband16';
        $discount = 35;


        $user = new User;
        $user->name = $name;
        $user->surname = $surname;
        $user->email = $email;
        $user->phone = $phone;
        $user->password = md5($email . md5($plainPassword));
        $user->wholesale = 1;
        $user->discount = $discount;
        $user->date = time();
        $user->admin = 0;
        $user->responsible = 1787;
        $user->save();

        $this->info("✓ Успешно създаден B2B потребител!");
        return 0;
    }
}
