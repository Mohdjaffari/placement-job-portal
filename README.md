# Placement & Job Application Tracker Portal

A full-stack Job & Application Tracker Portal built with Laravel, Vue 3, Inertia.js, Tailwind CSS, and MySQL.

## Prerequisites & Version Matrix

| Tool / Stack | Tested Version | Minimum Required |
|---|---|---|
| PHP | 8.4.29 | 8.3+ |
| Composer | 2.9.1 | 2.x |
| Laravel | 12.x (Breeze + Inertia Vue) | 12.x |
| Node.js | 24.20.0 | 18+ |
| npm | 11.19.0 | 9+ |
| MySQL / MariaDB | MariaDB 10.4.32 | MySQL 8.0+ / MariaDB 10.4+ |

## Local Setup Commands

1. **Clone the repository**
   ```bash
   git clone https://github.com/Mohdjaffari/placement-job-portal.git
   cd placement-job-portal
   ```

2. **Install PHP & JS dependencies**
   ```bash
   composer install
   npm install
   ```

3. **Configure environment**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   Update `.env` with your local MySQL credentials and create the `placement-job-portal` database in MySQL.

4. **Run migrations & build assets**
   ```bash
   php artisan migrate
   npm run build
   ```

5. **Start the local development servers**
   ```bash
   php artisan serve
   npm run dev
   ```

## Security & Synthetic-Data Policy
- Never commit `.env`, `vendor/`, `node_modules/`, or `storage/*.key`.
- Use **only fake/synthetic sample data** for local testing and seeding — never real passwords, API keys, or private user data.