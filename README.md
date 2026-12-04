# Lumina Learn - COS10026 Part 2

A student EdTech recruitment website built with PHP, MySQL and CSS.

## Part 1 preview and Part 2

- [Part 1 static website preview](https://voliad.github.io/test-web-tech/) - the earlier HTML/CSS version, hosted in the team's separate preview repository. Home, Jobs, Apply and About URLs were checked on 5 December 2026 and returned HTTP 200. This preview may differ from the current Part 2 interface.
- Part 2 extends the website with PHP includes, MySQL job and contribution data, application processing and authenticated HR management. Follow the local setup below to test these features.
- GitHub Pages does not execute PHP or provide MySQL. The group repository's Pages URL currently displays this repository's documentation rather than the running Part 2 application.

## Run locally

1. Start Apache and MySQL in XAMPP (or use a PHP server with the mysqli extension).
2. Place this folder inside the web server document root, keeping its structure.
3. In phpMyAdmin, import `database/lumina_db.sql` first. Select `lumina_db`, then import `database/jobs.sql`, `database/user_table (1).sql` and `database/about.sql`.
4. Check `settings.php`: host `localhost`, user `root`, empty password, database `lumina_db` are the supplied local defaults. Adjust them for your environment.
5. Open `http://localhost/<folder-name>/index.php`. Live Server and GitHub Pages do not execute PHP.

For PHP's development server, run `php -S 127.0.0.1:8000` in this folder, keep MySQL running, and open `http://127.0.0.1:8000/index.php`.

## Pages

- `index.php`: company introduction and navigation.
- `jobs.php`: database-driven job listings and keyword search.
- `apply.php` and `process_eoi.php`: application form, server-side validation and EOI storage.
- `login.php`, `manage.php`, `logout.php`: HR authentication and application management.
- `about.php`: team profiles and Part 1/Part 2 contributions from MySQL, read through `inc/about-data.inc`.
- `inc/`: shared header, navigation and footer; `styles.css`: shared styling; `images/`: site assets.

## Local demo login

The supplied user SQL seeds username `admin` with password `123`. This is a classroom demo account. Existing accounts are preserved by the import; login upgrades a matching plaintext password to a hash.

## Verification and remaining check

PHP/INC syntax checks passed. A synthetic valid application was saved to MySQL with New status and its EOI reference was verified; the test row was then removed. Invalid email, mismatched state/postcode and missing skills were rejected. All four About records contain Part 1 and Part 2 contributions.

`manage.php` still has a stylesheet tag before `session_start()` and its redirect. Local testing returned the expected 302 redirect, but this should be reviewed because sending HTML before headers can fail when output buffering is disabled. This file has not been changed in this update. Full authenticated management and final validator/WAVE checks are still pending.

## Project

- [Group repository](https://github.com/NguyenHieu-P/PROJECT-WEB-COS10026)
- [Jira board](https://hyo2108.atlassian.net/jira/software/projects/SCRUM/boards/1)

This README explains setup and verification; source comments retain the relevant design and assistance acknowledgements.