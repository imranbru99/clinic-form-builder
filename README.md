# Boldandco

Clinic Form Builder at Boldandco is how a Penang clinic opens the day: who is booked, what is owed, and what is running low.

![Dashboard of Boldandco](docs/screenshots/dashboard.svg)

Clinic Form Builder is the healthcare desk Boldandco runs in Penang, Malaysia. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in MYR. Tax is seeded as SST at 8%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Boldandco
- Admin at `/admin` with a dashboard that counts every book in MYR
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `BOLD-0316`
- Three roles: owner, lead, and floor
- Sample rows that name Boldandco and are not the rows of another app
- Chat on the public site
- Malaysia profile: MYR, SST 8%, timezone Asia/Kuala_Lumpur, locale en_MY, address 416 George Town
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Boldandco uses Clinic Form Builder to keep the day's work in Penang: the main record, the people who pay, the money in MYR, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, SST, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `BOLD-0316`

This copy is seeded for Malaysia (MYR, SST 8%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Boldandco only.

## Books

### Clinic Form Builder

Table `b0316_record`.

- **Chart** (`chart_no`, string)
- **Clinician** (`clinician_name`, string)
- **Fee** (`fee_amount`, decimal)
- **Opened** (`opened_on`, date)
- **Amount** (`money_amount`, decimal)
- **External reference** (`external_ref`, string)

Sample rows already loaded:

- Clinic Form Builder record 1 · Hana Suzuki Boldandco · Boldandco · 1244.00
- Clinic Form Builder record 2 · Kenji Sato Boldandco · Boldandco · 1268.00
- Clinic Form Builder record 3 · Mei Suzuki Boldandco · Boldandco · 1292.00
- Clinic Form Builder record 4 · Sora Sato Boldandco · Boldandco · 1316.00

### Accounts · Clinic Form Builder

Table `b0316_party`.

- **Patient** (`patient_name`, string)
- **Chart** (`chart_no`, string)
- **Visits** (`visit_count`, int)
- **Next visit** (`next_visit`, date)
- **Contact** (`contact_name`, string)
- **Priority** (`priority_band`, select)

Sample rows already loaded:

- Clinic Form Builder party 1 · Minh Suzuki Boldandco · Boldandco · 1255.00
- Clinic Form Builder party 2 · Aya Sato Boldandco · Boldandco · 1279.00
- Clinic Form Builder party 3 · Wei Suzuki Boldandco · Boldandco · 1303.00
- Clinic Form Builder party 4 · Haruto Sato Boldandco · Boldandco · 1327.00

### Money · Boldandco

Table `b0316_cash`.

- **Currency** (`currency_code`, string)
- **Late fee** (`late_fee`, decimal)
- **Money note** (`money_note`, text)
- **Issued** (`issued_on`, date)
- **Net** (`net_amount`, decimal)
- **Tax** (`tax_amount`, decimal)

Sample rows already loaded:

- Clinic Form Builder cash 1 · Linh Suzuki Boldandco · Boldandco · 1266.00
- Clinic Form Builder cash 2 · Jiwoo Sato Boldandco · Boldandco · 1290.00
- Clinic Form Builder cash 3 · An Suzuki Boldandco · Boldandco · 1314.00
- Clinic Form Builder cash 4 · Riku Sato Boldandco · Boldandco · 1338.00

### Crew · Penang

Table `b0316_crew`.

- **Phone** (`phone_no`, string)
- **Active** (`active_crew`, bool)
- **Review** (`review_on`, date)
- **Crew note** (`crew_note`, text)
- **Language** (`language_name`, string)
- **Shift** (`shift_name`, select)

Sample rows already loaded:

- Clinic Form Builder crew 1 · Hana Suzuki Boldandco · Boldandco · 1277.00
- Clinic Form Builder crew 2 · Kenji Sato Boldandco · Boldandco · 1301.00
- Clinic Form Builder crew 3 · Mei Suzuki Boldandco · Boldandco · 1325.00
- Clinic Form Builder crew 4 · Sora Sato Boldandco · Boldandco · 1349.00

### Suppliers · Clinic Form Builder

Table `b0316_supply`.

- **Supplier SKU** (`sku_code`, string)
- **Lead days** (`lead_days`, int)
- **Next delivery** (`next_delivery`, date)
- **Minimum order** (`min_order`, int)
- **Contract until** (`contract_until`, date)
- **Quality ok** (`quality_ok`, bool)

Sample rows already loaded:

- Clinic Form Builder supply 1 · Minh Suzuki Boldandco · Boldandco · 1288.00
- Clinic Form Builder supply 2 · Aya Sato Boldandco · Boldandco · 1312.00
- Clinic Form Builder supply 3 · Wei Suzuki Boldandco · Boldandco · 1336.00
- Clinic Form Builder supply 4 · Haruto Sato Boldandco · Boldandco · 1360.00

### Diary · Boldandco

Table `b0316_diary`.

- **Witness** (`witness_name`, string)
- **File reference** (`attachment_ref`, string)
- **Cost impact** (`cost_impact`, decimal)
- **Next step** (`next_step`, string)
- **Time** (`happened_at`, datetime)
- **Follow up** (`follow_up_on`, date)

Sample rows already loaded:

- Clinic Form Builder diary 1 · Linh Suzuki Boldandco · Boldandco · 1299.00
- Clinic Form Builder diary 2 · Jiwoo Sato Boldandco · Boldandco · 1323.00
- Clinic Form Builder diary 3 · An Suzuki Boldandco · Boldandco · 1347.00
- Clinic Form Builder diary 4 · Riku Sato Boldandco · Boldandco · 1371.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Boldandco Owner | admin@example.com | password | Every book, settings, and users |
| Hana Suzuki Boldandco | manager@clinic-form-builder.test | password | Money, crew, and suppliers |
| Kenji Sato Boldandco | staff@clinic-form-builder.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Clinic Form Builder**. The first sample already there is “Clinic Form Builder record 1 · Hana Suzuki Boldandco · Boldandco”.
3. The lead checks **Money · Boldandco** and marks what was paid.
4. Crew changes go on **Crew · Penang**. Supplier changes go on **Suppliers · Clinic Form Builder**.
5. The day closes with a line on **Diary · Boldandco**.
6. Settings is where the owner changes the logo, the Malaysia tax, or the MYR label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Boldandco.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Boldandco uses it for the desk assistant: draft a reply, summarize **Diary · Boldandco**, or turn a healthcare note into a customer message in the language of Malaysia.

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

Boldandco uses it when a MYR document has to print in the script Penang actually uses. An invoice prefix `BOLD-0316`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Clinic Form Builder stay readable in the local script. A post, a knowledge article, or a record title from **Clinic Form Builder** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Boldandco in Penang
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this healthcare desk
- Print a Unicode PDF of a record in MYR
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Malaysia and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

