# Landox — Retail Customer Club

Landox is a Laravel-based customer loyalty platform designed for Iranian retail stores. It helps shop owners register customers at checkout, send automated SMS messages, track purchase history, calculate loyalty points, run marketing campaigns, and analyze customer demographics and sales trends.

The admin panel is Persian (RTL). The API supports both web dashboards and in-store POS/tablet devices.

## Features

### Customer management
- Register customers by mobile number at the point of sale
- Store profile data: name, gender, birthday (Jalali calendar support)
- Search, edit, and segment customers
- Customer detail pages with purchase history

### SMS automation
- **Welcome SMS** when a new customer is registered
- **Thank-you SMS** after a purchase (with placeholders: `{name}`, `{price}`, `{phone}`)
- SMS templates and pattern-based messaging (Melipayamak shared patterns)
- Scheduled / automated SMS (birthdays, follow-ups)
- Bulk SMS to customer groups or service-based segments
- SMS credit balance per store account

### Loyalty & analytics
- Configurable loyalty scoring (fixed points or amount-based rules)
- Dashboard with sales charts and recent activity
- Customer analytics: age distribution, gender breakdown
- Purchase history and revenue overview
- **Services** module: tag purchases as good/bad service experiences and message those segments
- **Groups**: manual customer segmentation

### Marketing
- Campaign SMS to selected audiences
- Marketing history tracking

### Device integration
- REST API for POS tablets and in-store devices
- Device pairing via MAC address + activation code
- Endpoints for customer lookup, purchase submission, welcome SMS, groups, and services

### Authentication
- Phone + password login
- OTP login flow
- Laravel Sanctum for mobile/API clients

## Tech stack

| Layer | Technology |
|-------|------------|
| Backend | PHP 8.1+, Laravel 10 |
| Database | MySQL |
| Auth API | Laravel Sanctum |
| SMS | Melipayamak (Payamak Panel), IPPanel |
| Calendar | Jalali dates via `morilog/jalali` |
| Frontend | Blade templates, Metronic theme, jQuery |

## Requirements

- PHP >= 8.1 with extensions: `curl`, `mbstring`, `openssl`, `pdo_mysql`, `soap`, `tokenizer`, `xml`
- Composer 2.x
- MySQL 5.7+ / MariaDB 10.3+
- Node.js 18+ (optional, for asset building)

## Installation

```bash
# Clone the repository
git clone https://github.com/alirezasyh/landox.git
cd landox-backend

# Install PHP dependencies
composer install

# Configure environment
cp .env.example .env
php artisan key:generate

# Edit .env — set database credentials and SMS provider keys

# Run migrations
php artisan migrate

# Link public storage (if needed)
php artisan storage:link

# Start the development server
php artisan serve
```

Create the first store account manually in the database or via the registration API (see [Configuration](#configuration)).

## Configuration

All sensitive credentials belong in `.env`. **Never commit `.env` to version control.**

### SMS (required for messaging)

Configure your Melipayamak / Payamak Panel account:

```env
MELIPAYAMAK_USERNAME=your_username
MELIPAYAMAK_PASSWORD=your_password
MELIPAYAMAK_SENDER=your_sender_line
```

For IPPanel (alternative):

```env
IPPANEL_API_KEY=your_api_key
```

Each store can also override SMS credentials in the `options` table (`sms_panel_username`, `sms_panel_password`, `sms_panel_sendline`).

### Optional integrations

| Variable | Purpose |
|----------|---------|
| `REGISTER_CLIENT_API_KEY` | Provision new store accounts via `/api/registerClient` |
| `BALANCE_API_KEY` | Top up SMS credits via `/api/addBalanceByApi` |
| `DEVICE_REGISTRY_URL` / `DEVICE_REGISTRY_API_KEY` | External device registry; omit to use local codes |
| `PAYMENT_API_URL` / `PAYMENT_API_KEY` | Custom payment gateway for SMS top-ups |
| `PAYPING_TOKEN` | PayPing payment verification |
| `TELEGRAM_*` | Admin notifications when SMS templates change |

See `.env.example` for the full list.

## API overview

Public device endpoints (no Sanctum token; authenticated by device MAC + code):

| Method | Endpoint | Description |
|--------|----------|-------------|
| POST | `/api/addOrGetCustomer` | Find or create customer by phone |
| POST | `/api/sendWelcome` | Send welcome SMS |
| POST | `/api/submitPurchase` | Record purchase, optional thank-you SMS, loyalty points |
| POST | `/api/getGroups` | List customer groups |
| POST | `/api/addToGp` | Add customer to group |
| POST | `/api/getServices` | List service tags |
| POST | `/api/updateProfile` | Update customer profile |

Authenticated routes (`Authorization: Bearer {token}` via Sanctum) include customers, shopping history, marketing, settings, analytics, groups, services, SMS templates, and automations. See `routes/api.php` for the complete list.

Web dashboard routes are defined in `routes/web.php`.

## Project structure

```
app/
├── Helpers/Helper.php          # SMS, scoring, Jalali date utilities
├── Http/Controllers/           # Web + API controllers
├── Models/                     # Eloquent models
└── Repositories/               # Business logic layer
database/migrations/            # Schema definitions
resources/views/                # Blade UI (Persian)
routes/
├── web.php                     # Dashboard routes
└── api.php                     # REST API
config/integrations.php         # External service configuration
```

## Security notes before publishing

1. Copy `.env.example` to `.env` and fill in your own keys.
2. Set `APP_DEBUG=false` in production.
3. Rotate any credentials that were previously hard-coded in source files.
4. Protect registration and balance API endpoints with strong random keys.
5. Review unauthenticated GET routes in `routes/api.php` if exposing the API publicly.
6. Do not commit `vendor/`, `storage/logs/`, or compiled view cache.

## License

This project is open-source software licensed under the [MIT License](https://opensource.org/licenses/MIT).
