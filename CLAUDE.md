# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## Project

Custom WordPress theme "PostSrl" for https://postsrl.com (Post S.r.l.), built from the client's HTML design (`D:\Clienti\Post\figma`: `index.html`, `privacy.html`, `cookie-policy.html`, privacy PDFs). Developed inside Docker; no build step, test suite or linter.

## AI content (`ai/`)

Each developer's AI-related material (personal notes, prompts, work logs, credentials notes) lives in `ai/`, which is git-ignored. Look there for additional context before starting work, and save new AI notes there rather than in the repo root. Personal Claude instructions go in `ai/CLAUDE.local.md`, imported below (ignored if the file doesn't exist):

@ai/CLAUDE.local.md

## Changelog

`CHANGELOG.md` is the shared log of theme versions, newest first (Semantic Versioning, `0.x` while in development, `1.0.0` = final site launch). Before a change is committed, add an entry at the top, right below the `---` line (`## [x.y.z] · YYYY-MM-DD · Name Surname · branch`, then high-level bullets in Italian), or extend the top entry if it hasn't been committed yet.

Bump the version yourself as part of the work, without being asked: MINOR only for new functionality (new pages, templates, sections, features); PATCH for fixes and for layout, graphics or CSS-only changes, including design materials (fonts, logo, images, favicon). Bump once per commit-sized batch of work, not once per file. A version bump must update `Version:` in `wp-content/themes/postsrl/style.css` too, so WordPress shows it in Appearance → Themes (it is also the cache-busting version of the theme assets).

## Commands

```bash
docker compose up -d                       # WordPress on http://localhost:9040, phpMyAdmin on :9041, Mailpit on :9042
docker compose run --rm wpcli wp <command> # WP-CLI (Git Bash: prefix MSYS_NO_PATHCONV=1 when passing container paths)
```

WordPress core and plugins live in the Docker volume `post_wp_core` (filled by the image on first start); only the theme (`wp-content/themes/postsrl`), `docker/wp-config.php` and `docker/php.ini` are mounted from the repo. Database and uploads are in the git-ignored `.data/`.

## Production

Register.it hosting (teamblue platform), PHP 8.4, MySQL 8.0, no SSH or WP-CLI. FTP host `postsr.ftp.tb-hosting.com` (plain FTP, no TLS), document root `www/`. Credentials are never committed (FTP and database are in the git-ignored `istruzioni.txt` / `ai/`). The production `wp-config.php` exists only on the server. Deploy = upload the changed theme files to `www/wp-content/themes/postsrl/`; database changes need a temporary PHP script (random key in the name and query string, deleted right after use).

## Architecture

- `wp-content/themes/postsrl/` is the only deployed code.
- `header.php` / `footer.php` follow the design and print the site header/footer; each template opens and closes its own `<main>`.
- Page templates live in `page-templates/` (`Template Name:` header). There is deliberately no `front-page.php`: it would override the template chosen for the front page.
- Home: page "Home" with template "Home" (`page-templates/home.php`), set as static front page, plus one partial per section in `template-parts/home/` (hero, chi-siamo, cosa-facciamo, ai-metrik, metodo, principi, contatti).
- Assets: `assets/css/main.css` (design CSS; colours are CSS variables in `:root`), `assets/js/main.js` (mobile menu, contact form), `assets/img/`. Poppins from Google Fonts. Enqueued in `functions.php` with the theme version.
- Legal pages: template "Testo legale" (`page-templates/legal.php`) with its own `header-legal.php` / `footer-legal.php` and `assets/css/legal.css` (no `main.css`/`main.js` there), as in the design's `privacy.html` / `cookie-policy.html`. Pages `privacy-policy` (WP's privacy page, `wp_page_for_privacy_policy`) and `cookie-policy`; body = page content (a Custom HTML block), falling back to `template-parts/legal/<slug>.html`; subtitle = page excerpt, falling back to the design value (`inc/legal.php`). The 4 privacy PDFs are in `assets/docs/`. Footer links and the form consent link use `postsrl_legal_links()` / `postsrl_legal_url()`. `noindex` on these pages.
- Contact form: `assets/js/main.js` posts JSON to the REST route `postsrl/v1/contatti` (`inc/contact-form.php`): validation, honeypot `_honey`, max 5 submissions per IP every 10 minutes; each request is saved as a private `postsrl_richiesta` post (wp-admin → "Richieste", column "Email inviata") and mailed with `wp_mail()` to `postsrl_form_email()` (default `marketing@redabissi.com`, override with the `POSTSRL_FORM_EMAIL` constant in `wp-config.php`), Reply-To = the visitor. Production sends through the hosting's PHP mail as `wordpress@postsrl.com` (SPF of postsrl.com includes `spf.webapps.net`). Locally, `docker/mu-plugins/mailpit.php` (mounted only by Docker, never deploy it) routes mail to Mailpit on http://localhost:9042. Fallback if mail ever stops working: Contact Form 7 (user's choice).
- Texts are still hard-coded from the design: when ACF/SCF fields are introduced, keep the design content as fallback in the theme so pages render identically with the plugin off, and pre-fill the fields with the same content locally and in production.
- Text domain `postsrl`, PHP function prefix `postsrl_`. Code comments and the README are written in Italian.
