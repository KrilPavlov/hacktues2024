<?php

namespace App\Exports;

use App\Models\Order;
use App\Models\OrderUser;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithChunkReading;
use Illuminate\Support\Collection;

class OrdersExport implements FromCollection, WithHeadings, WithChunkReading
{
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        return OrderUser::select('orders_users.email', 'orders_users.name', 'orders_users.surname', 'orders_users.phone')
            ->selectRaw('SUM(orders.amount) as total_amount')
            ->join('orders', 'orders.id', '=', 'orders_users.order')
            ->groupBy('orders_users.email', 'orders_users.name', 'orders_users.surname', 'orders_users.phone')
            ->orderBy('orders_users.email')
            ->get()
            ->map(function ($user) {
                return [
                    'name' => $user->name . ' ' . $user->surname,
                    'email' => $user->email,
                    'phone' => $user->phone,
                    'total_amount' => number_format($user->total_amount, 2)
                ];
            });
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
