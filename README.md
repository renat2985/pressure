# MyWorld Pressure

[<img src="assets/banner.png" width="100%" alt="MyWorld Pressure, a self-hosted blood pressure diary with readings, medication records, and reminders">](https://myworld.lv/pressure/en.html)

**[Website](https://myworld.lv/pressure/en.html) · [Hosted diary](https://myworld.lv/pressure.php?lang=en) · [Self-hosting](#self-hosting) · [Downloads](https://github.com/renat2985/pressure/releases) · [Changelog](CHANGELOG.md)**

A mobile-first diary for blood pressure, pulse, and medication. Self-host it with one `pressure.php` file and keep your journal in private JSON storage. The interface is available in English, Latvian, and Russian.

## Features

- Record systolic and diastolic pressure, pulse, medication doses, labels, and notes. Find entries through a searchable history and a weekly calendar.
- Explore 7, 14, 21, 30, or 90 days of readings. Compare morning and evening averages, view medication markers and pulse on the same date range, and open individual records from chart points.
- Keep a medication list, create an optional daily medication plan, and review readings recorded before and after a dose. View recorded intake counts and amounts when doses use a consistent unit.
- Set morning, evening, and follow-up measurement reminders. Enable optional web push for reminders while the diary is closed.
- Keep a personal diary or enable multiple accounts. Share a diary with view-only or edit access and revoke access from Settings.
- Export readings as CSV or print a date-range report that you can save as PDF. Download and restore JSON backups.
- Install the diary on your home screen. Choose a theme, accent colour, and text size.

## Screenshots

The mobile screens show fictional records. Click a screenshot to open it at full size.

| Home | New reading | History |
| :---: | :---: | :---: |
| [<img src="assets/screenshots/home.jpg" width="230" alt="Weekly diary and latest reading">](assets/screenshots/home.jpg) | [<img src="assets/screenshots/measurement.jpg" width="230" alt="Blood pressure and pulse entry form">](assets/screenshots/measurement.jpg) | [<img src="assets/screenshots/history.jpg" width="230" alt="Entry history with type and label filters">](assets/screenshots/history.jpg) |

| Statistics | Before and after a dose | Medication list |
| :---: | :---: | :---: |
| [<img src="assets/screenshots/statistics.jpg" width="230" alt="Blood pressure and pulse charts">](assets/screenshots/statistics.jpg) | [<img src="assets/screenshots/comparison.jpg" width="230" alt="A comparison of readings around a recorded dose">](assets/screenshots/comparison.jpg) | [<img src="assets/screenshots/medications.jpg" width="230" alt="Medication list and dose shortcuts">](assets/screenshots/medications.jpg) |

| Reminder settings | In-app reminder |
| :---: | :---: |
| [<img src="assets/screenshots/reminders.jpg" width="230" alt="Daily and follow-up reminder controls">](assets/screenshots/reminders.jpg) | [<img src="assets/screenshots/alert.jpg" width="230" alt="A reminder to take a measurement">](assets/screenshots/alert.jpg) |

## Self-hosting

Use a supported PHP 8 release and HTTPS for public hosting. PHP sessions must be available, and the PHP process needs permission to write to a private directory outside the web root.

1. [Download `pressure.php`](https://github.com/renat2985/pressure/releases/latest/download/pressure.php).
2. Upload it to your hosting and open `/pressure.php`. Add `?lang=en` for English.
3. Create an owner password of at least 10 characters and record your first reading. Complete the owner setup before sharing the URL, since the first setup creates the owner account.

### Try it locally

```sh
git clone https://github.com/renat2985/pressure.git
cd pressure
php -S 127.0.0.1:8080
```

Open [http://127.0.0.1:8080/pressure.php?lang=en](http://127.0.0.1:8080/pressure.php?lang=en). The same command works from a folder containing just the downloaded file.

### Install on your phone

Open the app over HTTPS and choose **Settings → Install app**. The sign-in screen also has an installation card. Use the globe button to change the language, or open **Settings → Language** after signing in.

- **Android** — use the install prompt or the Chrome menu.
- **iPhone and iPad** — in Safari, tap **Share → Add to Home Screen**, then open the diary from its icon.

### Optional push reminders

Enable the PHP cURL and OpenSSL extensions in the web and CLI versions of PHP. Schedule the reminder worker to run once a minute with the same hosting user and private storage settings as the diary. For example, add this line to your crontab and substitute the absolute path to the app:

```cron
* * * * * /usr/bin/php /absolute/path/to/pressure.php --send-reminders
```

If the web app uses a custom `PRESSURE_DATA`, set the same value for the scheduled command. If the file sits in a subdirectory of the web root, set `PRESSURE_WEB_ROOT` to that web root for the command.

For shared hosting that supports HTTP cron jobs, the administrator can open **Settings → Measurement reminders → HTTPS cron**, generate a command containing a private key, and configure the hosting scheduler to run that command every minute. Keep the key private.

In the app, open **Settings → Measurement reminders** and choose **Enable push notifications**, then **Test push notifications**. On iPhone and iPad, test from the installed home screen app.

## Accounts and sharing

For a standalone installation, sign in as the owner and open **Settings → Accounts → Enable accounts** to choose an administrator username and display name. You can control registration and manage user accounts from the same settings. Under **Settings → Sharing**, create an invitation with view-only or edit access.

When Pressure and [Money Manager](https://github.com/renat2985/money-manager) run side by side with a compatible account registry, Pressure can use the Money Manager accounts. The diary and its sharing permissions are stored separately.

## Storage and backups

Pressure creates a private `journal.json` in an installation-specific directory next to the web root. Set `PRESSURE_DATA` to an absolute `.json` path outside the web root to choose a different location. Account journals and sharing metadata are stored in the same private directory.

Use **Settings → Export and backups** to download a JSON backup, export CSV, or open a report for printing or saving as PDF. Keep journal data, account files, credentials, and exports outside source control.

## Feedback and contributions

Use [GitHub Issues](https://github.com/renat2985/pressure/issues/new/choose) for bugs and feature requests. See [Contributing](CONTRIBUTING.md) for what to include and [Security](SECURITY.md) for private vulnerability reports.

## License and credits

Copyright © 2026 Renat K. (renat2985) for the original MyWorld Pressure contributions. [Original project repository](https://github.com/renat2985/pressure).

MyWorld Pressure is licensed under the [GNU Affero General Public License v3.0 only](LICENSE). It reuses interface code and styles from [Money Manager](https://github.com/renat2985/money-manager) and includes selected styles, utilities, and icon artwork from [openGym](https://github.com/DuarteSantos8/openGym/tree/e4a68a9), copyright © 2026 Duarte Santos. The running app links to its corresponding single-file source.

The attribution term in `pressure.php`, under AGPL v3 § 7(b), requires preserving the copyright notice and original project URL in the source and displayed legal notices of versions containing these original contributions.
