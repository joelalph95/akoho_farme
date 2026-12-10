<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class FlockResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'code' => $this->code,
            'breed' => $this->breed,
            'purpose' => $this->purpose,
            'status' => $this->status,
            'start_date' => $this->start_date->toDateString(),
            'expected_end_date' => $this->expected_end_date?->toDateString(),
            'age_in_days' => $this->age_in_days,
            'initial_count' => $this->initial_count,
            'current_count' => $this->current_count,
            'mortality_rate' => $this->mortalityRate(),
            'mortality_alert_threshold' => (float) $this->mortality_alert_threshold,
            'building' => $this->whenLoaded('building', fn () => ['id' => $this->building->id, 'name' => $this->building->name]),
            'vaccinations' => VaccinationResource::collection($this->whenLoaded('vaccinations')),
        ];
    }
}
