# Boldwest

Auckland is where Boldwest put Vendor Portal Business. The desk covers the sale, the work, the stock, and the staff rota.

![Dashboard of Boldwest](docs/screenshots/dashboard.svg)

Vendor Portal Business is the local business desk Boldwest runs in Auckland, New Zealand. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in NZD. Tax is seeded as GST at 15%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Boldwest
- Admin at `/admin` with a dashboard that counts every book in NZD
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `BOLD-0966`
- Three roles: owner, lead, and floor
- Sample rows that name Boldwest and are not the rows of another app
- Chat on the public site
- New Zealand profile: NZD, GST 15%, timezone Pacific/Auckland, locale en_NZ, address 1066 Queen Street
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Boldwest uses Vendor Portal Business to keep the day's work in Auckland: the main record, the people who pay, the money in NZD, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, GST, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `BOLD-0966`

This copy is seeded for New Zealand (NZD, GST 15%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Boldwest only.

## Books

### Vendor Portal Business

Table `b0966_record`.

- **Job title** (`job_title`, string)
- **Booked for** (`booked_for`, datetime)
- **Due** (`due_on`, date)
- **Reference** (`reference_code`, string)
- **Quantity** (`quantity_count`, int)
- **Condition** (`condition_note`, text)

Sample rows already loaded:

- Vendor Portal Business record 1 · Elena Rossi Boldwest · Boldwest · 3994.00
- Vendor Portal Business record 2 · Jonas Berg Boldwest · Boldwest · 4018.00
- Vendor Portal Business record 3 · Ines Rossi Boldwest · Boldwest · 4042.00
- Vendor Portal Business record 4 · Hugo Berg Boldwest · Boldwest · 4066.00

### Accounts · Vendor Portal Business

Table `b0966_party`.

- **Account** (`account_name`, string)
- **Phone** (`phone_no`, string)
- **City** (`city_name`, string)
- **Channel** (`channel_name`, string)
- **Quantity** (`quantity_count`, int)
- **Tax** (`tax_amount`, decimal)

Sample rows already loaded:

- Vendor Portal Business party 1 · Greta Rossi Boldwest · Boldwest · 4005.00
- Vendor Portal Business party 2 · Luca Berg Boldwest · Boldwest · 4029.00
- Vendor Portal Business party 3 · Freya Rossi Boldwest · Boldwest · 4053.00
- Vendor Portal Business party 4 · Mateo Berg Boldwest · Boldwest · 4077.00

### Money · Boldwest

Table `b0966_cash`.

- **Money record** (`money_title`, string)
- **Payer** (`payer_name`, string)
- **Net** (`net_amount`, decimal)
- **Chase on** (`chase_on`, date)
- **Receipt sent** (`receipt_sent`, bool)
- **Currency** (`currency_code`, string)

Sample rows already loaded:

- Vendor Portal Business cash 1 · Clara Rossi Boldwest · Boldwest · 4016.00
- Vendor Portal Business cash 2 · Soren Berg Boldwest · Boldwest · 4040.00
- Vendor Portal Business cash 3 · Petra Rossi Boldwest · Boldwest · 4064.00
- Vendor Portal Business cash 4 · Nolan Berg Boldwest · Boldwest · 4088.00

### Crew · Auckland

Table `b0966_crew`.

- **Person** (`crew_name`, string)
- **Role title** (`role_title`, string)
- **Hired** (`hired_on`, date)
- **Overtime ok** (`overtime_ok`, bool)
- **Badge** (`badge_code`, string)
- **Emergency contact** (`emergency_name`, string)

Sample rows already loaded:

- Vendor Portal Business crew 1 · Elena Rossi Boldwest · Boldwest · 4027.00
- Vendor Portal Business crew 2 · Jonas Berg Boldwest · Boldwest · 4051.00
- Vendor Portal Business crew 3 · Ines Rossi Boldwest · Boldwest · 4075.00
- Vendor Portal Business crew 4 · Hugo Berg Boldwest · Boldwest · 4099.00

### Suppliers · Vendor Portal Business

Table `b0966_supply`.

- **Supplier** (`supplier_name`, string)
- **Item** (`item_name`, string)
- **Preferred** (`preferred`, bool)
- **Contract until** (`contract_until`, date)
- **Quality ok** (`quality_ok`, bool)
- **Tax number** (`tax_number`, string)

Sample rows already loaded:

- Vendor Portal Business supply 1 · Greta Rossi Boldwest · Boldwest · 4038.00
- Vendor Portal Business supply 2 · Luca Berg Boldwest · Boldwest · 4062.00
- Vendor Portal Business supply 3 · Freya Rossi Boldwest · Boldwest · 4086.00
- Vendor Portal Business supply 4 · Mateo Berg Boldwest · Boldwest · 4110.00

### Diary · Boldwest

Table `b0966_diary`.

- **Entry** (`entry_title`, string)
- **Time** (`happened_at`, datetime)
- **Owner** (`owner_name`, string)
- **Location** (`location_name`, string)
- **File reference** (`attachment_ref`, string)
- **Next step** (`next_step`, string)

Sample rows already loaded:

- Vendor Portal Business diary 1 · Clara Rossi Boldwest · Boldwest · 4049.00
- Vendor Portal Business diary 2 · Soren Berg Boldwest · Boldwest · 4073.00
- Vendor Portal Business diary 3 · Petra Rossi Boldwest · Boldwest · 4097.00
- Vendor Portal Business diary 4 · Nolan Berg Boldwest · Boldwest · 4121.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Boldwest Owner | admin@example.com | password | Every book, settings, and users |
| Elena Rossi Boldwest | manager@vendor-portal-business.test | password | Money, crew, and suppliers |
| Jonas Berg Boldwest | staff@vendor-portal-business.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Vendor Portal Business**. The first sample already there is “Vendor Portal Business record 1 · Elena Rossi Boldwest · Boldwest”.
3. The lead checks **Money · Boldwest** and marks what was paid.
4. Crew changes go on **Crew · Auckland**. Supplier changes go on **Suppliers · Vendor Portal Business**.
5. The day closes with a line on **Diary · Boldwest**.
6. Settings is where the owner changes the logo, the New Zealand tax, or the NZD label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Boldwest.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Boldwest uses it for the desk assistant: draft a reply, summarize **Diary · Boldwest**, or turn a local business note into a customer message in the language of New Zealand.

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

Boldwest uses it when a NZD document has to print in the script Auckland actually uses. An invoice prefix `BOLD-0966`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Vendor Portal Business stay readable in the local script. A post, a knowledge article, or a record title from **Vendor Portal Business** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Boldwest in Auckland
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this local business desk
- Print a Unicode PDF of a record in NZD
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for New Zealand and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

