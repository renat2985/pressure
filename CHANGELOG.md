# Changelog

## v1.1.0 · 2026-12-23

- Create an optional daily medication plan, track scheduled doses and recorded intake, and manage the plan from the medication section.
- View medication intake statistics, including recorded doses and amounts for one medicine when units are consistent.
- Run reminder dispatch through an authenticated HTTPS cron endpoint as an alternative to PHP CLI on shared hosting. Generate the private command in Settings.
- The weekly calendar indicates relative daily record counts. The redesigned sign-in screen remembers appearance and includes a home-screen installation card.
- Switch languages from a compact globe menu or the Settings language picker. Improved touch dismissal and embedded home-screen icons, with a dark iOS startup screen.
- Settings displays the installed release version. Fixed localized status messages after pull-to-refresh.

## v1.0.1 · 2026-12-09

- Credit Renat (renat2985) on the sign-in and settings screens and link to the original GitHub repository. The source includes the project attribution and preserves the openGym notices.

## v1.0.0

- First standalone release of MyWorld Pressure as a single PHP file.
- Includes measurement and medication history, interactive charts, optional push reminders, diary sharing, and CSV, JSON, and print/PDF exports.
- Date-based charts use the same selected period. The push test displays provider error codes, and requests to Apple omit the optional topic header.
