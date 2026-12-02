# Lanterndesk

In Auckland, Lanterndesk runs Payment Tracker Food as the daily book of the kitchen, from the first quote to the paid invoice.

![Dashboard of Lanterndesk](docs/screenshots/dashboard.svg)

Payment Tracker Food is the restaurant desk Lanterndesk runs in Auckland, New Zealand. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in NZD. Tax is seeded as GST at 15%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Lanterndesk
- Admin at `/admin` with a dashboard that counts every book in NZD
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `LANT-0138`
- Three roles: owner, lead, and floor
- Sample rows that name Lanterndesk and are not the rows of another app
- Chat on the public site
- New Zealand profile: NZD, GST 15%, timezone Pacific/Auckland, locale en_NZ, address 238 Queen Street
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Lanterndesk uses Payment Tracker Food to keep the day's work in Auckland: the main record, the people who pay, the money in NZD, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, GST, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `LANT-0138`

This copy is seeded for New Zealand (NZD, GST 15%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Lanterndesk only.

## Books

### Payment Tracker Food

Table `b0138_record`.

- **Ticket** (`ticket_no`, string)
- **Table** (`table_code`, string)
- **Course** (`course_name`, string)
- **Bill** (`bill_total`, decimal)
- **Allergy** (`allergy_flag`, bool)
- **Location** (`location_name`, string)

Sample rows already loaded:

- Payment Tracker Food record 1 · Elena Lind Lanterndesk · Lanterndesk · 2662.00
- Payment Tracker Food record 2 · Jonas Keller Lanterndesk · Lanterndesk · 2686.00
- Payment Tracker Food record 3 · Ines Lind Lanterndesk · Lanterndesk · 2710.00
- Payment Tracker Food record 4 · Hugo Keller Lanterndesk · Lanterndesk · 2734.00

### Accounts · Payment Tracker Food

Table `b0138_party`.

- **Guest** (`guest_name`, string)
- **Favourite dish** (`favourite_dish`, string)
- **Usual covers** (`cover_count`, int)
- **Account** (`account_name`, string)
- **Quantity** (`quantity_count`, int)
- **External reference** (`external_ref`, string)

Sample rows already loaded:

- Payment Tracker Food party 1 · Greta Lind Lanterndesk · Lanterndesk · 2673.00
- Payment Tracker Food party 2 · Luca Keller Lanterndesk · Lanterndesk · 2697.00
- Payment Tracker Food party 3 · Freya Lind Lanterndesk · Lanterndesk · 2721.00
- Payment Tracker Food party 4 · Mateo Keller Lanterndesk · Lanterndesk · 2745.00

### Money · Lanterndesk

Table `b0138_cash`.

- **Money record** (`money_title`, string)
- **Tax** (`tax_amount`, decimal)
- **Paid** (`paid_amount`, decimal)
- **Reference** (`reference_code`, string)
- **Chase on** (`chase_on`, date)
- **Currency** (`currency_code`, string)

Sample rows already loaded:

- Payment Tracker Food cash 1 · Clara Lind Lanterndesk · Lanterndesk · 2684.00
- Payment Tracker Food cash 2 · Soren Keller Lanterndesk · Lanterndesk · 2708.00
- Payment Tracker Food cash 3 · Petra Lind Lanterndesk · Lanterndesk · 2732.00
- Payment Tracker Food cash 4 · Nolan Keller Lanterndesk · Lanterndesk · 2756.00

### Crew · Auckland

Table `b0138_crew`.

- **Person** (`crew_name`, string)
- **Hired** (`hired_on`, date)
- **Skill** (`skill_name`, string)
- **Review** (`review_on`, date)
- **Badge** (`badge_code`, string)
- **Language** (`language_name`, string)

Sample rows already loaded:

- Payment Tracker Food crew 1 · Elena Lind Lanterndesk · Lanterndesk · 2695.00
- Payment Tracker Food crew 2 · Jonas Keller Lanterndesk · Lanterndesk · 2719.00
- Payment Tracker Food crew 3 · Ines Lind Lanterndesk · Lanterndesk · 2743.00
- Payment Tracker Food crew 4 · Hugo Keller Lanterndesk · Lanterndesk · 2767.00

### Suppliers · Payment Tracker Food

Table `b0138_supply`.

- **Supplier** (`supplier_name`, string)
- **Next delivery** (`next_delivery`, date)
- **Minimum order** (`min_order`, int)
- **Quality ok** (`quality_ok`, bool)
- **Ships from** (`warehouse_name`, string)
- **Tax number** (`tax_number`, string)

Sample rows already loaded:

- Payment Tracker Food supply 1 · Greta Lind Lanterndesk · Lanterndesk · 2706.00
- Payment Tracker Food supply 2 · Luca Keller Lanterndesk · Lanterndesk · 2730.00
- Payment Tracker Food supply 3 · Freya Lind Lanterndesk · Lanterndesk · 2754.00
- Payment Tracker Food supply 4 · Mateo Keller Lanterndesk · Lanterndesk · 2778.00

### Diary · Lanterndesk

Table `b0138_diary`.

- **Entry** (`entry_title`, string)
- **Witness** (`witness_name`, string)
- **File reference** (`attachment_ref`, string)
- **Minutes** (`minutes_spent`, int)
- **Cost impact** (`cost_impact`, decimal)
- **Extra note** (`diary_note`, text)

Sample rows already loaded:

- Payment Tracker Food diary 1 · Clara Lind Lanterndesk · Lanterndesk · 2717.00
- Payment Tracker Food diary 2 · Soren Keller Lanterndesk · Lanterndesk · 2741.00
- Payment Tracker Food diary 3 · Petra Lind Lanterndesk · Lanterndesk · 2765.00
- Payment Tracker Food diary 4 · Nolan Keller Lanterndesk · Lanterndesk · 2789.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Lanterndesk Owner | admin@example.com | password | Every book, settings, and users |
| Elena Lind Lanterndesk | manager@payment-tracker-food.test | password | Money, crew, and suppliers |
| Jonas Keller Lanterndesk | staff@payment-tracker-food.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Payment Tracker Food**. The first sample already there is “Payment Tracker Food record 1 · Elena Lind Lanterndesk · Lanterndesk”.
3. The lead checks **Money · Lanterndesk** and marks what was paid.
4. Crew changes go on **Crew · Auckland**. Supplier changes go on **Suppliers · Payment Tracker Food**.
5. The day closes with a line on **Diary · Lanterndesk**.
6. Settings is where the owner changes the logo, the New Zealand tax, or the NZD label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Lanterndesk.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Lanterndesk uses it for the desk assistant: draft a reply, summarize **Diary · Lanterndesk**, or turn a restaurant note into a customer message in the language of New Zealand.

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

Lanterndesk uses it when a NZD document has to print in the script Auckland actually uses. An invoice prefix `LANT-0138`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Payment Tracker Food stay readable in the local script. A post, a knowledge article, or a record title from **Payment Tracker Food** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Lanterndesk in Auckland
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this restaurant desk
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

