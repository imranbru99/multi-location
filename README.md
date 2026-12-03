# Amberwest

Amberwest keeps Multi Location on one screen so a local business team in Hanoi can see jobs, stock, and cash together.

![Dashboard of Amberwest](docs/screenshots/dashboard.svg)

Multi Location is the local business desk Amberwest runs in Hanoi, Vietnam. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in VND. Tax is seeded as VAT at 10%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Amberwest
- Admin at `/admin` with a dashboard that counts every book in VND
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `AMBE-0963`
- Three roles: owner, lead, and floor
- Sample rows that name Amberwest and are not the rows of another app
- Chat on the public site
- Vietnam profile: VND, VAT 10%, timezone Asia/Ho_Chi_Minh, locale vi_VN, address 1063 Pho Hue
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Amberwest uses Multi Location to keep the day's work in Hanoi: the main record, the people who pay, the money in VND, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, VAT, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `AMBE-0963`

This copy is seeded for Vietnam (VND, VAT 10%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Amberwest only.

## Books

### Multi Location

Table `b0963_record`.

- **Job title** (`job_title`, string)
- **Booked for** (`booked_for`, datetime)
- **Due** (`due_on`, date)
- **Reference** (`reference_code`, string)
- **Opened** (`opened_on`, date)
- **Sequence** (`sequence_no`, int)

Sample rows already loaded:

- Multi Location record 1 · Hana Park Amberwest · Amberwest · 3937.00
- Multi Location record 2 · Kenji Kim Amberwest · Amberwest · 3961.00
- Multi Location record 3 · Mei Park Amberwest · Amberwest · 3985.00
- Multi Location record 4 · Sora Kim Amberwest · Amberwest · 4009.00

### Accounts · Multi Location

Table `b0963_party`.

- **Account** (`account_name`, string)
- **Phone** (`phone_no`, string)
- **City** (`city_name`, string)
- **Priority** (`priority_band`, select)
- **Window end** (`window_end`, datetime)
- **Approved** (`approved_flag`, bool)

Sample rows already loaded:

- Multi Location party 1 · Minh Park Amberwest · Amberwest · 3948.00
- Multi Location party 2 · Aya Kim Amberwest · Amberwest · 3972.00
- Multi Location party 3 · Wei Park Amberwest · Amberwest · 3996.00
- Multi Location party 4 · Haruto Kim Amberwest · Amberwest · 4020.00

### Money · Amberwest

Table `b0963_cash`.

- **Money record** (`money_title`, string)
- **Payer** (`payer_name`, string)
- **Net** (`net_amount`, decimal)
- **Method** (`method_name`, select)
- **Chase on** (`chase_on`, date)
- **Receipt sent** (`receipt_sent`, bool)

Sample rows already loaded:

- Multi Location cash 1 · Linh Park Amberwest · Amberwest · 3959.00
- Multi Location cash 2 · Jiwoo Kim Amberwest · Amberwest · 3983.00
- Multi Location cash 3 · An Park Amberwest · Amberwest · 4007.00
- Multi Location cash 4 · Riku Kim Amberwest · Amberwest · 4031.00

### Crew · Hanoi

Table `b0963_crew`.

- **Person** (`crew_name`, string)
- **Role title** (`role_title`, string)
- **Hired** (`hired_on`, date)
- **Active** (`active_crew`, bool)
- **Badge** (`badge_code`, string)
- **Language** (`language_name`, string)

Sample rows already loaded:

- Multi Location crew 1 · Hana Park Amberwest · Amberwest · 3970.00
- Multi Location crew 2 · Kenji Kim Amberwest · Amberwest · 3994.00
- Multi Location crew 3 · Mei Park Amberwest · Amberwest · 4018.00
- Multi Location crew 4 · Sora Kim Amberwest · Amberwest · 4042.00

### Suppliers · Multi Location

Table `b0963_supply`.

- **Supplier** (`supplier_name`, string)
- **Item** (`item_name`, string)
- **Next delivery** (`next_delivery`, date)
- **Contract until** (`contract_until`, date)
- **Supply note** (`supply_note`, text)
- **Tax number** (`tax_number`, string)

Sample rows already loaded:

- Multi Location supply 1 · Minh Park Amberwest · Amberwest · 3981.00
- Multi Location supply 2 · Aya Kim Amberwest · Amberwest · 4005.00
- Multi Location supply 3 · Wei Park Amberwest · Amberwest · 4029.00
- Multi Location supply 4 · Haruto Kim Amberwest · Amberwest · 4053.00

### Diary · Amberwest

Table `b0963_diary`.

- **Entry** (`entry_title`, string)
- **Happened** (`happened_on`, date)
- **File reference** (`attachment_ref`, string)
- **Cost impact** (`cost_impact`, decimal)
- **Visible to the team** (`public_flag`, bool)
- **Extra note** (`diary_note`, text)

Sample rows already loaded:

- Multi Location diary 1 · Linh Park Amberwest · Amberwest · 3992.00
- Multi Location diary 2 · Jiwoo Kim Amberwest · Amberwest · 4016.00
- Multi Location diary 3 · An Park Amberwest · Amberwest · 4040.00
- Multi Location diary 4 · Riku Kim Amberwest · Amberwest · 4064.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Amberwest Owner | admin@example.com | password | Every book, settings, and users |
| Hana Park Amberwest | manager@multi-location.test | password | Money, crew, and suppliers |
| Kenji Kim Amberwest | staff@multi-location.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Multi Location**. The first sample already there is “Multi Location record 1 · Hana Park Amberwest · Amberwest”.
3. The lead checks **Money · Amberwest** and marks what was paid.
4. Crew changes go on **Crew · Hanoi**. Supplier changes go on **Suppliers · Multi Location**.
5. The day closes with a line on **Diary · Amberwest**.
6. Settings is where the owner changes the logo, the Vietnam tax, or the VND label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Amberwest.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Amberwest uses it for the desk assistant: draft a reply, summarize **Diary · Amberwest**, or turn a local business note into a customer message in the language of Vietnam.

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

Amberwest uses it when a VND document has to print in the script Hanoi actually uses. An invoice prefix `AMBE-0963`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Multi Location stay readable in the local script. A post, a knowledge article, or a record title from **Multi Location** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Amberwest in Hanoi
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this local business desk
- Print a Unicode PDF of a record in VND
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Vietnam and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

