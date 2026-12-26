## Task ID & Scope
- **Task ID:** <!-- e.g., PK-FS-W2-02 -->
- **Scope:** [ ] Mandatory | [ ] Stretch
- **Summary:** <!-- Briefly describe what this PR changes and why -->

## Architecture & Schema Changes
- **Migrations / Indexes:** <!-- List any new/modified tables, FKs, unique or composite indexes -->
- **Models / Policies / Services:** <!-- List key domain classes added or refactored -->

## Environment & Version Verification
- **PHP:** 
- **Laravel:** 
- **Node.js / npm:** 
- **MySQL / MariaDB:** 

## Verification Evidence
- [ ] `composer install` runs cleanly
- [ ] `npm ci` / `npm install` and `npm run build` succeed without errors
- [ ] `php artisan migrate:fresh --seed` runs cleanly on MySQL
- [ ] `php artisan test` passes (paste summary output or screenshot below)

```text
<!-- Paste PHPUnit / Pest test summary here -->
```

## Security & Hygiene Checklist
- [ ] All inputs validated via dedicated `FormRequest` classes (zero `$request->all()`)
- [ ] Role & ownership authorization enforced via Laravel Policies (`Gate::authorize` / `$this->authorize`)
- [ ] No sensitive fields (`role`, `is_active`, `is_verified`) exposed to public mass assignment
- [ ] `.env`, `vendor/`, `node_modules/`, and `storage/*.key` are NOT committed
- [ ] Zero real secrets, passwords, or private data (synthetic/sample data only)