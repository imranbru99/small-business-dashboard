# Civicpoint

Manila is where Civicpoint put Small Business Dashboard. The desk covers the sale, the work, the stock, and the staff rota.

![Dashboard of Civicpoint](docs/screenshots/dashboard.svg)

Small Business Dashboard is the local business desk Civicpoint runs in Manila, Philippines. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in PHP. Tax is seeded as VAT at 12%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Civicpoint
- Admin at `/admin` with a dashboard that counts every book in PHP
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `CIVI-0918`
- Three roles: owner, lead, and floor
- Sample rows that name Civicpoint and are not the rows of another app
- Chat on the public site
- Philippines profile: PHP, VAT 12%, timezone Asia/Manila, locale en_PH, address 1018 Ayala Avenue
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Civicpoint uses Small Business Dashboard to keep the day's work in Manila: the main record, the people who pay, the money in PHP, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, VAT, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `CIVI-0918`

This copy is seeded for Philippines (PHP, VAT 12%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Civicpoint only.

## Books

### Small Business Dashboard

Table `b0918_record`.

- **Job title** (`job_title`, string)
- **Booked for** (`booked_for`, datetime)
- **Charge** (`charge_amt`, decimal)
- **Channel** (`channel_name`, string)
- **External reference** (`external_ref`, string)
- **Source** (`source_name`, string)

Sample rows already loaded:

- Small Business Dashboard record 1 · Hana Kim Civicpoint · Civicpoint · 3082.00
- Small Business Dashboard record 2 · Kenji Park Civicpoint · Civicpoint · 3106.00
- Small Business Dashboard record 3 · Mei Kim Civicpoint · Civicpoint · 3130.00
- Small Business Dashboard record 4 · Sora Park Civicpoint · Civicpoint · 3154.00

### Accounts · Small Business Dashboard

Table `b0918_party`.

- **Account** (`account_name`, string)
- **Phone** (`phone_no`, string)
- **City** (`city_name`, string)
- **Account note** (`account_note`, text)
- **Priority** (`priority_band`, select)
- **Window end** (`window_end`, datetime)

Sample rows already loaded:

- Small Business Dashboard party 1 · Minh Kim Civicpoint · Civicpoint · 3093.00
- Small Business Dashboard party 2 · Aya Park Civicpoint · Civicpoint · 3117.00
- Small Business Dashboard party 3 · Wei Kim Civicpoint · Civicpoint · 3141.00
- Small Business Dashboard party 4 · Haruto Park Civicpoint · Civicpoint · 3165.00

### Money · Civicpoint

Table `b0918_cash`.

- **Reference** (`reference_code`, string)
- **Receipt sent** (`receipt_sent`, bool)
- **Currency** (`currency_code`, string)
- **Late fee** (`late_fee`, decimal)
- **Paid** (`paid_amount`, decimal)
- **Method** (`method_name`, select)

Sample rows already loaded:

- Small Business Dashboard cash 1 · Linh Kim Civicpoint · Civicpoint · 3104.00
- Small Business Dashboard cash 2 · Jiwoo Park Civicpoint · Civicpoint · 3128.00
- Small Business Dashboard cash 3 · An Kim Civicpoint · Civicpoint · 3152.00
- Small Business Dashboard cash 4 · Riku Park Civicpoint · Civicpoint · 3176.00

### Crew · Manila

Table `b0918_crew`.

- **Badge** (`badge_code`, string)
- **Crew note** (`crew_note`, text)
- **Emergency contact** (`emergency_name`, string)
- **Active** (`active_crew`, bool)
- **Review** (`review_on`, date)
- **Overtime ok** (`overtime_ok`, bool)

Sample rows already loaded:

- Small Business Dashboard crew 1 · Hana Kim Civicpoint · Civicpoint · 3115.00
- Small Business Dashboard crew 2 · Kenji Park Civicpoint · Civicpoint · 3139.00
- Small Business Dashboard crew 3 · Mei Kim Civicpoint · Civicpoint · 3163.00
- Small Business Dashboard crew 4 · Sora Park Civicpoint · Civicpoint · 3187.00

### Suppliers · Small Business Dashboard

Table `b0918_supply`.

- **Supplier** (`supplier_name`, string)
- **Item** (`item_name`, string)
- **Supplier SKU** (`sku_code`, string)
- **Last cost** (`last_cost`, decimal)
- **Supplier contact** (`contact_name`, string)
- **Supply note** (`supply_note`, text)

Sample rows already loaded:

- Small Business Dashboard supply 1 · Minh Kim Civicpoint · Civicpoint · 3126.00
- Small Business Dashboard supply 2 · Aya Park Civicpoint · Civicpoint · 3150.00
- Small Business Dashboard supply 3 · Wei Kim Civicpoint · Civicpoint · 3174.00
- Small Business Dashboard supply 4 · Haruto Park Civicpoint · Civicpoint · 3198.00

### Diary · Civicpoint

Table `b0918_diary`.

- **Entry** (`entry_title`, string)
- **Happened** (`happened_on`, date)
- **Time** (`happened_at`, datetime)
- **What happened** (`entry_body`, text)
- **Visible to the team** (`public_flag`, bool)
- **Extra note** (`diary_note`, text)

Sample rows already loaded:

- Small Business Dashboard diary 1 · Linh Kim Civicpoint · Civicpoint · 3137.00
- Small Business Dashboard diary 2 · Jiwoo Park Civicpoint · Civicpoint · 3161.00
- Small Business Dashboard diary 3 · An Kim Civicpoint · Civicpoint · 3185.00
- Small Business Dashboard diary 4 · Riku Park Civicpoint · Civicpoint · 3209.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Civicpoint Owner | admin@example.com | password | Every book, settings, and users |
| Hana Kim Civicpoint | manager@small-business-dashboard.test | password | Money, crew, and suppliers |
| Kenji Park Civicpoint | staff@small-business-dashboard.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Small Business Dashboard**. The first sample already there is “Small Business Dashboard record 1 · Hana Kim Civicpoint · Civicpoint”.
3. The lead checks **Money · Civicpoint** and marks what was paid.
4. Crew changes go on **Crew · Manila**. Supplier changes go on **Suppliers · Small Business Dashboard**.
5. The day closes with a line on **Diary · Civicpoint**.
6. Settings is where the owner changes the logo, the Philippines tax, or the PHP label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Civicpoint.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Civicpoint uses it for the desk assistant: draft a reply, summarize **Diary · Civicpoint**, or turn a local business note into a customer message in the language of Philippines.

- One hub for OpenAI, Gemini, Claude, Grok, DeepSeek, Mistral, Groq, Ollama, OpenRouter, Azure OpenAI, Together, Fireworks, and Perplexity
- Studio at `/ai-hub`: playground, model choice, light and dark mode, saved keys, budgets, and templates
- Failover across providers, retries on rate limits, JSON repair, and cost tracking in USD
- Spend caps per month, per provider, and per job
- Filament sidebar link and an optional dashboard widget
- Keys can be typed in Studio and stored encrypted, or set in `.env` as `AI_HUB_PROVIDER`, `GEMINI_API_KEY`, `OPENAI_API_KEY`, `ANTHROPIC_API_KEY`, `GROK_API_KEY`, and the other provider keys

Publish and migrate after install:

```bash
php artisan vendor:publish --tag=ai-hub-config
php artisan migrate
```

### Laravel Unicode PDF

[imrandevbd/laravel-unicode-pdf](https://packagist.org/packages/imrandevbd/laravel-unicode-pdf) `dev-main`

Civicpoint uses it when a PHP document has to print in the script Manila actually uses. An invoice prefix `CIVI-0918`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Small Business Dashboard stay readable in the local script. A post, a knowledge article, or a record title from **Small Business Dashboard** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Civicpoint in Manila
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this local business desk
- Print a Unicode PDF of a record in PHP
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Philippines and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

## Install

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
php artisan vendor:publish --tag=ai-hub-config
php artisan migrate
php artisan serve
```

The three packages are already named in `composer.json`:

```bash
composer require imrandevbd/laravel-ai-hub:1.7.3 imrandevbd/laravel-unicode-pdf:dev-main imrandevbd/laravel-universal-slug:dev-main
```

`storage:link` makes an uploaded logo visible. The seeded logo is `public/brand/logo.svg`. Open `/admin` as `admin@example.com` / `password`, and `/ai-hub` after a provider key is saved. This copy is on disk for later publication. It is not on GitHub yet.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

