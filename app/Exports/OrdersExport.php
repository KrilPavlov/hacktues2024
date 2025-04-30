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
        return OrderUser::with('relatedOrder')
            ->get()
            ->groupBy(fn($user) => $user->email)
            ->map(function ($group, $email) {
                $first = $group->first();
                //$ordersCount = $group->count();
                $total = $group->sum(function ($user) {
                    return $user->relatedOrder
                        ? $user->relatedOrder->amount
                        : 0;
                });

                return [
                    'name'         => "{$first->name} {$first->surname}",
                    'email'        => $email,
                    'phone'        => $first->phone,
                    'total_amount' => number_format($total, 2)
                ];
            })
            ->values();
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
