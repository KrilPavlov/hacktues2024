<?php

namespace App\Http\Resources\Couriers;

use Illuminate\Http\Resources\Json\JsonResource;

class EcontOfficeResource extends JsonResource
{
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
            'code' => $this['code'],
            'name' => $this['name'],
            'text' => $this['name'] . ' - ' . $this['address']['fullAddress'],
            'address' => $this['address']
        ];
    }
}
