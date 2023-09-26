<?php

namespace App\Http\Resources\Couriers;

use Illuminate\Http\Resources\Json\JsonResource;

class EcontCityResource extends JsonResource
{
    /**
     * The "data" wrapper that should be applied.
     *
     * @var string
     */
    public static $wrap = 'items';

    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array|\Illuminate\Contracts\Support\Arrayable|\JsonSerializable
     */
    public function toArray($request)
    {
        return [
            'id' => $this['id'],
            'text' => $this['name'] . ' - ' . $this['postCode'],
            'city_name' => $this['name'],
            'post_code' => $this['postCode']
        ];
    }
}
