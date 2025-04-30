<?php

namespace App\Exports;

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
        // eager-load orders to avoid N+1
        $users = User::whereHas('orders')->get();

        $rows = [];

        foreach ($users as $user) {
            $total = $user->orders->sum('amount');

            $rows[] = [
                'name'         => "{$user->name} {$user->surname}",
                'email'        => $user->email,
                'phone'        => $user->phone,
                'total_amount' => number_format($total, 2),
            ];
        }

        return collect($rows);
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
