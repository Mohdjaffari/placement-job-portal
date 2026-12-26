# Placement.pk OCMS — REST API v1 Contract (PK-FS-W2-03)

**Base URL:** `{{base_url}}/api/v1` (Local: `http://127.0.0.1:8000/api/v1`)  
**Authentication:** Laravel Sanctum Bearer Token (`Authorization: Bearer {{token}}`)  
**Content Negotiation:** `Accept: application/json`

## 1. Environment Variables (Postman)
| Variable | Example Value | Description |
|---|---|---|
| `base_url` | `http://127.0.0.1:8000` | Local or staging server URL |
| `token` | *(auto-set by Login)* | Sanctum personal access token |
| `opportunity_id` | `1` | Target opportunity ID |
| `company_id` | `1` | Employer's company ID |

Collection file: `docs/postman/ocms-v1.postman_collection.json`

## 2. Endpoints Matrix

| Method | Endpoint | Auth / Policy | Success | Common Errors |
|---|---|---|---|---|
| `POST` | `/api/v1/auth/login` | Public (`throttle:10,1`) | `200 OK` | `401`, `422` |
| `POST` | `/api/v1/auth/logout` | `auth:sanctum` | `200 OK` | `401` |
| `GET` | `/api/v1/opportunities` | `auth:sanctum` | `200 OK` (paginated) | `401` |
| `GET` | `/api/v1/opportunities/{id}` | `auth:sanctum` + `OpportunityPolicy@view` | `200 OK` | `401`, `404` |
| `POST` | `/api/v1/opportunities` | `auth:sanctum` + `OpportunityPolicy@create` + `CompanyPolicy@update` | `201 Created` | `401`, `403`, `422` |
| `PUT` | `/api/v1/opportunities/{id}` | `auth:sanctum` + `OpportunityPolicy@update` | `200 OK` | `401`, `403`, `404`, `422` |
| `DELETE` | `/api/v1/opportunities/{id}` | `auth:sanctum` + `OpportunityPolicy@delete` | `204 No Content` | `401`, `403`, `404` |
| `GET` | `/api/v1/candidate/profile` | `auth:sanctum` + `CandidateProfilePolicy@view` | `200 OK` | `401`, `403` |
| `PUT` | `/api/v1/candidate/profile` | `auth:sanctum` + `CandidateProfilePolicy@update` | `200 OK` | `401`, `403`, `422` |
| `POST` | `/api/v1/opportunities/{id}/apply` | `auth:sanctum` + `ApplicationPolicy@create` | `201 Created` | `401`, `403`, `404`, **`409`**, `422` |
| `GET` | `/api/v1/applications` | `auth:sanctum` (role-scoped) | `200 OK` (paginated) | `401` |

## 3. Security & API Resource Filtering
All responses are shaped exclusively via Laravel `JsonResource` classes (`UserResource`, `SkillResource`, `CompanyResource`, `OpportunityResource`, `CandidateProfileResource`, `ApplicationResource`). No raw Eloquent models are returned; `password`, `remember_token`, and internal filesystem paths (`cv_path`) are excluded.

## 4. Standard Response Envelopes

### Login (`200 OK`)
```json
{
  "token": "1|plainTextSanctumToken...",
  "token_type": "Bearer",
  "user": {
    "id": 4,
    "name": "Sara Candidate",
    "email": "candidate1@placement-demo.test",
    "role": "candidate",
    "is_active": true
  }
}
```

### Duplicate Apply (`409 Conflict`)
```json
{
  "message": "You have already applied to this opportunity."
}
```

### Validation Error (`422 Unprocessable Content`)
```json
{
  "message": "The title field is required. (and 4 more errors)",
  "errors": {
    "title": ["The title field is required."]
  }
}
```

### Authorization Failure (`403 Forbidden`)
```json
{
  "message": "This action is unauthorized."
}
```

## 5. Verification Evidence
- **PHPUnit Feature Suite:** `php artisan test` → **32 passed (98 assertions)** including `ApiV1Test` verifying `200`, `201`, `204`, `401`, `403`, `404`, `409`, and `422`.
- **Postman:** Import `docs/postman/ocms-v1.postman_collection.json`, run `Auth - Login (200)` first to populate `{{token}}`, then run the collection.