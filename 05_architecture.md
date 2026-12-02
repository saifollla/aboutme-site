# Architecture, Structure, Navigation, Languages & Storage

Diagrams (editable Mermaid source + rendered images) are in `diagrams/`:
- `sitemap.mmd` — sitemap
- `sequence_login_private_photo.mmd` — **sequence diagram**: friend logs in and views a private photo (US-03, US-04)
- `class_diagram.mmd` — **class/component diagram** of the back end and front-end scripts

To edit: open the `.mmd` file in any text editor, or paste it into https://mermaid.live, VS Code (Markdown Preview Mermaid extension), or a GitHub Markdown file inside a mermaid code block.

---

## 1. Architecture in one picture

```
          VISITOR'S BROWSER (phone / laptop)
  ┌─────────────────────────────────────────────┐
  │  HTML (rendered by PHP)  +  CSS  +  small JS │
  │  nav.js · carousel.js · lightbox.js          │
  └───────────────┬─────────────────────────────┘
                  │ HTTPS only
  ┌───────────────▼─────────────────────────────┐
  │        InfinityFree (Apache + PHP 8)         │
  │                                              │
  │  Pages:  index · login · register · gallery  │
  │          admin · privacy · photo · contact   │
  │     │                                        │
  │  Core:   I18n · Auth · Csrf · RateLimiter    │
  │     │    Db (PDO)                            │
  │     ▼                                        │
  │  ┌──────────┐ ┌──────────────┐ ┌──────────┐  │
  │  │ MySQL DB │ │ lang/*.json  │ │ private_ │  │
  │  │ users,   │ │ kk / ru / en │ │ storage/ │  │
  │  │ invites, │ │ (web access  │ │ (web     │  │
  │  │ photos,  │ │  denied)     │ │  access  │  │
  │  │ messages │ └──────────────┘ │  denied) │  │
  │  └──────────┘                  └──────────┘  │
  └──────────────────────────────────────────────┘
                  ▲
                  │ only after visitor presses ▶ Play
        Spotify / YouTube official embed player
```

**Style:** a classic **server-rendered multi-page PHP application** ("thin client"). PHP builds each page's HTML on the server in the chosen language; JavaScript only adds extras (menu, swipe carousel, lightbox, animations). The site still works with JavaScript turned off — you just lose swiping and animations.

**Why this style:** InfinityFree only runs PHP + MySQL (no Node.js, no build step), the access check for private photos *must* happen on the server, and server rendering gives the fastest first load on phones.

### Layers
| Layer | What it does | Files |
|------|-------------|-------|
| Presentation | HTML templates, CSS, small JS modules | `index.php`, `partials/*.php`, `assets/css`, `assets/js` |
| Page controllers | Read the request, call core services, choose the template | `login.php`, `gallery.php`, `photo.php`, `contact.php`, `admin/*.php` |
| Core services | Language, authentication, CSRF, rate limiting, DB access | `includes/I18n.php`, `Auth.php`, `Csrf.php`, `RateLimiter.php`, `Db.php` |
| Data | MySQL tables, translation JSON, private image files | DB, `lang/`, `private_storage/` |

## 2. Folder structure (as built — reusable components, see DD-28)

```
htdocs/
├── index.php                 home page: only gathers data, then renders the sections below
├── login.php  register.php  logout.php  gallery.php 🔒  photo.php 🔒  contact.php  privacy.php  404.php  setup.php
├── admin/index.php           🔒 owner only (invites, users, photos, messages)
├── includes/                 ⛔ PHP logic
│   ├── bootstrap.php         config, HTTPS, security headers, session, language
│   ├── helpers.php           e(), t(), te(), url(), asset(), icon(), flash(), …
│   ├── components.php        render() view helper, attrs(), stylesheets()
│   ├── content.php           data: artists (+ Spotify IDs), fun facts, optional photo paths
│   ├── I18n.php  Auth.php  Csrf.php  RateLimiter.php  Db.php  PhotoProcessor.php  Countdown.php
│   ├── illustrations.php     self-drawn SVGs (avatar, cat, vinyl)
│   └── schema.mysql.sql  schema.sqlite.sql
├── partials/                 ⛔ templates
│   ├── header.php  footer.php  icons.php  error_page.php
│   ├── sections/             hero · about · education · music · snoopie · facts · contact (home page)
│   └── components/           reusable: section_title · slider_controls · lang_switch · alert · form_field ·
│                             hero_slide · artist_card · flip_card · timeline_item · countdown · lightbox
├── lang/                     ⛔ kk.json  ru.json  en.json
├── private_storage/          ⛔ Snoopie photos with random file names
├── assets/
│   ├── css/  base.css · layout.css · effects.css · print.css
│   │         components/ buttons · forms · slider · hero · artist-card · timeline · flip-card · gallery · admin
│   │         pages/home.css
│   ├── js/   main.js (entry, ES module)
│   │         modules/ utils · menu · scroll-spy · scroll-effects · reveal · slider · music · flip-cards ·
│   │                  paw-trail · forms · lightbox
│   └── img/  logos (WebP), favicon
├── .htaccess                 deny rules, caching, 404
└── config.php                ⛔ secrets — NOT in Git (config.example.php is)
```
⛔ = blocked from direct web access. If InfinityFree allows files above `htdocs/`, move `includes/`, `lang/`, `private_storage/` and `config.php` there instead (even safer).

## 3. Page and component structure

**How pages are built (DD-28).** A page file (e.g. `index.php`) only loads data and calls
`render('sections/…', [...])`. Sections are made of small **components** rendered with
`render('components/…', [...])`; each component lists the variables it accepts at the top of its file.
CSS and JS follow the same split: each component has its own stylesheet and its own JS module, and a page
only loads the stylesheets it needs (`$pageStyles`), e.g. the gallery adds `components/gallery.css`.

| Component (PHP) | CSS | JS module | Used on |
|---|---|---|---|
| `slider_controls`, `hero_slide`, `artist_card` | `slider`, `hero`, `artist-card` | `slider.js`, `music.js` | home (hero + artists) |
| `timeline_item`, `countdown` | `timeline` | `scroll-effects.js` | home (education) |
| `flip_card` | `flip-card` | `flip-cards.js` | home (fun facts) |
| `form_field`, `alert` | `forms` | `forms.js` | contact, login, register, admin |
| `lang_switch`, `section_title` | `layout`, `base` | `menu.js`, `scroll-spy.js` | every page |
| `lightbox` | `gallery` | `lightbox.js` | gallery |

**Shared on every page:** `header.php` (logo, nav, language switcher, login/account button) · `footer.php` (privacy link, ©, language switcher again) · skip-to-content link.

| Page | Components |
|------|-----------|
| **Home** `index.php` | Hero (greeting, avatar, 2 call-to-action buttons) → Education timeline → Top Artists carousel (cards + dots + arrows + click-to-load player) → Snoopie teaser (1 public photo + "See more 🔒") → Fun facts flip cards → Contact form → footer |
| **Login** | Login card (username, password with show/hide 👁, error area, "Sign up with invite" link) |
| **Register** | Invite code, username, password, repeat password, password strength hint |
| **Gallery** 🔒 | Greeting "Hi, @username", photo grid, lightbox viewer, log out |
| **Admin** 🔒 | 4 tabs: Invites, Users, Photos (upload with kk/ru/en caption and alt text), Messages |
| **Privacy** | Short notice: what is stored, why, how long, how to ask for deletion |

## 4. Navigation

- **Desktop:** sticky header with anchor links to home sections (`#about`, `#education`, `#music`, `#snoopie`, `#facts`, `#contact`). The link of the section currently on screen is highlighted ("scroll-spy"). Clicking scrolls smoothly (instant if reduced motion is on).
- **Mobile:** header with logo, compact language dropdown and ☰ button. ☰ opens a full-screen menu with large tap rows; it closes on link tap, ✕, or Esc. Focus is trapped inside while open and returns to ☰ when closed (accessibility).
- **Locked items:** "Snoopie 🔒" leads to `gallery.php`; if not logged in, the server redirects to `login.php?next=gallery` and returns you there after login (only internal `next` values are allowed — prevents open-redirect attacks).
- **Owner:** an extra "Admin" link appears only when the logged-in user has role `owner`. Hiding the link is only cosmetic; the real protection is the server-side `requireOwner()` check.
- **Back to top** floating button after scrolling 2 screens.
- **Every page** links back Home; footer duplicates key links.

## 5. Language-switching mechanism

**Where translations live:** three files with the same keys:
```json
// lang/kk.json
{ "nav.about": "Мен туралы", "hero.hi": "Сәлем! Мен {name} ✨", "login.error": "Пайдаланушы аты немесе құпиясөз қате" }
// lang/ru.json
{ "nav.about": "Обо мне",   "hero.hi": "Привет! Я {name} ✨",  "login.error": "Неверное имя пользователя или пароль" }
// lang/en.json
{ "nav.about": "About me",  "hero.hi": "Hi! I'm {name} ✨",    "login.error": "Incorrect username or password" }
```
*(Kazakh/Russian strings above are placeholders and must be reviewed by a native speaker.)*

**How the language is chosen (on the server, on every request):**
1. `?lang=kk|ru|en` in the URL → use it and save it in a cookie `lang` (1 year, `SameSite=Lax`).
2. Otherwise the `lang` cookie, if present.
3. Otherwise the browser's `Accept-Language` header (first supported match: kk, ru or en).
4. Otherwise **English** as fallback.
Any value not in the whitelist `[kk, ru, en]` is ignored (protects against injection).

**How text is printed:** templates call `t('nav.about')`, which returns the escaped string from the loaded dictionary. If a key is missing in kk or ru, it falls back to English and the missing key is logged so it can be fixed.

**Switcher UI:** three links `Қаз | Рус | Eng` that point to the *same page* with a different `?lang=` (keeping the current section anchor). The active language has `aria-current="true"`; each link has its own `lang` attribute so screen readers pronounce it correctly.

**Page metadata:** `<html lang="kk">`, translated `<title>` and description, and `<link rel="alternate" hreflang="kk|ru|en">` tags for search engines.

**Database content in 3 languages:** photo captions and alt texts are stored as separate columns (`caption_kk`, `caption_ru`, `caption_en`); the admin upload form requires all three.

**Why server-side (not JavaScript-only) translation:** no flash of the wrong language, works without JS, each language has its own URL (shareable, indexable), and error messages from PHP (login, contact form) are translated by the same system.

## 6. Storage approach

| What | Where | Why / protection |
|------|------|-----------------|
| Public texts (UI + section content) | `lang/*.json` | Easy to edit and review per language; no DB needed → public site works even if MySQL is down. |
| Public images, icons, fonts | `assets/` | Served directly by Apache with long cache time. |
| Private Snoopie photos | `private_storage/` with random names (e.g. `a9f3…c1.webp`) | Direct access denied; served only by `photo.php` after session check, with `Cache-Control: private, no-store`. |
| Accounts | MySQL `users` | `password_hash` only (never plain passwords), role, `is_active`, last login. |
| Invites | MySQL `invites` | Only a **hash** of the code is stored; single use; 7-day expiry. |
| Login attempts | MySQL `login_attempts` | For rate limiting; IP stored as a salted hash; rows older than 1 day deleted. |
| Contact messages | MySQL `messages` | Deleted after 90 days (cleanup runs when the owner opens the admin page, because free hosting has no cron). |
| Photo metadata | MySQL `photos` | Stored file name, captions/alt in 3 languages, sort order. |
| Sessions | PHP server-side session files | Browser holds only a random session ID cookie (`Secure`, `HttpOnly`, `SameSite=Lax`). |
| Language preference | Browser cookie `lang` | Functional cookie, contains only "kk/ru/en"; no consent banner needed for this. |
| Paw-trail on/off | Browser `localStorage` key `pawTrail` | Only "on"/"off"; read/write wrapped in try/catch (storage can be blocked); never sent to the server. |
| Graduation date | `config.php` constant `GRADUATION_DATE` | One place to change; used by the countdown and the print CV. |
| Secrets | `config.php` (outside Git) | DB host/user/password, IP-hash salt. |

### Database tables (draft)
```
users(id PK, username UNIQUE, password_hash, role ENUM('owner','friend'), is_active BOOL, created_at, last_login_at)
invites(id PK, code_hash UNIQUE, created_by FK→users, expires_at, used_by FK→users NULL, used_at NULL, revoked BOOL)
login_attempts(id PK, username, ip_hash, attempted_at)
photos(id PK, stored_name, caption_kk, caption_ru, caption_en, alt_kk, alt_ru, alt_en, sort_order, uploaded_at)
messages(id PK, nickname, body, reply_contact NULL, lang, ip_hash, created_at)
```

### Backups
After each release: export the database (phpMyAdmin → Export SQL) and copy `private_storage/` to your own computer (not to Git). Code lives in a Git repository; `config.php` and `private_storage/` are in `.gitignore`.
