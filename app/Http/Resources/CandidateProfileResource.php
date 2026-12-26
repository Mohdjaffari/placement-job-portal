<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CandidateProfileResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'user_id' => $this->user_id,
            'headline' => $this->headline,
            'city' => $this->city,
            'experience_years' => (int) $this->experience_years,
            'education' => $this->education,
            'experience_summary' => $this->experience_summary,
            'availability_status' => $this->availability_status,
            'portfolio_url' => $this->portfolio_url,
            'skills' => SkillResource::collection($this->whenLoaded('skills')),
        ];
    }
}