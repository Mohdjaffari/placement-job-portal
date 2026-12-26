<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class OpportunityResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'company_id' => $this->company_id,
            'title' => $this->title,
            'slug' => $this->slug,
            'description' => $this->description,
            'employment_type' => $this->employment_type?->value ?? $this->employment_type,
            'work_mode' => $this->work_mode?->value ?? $this->work_mode,
            'city' => $this->city,
            'salary_min' => $this->salary_min,
            'salary_max' => $this->salary_max,
            'status' => $this->status?->value ?? $this->status,
            'deadline_at' => $this->deadline_at?->toIso8601String(),
            'published_at' => $this->published_at?->toIso8601String(),
            'company' => CompanyResource::make($this->whenLoaded('company')),
            'skills' => SkillResource::collection($this->whenLoaded('skills')),
        ];
    }
}