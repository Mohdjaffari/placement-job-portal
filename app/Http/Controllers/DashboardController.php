<?php

namespace App\Http\Controllers;

use App\Enums\ApplicationStatus;
use App\Enums\OpportunityStatus;
use App\Models\Application;
use App\Models\ApplicationStatusHistory;
use App\Models\CandidateProfile;
use App\Models\Company;
use App\Models\Opportunity;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    public function __invoke(Request $request): Response
    {
        $user = $request->user();

        if ($user->isEmployer()) {
            return Inertia::render('Dashboard', [
                'role' => 'employer',
                'employerStats' => $this->employerStats($user->id),
            ]);
        }

        if ($user->isAdmin()) {
            return Inertia::render('Dashboard', [
                'role' => 'admin',
                'employerStats' => null,
                'candidateStats' => null,
                'adminStats' => [
                    'companiesCount' => Company::count(),
                    'activeOpportunities' => Opportunity::active()->count(),
                    'totalApplications' => Application::count(),
                ],
            ]);
        }

        return Inertia::render('Dashboard', [
            'role' => 'candidate',
            'candidateStats' => $this->candidateStats($user->id),
        ]);
    }

    private function candidateStats(int $userId): array
    {
        $profile = CandidateProfile::query()
            ->withCount('skills')
            ->where('user_id', $userId)
            ->first();

        $completedFields = 0;
        $totalFields = 6;
        if ($profile) {
            if (filled($profile->headline)) $completedFields++;
            if (filled($profile->city)) $completedFields++;
            if (filled($profile->education)) $completedFields++;
            if (filled($profile->experience_summary)) $completedFields++;
            if (filled($profile->portfolio_url)) $completedFields++;
            if ($profile->skills_count > 0) $completedFields++;
        }

        $statusCounts = Application::query()
            ->where('candidate_id', $userId)
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $timeline = ApplicationStatusHistory::query()
            ->with(['application.opportunity:id,title,company_id', 'application.opportunity.company:id,name'])
            ->whereHas('application', fn ($q) => $q->where('candidate_id', $userId))
            ->latest('created_at')
            ->limit(6)
            ->get()
            ->map(fn (ApplicationStatusHistory $history) => [
                'id' => $history->id,
                'opportunity_title' => $history->application?->opportunity?->title ?? 'Opportunity',
                'company_name' => $history->application?->opportunity?->company?->name ?? 'Company',
                'from_status' => $history->from_status?->value,
                'to_status' => $history->to_status?->value ?? (string) $history->to_status,
                'note' => $history->note,
                'created_at' => $history->created_at?->toIso8601String(),
            ])
            ->values();

        return [
            'profileCompleteness' => (int) round(($completedFields / $totalFields) * 100),
            'completedFields' => $completedFields,
            'totalFields' => $totalFields,
            'activeOpportunitiesCount' => Opportunity::active()->count(),
            'applicationsByStatus' => [
                'total' => (int) $statusCounts->sum(),
                'submitted' => (int) ($statusCounts[ApplicationStatus::Submitted->value] ?? 0),
                'shortlisted' => (int) ($statusCounts[ApplicationStatus::Shortlisted->value] ?? 0),
                'interview' => (int) ($statusCounts[ApplicationStatus::Interview->value] ?? 0),
                'hired' => (int) ($statusCounts[ApplicationStatus::Hired->value] ?? 0),
                'rejected' => (int) ($statusCounts[ApplicationStatus::Rejected->value] ?? 0),
            ],
            'recentTimeline' => $timeline,
        ];
    }

    private function employerStats(int $userId): array
    {
        $companyIds = Company::query()
            ->where('owner_user_id', $userId)
            ->pluck('id');

        $jobCounts = Opportunity::query()
            ->whereIn('company_id', $companyIds)
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $appCounts = Application::query()
            ->whereHas('opportunity', fn ($q) => $q->whereIn('company_id', $companyIds))
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $recentOpportunities = Opportunity::query()
            ->whereIn('company_id', $companyIds)
            ->withCount('applications')
            ->latest('updated_at')
            ->limit(5)
            ->get(['id', 'title', 'status', 'work_mode', 'city', 'published_at'])
            ->map(fn (Opportunity $opp) => [
                'id' => $opp->id,
                'title' => $opp->title,
                'status' => $opp->status?->value ?? (string) $opp->status,
                'work_mode' => $opp->work_mode?->value ?? (string) $opp->work_mode,
                'city' => $opp->city,
                'applications_count' => (int) $opp->applications_count,
                'published_at' => $opp->published_at?->toIso8601String(),
            ])
            ->values();

        return [
            'hasCompany' => $companyIds->isNotEmpty(),
            'primaryCompanyId' => $companyIds->first(),
            'publishedJobs' => (int) ($jobCounts[OpportunityStatus::Active->value] ?? 0),
            'pendingJobs' => (int) (
                ($jobCounts[OpportunityStatus::Draft->value] ?? 0)
                + ($jobCounts[OpportunityStatus::Paused->value] ?? 0)
            ),
            'closedJobs' => (int) ($jobCounts[OpportunityStatus::Closed->value] ?? 0),
            'funnel' => [
                'total' => (int) $appCounts->sum(),
                'submitted' => (int) ($appCounts[ApplicationStatus::Submitted->value] ?? 0),
                'shortlisted' => (int) ($appCounts[ApplicationStatus::Shortlisted->value] ?? 0),
                'interview' => (int) ($appCounts[ApplicationStatus::Interview->value] ?? 0),
                'hired' => (int) ($appCounts[ApplicationStatus::Hired->value] ?? 0),
                'rejected' => (int) ($appCounts[ApplicationStatus::Rejected->value] ?? 0),
            ],
            'recentOpportunities' => $recentOpportunities,
        ];
    }
}