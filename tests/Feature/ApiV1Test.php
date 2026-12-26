<?php

namespace Tests\Feature;

use App\Enums\EmploymentType;
use App\Enums\OpportunityStatus;
use App\Enums\UserRole;
use App\Enums\WorkMode;
use App\Models\Company;
use App\Models\Opportunity;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ApiV1Test extends TestCase
{
    use RefreshDatabase;

    public function test_login_returns_token_and_hides_sensitive_fields_and_invalid_returns_401(): void
    {
        $user = User::create([
            'name' => 'Demo Candidate',
            'email' => 'cand@api.test',
            'password' => 'Password123!',
        ]);
        $user->forceFill(['role' => UserRole::Candidate, 'is_active' => true])->save();

        $this->postJson('/api/v1/auth/login', [
            'email' => 'cand@api.test',
            'password' => 'wrong-password',
        ])->assertUnauthorized();

        $response = $this->postJson('/api/v1/auth/login', [
            'email' => 'cand@api.test',
            'password' => 'Password123!',
        ])
            ->assertOk()
            ->assertJsonStructure(['token', 'token_type', 'user' => ['id', 'name', 'email', 'role', 'is_active']])
            ->assertJsonMissingPath('user.password')
            ->assertJsonMissingPath('user.remember_token');

        $token = $response->json('token');

        $this->withHeader('Authorization', "Bearer {$token}")
            ->postJson('/api/v1/auth/logout')
            ->assertOk();
    }

    public function test_unauthenticated_request_returns_401_and_missing_opportunity_returns_404(): void
    {
        $this->getJson('/api/v1/opportunities')->assertUnauthorized();

        $user = User::create([
            'name' => 'Reader',
            'email' => 'reader@api.test',
            'password' => 'Password123!',
        ]);
        $user->forceFill(['role' => UserRole::Candidate, 'is_active' => true])->save();

        $this->actingAs($user, 'sanctum')
            ->getJson('/api/v1/opportunities/999999')
            ->assertNotFound();
    }

    public function test_candidate_apply_returns_201_then_duplicate_apply_returns_409(): void
    {
        $employer = User::create([
            'name' => 'Employer',
            'email' => 'emp@api.test',
            'password' => 'Password123!',
        ]);
        $employer->forceFill(['role' => UserRole::Employer, 'is_active' => true])->save();

        $candidate = User::create([
            'name' => 'Candidate',
            'email' => 'cand2@api.test',
            'password' => 'Password123!',
        ]);
        $candidate->forceFill(['role' => UserRole::Candidate, 'is_active' => true])->save();

        $company = Company::create([
            'owner_user_id' => $employer->id,
            'name' => 'Acme Lab',
            'slug' => 'acme-lab',
            'is_verified' => true,
        ]);

        $opp = Opportunity::create([
            'company_id' => $company->id,
            'title' => 'Junior Laravel Dev',
            'slug' => 'junior-laravel-dev',
            'description' => 'Build REST APIs with Laravel.',
            'employment_type' => EmploymentType::Internship,
            'work_mode' => WorkMode::Remote,
            'status' => OpportunityStatus::Active,
            'published_at' => now(),
        ]);

        $this->actingAs($candidate, 'sanctum')
            ->postJson("/api/v1/opportunities/{$opp->id}/apply", ['cover_note' => 'First apply'])
            ->assertCreated()
            ->assertJsonPath('data.status', 'submitted');

        $this->actingAs($candidate, 'sanctum')
            ->postJson("/api/v1/opportunities/{$opp->id}/apply", ['cover_note' => 'Duplicate apply'])
            ->assertStatus(409);

        $this->actingAs($candidate, 'sanctum')
            ->getJson('/api/v1/applications')
            ->assertOk()
            ->assertJsonCount(1, 'data');

        $this->actingAs($employer, 'sanctum')
            ->postJson("/api/v1/opportunities/{$opp->id}/apply", [])
            ->assertForbidden();
    }

    public function test_opportunity_crud_enforces_validation_422_and_policy_403(): void
    {
        $employerA = User::create([
            'name' => 'Emp A',
            'email' => 'empa@api.test',
            'password' => 'Password123!',
        ]);
        $employerA->forceFill(['role' => UserRole::Employer, 'is_active' => true])->save();

        $employerB = User::create([
            'name' => 'Emp B',
            'email' => 'empb@api.test',
            'password' => 'Password123!',
        ]);
        $employerB->forceFill(['role' => UserRole::Employer, 'is_active' => true])->save();

        $companyA = Company::create([
            'owner_user_id' => $employerA->id,
            'name' => 'Company A',
            'slug' => 'company-a',
            'is_verified' => true,
        ]);

        $this->actingAs($employerA, 'sanctum')
            ->postJson('/api/v1/opportunities', [])
            ->assertStatus(422);

        $created = $this->actingAs($employerA, 'sanctum')
            ->postJson('/api/v1/opportunities', [
                'company_id' => $companyA->id,
                'title' => 'Vue 3 Frontend Intern',
                'description' => 'Work with Vue 3 and Inertia.js.',
                'employment_type' => 'internship',
                'work_mode' => 'remote',
                'status' => 'active',
            ])
            ->assertCreated();

        $oppId = $created->json('data.id');

        $this->actingAs($employerB, 'sanctum')
            ->putJson("/api/v1/opportunities/{$oppId}", ['title' => 'Hijacked'])
            ->assertForbidden();

        $this->actingAs($employerA, 'sanctum')
            ->deleteJson("/api/v1/opportunities/{$oppId}")
            ->assertNoContent();
    }
}