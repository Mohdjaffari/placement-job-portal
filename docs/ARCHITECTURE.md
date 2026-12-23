# Placement.pk — Job & Application Tracker Portal (Technical Design Document / RFC)

**Task ID:** PK-FS-W1-02  
**Stack:** Laravel 12, Vue 3, Inertia.js, Tailwind CSS, MySQL / MariaDB  

---

## 1. Requirement Completeness & Scope Split (12 OCMS Modules)

All 12 Opportunity & Candidate Management System (OCMS) modules are mapped across **Candidate**, **Employer**, and **Admin** personas, with explicit **Mandatory** (core MVP) vs. **Stretch** (post-MVP) prioritization.

| # | Module | Persona | User Story | Priority |
|---|---|---|---|---|
| 1 | **Auth & Role Onboarding** | Candidate / Employer / Admin | As a user, I can register, log in, reset my password, and be routed to my role-specific dashboard. | **Mandatory** |
| 2 | **Candidate Profile & CV** | Candidate | As a candidate, I can maintain my bio, education, experience, portfolio links, and upload a CV/resume. | **Mandatory** |
| 3 | **Skills Taxonomy & Tagging** | Candidate / Employer | As a candidate or employer, I can tag profiles and opportunities with standardized skills from a shared taxonomy. | **Mandatory** |
| 4 | **Company Profile & Verification** | Employer / Admin | As an employer, I can create and update my company profile; as an admin, I can verify legitimate companies. | **Mandatory** |
| 5 | **Opportunity Publishing** | Employer | As an employer, I can create, edit, publish, pause, and close job/internship listings with salary/stipend and deadline details. | **Mandatory** |
| 6 | **Opportunity Search & Filtering** | Candidate | As a candidate, I can search and filter open opportunities by keyword, location, work mode, type, and required skills. | **Mandatory** |
| 7 | **Job Application & Duplicate Guard** | Candidate | As a candidate, I can apply once per opportunity with a cover note; duplicate applications to the same opportunity are blocked. | **Mandatory** |
| 8 | **Application Pipeline & Audit History** | Employer / Candidate | As an employer, I can move applications through stages (`submitted` → `shortlisted` → `interview` → `offered` / `rejected`), and every change is logged immutably. | **Mandatory** |
| 9 | **Notifications (In-App & Queued)** | Candidate / Employer | As a user, I receive asynchronous notifications when an application is submitted or its status changes. | **Mandatory** (Core alerts) / **Stretch** (Email digests & preferences) |
| 10 | **Admin Moderation & Audit Logs** | Admin | As an admin, I can suspend users, moderate/unpublish flagged opportunities, and inspect immutable `activity_logs`. | **Mandatory** |
| 11 | **Analytics & Reporting** | Employer / Admin | As an employer or admin, I can view application funnel metrics, conversion rates, and export CSV reports. | **Stretch** (Basic counts Mandatory; charts/CSV Stretch) |
| 12 | **Saved Jobs & Interview Scheduling** | Candidate / Employer | As a candidate, I can bookmark opportunities; as an employer, I can schedule interview slots and trigger external calendar/webhook alerts. | **Stretch** |




---

## 2. Database ERD Normalization & Indexing (3NF)

### 2.1 Why This Schema is in 3NF
- **1NF:** Every column stores atomic values; multi-valued skills are extracted into `skills`, `candidate_skill`, and `opportunity_skill` pivot tables.
- **2NF:** All non-key attributes depend on the full primary key (e.g., pivot tables only hold attributes specific to the `(candidate_id, skill_id)` or `(opportunity_id, skill_id)` pair).
- **3NF:** Transitive dependencies are removed — company metadata lives in `companies` (not `opportunities`), candidate details live in `candidate_profiles` (not `users`), and status transition logs live in `application_status_histories`.

### 2.2 Entity-Relationship Diagram (Mermaid)

```mermaid
erDiagram
    users ||--o| candidate_profiles : has_profile
    users ||--o{ companies : owns
    companies ||--o{ opportunities : posts
    opportunities ||--o{ opportunity_skill : requires
    skills ||--o{ opportunity_skill : tagged_in
    candidate_profiles ||--o{ candidate_skill : possesses
    skills ||--o{ candidate_skill : tagged_for
    opportunities ||--o{ applications : receives
    users ||--o{ applications : submits
    applications ||--o{ application_status_histories : tracks
    users ||--o{ notifications : receives
    users ||--o{ activity_logs : triggers
```

### 2.3 Core Tables, Constraints & Keys (11 Tables)

| Table | Primary Key | Key Columns | Foreign Keys | Unique & Composite Indexes |
|---|---|---|---|---|
| `users` | `id` (BIGINT) | `name`, `email`, `password`, `role` (`candidate`\|`employer`\|`admin`), `is_active`, `email_verified_at`, `timestamps` | — | `UNIQUE(email)`, `INDEX(role, is_active)` |
| `candidate_profiles` | `id` (BIGINT) | `user_id`, `headline`, `city`, `experience_years`, `availability_status` (`open`\|`hired`\|`inactive`), `cv_path`, `portfolio_url`, `timestamps` | `user_id` → `users.id` (CASCADE) | `UNIQUE(user_id)`, `INDEX(availability_status, city, experience_years)` |
| `companies` | `id` (BIGINT) | `owner_user_id`, `name`, `slug`, `industry`, `city`, `website`, `is_verified`, `timestamps` | `owner_user_id` → `users.id` (CASCADE) | `UNIQUE(slug)`, `INDEX(is_verified, city)` |
| `opportunities` | `id` (BIGINT) | `company_id`, `title`, `slug`, `description`, `employment_type` (`full_time`\|`internship`\|`contract`), `work_mode` (`onsite`\|`remote`\|`hybrid`), `city`, `salary_min`, `salary_max`, `status` (`draft`\|`open`\|`paused`\|`closed`), `deadline_at`, `published_at`, `timestamps` | `company_id` → `companies.id` (CASCADE) | `UNIQUE(slug)`, `INDEX(status, employment_type, work_mode, published_at)`, `INDEX(company_id, status)` |
| `skills` | `id` (BIGINT) | `name`, `slug`, `category`, `timestamps` | — | `UNIQUE(slug)`, `UNIQUE(name)` |
| `opportunity_skill` | `(opportunity_id, skill_id)` | `opportunity_id`, `skill_id`, `is_required` (BOOL) | `opportunity_id` → `opportunities.id` (CASCADE), `skill_id` → `skills.id` (CASCADE) | `PRIMARY(opportunity_id, skill_id)`, `INDEX(skill_id, opportunity_id)` |
| `candidate_skill` | `(candidate_id, skill_id)` | `candidate_id` (→ `candidate_profiles.id`), `skill_id`, `proficiency` (`beginner`\|`intermediate`\|`advanced`) | `candidate_id` → `candidate_profiles.id` (CASCADE), `skill_id` → `skills.id` (CASCADE) | `PRIMARY(candidate_id, skill_id)`, `INDEX(skill_id, candidate_id)` |
| `applications` | `id` (BIGINT) | `opportunity_id`, `candidate_id` (→ `users.id`), `status` (`submitted`\|`shortlisted`\|`interview`\|`offered`\|`rejected`\|`withdrawn`), `cover_note`, `cv_snapshot_path`, `applied_at`, `timestamps` | `opportunity_id` → `opportunities.id` (CASCADE), `candidate_id` → `users.id` (CASCADE) | **`UNIQUE(opportunity_id, candidate_id)`** *(DB-level duplicate-apply guard)*, `INDEX(opportunity_id, status, applied_at)`, `INDEX(candidate_id, status)` |
| `application_status_histories` | `id` (BIGINT) | `application_id`, `from_status`, `to_status`, `changed_by` (→ `users.id`), `note`, `created_at` *(immutable — no `updated_at`)* | `application_id` → `applications.id` (CASCADE), `changed_by` → `users.id` (RESTRICT) | `INDEX(application_id, created_at)` |
| `notifications` | `id` (UUID) | `type`, `notifiable_type`, `notifiable_id`, `data` (JSON), `read_at`, `timestamps` | Polymorphic (`notifiable_id` → `users.id`) | `INDEX(notifiable_type, notifiable_id, read_at)` |
| `activity_logs` | `id` (BIGINT) | `actor_id` (→ `users.id`), `action`, `subject_type`, `subject_id`, `metadata` (JSON), `ip_address`, `created_at` *(immutable)* | `actor_id` → `users.id` (SET NULL) | `INDEX(actor_id, created_at)`, `INDEX(subject_type, subject_id)` |

### 2.4 Explicit Indexing Strategy for Core Queries

1. **Duplicate Application Prevention (Race-Condition Safe):**
   - Composite unique constraint `UNIQUE(opportunity_id, candidate_id)` on `applications` guarantees at the MySQL/InnoDB engine level that concurrent double-click/API requests cannot create two applications for the same candidate and opportunity.
2. **Opportunity Filtering Queries (Candidate Discovery):**
   - Composite index `INDEX(status, employment_type, work_mode, published_at)` on `opportunities` follows the **leftmost-prefix rule** (`status = 'open'` first, then optional filters, ordered by `published_at DESC`).
   - Reverse composite index `INDEX(skill_id, opportunity_id)` on `opportunity_skill` speeds up skill-based joins (`WHERE skill_id IN (...)`).
3. **Candidate Search Queries (Employer Talent Search):**
   - Composite index `INDEX(availability_status, city, experience_years)` on `candidate_profiles` optimizes filtering open candidates by city and experience.
   - Reverse composite index `INDEX(skill_id, candidate_id)` on `candidate_skill` accelerates matching candidates by required skills.
4. **Employer Pipeline & Candidate Tracker:**
   - `INDEX(opportunity_id, status, applied_at)` lets employers filter applicants per stage without full-table scans.
   - `INDEX(candidate_id, status)` powers the candidate's "My Applications" dashboard.



   ---

## 3. Architecture & RBAC Clarity

### 3.1 Layered Request Flow & Separation of Concerns

```mermaid
flowchart LR
    Client["Vue 3 Pages & Composables"] --> Web["Inertia Web Routes (web.php)"]
    ClientAPI["API / Mobile Clients"] --> API["Versioned REST API (/api/v1)"]
    Web --> MW["Auth & Role Middleware"]
    API --> MW
    MW --> Req["FormRequest Validation"]
    Req --> Ctrl["Thin Controllers"]
    Ctrl --> Pol["Laravel Policies (RBAC)"]
    Ctrl --> Svc["Service Classes (Transactions)"]
    Svc --> DB["Eloquent Models & MySQL"]
    Svc --> Queue["Queued Jobs (Notifications / Audit)"]
    Web --> InertiaResp["Inertia::render() -> Vue 3 Page"]
    API --> JsonResp["API Resources (JSON)"]
```

1. **Inertia Web Routes (`routes/web.php`):** Serve SSR/SPA-like Vue 3 pages (`resources/js/Pages/`) via `Inertia::render()` using session + CSRF protection, sharing authenticated user and flash state via `HandleInertiaRequests`.
2. **Versioned REST API Routes (`routes/api.php` → `/api/v1/*`):** Stateless JSON endpoints authenticated via Laravel Sanctum, returning consistent `JsonResource` payloads for programmatic clients and async frontend widgets.
3. **FormRequest Validation (`app/Http/Requests/`):** Controllers never validate inline; every payload is validated and sanitized before hitting business logic.
4. **Laravel Policies (`app/Policies/`):** Enforce both role-based access (Candidate / Employer / Admin) and resource ownership (e.g., an Employer can only update opportunities belonging to their own `Company`).
5. **Service Classes (`app/Services/`):** Encapsulate multi-step atomic operations inside `DB::transaction()` — for example, `ApplicationService::submit()` inserts into `applications` (catching unique constraint `23000` errors gracefully), writes the initial `application_status_histories` record, and logs to `activity_logs`.
6. **Queued Jobs (`app/Jobs/`):** Offload email/in-app notification delivery and heavy exports to background workers (`QUEUE_CONNECTION=database` locally, Redis in production) so HTTP responses remain fast.
7. **Vue 3 Frontend (`resources/js/`):** Organized into `Layouts/`, `Pages/` (Candidate, Employer, Admin), reusable `Components/`, and `Composables/` (e.g., `useFilters`, `usePermissions`).

### 3.2 RBAC Permission Matrix

| Resource / Action | Candidate | Employer | Admin |
|---|---|---|---|
| **Own Candidate Profile & CV** (Create / Update) | ✅ Allow | ❌ Deny | ✅ Read / Moderate |
| **Browse Candidate Profiles** | ❌ Deny | ✅ Verified Employers (open profiles) | ✅ Full Access |
| **Company Profile** (Create / Update) | ❌ Deny | ✅ Own Company Only | ✅ Read / Verify / Suspend |
| **Opportunities** (Browse / Search Open) | ✅ Allow | ✅ Allow | ✅ Allow |
| **Opportunities** (Create / Edit / Close) | ❌ Deny | ✅ Own Company Only | ✅ Unpublish / Moderate Any |
| **Apply to Opportunity** | ✅ Allow (1x per job) | ❌ Deny | ❌ Deny |
| **View Applications** | ✅ Own Applications Only | ✅ Own Company's Jobs Only | ✅ All (Audit) |
| **Update Application Status** (`shortlisted`, `interview`, etc.) | ❌ Deny (Withdraw only) | ✅ Own Company's Jobs Only | ✅ Override / Audit |
| **Notifications** (Read / Mark Read) | ✅ Own Only | ✅ Own Only | ✅ Own Only |
| **User Suspension & `activity_logs`** | ❌ Deny | ❌ Deny | ✅ Full Access |




---

## 4. Technical Communication, 6-Week Plan & Risk Mitigation

### 4.1 6-Week Technical Implementation Plan

| Week | Milestone | Key Deliverables |
|---|---|---|
| **Week 1** | **Bootstrap & Architecture RFC** | Local Laravel 12 + Vue 3 + Inertia + MySQL setup, GitHub repo/PR workflow (`main` / `develop`), and complete 3NF ERD + RBAC TDD (`docs/ARCHITECTURE.md`). |
| **Week 2** | **Core Schema, Seeders & Auth/RBAC** | Migrations for all 11 tables with composite/unique indexes, Eloquent models/relationships, `SyntheticOcmsSeeder`, role-based onboarding, and Laravel Policies. |
| **Week 3** | **Employer & Opportunity Management** | Company profile + Admin verification flow, Opportunity CRUD + lifecycle (`draft` → `open` → `paused` → `closed`), skill tagging, and search/filter endpoints. |
| **Week 4** | **Candidate Profile & Application Pipeline** | Candidate profile + CV upload (`storage/app/private`), duplicate-safe `ApplicationService::submit()`, immutable `application_status_histories`, and Employer Kanban/pipeline view. |
| **Week 5** | **Async Queues, REST API v1 & Admin Panel** | Queued notification jobs, `/api/v1/*` Sanctum endpoints, Admin moderation + `activity_logs` viewer, and Stretch features (saved jobs / analytics counts). |
| **Week 6** | **Testing, CI/CD & Production Polish** | PHPUnit/Pest feature tests (RBAC + duplicate-apply race condition + filters), GitHub Actions CI, query `EXPLAIN` audit, and final deployment readiness. |

### 4.2 Key Technical Risks & Mitigations

| Risk | Impact | Mitigation |
|---|---|---|
| **Duplicate application race condition** (double-click / concurrent API calls) | Corrupts applicant counts & workflow | Enforce `UNIQUE(opportunity_id, candidate_id)` at MySQL level + catch SQLSTATE `23000` in `ApplicationService` to return a clean 409/validation error. |
| **N+1 queries & slow search filtering** | High latency on `/opportunities` & `/candidates` | Use composite indexes (`status, employment_type, work_mode, published_at` & `availability_status, city, experience_years`), eager loading (`with(['company', 'skills'])`), and `EXPLAIN` checks. |
| **Broken authorization / IDOR** (Employer editing another company's job) | Critical data leak | Enforce Laravel Policies on every controller action + write Pest/PHPUnit tests asserting `403 Forbidden` for cross-tenant access. |
| **Slow HTTP requests during notifications** | Poor UX on apply / status update | Dispatch notification & email jobs asynchronously via Laravel Queues (`database` driver locally, Redis in production). |
| **CV upload security** (malicious file execution) | Security vulnerability | Validate MIME/size in `FormRequest` (PDF/DOCX, max 5MB), store outside `public/` (`storage/app/private/cvs`), and serve only via authorized controller download. |

### 4.3 Synthetic Dataset Plan (Zero Real Data Policy)
- **Strict Policy:** No real user passwords, emails, CVs, or production data will ever be committed or seeded.
- **`SyntheticOcmsSeeder` Plan (using Faker + Factories):**
  - **Users:** 1 Admin (`admin@placement-demo.test`), 5 Employers, and 25 Candidates (all using a known dev-only hashed password in local `.env`).
  - **Taxonomy & Profiles:** 20 standardized `skills`, 5 `companies` (4 verified, 1 pending), and 25 `candidate_profiles` with `candidate_skill` links.
  - **Opportunities & Pipeline:** 15 `opportunities` across `open`/`paused`/`closed` states and 40 `applications` with realistic `application_status_histories` transitions.