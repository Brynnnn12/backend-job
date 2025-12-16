<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CompanyResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'address' => $this->address,
            'sector' => $this->sector,
            'size' => $this->size,
            'website' => $this->website,
            'logo' => $this->logo ? url('storage/logos/' . $this->logo) : null,
            'about' => $this->about,
            'user' => $this->whenLoaded('user', function () {
                return [
                    'name' => $this->user->name,
                ];
            }),
            'created_at' => $this->created_at,
        ];
    }
}
