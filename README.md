# Project RED AI (Dariv Platform)

An intelligent, multi-tenant Retrieval-Augmented Generation (RAG) customer support platform powered by Laravel 12 and Google Gemini.

---

## ⚡ Quick Start for New Developers

Follow these steps after cloning the repository:

### 1. Prerequisites
- **PHP 8.2+** (with `pdo_pgsql` or `pdo_sqlite`, `curl`, `mbstring`, `fileinfo`)
- **Composer**
- **Node.js (v18+) & npm**
- **PostgreSQL** database (or Supabase instance / SQLite)

### 2. Install Dependencies
```bash
# Install PHP dependencies
composer install

# Install Frontend dependencies
npm install
```

### 3. Setup Environment File
```bash
# Copy example environment
cp .env.example .env

# Generate app key
php artisan key:generate
```

Open `.env` and configure:
- **Database**: Fill in `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD` (or configure SQLite for offline testing).
- **Gemini API**: Add your `GEMINI_API_KEY` from [Google AI Studio](https://aistudio.google.com/).
- **Email (Optional for dev)**: Add `RESEND_API_KEY` or set `MAIL_MAILER=log`.

### 4. Database Setup & Seeding
```bash
# Run migrations and seed default companies & users
php artisan migrate --seed
```

### 5. Storage Link & Start Development
```bash
# Link storage
php artisan storage:link

# Start Server, Queue Listener, and Vite all together:
composer run dev
```

### 6. Sign In
Visit: `http://127.0.0.1:8000`

---

## 📚 Complete Project Documentation

For a detailed breakdown of models, architecture, workflows, controllers, and database relationships, see **[PROJECT_NOTES.md](PROJECT_NOTES.md)**.
