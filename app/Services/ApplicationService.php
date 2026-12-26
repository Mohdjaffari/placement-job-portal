<?php

namespace App\Services;

use App\Enums\ApplicationStatus;
use App\Models\Application;
use App\Models\ApplicationStatusHistory;
use App\Models\Opportunity;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpKernel\Exception\ConflictHttpException;

class ApplicationService
{
    public function apply(Opportunity $opportunity, User $candidate, array $validated): Application
    {
        $exists = Application::query()
            ->where('opportunity_id', $opportunity->id)
            ->where('candidate_id', $candidate->id)
            ->exists();

        if ($exists) {
            throw new ConflictHttpException('You have already applied to this opportunity.');
        }

        try {
            return DB::transaction(function () use ($opportunity, $candidate, $validated) {
                $application = Application::create([
                    'opportunity_id' => $opportunity->id,
                    'candidate_id' => $candidate->id,
                    'status' => ApplicationStatus::Submitted,
                    'cover_note' => $validated['cover_note'] ?? null,
                    'applied_at' => now(),
                ]);

                ApplicationStatusHistory::create([
                    'application_id' => $application->id,
                    'from_status' => null,
                    'to_status' => ApplicationStatus::Submitted,
                    'changed_by' => $candidate->id,
                    'note' => 'Application submitted via API v1.',
                    'created_at' => now(),
                ]);

                return $application->load(['opportunity.company', 'candidate']);
            });
        } catch (QueryException $e) {
            if ($e->getCode() === '23000') {
                throw new ConflictHttpException('You have already applied to this opportunity.');
            }

            throw $e;
        }
    }
}