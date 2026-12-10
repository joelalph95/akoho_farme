<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class VaccinationResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'flock_id' => $this->flock_id,
            'vaccine_name' => $this->vaccine_name,
            'due_date' => $this->due_date->toDateString(),
            'status' => $this->displayStatus(),
            'done_at' => $this->done_at?->toDateString(),
            'quantity_used' => $this->quantity_used !== null ? (float) $this->quantity_used : null,
        ];
    }
}
