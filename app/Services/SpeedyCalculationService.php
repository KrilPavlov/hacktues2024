<?php


namespace App\Services;


class SpeedyCalculationService
{
    public function calculateAdditionalDeliveryPrice($weight)
    {
        $additionalPrice = 0;

        if ($weight <= 3) {
            $additionalPrice = 1.03;
        } else if ($weight <= 6) {
            $additionalPrice = 2.97;
        } else if ($weight <= 10) {
            $additionalPrice = 2.97;
        } else if ($weight <= 20) {
            $additionalPrice = 6.86;
        } else if ($weight > 20) {
            $additionalPrice = 9.78;
        }

        return $additionalPrice;
    }
}
