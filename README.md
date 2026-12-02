# Ivorydesk

Ivorydesk's Discount Manager Food is the restaurant record: a customer, a job, a price, and the person who did the work.

![Dashboard of Ivorydesk](docs/screenshots/dashboard.svg)

Discount Manager Food is the restaurant desk Ivorydesk runs in Hanoi, Vietnam. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in VND. Tax is seeded as VAT at 10%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Ivorydesk
- Admin at `/admin` with a dashboard that counts every book in VND
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `IVOR-0135`
- Three roles: owner, lead, and floor
- Sample rows that name Ivorydesk and are not the rows of another app
- Chat on the public site
- Vietnam profile: VND, VAT 10%, timezone Asia/Ho_Chi_Minh, locale vi_VN, address 235 Pho Hue
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Ivorydesk uses Discount Manager Food to keep the day's work in Hanoi: the main record, the people who pay, the money in VND, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, VAT, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `IVOR-0135`

This copy is seeded for Vietnam (VND, VAT 10%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Ivorydesk only.

## Books

### Discount Manager Food

Table `b0135_record`.

- **Ticket** (`ticket_no`, string)
- **Table** (`table_code`, string)
- **Covers** (`cover_count`, int)
- **Balance** (`balance_due`, decimal)
- **Renewal** (`renewal_on`, date)
- **Sequence** (`sequence_no`, int)

Sample rows already loaded:

- Discount Manager Food record 1 · Hana Tan Ivorydesk · Ivorydesk · 2605.00
- Discount Manager Food record 2 · Kenji Pham Ivorydesk · Ivorydesk · 2629.00
- Discount Manager Food record 3 · Mei Tan Ivorydesk · Ivorydesk · 2653.00
- Discount Manager Food record 4 · Sora Pham Ivorydesk · Ivorydesk · 2677.00

### Accounts · Discount Manager Food

Table `b0135_party`.

- **Guest** (`guest_name`, string)
- **Favourite dish** (`favourite_dish`, string)
- **Usual covers** (`cover_count`, int)
- **Account** (`account_name`, string)
- **Due** (`due_on`, date)
- **Source** (`source_name`, string)

Sample rows already loaded:

- Discount Manager Food party 1 · Minh Tan Ivorydesk · Ivorydesk · 2616.00
- Discount Manager Food party 2 · Aya Pham Ivorydesk · Ivorydesk · 2640.00
- Discount Manager Food party 3 · Wei Tan Ivorydesk · Ivorydesk · 2664.00
- Discount Manager Food party 4 · Haruto Pham Ivorydesk · Ivorydesk · 2688.00

### Money · Ivorydesk

Table `b0135_cash`.

- **Money record** (`money_title`, string)
- **Net** (`net_amount`, decimal)
- **Currency** (`currency_code`, string)
- **Late fee** (`late_fee`, decimal)
- **Approved** (`approved_flag`, bool)
- **Money note** (`money_note`, text)

Sample rows already loaded:

- Discount Manager Food cash 1 · Linh Tan Ivorydesk · Ivorydesk · 2627.00
- Discount Manager Food cash 2 · Jiwoo Pham Ivorydesk · Ivorydesk · 2651.00
- Discount Manager Food cash 3 · An Tan Ivorydesk · Ivorydesk · 2675.00
- Discount Manager Food cash 4 · Riku Pham Ivorydesk · Ivorydesk · 2699.00

### Crew · Hanoi

Table `b0135_crew`.

- **Person** (`crew_name`, string)
- **Hired** (`hired_on`, date)
- **Active** (`active_crew`, bool)
- **Overtime ok** (`overtime_ok`, bool)
- **Badge** (`badge_code`, string)
- **Crew note** (`crew_note`, text)

Sample rows already loaded:

- Discount Manager Food crew 1 · Hana Tan Ivorydesk · Ivorydesk · 2638.00
- Discount Manager Food crew 2 · Kenji Pham Ivorydesk · Ivorydesk · 2662.00
- Discount Manager Food crew 3 · Mei Tan Ivorydesk · Ivorydesk · 2686.00
- Discount Manager Food crew 4 · Sora Pham Ivorydesk · Ivorydesk · 2710.00

### Suppliers · Discount Manager Food

Table `b0135_supply`.

- **Supplier** (`supplier_name`, string)
- **Next delivery** (`next_delivery`, date)
- **Preferred** (`preferred`, bool)
- **Quality ok** (`quality_ok`, bool)
- **Tax number** (`tax_number`, string)
- **Currency** (`currency_code`, string)

Sample rows already loaded:

- Discount Manager Food supply 1 · Minh Tan Ivorydesk · Ivorydesk · 2649.00
- Discount Manager Food supply 2 · Aya Pham Ivorydesk · Ivorydesk · 2673.00
- Discount Manager Food supply 3 · Wei Tan Ivorydesk · Ivorydesk · 2697.00
- Discount Manager Food supply 4 · Haruto Pham Ivorydesk · Ivorydesk · 2721.00

### Diary · Ivorydesk

Table `b0135_diary`.

- **Entry** (`entry_title`, string)
- **What happened** (`entry_body`, text)
- **File reference** (`attachment_ref`, string)
- **Minutes** (`minutes_spent`, int)
- **Cost impact** (`cost_impact`, decimal)
- **Next step** (`next_step`, string)

Sample rows already loaded:

- Discount Manager Food diary 1 · Linh Tan Ivorydesk · Ivorydesk · 2660.00
- Discount Manager Food diary 2 · Jiwoo Pham Ivorydesk · Ivorydesk · 2684.00
- Discount Manager Food diary 3 · An Tan Ivorydesk · Ivorydesk · 2708.00
- Discount Manager Food diary 4 · Riku Pham Ivorydesk · Ivorydesk · 2732.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Ivorydesk Owner | admin@example.com | password | Every book, settings, and users |
| Hana Tan Ivorydesk | manager@discount-manager-food.test | password | Money, crew, and suppliers |
| Kenji Pham Ivorydesk | staff@discount-manager-food.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Discount Manager Food**. The first sample already there is “Discount Manager Food record 1 · Hana Tan Ivorydesk · Ivorydesk”.
3. The lead checks **Money · Ivorydesk** and marks what was paid.
4. Crew changes go on **Crew · Hanoi**. Supplier changes go on **Suppliers · Discount Manager Food**.
5. The day closes with a line on **Diary · Ivorydesk**.
6. Settings is where the owner changes the logo, the Vietnam tax, or the VND label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Ivorydesk.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Ivorydesk uses it for the desk assistant: draft a reply, summarize **Diary · Ivorydesk**, or turn a restaurant note into a customer message in the language of Vietnam.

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

Ivorydesk uses it when a VND document has to print in the script Hanoi actually uses. An invoice prefix `IVOR-0135`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Discount Manager Food stay readable in the local script. A post, a knowledge article, or a record title from **Discount Manager Food** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Ivorydesk in Hanoi
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this restaurant desk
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

