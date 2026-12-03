# Amberpoint

Distribution Extra is the operating desk Amberpoint uses in Singapore for local business work: customers, stock, money, and the people on the desk.

![Dashboard of Amberpoint](docs/screenshots/dashboard.svg)

Distribution Extra is the local business desk Amberpoint runs in Singapore, Singapore. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in SGD. Tax is seeded as GST at 9%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Amberpoint
- Admin at `/admin` with a dashboard that counts every book in SGD
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `AMBE-0913`
- Three roles: owner, lead, and floor
- Sample rows that name Amberpoint and are not the rows of another app
- Chat on the public site
- Singapore profile: SGD, GST 9%, timezone Asia/Singapore, locale en_SG, address 1013 Orchard Road
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Amberpoint uses Distribution Extra to keep the day's work in Singapore: the main record, the people who pay, the money in SGD, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, GST, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `AMBE-0913`

This copy is seeded for Singapore (SGD, GST 9%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Amberpoint only.

## Books

### Distribution Extra

Table `b0913_record`.

- **Job title** (`job_title`, string)
- **Booked for** (`booked_for`, datetime)
- **Charge** (`charge_amt`, decimal)
- **Priority** (`priority_band`, select)
- **Renewal** (`renewal_on`, date)
- **Sequence** (`sequence_no`, int)

Sample rows already loaded:

- Distribution Extra record 1 · Hana Park Amberpoint · Amberpoint · 2987.00
- Distribution Extra record 2 · Kenji Kim Amberpoint · Amberpoint · 3011.00
- Distribution Extra record 3 · Mei Park Amberpoint · Amberpoint · 3035.00
- Distribution Extra record 4 · Sora Kim Amberpoint · Amberpoint · 3059.00

### Accounts · Distribution Extra

Table `b0913_party`.

- **Account** (`account_name`, string)
- **Phone** (`phone_no`, string)
- **City** (`city_name`, string)
- **Credit ok** (`credit_ok`, bool)
- **External reference** (`external_ref`, string)
- **Renewal** (`renewal_on`, date)

Sample rows already loaded:

- Distribution Extra party 1 · Minh Park Amberpoint · Amberpoint · 2998.00
- Distribution Extra party 2 · Aya Kim Amberpoint · Amberpoint · 3022.00
- Distribution Extra party 3 · Wei Park Amberpoint · Amberpoint · 3046.00
- Distribution Extra party 4 · Haruto Kim Amberpoint · Amberpoint · 3070.00

### Money · Amberpoint

Table `b0913_cash`.

- **Reference** (`reference_code`, string)
- **Currency** (`currency_code`, string)
- **Late fee** (`late_fee`, decimal)
- **Approved** (`approved_flag`, bool)
- **Tax** (`tax_amount`, decimal)
- **Money state** (`money_state`, select)

Sample rows already loaded:

- Distribution Extra cash 1 · Linh Park Amberpoint · Amberpoint · 3009.00
- Distribution Extra cash 2 · Jiwoo Kim Amberpoint · Amberpoint · 3033.00
- Distribution Extra cash 3 · An Park Amberpoint · Amberpoint · 3057.00
- Distribution Extra cash 4 · Riku Kim Amberpoint · Amberpoint · 3081.00

### Crew · Singapore

Table `b0913_crew`.

- **Station** (`station_name`, string)
- **Review** (`review_on`, date)
- **Overtime ok** (`overtime_ok`, bool)
- **Badge** (`badge_code`, string)
- **Emergency contact** (`emergency_name`, string)
- **Hours this week** (`hours_week`, int)

Sample rows already loaded:

- Distribution Extra crew 1 · Hana Park Amberpoint · Amberpoint · 3020.00
- Distribution Extra crew 2 · Kenji Kim Amberpoint · Amberpoint · 3044.00
- Distribution Extra crew 3 · Mei Park Amberpoint · Amberpoint · 3068.00
- Distribution Extra crew 4 · Sora Kim Amberpoint · Amberpoint · 3092.00

### Suppliers · Distribution Extra

Table `b0913_supply`.

- **Supplier** (`supplier_name`, string)
- **Item** (`item_name`, string)
- **Supplier SKU** (`sku_code`, string)
- **Pack quantity** (`pack_qty`, int)
- **Lead days** (`lead_days`, int)
- **Preferred** (`preferred`, bool)

Sample rows already loaded:

- Distribution Extra supply 1 · Minh Park Amberpoint · Amberpoint · 3031.00
- Distribution Extra supply 2 · Aya Kim Amberpoint · Amberpoint · 3055.00
- Distribution Extra supply 3 · Wei Park Amberpoint · Amberpoint · 3079.00
- Distribution Extra supply 4 · Haruto Kim Amberpoint · Amberpoint · 3103.00

### Diary · Amberpoint

Table `b0913_diary`.

- **Entry** (`entry_title`, string)
- **Happened** (`happened_on`, date)
- **Time** (`happened_at`, datetime)
- **Follow up** (`follow_up_on`, date)
- **Severity** (`severity`, select)
- **Next step** (`next_step`, string)

Sample rows already loaded:

- Distribution Extra diary 1 · Linh Park Amberpoint · Amberpoint · 3042.00
- Distribution Extra diary 2 · Jiwoo Kim Amberpoint · Amberpoint · 3066.00
- Distribution Extra diary 3 · An Park Amberpoint · Amberpoint · 3090.00
- Distribution Extra diary 4 · Riku Kim Amberpoint · Amberpoint · 3114.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Amberpoint Owner | admin@example.com | password | Every book, settings, and users |
| Hana Park Amberpoint | manager@distribution-extra.test | password | Money, crew, and suppliers |
| Kenji Kim Amberpoint | staff@distribution-extra.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Distribution Extra**. The first sample already there is “Distribution Extra record 1 · Hana Park Amberpoint · Amberpoint”.
3. The lead checks **Money · Amberpoint** and marks what was paid.
4. Crew changes go on **Crew · Singapore**. Supplier changes go on **Suppliers · Distribution Extra**.
5. The day closes with a line on **Diary · Amberpoint**.
6. Settings is where the owner changes the logo, the Singapore tax, or the SGD label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Amberpoint.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Amberpoint uses it for the desk assistant: draft a reply, summarize **Diary · Amberpoint**, or turn a local business note into a customer message in the language of Singapore.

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

Amberpoint uses it when a SGD document has to print in the script Singapore actually uses. An invoice prefix `AMBE-0913`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Distribution Extra stay readable in the local script. A post, a knowledge article, or a record title from **Distribution Extra** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Amberpoint in Singapore
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this local business desk
- Print a Unicode PDF of a record in SGD
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Singapore and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

