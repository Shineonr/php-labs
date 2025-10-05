<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class MasterClassDetailsResource extends JsonResource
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
            'id' => $this->id,
            'type' => [
                'id' => $this->type->id,
                'name' => $this->type->name,
                'description' => $this->type->description,
            ],
            'title' => $this->title, 
            'description' => $this->description,
            'date' => $this->date,
            'time' => $this->time_slot,
            'max_participants' => $this->max_participants,
            'price' => $this->price,
        ];
    }
}
