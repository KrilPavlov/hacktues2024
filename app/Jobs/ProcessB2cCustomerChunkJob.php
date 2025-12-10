<?php

namespace App\Jobs;

use App\Models\User;
use Illuminate\Bus\Batchable;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Throwable;

class ProcessB2cCustomerChunkJob implements ShouldQueue
{
    use Batchable, Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;
    public int $timeout = 600;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct(
        public array $customerIds,
        public string $exportFileName
    ) {
        $this->queue = 'exports';
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle(): void
    {
        try {
            $customers = User::whereIn('id', $this->customerIds)
                ->with([
                    'shippings.stateRelation',
                    'shippings.countryRelation',
                    'billings.stateRelation',
                    'billings.countryRelation'
                ])
                ->withCount('orders')
                ->get();

            $csvData = [];

            foreach ($customers as $customer) {
                try {
                    // Проверка дали е B2C клиент
                    if ($customer->isB2b() || $customer->admin) {
                        continue;
                    }

                    // Брой поръчки
                    $ordersCount = $customer->orders_count ?? 0;

                    // Имена
                    $firstName = $customer->name ?? '';
                    $lastName = $customer->surname ?? '';
                    $fullName = trim($firstName . ' ' . $lastName);

                    // Имейл
                    $email = $customer->email ?? '';

                    // Телефон
                    $phone = $customer->phone ?? '';

                    // Адреси - вземаме всички shipping и billing адреси
                    $addresses = [];
                    
                    // Shipping адреси
                    foreach ($customer->shippings as $shipping) {
                        try {
                            $addressParts = [];
                            if (!empty($shipping->address)) {
                                $addressParts[] = $shipping->address;
                            }
                            if (!empty($shipping->city)) {
                                $addressParts[] = $shipping->city;
                            }
                            if (!empty($shipping->zip)) {
                                $addressParts[] = $shipping->zip;
                            }
                            if ($shipping->stateRelation && !empty($shipping->stateRelation->name)) {
                                $addressParts[] = $shipping->stateRelation->name;
                            }
                            if ($shipping->countryRelation && !empty($shipping->countryRelation->name)) {
                                $addressParts[] = $shipping->countryRelation->name;
                            }
                            
                            if (!empty($addressParts)) {
                                $addresses[] = implode(', ', $addressParts);
                            }
                        } catch (Throwable $e) {
                            Log::warning('Грешка при обработка на shipping адрес', [
                                'customer_id' => $customer->id,
                                'shipping_id' => $shipping->id ?? null,
                                'error' => $e->getMessage()
                            ]);
                        }
                    }

                    // Billing адреси
                    foreach ($customer->billings as $billing) {
                        try {
                            $addressParts = [];
                            if (!empty($billing->address)) {
                                $addressParts[] = $billing->address;
                            }
                            if (!empty($billing->city)) {
                                $addressParts[] = $billing->city;
                            }
                            if (!empty($billing->zip)) {
                                $addressParts[] = $billing->zip;
                            }
                            if ($billing->stateRelation && !empty($billing->stateRelation->name)) {
                                $addressParts[] = $billing->stateRelation->name;
                            }
                            if ($billing->countryRelation && !empty($billing->countryRelation->name)) {
                                $addressParts[] = $billing->countryRelation->name;
                            }
                            
                            if (!empty($addressParts)) {
                                $addresses[] = implode(', ', $addressParts);
                            }
                        } catch (Throwable $e) {
                            Log::warning('Грешка при обработка на billing адрес', [
                                'customer_id' => $customer->id,
                                'billing_id' => $billing->id ?? null,
                                'error' => $e->getMessage()
                            ]);
                        }
                    }

                    // Ако няма адреси, добавяме празен стринг
                    $addressesString = !empty($addresses) ? implode('; ', $addresses) : '';

                    // Добавяме данните в CSV
                    $csvData[] = [
                        $email,
                        $phone,
                        $fullName,
                        $addressesString,
                        $ordersCount
                    ];
                } catch (Throwable $e) {
                    Log::error('Грешка при обработка на клиент', [
                        'customer_id' => $customer->id ?? null,
                        'error' => $e->getMessage(),
                        'trace' => $e->getTraceAsString()
                    ]);
                    // Продължаваме с следващия клиент
                    continue;
                }
            }

            // Записваме данните във файл
            if (!empty($csvData)) {
                $this->appendToCsv($csvData);
            }
        } catch (Throwable $e) {
            Log::error('Грешка в ProcessB2cCustomerChunkJob', [
                'customer_ids' => $this->customerIds,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            throw $e;
        }
    }

    /**
     * Append data to CSV file
     */
    private function appendToCsv(array $data): void
    {
        try {
            $filePath = 'exports/' . $this->exportFileName;
            
            // Проверяваме дали файлът съществува
            $exists = Storage::exists($filePath);
            
            $handle = fopen(Storage::path($filePath), 'a');
            
            if ($handle === false) {
                throw new \RuntimeException('Не може да се отвори файл за запис: ' . $filePath);
            }

            // Ако файлът не съществува, добавяме header
            if (!$exists) {
                fputcsv($handle, ['Email', 'Phone', 'Name', 'Addresses', 'Orders Count']);
            }

            // Записваме данните
            foreach ($data as $row) {
                fputcsv($handle, $row);
            }

            fclose($handle);
        } catch (Throwable $e) {
            Log::error('Грешка при запис на CSV файл', [
                'export_file' => $this->exportFileName,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            throw $e;
        }
    }

    /**
     * Handle a job failure.
     *
     * @param  \Throwable  $exception
     * @return void
     */
    public function failed(Throwable $exception): void
    {
        Log::error('ProcessB2cCustomerChunkJob failed', [
            'customer_ids' => $this->customerIds,
            'export_file' => $this->exportFileName,
            'error' => $exception->getMessage(),
            'trace' => $exception->getTraceAsString()
        ]);
    }
}

