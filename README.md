# Ridgedesk

Ridgedesk in Austin: For restaurant in Austin, Ridgedesk uses Restaurant Growth Dashboard instead of a notebook, a spreadsheet, and a separate till.

![Dashboard of Ridgedesk](docs/screenshots/dashboard.svg)

Restaurant Growth Dashboard is the restaurant desk Ridgedesk runs in Austin, United States. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in USD. Tax is seeded as Sales tax at 8.25%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Ridgedesk
- Admin at `/admin` with a dashboard that counts every book in USD
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `RIDG-0144`
- Three roles: owner, lead, and floor
- Sample rows that name Ridgedesk and are not the rows of another app
- Chat on the public site
- United States profile: USD, Sales tax 8.25%, timezone America/Chicago, locale en_US, address 244 Congress Avenue
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Ridgedesk uses Restaurant Growth Dashboard to keep the day's work in Austin: the main record, the people who pay, the money in USD, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, Sales tax, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `RIDG-0144`

This copy is seeded for United States (USD, Sales tax 8.25%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Ridgedesk only.

## Books

### Restaurant Growth Dashboard

Table `b0144_record`.

- **Ticket** (`ticket_no`, string)
- **Table** (`table_code`, string)
- **Course** (`course_name`, string)
- **Bill** (`bill_total`, decimal)
- **Due** (`due_on`, date)
- **Source** (`source_name`, string)

Sample rows already loaded:

- Restaurant Growth Dashboard record 1 · Mateo Santos Ridgedesk · Ridgedesk · 2776.00
- Restaurant Growth Dashboard record 2 · Sofia Oliveira Ridgedesk · Ridgedesk · 2800.00
- Restaurant Growth Dashboard record 3 · Camila Santos Ridgedesk · Ridgedesk · 2824.00
- Restaurant Growth Dashboard record 4 · Andre Oliveira Ridgedesk · Ridgedesk · 2848.00

### Accounts · Restaurant Growth Dashboard

Table `b0144_party`.

- **Guest** (`guest_name`, string)
- **Favourite dish** (`favourite_dish`, string)
- **Usual covers** (`cover_count`, int)
- **Contact** (`contact_name`, string)
- **City** (`city_name`, string)
- **Opened** (`opened_on`, date)

Sample rows already loaded:

- Restaurant Growth Dashboard party 1 · Lucia Santos Ridgedesk · Ridgedesk · 2787.00
- Restaurant Growth Dashboard party 2 · Diego Oliveira Ridgedesk · Ridgedesk · 2811.00
- Restaurant Growth Dashboard party 3 · Valentina Santos Ridgedesk · Ridgedesk · 2835.00
- Restaurant Growth Dashboard party 4 · Noah Oliveira Ridgedesk · Ridgedesk · 2859.00

### Money · Ridgedesk

Table `b0144_cash`.

- **Money record** (`money_title`, string)
- **Tax** (`tax_amount`, decimal)
- **Money state** (`money_state`, select)
- **Reference** (`reference_code`, string)
- **Late fee** (`late_fee`, decimal)
- **Approved** (`approved_flag`, bool)

Sample rows already loaded:

- Restaurant Growth Dashboard cash 1 · Isabella Santos Ridgedesk · Ridgedesk · 2798.00
- Restaurant Growth Dashboard cash 2 · Leo Oliveira Ridgedesk · Ridgedesk · 2822.00
- Restaurant Growth Dashboard cash 3 · Maya Santos Ridgedesk · Ridgedesk · 2846.00
- Restaurant Growth Dashboard cash 4 · Owen Oliveira Ridgedesk · Ridgedesk · 2870.00

### Crew · Austin

Table `b0144_crew`.

- **Person** (`crew_name`, string)
- **Hours this week** (`hours_week`, int)
- **Station** (`station_name`, string)
- **Review** (`review_on`, date)
- **Overtime ok** (`overtime_ok`, bool)
- **Emergency contact** (`emergency_name`, string)

Sample rows already loaded:

- Restaurant Growth Dashboard crew 1 · Mateo Santos Ridgedesk · Ridgedesk · 2809.00
- Restaurant Growth Dashboard crew 2 · Sofia Oliveira Ridgedesk · Ridgedesk · 2833.00
- Restaurant Growth Dashboard crew 3 · Camila Santos Ridgedesk · Ridgedesk · 2857.00
- Restaurant Growth Dashboard crew 4 · Andre Oliveira Ridgedesk · Ridgedesk · 2881.00

### Suppliers · Restaurant Growth Dashboard

Table `b0144_supply`.

- **Supplier** (`supplier_name`, string)
- **Supplier contact** (`contact_name`, string)
- **Minimum order** (`min_order`, int)
- **Contract until** (`contract_until`, date)
- **Supply note** (`supply_note`, text)
- **Currency** (`currency_code`, string)

Sample rows already loaded:

- Restaurant Growth Dashboard supply 1 · Lucia Santos Ridgedesk · Ridgedesk · 2820.00
- Restaurant Growth Dashboard supply 2 · Diego Oliveira Ridgedesk · Ridgedesk · 2844.00
- Restaurant Growth Dashboard supply 3 · Valentina Santos Ridgedesk · Ridgedesk · 2868.00
- Restaurant Growth Dashboard supply 4 · Noah Oliveira Ridgedesk · Ridgedesk · 2892.00

### Diary · Ridgedesk

Table `b0144_diary`.

- **Owner** (`owner_name`, string)
- **Follow up** (`follow_up_on`, date)
- **Witness** (`witness_name`, string)
- **Next step** (`next_step`, string)
- **Happened** (`happened_on`, date)
- **Time** (`happened_at`, datetime)

Sample rows already loaded:

- Restaurant Growth Dashboard diary 1 · Isabella Santos Ridgedesk · Ridgedesk · 2831.00
- Restaurant Growth Dashboard diary 2 · Leo Oliveira Ridgedesk · Ridgedesk · 2855.00
- Restaurant Growth Dashboard diary 3 · Maya Santos Ridgedesk · Ridgedesk · 2879.00
- Restaurant Growth Dashboard diary 4 · Owen Oliveira Ridgedesk · Ridgedesk · 2903.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Ridgedesk Owner | admin@example.com | password | Every book, settings, and users |
| Mateo Santos Ridgedesk | manager@restaurant-growth-dashboard.test | password | Money, crew, and suppliers |
| Sofia Oliveira Ridgedesk | staff@restaurant-growth-dashboard.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Restaurant Growth Dashboard**. The first sample already there is “Restaurant Growth Dashboard record 1 · Mateo Santos Ridgedesk · Ridgedesk”.
3. The lead checks **Money · Ridgedesk** and marks what was paid.
4. Crew changes go on **Crew · Austin**. Supplier changes go on **Suppliers · Restaurant Growth Dashboard**.
5. The day closes with a line on **Diary · Ridgedesk**.
6. Settings is where the owner changes the logo, the United States tax, or the USD label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Ridgedesk.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Ridgedesk uses it for the desk assistant: draft a reply, summarize **Diary · Ridgedesk**, or turn a restaurant note into a customer message in the language of United States.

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

Ridgedesk uses it when a USD document has to print in the script Austin actually uses. An invoice prefix `RIDG-0144`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Restaurant Growth Dashboard stay readable in the local script. A post, a knowledge article, or a record title from **Restaurant Growth Dashboard** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Ridgedesk in Austin
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this restaurant desk
- Print a Unicode PDF of a record in USD
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for United States and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

