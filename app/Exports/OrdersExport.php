<?php

namespace App\Exports;

use App\Models\Order;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithChunkReading;
use App\Models\User;

class OrdersExport implements FromCollection, WithHeadings, WithChunkReading
{
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        $results = DB::table('orders_users')
            ->join('orders', 'orders.id', '=', 'orders_users.order')
            ->select(
                DB::raw("CONCAT(orders_users.name, ' ', orders_users.surname) as name"),
                'orders_users.email',
                'orders_users.phone',
                DB::raw('ROUND(SUM(orders.amount), 2) as total_amount')
            )
            ->groupBy('orders_users.email', 'orders_users.name', 'orders_users.phone')
            ->get();

        return $results;
        /*$orders = Order::has('orderUser')->get();

        $orders->groupBy(function(Order $order) {
            return $order->orderUser->email;
        });

        dd($orders);

        $rows = [];

        foreach ($orders as $email => $userOrders) {
            $user = $userOrders->first()->orderUser;
            $total = $userOrders->sum('total');
            $rows[$email] = [
                'name'         => "{$user->name} {$user->surname}",
                'email'        => $user->email,
                'phone'        => $user->phone,
                'total_amount' => number_format($total, 2),
            ];
        }

        return collect($rows);*/
    }

    public function headings(): array
    {
        return [
            'Name',
            'Email',
            'Phone',
            'Total Orders Value'
        ];
    }

    public function chunkSize(): int
    {
        return 1000;
    }
}
