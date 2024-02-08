<?php

namespace Database\Seeders;

use App\Models\Info;
use Illuminate\Database\Seeder;

class InfosNameSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $info = Info::find(1);
        $info->name = "Защо MaxAuto24";
        $info->save();

        $info = Info::find(2);
        $info->name = "За нас MaxAuto24";
        $info->save();

        $info = Info::find(3);
        $info->name = "Нашата мисия";
        $info->save();

        $info = Info::find(4);
        $info->name = "Нашият екип";
        $info->save();

        $info = Info::find(5);
        $info->name = "Дистрибуция";
        $info->save();

        $info = Info::find(6);
        $info->name = "Магазини";
        $info->save();

        $info = Info::find(7);
        $info->name = "Партньорство";
        $info->save();

        $info = Info::find(8);
        $info->name = "Общи условия";
        $info->save();

        $info = Info::find(9);
        $info->name = "Бисквитки";
        $info->save();

        $info = Info::find(10);
        $info->name = "Политика на ползване";
        $info->save();

        $info = Info::find(11);
        $info->name = "Плащания";
        $info->save();

        $info = Info::find(12);
        $info->name = "Чрез кредитна или дебитна карта";
        $info->save();

        $info = Info::find(13);
        $info->name = "Наложен платеж";
        $info->save();

        $info = Info::find(14);
        $info->name = "Банков превод";
        $info->save();

        $info = Info::find(15);
        $info->name = "Чрез Paypal";
        $info->save();

        $info = Info::find(16);
        $info->name = "Чрез EasyPay";
        $info->save();

        $info = Info::find(17);
        $info->name = "Доставки";
        $info->save();

        $info = Info::find(18);
        $info->name = "Гаранции";
        $info->save();

        $info = Info::find(19);
        $info->name = "Отказ";
        $info->save();

        $info = Info::find(20);
        $info->name = "Замяна";
        $info->save();

        $info = Info::find(21);
        $info->name = "Бисквитки";
        $info->save();

        $info = Info::find(22);
        $info->name = "Общи условия B2B";
        $info->save();
    }
}
