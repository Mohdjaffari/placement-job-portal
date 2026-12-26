<?php

namespace Tests\Feature;

use App\Enums\EmploymentType;
use App\Enums\OpportunityStatus;
use App\Enums\UserRole;
use App\Enums\WorkMode;
use App\Models\Company;
use App\Models\Opportunity;
use App\Models\Skill;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class BackendCoreTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_registration_rejects_admin_role_and_allows_candidate_or_employer(): void
    {
        $response = $this->post('/register', [
            'name' => 'Malicious User',
            'email' => 'hacker@example.test',
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
            'role' => 'admin',
        ]);

        $response->assertSessionHasErrors('role');
        $this->assertDatabaseMissing('users', ['email' => 'hacker@example.test']);

        $ok = $this->post('/register', [
            'name' => 'Valid Employer',
            'email' => 'emp@example.test',
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
            'role' => 'employer',
        ]);

        $ok->assertRedirect(route('dashboard', absolute: false));
        $this->assertDatabaseHas('users', [
            'email' => 'emp@example.test',
            'role' => UserRole::Employer->value,
        ]);
    }

    public function test_employer_a_gets_403_when_updating_or_deleting_employer_b_opportunity(): void
    {
        $employerA = User::create([
            'name' => 'Employer A',
            'email' => 'empa@example.test',
            'password' => 'Password123!',
            'role' => UserRole::Employer,
        ]);

        $employerB = User::create([
            'name' => 'Employer B',
            'email' => 'empb@example.test',
            'password' => 'Password123!',
            'role' => UserRole::Employer,
        ]);

        $companyB = Company::create([
            'owner_user_id' => $employerB->id,
            'name' => 'Company B',
            'slug' => 'company-b',
            'is_verified' => true,
        ]);

        $oppB = Opportunity::create([
            'company_id' => $companyB->id,
            'title' => 'Backend Engineer',
            'slug' => 'backend-engineer',
            'description' => 'Laravel developer role.',
            'employment_type' => EmploymentType::FullTime,
            'work_mode' => WorkMode::Remote,
            'status' => OpportunityStatus::Active,
            'published_at' => now(),
        ]);

        $this->actingAs($employerA)
            ->putJson("/opportunities/{$oppB->id}", ['title' => 'Hijacked Title'])
            ->assertForbidden();

        $this->actingAs($employerA)
            ->deleteJson("/opportunities/{$oppB->id}")
            ->assertForbidden();
    }

    public function test_candidate_can_update_own_profile_with_skills_and_employer_cannot(): void
    {
        $candidate = User::create([
            'name' => 'Candidate One',
            'email' => 'cand@example.test',
            'password' => 'Password123!',
        ]);
        $candidate->forceFill(['role' => UserRole::Candidate])->save();

        $employer = User::create([
            'name' => 'Employer One',
            'email' => 'emp1@example.test',
            'password' => 'Password123!',
        ]);
        $employer->forceFill(['role' => UserRole::Employer])->save();

        $skill = Skill::create([
            'name' => 'Laravel',
            'slug' => Str::slug('Laravel'),
            'category' => 'Backend',
        ]);

        $this->actingAs($candidate)
            ->putJson('/candidate/profile', [
                'headline' => 'Laravel Intern',
                'city' => 'Lahore',
                'experience_years' => 1,
                'availability_status' => 'open',
                'skill_ids' => [$skill->id],
            ])
            ->assertOk()
            ->assertJsonPath('headline', 'Laravel Intern');

        $this->actingAs($employer)
            ->putJson('/candidate/profile', [
                'experience_years' => 2,
                'availability_status' => 'open',
            ])
            ->assertForbidden();
    }
}