<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ApplicationResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'opportunity_id' => $this->opportunity_id,
            'candidate_id' => $this->candidate_id,
            'status' => $this->status?->value ?? $this->status,
            'cover_note' => $this->cover_note,
            'applied_at' => $this->applied_at?->toIso8601String(),
            'opportunity' => OpportunityResource::make($this->whenLoaded('opportunity')),
            'candidate' => UserResource::make($this->whenLoaded('candidate')),
        ];
    }
}