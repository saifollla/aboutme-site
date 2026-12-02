# About me: Aizere's personal website

This is a personal website in **Kazakh, Russian and English**. It works on phones, tablets and desktops in a **white → pink** design. It has a real login, and the **private photo gallery** of Snoopie is visible only to friends you invite.

Plain **PHP 8 + MySQL + HTML/CSS/vanilla JS**. There is no framework and no build step, so it runs on **InfinityFree** free hosting.

Design documents: `../01_requirements_specification.md` … `../06_design_decisions.md`, `../diagrams/`.

---

## 1. What is inside

```
site/
├── README.md                 ← this file
├── .gitignore
├── tests/                    ← automated tests (run on your computer, not uploaded)
│   ├── test_site.py          ← 81 checks: AC-01…AC-15, security headers, CSRF, XSS, SQLi…
│   └── visual.js             ← browser checks: 320–1920 px layout, keyboard, swipe, a11y
└── htdocs/                   ← UPLOAD THE CONTENTS OF THIS FOLDER to InfinityFree "htdocs"
    ├── index.php             ← home page: gathers data, renders the sections
    ├── login.php  register.php  logout.php
    ├── gallery.php           ← 🔒 private gallery (friends only)
    ├── photo.php             ← 🔒 streams a private photo only after a session check
    ├── contact.php           ← saves contact messages (CSRF + honeypot + rate limit)
    ├── privacy.php  404.php
    ├── admin/index.php       ← 🔒 owner only: invites, users, photo upload, messages
    ├── setup.php             ← ONE-TIME: creates tables + owner account (delete after use)
    ├── config.example.php    ← copy to config.php and fill in
    ├── .htaccess             ← blocks private folders, caching, 404 page
    ├── includes/  ⛔          ← PHP logic: bootstrap, helpers, components (render), content (data),
    │                            Auth, I18n, Csrf, RateLimiter, Db, PhotoProcessor, Countdown, SQL schema
    ├── partials/  ⛔          ← header, footer, icons, error page
    │   ├── sections/         ← home: hero (stickers), about, me (tabs) + panels/, contact (paper note)
    │   └── components/       ← reusable templates: sticker, polaroid, tabs, form_field, alert, artist_card, …
    ├── lang/      ⛔          ← kk.json  ru.json  en.json  (all texts)
    ├── private_storage/ ⛔    ← uploaded private photos (random names, never public)
    └── assets/
        ├── css/              ← base, layout, effects, print + components/*.css + pages/home.css
        ├── js/               ← main.js (entry) + modules/*.js (one feature per file)
        ├── fonts/            ← Lora (self-hosted, SIL OFL)
        └── img/              ← logos, favicon, me.webp, snoopie-teaser.webp (public, metadata removed)
```
⛔ = blocked from the web (answers 404).

### Requirements → where they are implemented
| Requirement | Where |
|---|---|
| FR-01 three languages, remembered, `?lang=` in URL, `<html lang>` | `includes/I18n.php`, `lang/*.json`, header switcher |
| FR-02 public sections | `index.php` → `partials/sections/*.php` |
| FR-03 swipe carousel, arrows, keyboard, click-to-load Spotify | `partials/sections/music.php`, `components/artist_card.php`, `js/modules/slider.js` + `music.js`, data in `includes/content.php` |
| FR-04 invite-only sign-up, login | `register.php`, `login.php`, `includes/Auth.php` |
| FR-05 logout, 30 min idle / 8 h absolute timeout | `includes/Auth.php` |
| FR-06 private gallery via session-checked script | `gallery.php`, `photo.php`, `.htaccess` |
| FR-07 contact form (CSRF, honeypot, 3 per 10 min) | `contact.php` |
| FR-08 owner admin | `admin/index.php` |
| NFR-05 security headers, hashing, cookies, CSRF, prepared SQL, rate limit | `includes/helpers.php`, `Auth.php`, `Csrf.php`, `RateLimiter.php`, `Db.php` |
| DD-23 hero slider · DD-24 walking paw / parallax / draggable cards / progress bar | `sections/hero.php`, `css/components/hero.css`, `js/modules/scroll-effects.js`, `flip-cards.js` |
| DD-25 graduation countdown · DD-26 print CV · DD-27 paw trail | `includes/Countdown.php` + `components/countdown.php`, `css/print.css`, `js/modules/paw-trail.js` |
| DD-29 notebook design: stickers, tabs, paper note | `sections/hero.php`, `components/sticker.php` + `tabs.php`, `includes/stickers.php`, `js/modules/stickers.js` + `tabs.js`, `css/components/sticker.css`, `tabs.css`, `paper-note.css` |
| DD-28 reusable components | `includes/components.php` (`render()`), `partials/components/`, `css/components/`, `js/modules/` |

---

## 2. Publish on InfinityFree

Site: **https://aizere.gt.tc** (free subdomain, so HTTPS is automatic).

Two ways to put files on the server:
- **A. Automatic (recommended):** push to GitHub. A GitHub Action runs all tests and, only if they pass, uploads the **changed** files to InfinityFree over FTPS. See `.github/workflows/deploy.yml` in the project root.
- **B. Manual:** File Manager or FileZilla. Upload everything inside `site/htdocs/`.

### One-time setup (do this once)

1. **Database.** Control panel → **MySQL Databases** → create `site`. Copy the **MySQL hostname** (not `localhost`!), the full database name (`if0_…_site`) and the username (`if0_…`). The password is your hosting account password from the client area.
2. **config.php.** `site/htdocs/config.php` is already prepared with random secrets. Fill in only the 3 database values. It is **not** in Git, so it never goes to GitHub.
3. **GitHub repository** (for option A):
   1. Create a **private** repository on github.com, for example `aboutme-site`. Don't add a README or .gitignore there; they already exist here.
   2. In the `SWE_TSIS` folder (Terminal, VS Code or GitHub Desktop → *Add existing repository*):
      ```bash
      cd ~/Desktop/SWE_TSIS
      mkdir -p .github/workflows && mv deploy.yml.txt .github/workflows/deploy.yml   # only the first time
      git init -b main
      git add .
      git status            # check: NO config.php, NO photos/ in the list
      git commit -m "Personal website v1.0"
      git remote add origin https://github.com/<your-username>/aboutme-site.git
      git push -u origin main
      ```
   3. GitHub → repository → **Settings → Secrets and variables → Actions → New repository secret**, twice:
      - `FTP_USERNAME`: your InfinityFree username (`if0_…`, shown in the client area under FTP details)
      - `FTP_PASSWORD`: your hosting account password
   4. Open the **Actions** tab and run **Test and deploy** (or just push again). Wait for the green ✓ on both jobs.
4. **Upload the 2 files the workflow never touches**, with the InfinityFree **File Manager** into `htdocs/`:
   - `config.php`: secrets stay off GitHub.
   - `setup.php`: one-time tool.
5. **Run setup once.** Open `https://aizere.gt.tc/setup.php`. Enter the `setup_token` from `config.php`, your owner username and a password of at least 12 characters. When you see "Done!", **delete `setup.php`** in the File Manager.
6. **Add content.** Log in → **Admin**:
   - Upload Snoopie's photos. Alt text in kk/ru/en is required, and GPS data is removed automatically.
   - Generate invite codes for friends.

### Every change after that

```bash
git add .
git commit -m "Describe the change"
git push
```
Within about a minute the **Actions** tab shows the run. A red ✗ in *Test* means nothing was uploaded and the live site is untouched. Click the run to see which check failed.

Notes:
- The workflow uploads only files that changed. It remembers what it uploaded in `htdocs/.ftp-deploy-sync-state.json`, which is blocked from the web by `.htaccess`.
- Photos you upload through Admin live only on the server (`private_storage/`) and are never deleted by a deploy.
- If the FTPS connection fails, change `protocol: ftps` to `protocol: ftp` in `deploy.yml`. If `ftpupload.net` is blocked, try `server: ftp.epizy.com`.

### After publishing: checklist

| Check | Expected |
|---|---|
| `http://aizere.gt.tc` | redirects to `https://…` with a padlock |
| `/config.php`, `/includes/Auth.php`, `/lang/en.json`, `/private_storage/`, `/.ftp-deploy-sync-state.json` | **404** |
| `/gallery.php` in a private window | goes to the login page |
| `/photo.php?id=1` in a private window | **Forbidden** |
| 6 wrong passwords | "Too many attempts" |
| Қаз / Рус / Eng, then reload | the language stays |
| Chrome DevTools → Lighthouse (mobile) | Accessibility ≥ 95, Performance ≥ 85 |
| securityheaders.com scan | screenshot for your report |

### Backups (NFR-08)
After each change, export the database (control panel → phpMyAdmin → *Export* → SQL) and download the `private_storage/` folder to your computer. Keep both **out of Git**.

---

## 3. Run it on your own computer (for testing)

You need PHP 8.1+ with the `pdo_sqlite` and `gd` extensions.

```bash
cd htdocs
cp config.example.php config.php
# edit config.php for local use:
#   'env' => 'development', 'force_https' => false,
#   'db' => ['dsn' => 'sqlite:/absolute/path/dev.sqlite', 'user' => null, 'pass' => null],
#   'private_storage' => '/absolute/path/private', 'setup_token' => 'test-token-123'
php -S 127.0.0.1:8080
```
Open http://127.0.0.1:8080/setup.php, create the owner, then browse the site.

**Automated tests** (with the local server running, on a fresh database):
```bash
python3 tests/test_site.py          # 81 checks, needs DB path: TEST_DB=/absolute/path/dev.sqlite
node tests/visual.js                # needs Playwright: npm i -D playwright && npx playwright install chromium
```
Note: `php -S` ignores `.htaccess`, so the "folder blocked" rules can only be tested on the real host (step 8 above).

---

## 4. Git

The repository root is the whole `SWE_TSIS` folder (code + design docs), see §2.3. The root `.gitignore` keeps `config.php`, `photos/`, uploaded private photos, databases, test output and `.DS_Store` out of Git. `site/.gitignore` repeats the code rules.

---

## 5. Security in short (threat model: requirements §7)

| Threat | Protection |
|---|---|
| Stranger opens a private photo link | Photos live in `private_storage/` with random names, the folder is blocked by `.htaccess`, and photos are only sent by `photo.php` after a session + "account active" check |
| Password guessing | 5 failures per username+IP in 15 min → blocked (plus 20 per IP across usernames); same error for wrong user or wrong password; bcrypt hashing |
| Stolen session | HTTPS + HSTS, `HttpOnly`, `SameSite=Lax`, `Secure` cookie, new session ID at login, 30 min idle / 8 h max |
| Friend tries admin | Server-side `requireOwner()` → 403 |
| Strangers sign up | Single-use, expiring invite codes stored only as SHA-256 hashes |
| SQL injection / XSS / CSRF | Prepared statements everywhere, all output escaped, strict Content-Security-Policy (no inline scripts), CSRF token on every form |
| Location leak in photos | Uploads are re-encoded, which removes all EXIF/GPS metadata |
| Tracking | No analytics; Spotify loads only after pressing Play; IPs stored only as salted hashes |

---

## 6. Notes and small differences from the design documents

- **Fonts:** the site uses each device's own system font (San Francisco, Segoe UI, Roboto…). These all include the Kazakh letters ә ғ қ ң ө ұ ү һ і, need **0 KB** of downloads, and send nothing to Google. This replaces the self-hosted font idea in DD-02.
- **Logos:** the KBTU and NIS logos are shown small next to each school in the timeline. That is a common, low-risk way to name where you study. Update content-inventory row CI-28 from *Omitted* to *Public (source: official logos, owners: KBTU / NIS)*. The **GTA 6 logo is not used** because the file has a checkerboard "transparent" background baked into the JPEG (it would show as a grey grid) and it's a trademark. A game-controller icon is shown instead.
- **Countdown:** calculated by PHP on each page load (correct without JavaScript). There is no confetti and no live refresh at midnight.
- **Scroll effects:** made with small JavaScript (works in every browser) instead of the newer CSS scroll-timeline feature.
- **Admin page** is English only (only you see it).
- **Kazakh and Russian texts** were drafted with AI help. Ask a native speaker to read `lang/kk.json` and `lang/ru.json` before release (PE-04). In Russian, Snoopie is called «котик» (works for a boy or girl cat), and you are «студентка». Change them if needed.
- **Spotify:** visitors who are not logged in to Spotify hear 30-second previews. That's Spotify's rule.
