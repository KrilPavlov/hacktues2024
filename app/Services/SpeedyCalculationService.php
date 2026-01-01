<?php


namespace App\Services;


class SpeedyCalculationService
{
    public function calculateAdditionalDeliveryPrice($weight)
    {
        $additionalPrice = 0;

        if ($weight <= 3) {
            $additionalPrice = 0.53;        // EUR (1.03 / 1.95583)
        } else if ($weight <= 6) {
            $additionalPrice = 1.52;        // EUR (2.97 / 1.95583)
        } else if ($weight <= 10) {
            $additionalPrice = 1.52;        // EUR (2.97 / 1.95583)
        } else if ($weight <= 20) {
            $additionalPrice = 3.51;        // EUR (6.86 / 1.95583)
        } else if ($weight > 20) {
            $additionalPrice = 5.00;        // EUR (9.78 / 1.95583)
        }

        return $additionalPrice;
    }
}
