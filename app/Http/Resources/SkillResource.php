<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SkillResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'slug' => $this->slug,
            'category' => $this->category,
            'proficiency' => $this->whenPivotLoaded('candidate_skill', fn () => $this->pivot->proficiency),
            'is_required' => $this->whenPivotLoaded('opportunity_skill', fn () => (bool) $this->pivot->is_required),
        ];
    }
}