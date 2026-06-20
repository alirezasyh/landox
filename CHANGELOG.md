# Changelog

All notable changes to this project are documented here.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/).

## [Unreleased]

### Changed
- Moved SMS, payment, device registry, and notification credentials from source code to environment variables (`config/integrations.php`)
- Updated `.env.example` with integration settings
- Replaced default Laravel README with project documentation

### Security
- Removed hard-coded Melipayamak, payment gateway, device registry, and Telegram credentials from the codebase

## [1.0.0] - 2024-06-18

First stable feature set for retail customer club operations.

### Added
- **Customer club core** — customer records, per-store options, purchase history
- **Welcome & thank-you SMS** — configurable templates with variable substitution
- **Loyalty scoring** — amount-based or fixed-point rules per purchase
- **SMS templates** — pattern and free-text templates with Melipayamak integration
- **Marketing campaigns** — bulk SMS with history tracking
- **Customer groups** — manual segmentation and group messaging
- **Services module** — tag purchases by service quality (good/bad) and message segments
- **Analytics** — sales charts, age/gender breakdowns, overview dashboard
- **Birthday list** — customers filtered by birth date
- **Automations** — scheduled SMS to individual customers
- **Device API** — POS/tablet integration (customer lookup, purchase, groups, services)
- **OTP login** — passwordless authentication by SMS code
- **Mobile / Sanctum API** — full REST API for authenticated clients
- **Admin API** — multi-store dashboard and template approval workflows
- **Jalali calendar** — Persian date input and display via `morilog/jalali`

### Infrastructure
- Laravel 10 application skeleton
- MySQL schema via migrations (March 2023 – June 2024)

[Unreleased]: https://github.com/YOUR_USERNAME/landox-backend/compare/v1.0.0...HEAD
[1.0.0]: https://github.com/YOUR_USERNAME/landox-backend/releases/tag/v1.0.0
