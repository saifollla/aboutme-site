# AGENTS.md — Aizere's personal "About me" website

Instructions for AI coding agents (and humans) working in this folder. Read this before changing anything.

## 1. What this project is

This is a personal website for **Aizere**, a 3rd-year student at KBTU, School of Information Technologies and Engineering (2024–2028). She studied at NIS (2018–2024) with majors in CS and physics. Her cat is **Snoopie**. Her top artists are Eminem, The Beatles, Pink Floyd, Elvis Presley and 2Pac.

- **Audience:** friends and people who want to get to know the owner.
- **User goal:** learn about her on a phone or a computer.
- **Languages:** Kazakh (`kk`), Russian (`ru`), English (`en`). Every visible string must exist in all three.
- **Style:** a white → pink "girlie" theme. Playful, but readable and accessible.
- **Private area:** invited friends log in to see Snoopie's private photos. The owner has an admin page.
- **Hosting:** InfinityFree (free PHP + MySQL), served over HTTPS.

This is a university software-engineering project (SWE TSIS). The design documents are graded together with the code, so **code and docs must stay consistent.**

## 2. Folder map

```
SWE_TSIS/
├── AGENTS.md / CLAUDE.md              ← agent instructions (this file)
├── .gitignore                         ← keeps secrets, photos/, DBs, test output out of Git
├── .github/workflows/deploy.yml       ← CI/CD: tests, then FTPS upload of site/htdocs/ to InfinityFree
├── 01_requirements_specification.md   ← constraints C-xx, risks R-xx, exclusions EX-xx, FR-01…08,
│                                        NFR-01…08, user stories US-01…06, AC-01…15, backlog BL-xx,
│                                        auth threat model (§7)
├── 02_content_inventory.md            ← what personal data may be shown (public/private/omitted)
├── 03_privacy_ethics_risk_assessment.md ← PE-01…07, contact-method rules
├── 04_sitemap_and_wireframes.md       ← sitemap + desktop/mobile wireframes
├── 05_architecture.md                 ← architecture, navigation, i18n, storage
├── 06_design_decisions.md             ← DD-01…27 with trade-offs (palette, animations, sliders…)
├── diagrams/                          ← Mermaid sources (.mmd) + rendered .svg/.png
├── Requirements .pdf                  ← submitted version of the docs (do not edit)
├── logos/                             ← original KBTU / NIS / GTA6 logo files (source material)
├── photos/                            ← owner's own photos (my_photos/, cat-photos/) — PRIVATE source material
└── site/                              ← THE CODE (Git repository root)
    ├── README.md                      ← deploy guide (InfinityFree), local run, Git, security summary
    ├── tests/test_site.py             ← 74 end-to-end checks (ACs, headers, CSRF, XSS, SQLi, rate limits)
    ├── tests/visual.js                ← Playwright: layout 320–1920 px, keyboard, swipe, a11y, print
    └── htdocs/                        ← web root, uploaded as-is to InfinityFree "htdocs"
        ├── index.php                  ← home page: gathers data, renders partials/sections/*
        ├── login.php register.php logout.php gallery.php photo.php contact.php privacy.php 404.php setup.php
        ├── admin/index.php            ← owner-only admin (English only)
        ├── includes/                  ← bootstrap, helpers, components (render), content (data), stickers (SVG art),
        │                                Db, I18n, Auth, Csrf, RateLimiter, PhotoProcessor, Countdown,
        │                                illustrations, schema.{mysql,sqlite}.sql
        ├── partials/                  ← header, footer, icons (SVG sprite), error_page
        │   ├── sections/              ← home: hero (stickers + polaroid) · about (index card) · me (tabs) · contact (paper note)
        │   │   └── panels/            ← tab panels: experience · achievements · interests
        │   └── components/            ← reusable: sticker polaroid tabs chips flip_card timeline_item countdown
        │                                artist_card slider_controls section_title lang_switch alert form_field lightbox
        ├── lang/{kk,ru,en}.json       ← ALL user-facing text
        ├── private_storage/           ← uploaded private photos (never public)
        └── assets/
            ├── css/  base · layout · effects · print + components/*.css + pages/home.css
            ├── fonts/ lora.woff, lora-italic.woff (SIL OFL, subset incl. Kazakh) + LICENSE-Lora.txt
            ├── js/   main.js (entry, ES module) + modules/*.js (one feature per file)
            └── img/
```
`includes/`, `partials/`, `lang/`, `private_storage/` and `config.php` are blocked from the web by `.htaccess` (they answer 404). Keep it that way.

## 3. Hard constraints (from C-01…C-10)

- **Plain PHP 8.1+ (PDO), MySQL, HTML, CSS, vanilla JS. No frameworks, no npm packages in the site, and no build step.** What's in `htdocs/` is exactly what gets uploaded.
- InfinityFree has **no SSH, no cron, no Node and no PHP `mail()`**, and it has file-size and hit limits. So:
  - Scheduled cleanups run on user actions (the admin page load purges old messages and login attempts).
  - Contact messages are stored in the DB, not emailed.
  - Keep images small (WebP, ≤ 300 KB public).
- Do not put `php_value` or other unsupported directives in `.htaccess`: they cause a 500 on InfinityFree.
- **Never host music files or lyrics.** Music comes only from official Spotify embeds, loaded after a click.
- **No analytics, ads, trackers or third-party fonts/CDNs.** Everything is self-hosted. The site uses system fonts (they include all Kazakh letters).
- Public pages must still render if the database is down. `Db` is lazy, so only private pages and the contact form need it.

## 4. Commands

```bash
# Local server (from site/htdocs, with a development config.php — see site/README.md §3)
php -S 127.0.0.1:8080

# Lint every PHP file
find site/htdocs -name '*.php' -exec php -l {} \; | grep -v 'No syntax errors'

# JS syntax check (entry + every module)
for f in site/htdocs/assets/js/main.js site/htdocs/assets/js/modules/*.js; do node --check "$f"; done

# End-to-end tests (fresh SQLite DB + empty private folder, server running, setup NOT yet done)
TEST_DB=/abs/path/dev.sqlite TEST_PRIVATE=/abs/path/private python3 site/tests/test_site.py

# Browser/layout/a11y checks (needs Playwright)
node site/tests/visual.js
```
Development `config.php`: `'env' => 'development'`, `'force_https' => false`, `'db' => ['dsn' => 'sqlite:/abs/path/dev.sqlite', 'user' => null, 'pass' => null]`, `'setup_token' => 'test-token-123'`, and `private_storage` pointing at a temp folder. `test_site.py` expects exactly that token, and an owner `aizere` / `owner-pass-12345` that it creates itself.

## 4b. Deployment (CI/CD)

- The live site is https://aizere.gt.tc on InfinityFree. **Never** tell the owner to upload files by hand except `config.php` and `setup.php`.
- A push to `main` runs `.github/workflows/deploy.yml`:
  - The **test** job runs PHP lint, JS check, language-key parity and `tests/test_site.py`.
  - The **deploy** job (only after tests pass) syncs `site/htdocs/` → `htdocs/` over FTPS (`ftpupload.net`). It uses the secrets `FTP_USERNAME` and `FTP_PASSWORD`.
- The deploy excludes `config.php`, `setup.php` and `private_storage/*.webp|jpg`. Keep those exclusions.
- **Don't change the database schema in a deploy.** InfinityFree has no migrations; give the owner SQL to run in phpMyAdmin first.
- If you add a test, make sure it also runs in CI: Ubuntu, PHP 8.2, SQLite, no network, no browser.

## 5. How the code works (follow these patterns)

The code is split into **reusable components** (DD-28). Before you write new markup, CSS or JS, check whether a component already does it.

**Pages → sections → components.**
- A page file (`index.php`, `gallery.php`…) only loads data and calls `render('sections/…', [...])` or `render('components/…', [...])`.
- `render($view, $vars)` (in `includes/components.php`) includes `partials/<view>.php` with those variables and returns the HTML. **Each partial documents its variables in a doc comment at the top. Keep that comment up to date.**
- Components must be self-contained. They receive everything as variables and never read `$_GET`/`$_POST`. They escape their own output.
- Data that isn't text goes in `includes/content.php`: artists with Spotify IDs, fun facts, optional photo paths. Logic without HTML goes in a class (e.g. `Countdown.php`).

| Need | Use |
|---|---|
| Section heading with icon | `render('components/section_title', ['icon' => 'paw', 'text' => t('…')])` |
| Any form field (label, hint, error, counter, password toggle, ARIA) | `render('components/form_field', ['name' => …, 'label' => t(…), 'error' => …, 'attrs' => [...]])` |
| Success/error/info message | `render('components/alert', ['type' => 'error', 'text' => t(…), 'focus' => true])` |
| A slider | markup `[data-slider]` + `[data-slider-track]` with `li.slide` + `render('components/slider_controls', ['dotLabels' => [...], 'counter' => true])`; JS is automatic |
| Language links | `render('components/lang_switch', ['short' => true])` |
| Tabs (ARIA) | `render('components/tabs', ['label' => t(…), 'tabs' => [['id','label','icon','html'], …]])`. Links to `#<id>` open the tab automatically |
| Sticker that opens a tab | add to `content.php → stickers`, art in `includes/stickers.php`, label key `sticker.<id>` |
| Photo with tape | `render('components/polaroid', ['src','alt','caption','width','height'])` |
| Pills | `render('components/chips', ['items' => [...]])` |
| HTML attributes from an array | `attrs(['maxlength' => 50, 'required' => true])` |

**Other patterns:**
- Every page starts with `require __DIR__ . '/includes/bootstrap.php';`. Bootstrap loads the config, forces HTTPS, sends the security headers, starts a hardened session, picks the language and loads `components.php`.
- **Text:** use `te('key')` (translated + escaped) or `t('key', ['name' => …])` (raw). Never hard-code visible text except on the English-only admin page.
- **Escaping:** `e($value)` for every dynamic value. Components escape their own output, so pass them **raw translated text**. The only exceptions are variables documented as "HTML", such as `media`, `actions` and `extra`.
- **URLs:** `url('/path.php', [...])` for internal links (keeps `?lang=`) and `asset('assets/…')` for files (adds cache-busting).
- **Forms:**
  - Every POST form includes `<?= Csrf::field() ?>`, and every handler calls `Csrf::require()` first.
  - Use Post/Redirect/Get with `flash()`.
  - Render fields with `form_field`, which handles `aria-describedby`, `aria-invalid`, hints, errors and counters.
- **Database:** only `Db::one/all/value/exec/insert` with `?` placeholders. The only interpolated identifiers are language codes from `I18n::SUPPORTED`.
- **Auth:**
  - Private pages call `no_store()` and then `Auth::requireLogin('gallery')`; owner pages call `Auth::requireOwner()`.
  - Image endpoints answer 403 with no body bytes.
- **Private photos:** upload only through `PhotoProcessor::store()`, which strips EXIF/GPS and uses random names. Photos are served only by `photo.php`.
- **Icons:** `icon('heart')` uses the sprite in `partials/icons.php`. Illustrations are in `includes/illustrations.php`.

**CSS.**
- `base.css` holds the tokens, reset, utilities and shared keyframes, plus the global reduced-motion rule.
- One file per component in `css/components/`. Each file contains that component's own `prefers-reduced-motion` rules.
- `layout.css` holds the header, navigation, sections, simple pages and footer. `effects.css` holds the progress bar, reveal and paw trail. `pages/home.css` holds home-only bits.
- A page declares extra files in `$pageStyles` (e.g. `['components/gallery']`). `stylesheets()` adds the core files **in this order: base → buttons → forms → layout → page files → effects**. The order matters: layout overrides component defaults, for example hiding `.btn.header__account` on phones.
- **New component?** Add `css/components/<name>.css` and list it in `$pageStyles` of every page that uses it.

**JavaScript.**
- `main.js` is the entry point, loaded as `<script type="module">`. It only imports and calls `init*()` functions.
- Each feature is one module in `assets/js/modules/`. Each module finds its own elements via `data-*` hooks and **returns quietly if they aren't on the page**.
- Shared helpers (`$`, `$$`, `clamp`, `rafThrottle`, `storage`, `trapFocus`, `reduceMotion`) live in `modules/utils.js`. Don't duplicate them.
- `Slider` is a class. Other modules get a slider instance and listen to its `slidechange` event (see `music.js`).
- Imported modules have no `?v=`, so `.htaccess` sends `Cache-Control: no-cache` for `.js`. Keep that rule.
- **New feature?** Write `modules/<feature>.js` exporting `init<Feature>()`, then import and call it in `main.js`.
- It's progressive enhancement: everything must work and be visible without JS.

## 6. Security rules — do not weaken (NFR-05, threat model §7)

- HTTPS only (`force_https`), HSTS, cookies set to `Secure`, `HttpOnly`, `SameSite=Lax`, and `session_regenerate_id(true)` on login.
- **Content-Security-Policy:** `script-src 'self'`, `style-src 'self'`, `frame-src https://open.spotify.com`. **So: no inline `<script>`, no `onclick=` attributes and no `style="…"` attributes.** Set dynamic styles from JS via CSSOM (`el.style.x = …`, `setProperty`) or with classes.
- Passwords: `password_hash()`. Friends need at least 10 characters and the owner at least 12; the maximum is 128. Use the same generic error for a wrong username or a wrong password.
- **Rate limits** (do not change them without updating the docs and tests):
  - Login: 5 failures per username + IP per 15 minutes, and 20 per IP.
  - Contact form: 3 messages per IP per 10 minutes.
  - Sign-up: 10 bad invite codes per IP per hour.
- Invites: single use, expire after 7 days, stored only as SHA-256, and the clear code is shown once.
- IP addresses are stored only as a salted SHA-256 (`ip_hash()`).
- `setup.php` locks itself once an owner exists. Never add another way to create an owner.
- Never commit `config.php`, uploaded photos, `.sqlite` files or anything from `photos/`.

## 7. Privacy & content rules (02_content_inventory.md, 03_…)

| Detail | Rule |
|---|---|
| First name "Aizere" (kk/ru "Айзере") | Public. The name comes from `config.php → owner_name`, so never hard-code it. |
| Her photo (cropped, no metadata), work as Android developer (no employer named), self-employed tutor (programming, English, math, IELTS), IELTS 7.0, Kanye West concert in Istanbul | Public (owner's choice, 2026-12-02). No dates or employer names were given, so don't invent them. |
| Achievement proof photos (`assets/img/achievements/`): IELTS selfie with the results folder, Kanye West stage view, GTA 6 selfie; cooking photos (`assets/img/cooking/`) | Public (owner's choice, 2026-12-02, DD-30). Re-encoded as WebP with **no metadata** (the originals had GPS). The name / birth date / candidate number on the IELTS folder are **blurred**; wine bottles cropped out of the waffles photo; strangers at the concert are only seen from behind. Dates in the captions come from the photo files; correct them in `lang/*.json` if wrong. |
| KBTU / School of IT & Engineering / 2024–2028 / 3rd year | Public |
| NIS 2018–2024, CS & physics | Public |
| Snoopie's name | Public. **Snoopie's photos are Private**: login-only, `private_storage/`. At most one public teaser image (`assets/img/snoopie-teaser.webp`) if the owner chooses. |
| Music taste, interests, plans, fun facts | Public |
| Friends' usernames | Private (owner only) |
| Surname, birth date, age, city, address, phone, personal/university email, group/student ID, schedule, live location | **Omitted.** Never add them anywhere: page source, alt text, image metadata, Git history. |

- **Contact:** only the on-site form. Never show the owner's email or phone.
- **Other people:** don't add photos or names of friends or family unless the owner confirms written consent (consent log in `02_content_inventory.md`).
- **Copyright:**
  - No artist photos, album covers, lyrics or audio files. Artist cards use self-drawn vinyl SVGs with generic icons.
  - The KBTU/NIS logos are used small in the timeline (owners: the institutions).
  - The GTA 6 logo is **not** used: it's a trademark, and the provided JPEG has a baked-in checkerboard.
  - The GTA 6 proof photo is the owner's own selfie in front of her TV; the game art on screen appears incidentally. Don't crop it to just the game art or use it as a logo.
- **Honesty:**
  - "Become happy" is labelled as a fun fact. GTA 6 is shown as a normal achievement, without the "fun fact" badge (owner's choice, 2026-12-02).
  - Never invent achievements, grades, certificates or dates.
  - The graduation date is shown as "expected".
- **AI-written text is a draft.** Kazakh and Russian strings need native-speaker review. Don't add gender stereotypes. In Russian the owner is «студентка» and Snoopie is «котик».

## 8. Internationalisation rules (FR-01, DD-17)

- The language is chosen in this order: `?lang=` → `lang` cookie → `Accept-Language` → `en`. Only `kk`, `ru` and `en` are valid.
- **Adding or changing text:** edit **all three** `lang/*.json` files with the **same key**. Keys are dotted and grouped by section (`hero.s1.title`, `contact.err.rate`…).
- **Plurals:** use an object, read with `I18n::plural('unit.month', $n)`:
  - `ru` → `one/few/many` (1 месяц, 2 месяца, 5 месяцев)
  - `en` → `one/other`
  - `kk` → `other` only (5 ай; Kazakh does not pluralise after numbers)
- Artist names and brand names stay in Latin script in every language.
- The language switcher shows `Қаз | Рус | Eng`, uses `aria-current` for the active language, gives each link a `lang` attribute, and does not use flags.
- **Adding a language:** add `lang/xx.json` and `'xx'` to `I18n::SUPPORTED`. No other PHP changes should be needed (NFR-07).

## 9. Design system (DD-01…DD-27)

**Palette.** All contrast ratios are measured. Never use Candy or Line for text.

| Token | Hex | Use |
|---|---|---|
| `--white` | `#FFFFFF` | main background, cards |
| `--mist` | `#FFF5F8` | alternate section background |
| `--soft` | `#FFE4EE` | gradient end, badges |
| `--candy` | `#F48FB1` | **decoration only** (2.2:1) |
| `--rose` | `#C2185B` | buttons/links, white text on it 5.87:1 |
| `--berry` | `#AD1457` | hover |
| `--ink` | `#2E2A32` | body text 14:1 |
| `--gray` | `#6B6470` | secondary text, input borders 5.7:1 |
| `--line` | `#F3D3DF` | decorative dividers only |

- About 60% white, 30% light pink, 10% strong pink. Sections alternate white and mist. Text on a gradient must pass contrast against its pinkest point.
- **Mobile-first.** Breakpoints: 600 / 760 / 900 / 1024 / 1100 px. No horizontal scroll from 320 to 1920 px. Touch targets are at least 44×44 px.
- **Accessibility (WCAG 2.2 AA):**
  - One `<h1>` per page, a skip link, visible `:focus-visible`, and labels on every field.
  - Alt text in all three languages. The admin upload requires alt text in all three.
  - Focus traps in the mobile menu and the lightbox.
  - **Every animation must respect `prefers-reduced-motion`**: switch it off or turn it into a simple fade.
- **Animation rules:**
  - Animate only `transform` and `opacity`. Keep UI animations to 150–400 ms.
  - Nothing auto-advances: the hero slider has no autoplay.
  - Pause decorations when they are off-screen. Never hijack scrolling.
- **Look (DD-29):** notebook-paper background (`.paper`), stickers with a white die-cut outline (`--sticker-outline`), polaroids and cards with washi tape (`.tape`), and a torn paper note for the contact form. Headings use **Lora** (`--font-head`, self-hosted); its italic is the "handwritten" style. Body text uses the system font. Never load fonts from Google.
- **Public photos:** only `assets/img/me.webp` and `assets/img/snoopie-teaser.webp`. Both are cropped and have their metadata stripped. Other cat photos go to the private gallery through Admin only. The originals in `photos/` contain GPS data and are never published.
- **Implemented features:**
  - Hero slider (3 slides) and artist carousel share one native **scroll-snap** slider with JS extras: arrows, dots, keyboard, mouse drag.
  - The Spotify player is **click-to-load**, and switching cards closes the player.
  - Walking paw on the education timeline, light hero parallax, a scroll-progress bar, and fact cards that flip and can be dragged.
  - Graduation countdown, calculated server-side.
  - Print CV through `print.css` (browser Print only; the owner removed the print buttons on 2026-12-02), which never prints private content.
  - Timelines (work and education) are listed newest first: expected/current at the top, earlier below.
  - Paw cursor trail on desktop only: a toggle remembered in `localStorage`, at most 8 paws, paused over forms.
- **Performance budget:** the first load stays under 1 MB (currently about 25 KB gzipped), LCP under 2.5 s on 4G, images in WebP with `width`/`height` set and `loading="lazy"` below the fold.

## 10. Definition of done for any change

1. Requirements still met. If behaviour changes, update the matching doc (`01_…` FR/NFR/AC/backlog, `05_architecture.md`, `06_design_decisions.md` as a new or edited DD with its trade-off) and reference the IDs in your summary.
2. Text exists in kk/ru/en with identical keys. Run the key-parity check: compare the key sets of the three JSON files.
3. `php -l` is clean, `node --check` is clean for `main.js` and every module, and `tests/test_site.py` passes 74/74 on a fresh DB. Add tests for new behaviour.
4. Checked at 360 px and 1280 px, with keyboard only, and with reduced motion on.
5. No new secrets, personal data, third-party requests or inline scripts/styles.
6. Code in `site/htdocs/` stays uploadable as-is to InfinityFree.
7. Reuse before you add: no copy-pasted markup, CSS or JS. Put repeated things in a component, a CSS component file or a module.

## 11. Open items / owner to-dos

- Real graduation date in `config.php` (currently `2028-06-30`, labelled "expected").
- Native-speaker review of `lang/kk.json` and `lang/ru.json`.
- Owner photos: `assets/img/me.webp` (optional avatar), `assets/img/snoopie-teaser.webp` (optional public teaser). Private cat photos go through **Admin → Photos**, never into `htdocs/` directly.
- Content inventory row CI-28 → logos are now *Public (source: official logos, owners KBTU/NIS)*.
- The site is not deployed yet. The steps are in `site/README.md` §2. After deploying, verify that HTTP redirects to HTTPS, that the blocked folders answer 404, and that `photo.php` answers 403 when logged out.
