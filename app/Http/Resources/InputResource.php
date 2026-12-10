<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class InputResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'category' => $this->category,
            'unit' => $this->unit,
            'quantity_available' => (float) $this->quantity_available,
            'min_threshold' => (float) $this->min_threshold,
            'is_critical' => $this->isCritical(),
        ];
    }
}
