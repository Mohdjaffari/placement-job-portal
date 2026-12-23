<?php

namespace Database\Seeders;

use App\Enums\ApplicationStatus;
use App\Enums\EmploymentType;
use App\Enums\OpportunityStatus;
use App\Enums\UserRole;
use App\Enums\WorkMode;
use App\Models\Application;
use App\Models\ApplicationStatusHistory;
use App\Models\CandidateProfile;
use App\Models\Company;
use App\Models\Opportunity;
use App\Models\Skill;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $password = Hash::make('Password123!');

        User::create([
            'name' => 'Demo Admin',
            'email' => 'admin@placement-demo.test',
            'password' => $password,
            'role' => UserRole::Admin,
            'is_active' => true,
            'email_verified_at' => now(),
        ]);

        $employerA = User::create([
            'name' => 'Ayesha Employer',
            'email' => 'employer1@placement-demo.test',
            'password' => $password,
            'role' => UserRole::Employer,
            'is_active' => true,
            'email_verified_at' => now(),
        ]);

        $employerB = User::create([
            'name' => 'Bilal Employer',
            'email' => 'employer2@placement-demo.test',
            'password' => $password,
            'role' => UserRole::Employer,
            'is_active' => true,
            'email_verified_at' => now(),
        ]);

        $candidate = User::create([
            'name' => 'Sara Candidate',
            'email' => 'candidate1@placement-demo.test',
            'password' => $password,
            'role' => UserRole::Candidate,
            'is_active' => true,
            'email_verified_at' => now(),
        ]);

        $skillIds = collect(['PHP', 'Laravel', 'Vue.js', 'MySQL', 'Tailwind CSS'])
            ->map(fn (string $name) => Skill::create([
                'name' => $name,
                'slug' => Str::slug($name),
                'category' => 'Engineering',
            ])->id);

        $profile = CandidateProfile::create([
            'user_id' => $candidate->id,
            'headline' => 'Junior Full-Stack Developer',
            'city' => 'Lahore',
            'experience_years' => 1,
            'education' => 'BS Computer Science',
            'experience_summary' => 'Built Laravel and Vue 3 academic projects.',
            'availability_status' => 'open',
        ]);
        $profile->skills()->attach($skillIds->take(3)->all(), ['proficiency' => 'intermediate']);

        $companyA = Company::create([
            'owner_user_id' => $employerA->id,
            'name' => 'Placement Demo Labs',
            'slug' => 'placement-demo-labs',
            'industry' => 'Software',
            'city' => 'Lahore',
            'is_verified' => true,
        ]);

        Company::create([
            'owner_user_id' => $employerB->id,
            'name' => 'Systems Demo Co',
            'slug' => 'systems-demo-co',
            'industry' => 'IT Services',
            'city' => 'Karachi',
            'is_verified' => true,
        ]);

        $opp = Opportunity::create([
            'company_id' => $companyA->id,
            'title' => 'Full-Stack Web Developer Intern',
            'slug' => 'full-stack-web-developer-intern',
            'description' => 'Work with Laravel 12, Vue 3, Inertia.js, and MySQL.',
            'employment_type' => EmploymentType::Internship,
            'work_mode' => WorkMode::Remote,
            'city' => 'Lahore',
            'salary_min' => 30000,
            'salary_max' => 45000,
            'status' => OpportunityStatus::Active,
            'published_at' => now(),
        ]);
        $opp->skills()->attach($skillIds->take(4)->all(), ['is_required' => true]);

        $application = Application::create([
            'opportunity_id' => $opp->id,
            'candidate_id' => $candidate->id,
            'status' => ApplicationStatus::Submitted,
            'cover_note' => 'Excited to contribute to the Laravel + Vue team.',
            'applied_at' => now(),
        ]);

        ApplicationStatusHistory::create([
            'application_id' => $application->id,
            'from_status' => null,
            'to_status' => ApplicationStatus::Submitted,
            'changed_by' => $candidate->id,
            'note' => 'Initial application submitted.',
            'created_at' => now(),
        ]);
    }
}