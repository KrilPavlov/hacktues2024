<?php

namespace App\Http\Resources\Couriers;

use Illuminate\Http\Resources\Json\JsonResource;

class SpeedySiteResource extends JsonResource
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
            'text' => $this['name'] . ' - ' . $this['postCode'],
            'region' => $this['region'],
            'post_code' => $this['postCode']
        ];
    }
}
