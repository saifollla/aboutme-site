# Personal Website "About Me" — Requirements Specification

**Version:** 1.0 (pre-implementation)  **Date:** 2026-12-01
**Owner:** site owner (KBTU SITE student)
**Target audience:** friends and people who want to get to know the owner
**User goal:** learn who the owner is (studies, interests, music, cat, plans) in Kazakh, Russian or English, on any device.

---

## 1. Constraints

| ID | Constraint | Consequence for design |
|----|-----------|------------------------|
| C-01 | Hosting on **InfinityFree** (free plan): PHP + MySQL + Apache, FTP / file manager only, no SSH, no Node.js, no background jobs (cron). | Backend in plain PHP 8 + MySQL (PDO). Static front end (HTML/CSS/vanilla JS). No build server — whatever is uploaded is what runs. |
| C-02 | InfinityFree limits: daily hit limit, max upload file size, inode limit, limited CPU per account. | Keep images compressed (WebP, ≤ 300 KB each), few files, no heavy frameworks. |
| C-03 | InfinityFree disables PHP `mail()` and adds a JavaScript anti-bot check in front of the site. | Contact messages are stored in the database and read by the owner in an admin page (no email sending). No external API clients calling the site directly. |
| C-04 | Free subdomain (e.g. `*.infinityfreeapp.com` or similar); SSL must be enabled manually in the control panel. | HTTPS must be activated and HTTP redirected to HTTPS **before** login goes live (login over plain HTTP is not acceptable). |
| C-05 | Three languages: **Kazakh (kk), Russian (ru), English (en)**. | All UI strings live in translation files; the font must include Kazakh letters (Ә ә, Ғ ғ, Қ қ, Ң ң, Ө ө, Ұ ұ, Ү ү, Һ һ, І і). |
| C-06 | Must work on desktop and mobile (from 320 px wide phones to wide desktop screens). | Mobile-first CSS, touch + mouse + keyboard support. |
| C-07 | Visual style: white → pink, "girlie" theme (white base, pink accents and gradients; see DD-01). | Colours must still pass contrast rules (see NFR-03): light pinks only as backgrounds/decoration, dark ink for text, deep rose for buttons and links. |
| C-08 | Real access control required; private content (cat photos) must be readable only by authenticated users. | Server-side session check on every private request; private files are never served directly by Apache. |
| C-09 | Copyrighted music cannot be hosted on the site. | Music is played through official embeds (e.g. Spotify / YouTube embed player) or 30-second official previews — never self-hosted MP3s. |
| C-10 | Course project: one developer, limited time, no budget. | Only free tools; scope is controlled by the prioritized backlog (Section 6). |

## 2. Risks

| ID | Risk | Likelihood | Impact | Mitigation |
|----|------|-----------|--------|-----------|
| R-01 | Private photos reachable by direct URL (access control bypass). | Medium | High | Store files outside `htdocs` if the host allows it, otherwise in a folder with `.htaccess` `Require all denied`; serve only via `photo.php` after session check. Test with a logged-out browser. |
| R-02 | Brute-force / password-guessing on the login form. | Medium | High | Rate-limit: 5 failed attempts per account+IP per 15 min, generic error message, strong password rule, bcrypt/argon2 hashing. |
| R-03 | Session hijacking (cookie theft over HTTP or via XSS). | Low–Med | High | HTTPS only, `Secure; HttpOnly; SameSite=Lax` cookies, `session_regenerate_id()` on login, output escaping, Content-Security-Policy. |
| R-04 | SQL injection / XSS through the contact form or login. | Medium | High | PDO prepared statements only; `htmlspecialchars()` on all output; input length limits. |
| R-05 | InfinityFree downtime, suspension or hit-limit exhaustion. | Medium | Medium | Keep a full backup (code + DB export) in Git; site is lightweight; static pages still work if DB is down. |
| R-06 | Poor or machine-sounding Kazakh translation. | High | Medium | Native-speaker review of all kk strings before release; mark AI-assisted text for review. |
| R-07 | Pink theme fails contrast (unreadable text). | High | Medium | Define palette with checked contrast ratios before coding; automated check with Lighthouse/axe. |
| R-08 | Oversharing personal data (location, schedule, faces of friends). | Medium | High | Content inventory with public / private / omitted classification (see 02_content_inventory.md). |
| R-09 | Copyright / trademark problems (artist photos, logos, songs). | Medium | Medium | Use only own photos, open-licensed icons, official embeds; no artist press photos or brand logos. |
| R-10 | Third-party embeds (Spotify/YouTube) track visitors. | High | Low–Med | "Click-to-load" embeds: player loads only after the visitor presses Play. |
| R-11 | Animations cause motion sickness or slow phones. | Medium | Low | Respect `prefers-reduced-motion`; animate only `transform`/`opacity`. |
| R-12 | Owner loses admin password / account compromise. | Low | High | Unique strong password in a password manager; owner account separate from friend accounts; documented reset procedure via DB. |

## 3. Exclusions (out of scope for v1.0)

- **EX-01** Open public self-registration (only invited friends get accounts).
- **EX-02** Password reset by email (hosting cannot send mail; owner resets manually).
- **EX-03** Hosting or downloading full songs / MP3 files.
- **EX-04** Comments, likes, chat, or any user-generated public content.
- **EX-05** Social login (Google, Telegram etc.) and two-factor authentication (considered for v2).
- **EX-06** Analytics/advertising trackers and cookie banners for marketing cookies (none are used).
- **EX-07** Native mobile app; the website is responsive instead.
- **EX-08** Protection against a compromised hosting provider or nation-state attacker (see threat model, Section 7).
- **EX-09** Automatic machine translation at runtime; all three languages are prepared and reviewed in advance.

---

## 4. Requirements

### 4.1 Functional requirements (FR)

| ID | Requirement | Priority |
|----|------------|----------|
| **FR-01** | The system shall display all public content in Kazakh, Russian and English. The visitor can switch language from every page; the choice is remembered (cookie) and reflected in the URL (`?lang=kk|ru|en`) and the `<html lang>` attribute. Default language follows the browser setting, fallback English. | Must |
| **FR-02** | The system shall provide public sections: **About me**, **Education** (KBTU SITE 2024–2028, 3rd year; NIS 2018–2024, CS & Physics), **Interests**, **Achievements** (fun facts), **Future plans**, and **Contact**. | Must |
| **FR-03** | The system shall provide an interactive **Top Artists** carousel (Eminem, The Beatles, Pink Floyd, Elvis Presley, 2Pac): visitors can swipe on touch screens, use arrow buttons or keyboard arrows, and press Play to load an official embedded player for that artist's song. | Must |
| **FR-04** | The system shall allow invited users to create an account using a **one-time invite code** issued by the owner, and to log in with username + password. | Must |
| **FR-05** | The system shall allow a logged-in user to log out; sessions shall expire after 30 minutes of inactivity and 8 hours absolute. | Must |
| **FR-06** | The system shall show a **private gallery** ("Snoopie's corner") only to authenticated users. Each image is delivered by a server script that checks the session; unauthenticated requests receive HTTP 403/redirect to login. | Must |
| **FR-07** | The system shall provide a **contact form** (name/nickname, message, optional reply contact) that stores messages in the database, protected by CSRF token, honeypot field and rate limit. The owner's personal email/phone is not shown. | Should |
| **FR-08** | The system shall provide an **owner admin page** (role = owner) to generate/revoke invite codes, deactivate user accounts, upload/delete private photos, and read/delete contact messages. | Should |

### 4.2 Non-functional requirements (NFR)

| ID | Quality | Requirement (measurable) |
|----|--------|--------------------------|
| **NFR-01** | Responsiveness | Layout works without horizontal scrolling from **320 px to 1920 px** width; tested at 360, 768, 1024, 1440 px. Touch targets ≥ **44×44 px**. Carousel supports swipe on touch and buttons on desktop. |
| **NFR-02** | Usability | Any public section reachable in ≤ **2 clicks/taps** from the home page; language switcher visible in the header on all screen sizes. In a test with 3 friends, each completes 5 tasks (switch language, find education, play a song, log in, send message) without help. |
| **NFR-03** | Accessibility | Conforms to **WCAG 2.2 level AA**: text contrast ≥ 4.5:1 (≥ 3:1 for large text/UI), full keyboard navigation with visible focus, alt text for every meaningful image in all three languages, form labels and error messages linked to fields, animations disabled under `prefers-reduced-motion`. Lighthouse Accessibility score ≥ **95**. |
| **NFR-04** | Privacy | Data minimisation: only username, password hash, role, last-login time and contact messages are stored. No analytics or ad trackers. Third-party embeds load only after a user click. Contact messages deleted after **90 days**. A short privacy notice is available in all three languages. |
| **NFR-05** | Security | HTTPS enforced (HTTP→HTTPS redirect, HSTS). Passwords hashed with `password_hash()` (bcrypt/argon2id), min. 10 characters. Session cookies `Secure`, `HttpOnly`, `SameSite=Lax`; session ID regenerated on login. CSRF tokens on all POST forms. All SQL via prepared statements. Login rate limit 5 failures / 15 min. Headers: CSP, `X-Content-Type-Options`, `Referrer-Policy`, `X-Frame-Options`/`frame-ancestors`. Private files have **no public URL**. |
| **NFR-06** | Performance | On a mid-range phone over 4G: Largest Contentful Paint ≤ **2.5 s**, initial page weight ≤ **1 MB**, Lighthouse Performance ≥ **85**. Images in WebP with explicit width/height and `loading="lazy"` below the fold. Animations use only `transform`/`opacity` (60 fps target). |
| **NFR-07** | Maintainability | Plain PHP/HTML/CSS/JS with no build step; translations in `lang/kk.json`, `lang/ru.json`, `lang/en.json`; secrets in a single `config.php` excluded from Git; code in a Git repository with README and deployment steps; adding a new section or language requires no change to PHP logic. |
| **NFR-08** | Compatibility & availability | Works on the latest two versions of Chrome, Firefox, Safari (iOS/macOS), Edge and Samsung Internet. Public pages remain viewable if the database is unavailable (static content). Full backup (files + SQL dump) kept after each release. |

---

## 5. User stories and acceptance criteria

**US-01 — Read in my language**
As a visitor who speaks Kazakh, I want to switch the site to Kazakh so that I can read about the owner comfortably.
- **AC-01** — *Given* I am on any public page in English, *when* I select "Қазақша" in the language switcher, *then* all interface text and section content are shown in Kazakh, the URL contains `lang=kk`, and `<html lang="kk">` is set.
- **AC-02** — *Given* I chose Kazakh earlier, *when* I return to the site later from the same browser, *then* the site opens in Kazakh without selecting it again.
- Traces to: FR-01, NFR-02, NFR-07

**US-02 — Discover the owner's music**
As a friend on my phone, I want to swipe through the owner's top artists and listen to a song so that I learn her music taste.
- **AC-03** — *Given* I am on the Top Artists section on a touch screen, *when* I swipe left or right, *then* the next/previous artist card slides into view with an animation (or instantly if reduced motion is enabled) and the position indicator updates (e.g. "2 / 5").
- **AC-04** — *Given* an artist card is shown, *when* I press "Play", *then* an official embedded player for that artist's song loads and can be played; *and* no third-party player is loaded before I press Play.
- **AC-05** — *Given* I use a desktop keyboard, *when* I focus the carousel and press ← / →, *then* the carousel moves to the previous/next artist.
- Traces to: FR-03, NFR-01, NFR-03, NFR-04

**US-03 — See Snoopie's private photos**
As an invited friend, I want to log in so that I can see the private photos of Snoopie.
- **AC-06** — *Given* I have a valid account, *when* I submit the correct username and password, *then* I am redirected to the private gallery and the session cookie is `Secure` and `HttpOnly`.
- **AC-07** — *Given* I enter a wrong password, *when* I submit the form, *then* I see a generic message ("Incorrect username or password") in the current language, without revealing which field was wrong.
- **AC-08** — *Given* 5 failed login attempts for the same account/IP in 15 minutes, *when* I try again, *then* the attempt is rejected with a "try again later" message even if the password is correct.
- Traces to: FR-04, FR-05, FR-06, NFR-05

**US-04 — Private content stays private**
As the site owner, I want private photos to be unreachable without login so that strangers cannot see them even if a link is shared.
- **AC-09** — *Given* I am not logged in, *when* I open the gallery page or any private image URL (e.g. `photo.php?id=3` or a guessed file path), *then* I receive HTTP 403 or a redirect to the login page and no image data is returned.
- **AC-10** — *Given* I was logged in and logged out (or my session expired after 30 min idle), *when* I press the browser Back button or reload a private image URL, *then* the content is not shown and I am asked to log in.
- Traces to: FR-05, FR-06, NFR-05

**US-05 — Contact the owner safely**
As a visitor, I want to send the owner a message without needing her phone number or email so that I can reach her while her personal data stays private.
- **AC-11** — *Given* I fill in nickname and message (≤ 1000 characters), *when* I press Send, *then* the message is saved, I see a confirmation in my language, and no owner email/phone appears anywhere in the page source.
- **AC-12** — *Given* the form is submitted without a valid CSRF token, or the hidden honeypot field is filled, or more than 3 messages come from the same IP in 10 minutes, *when* the server processes it, *then* the message is rejected and not stored.
- Traces to: FR-07, NFR-04, NFR-05

**US-06 — Control who has access**
As the site owner, I want to issue and revoke invite codes and accounts so that only people I trust can see private content.
- **AC-13** — *Given* I am logged in as owner, *when* I click "Generate invite", *then* a random single-use code (≥ 16 characters) valid for 7 days is created and shown once.
- **AC-14** — *Given* I deactivate a friend's account, *when* that friend next requests any private page, *then* their session is rejected and they are redirected to the login page.
- **AC-15** — *Given* I am logged in as a normal (non-owner) user, *when* I open the admin page URL directly, *then* I receive HTTP 403.
- Traces to: FR-04, FR-08, NFR-05

---

## 6. Prioritized backlog

Priority method: MoSCoW + order of implementation. Size: S ≈ ½ day, M ≈ 1 day, L ≈ 2 days.

| # | ID | Item | Links | MoSCoW | Size |
|---|----|------|-------|--------|------|
| 1 | BL-01 | Project setup: Git repo, folder structure, InfinityFree account, subdomain, **SSL enabled + HTTPS redirect** | C-01, C-04, NFR-05, NFR-07 | Must | S |
| 2 | BL-02 | Design tokens: pink palette with verified contrast, Kazakh-capable font, spacing, mobile-first layout & header | C-05, C-07, NFR-01, NFR-03 | Must | M |
| 3 | BL-03 | i18n engine + kk/ru/en JSON files + language switcher with cookie | FR-01, US-01 | Must | M |
| 4 | BL-04 | Public sections content (About, Education, Interests, Achievements, Plans) in 3 languages, after content inventory approval | FR-02 | Must | M |
| 5 | BL-05 | Database schema (users, invites, login_attempts, messages, photos) + PDO layer | FR-04–FR-08 | Must | S |
| 6 | BL-06 | Authentication: invite registration, login, logout, session hardening, rate limit, CSRF | FR-04, FR-05, US-03, NFR-05 | Must | L |
| 7 | BL-07 | Private gallery + `photo.php` gatekeeper; private storage denied from web | FR-06, US-04, R-01 | Must | M |
| 8 | BL-08 | Top Artists swipe carousel with click-to-load embeds, keyboard support, reduced-motion | FR-03, US-02 | Must | M |
| 9 | BL-09 | Security test pass: logged-out access, brute force, SQLi/XSS inputs, headers check | US-03, US-04, NFR-05 | Must | S |
| 10 | BL-10 | Contact form (DB storage, honeypot, rate limit) | FR-07, US-05 | Should | S |
| 11 | BL-11 | Owner admin page: invites, deactivate users, upload photos, read messages | FR-08, US-06 | Should | L |
| 12 | BL-12 | Accessibility & performance audit (Lighthouse, axe, real phone test), fixes | NFR-03, NFR-06 | Should | S |
| 13 | BL-13 | Privacy notice in 3 languages; 90-day message cleanup (run on admin login, since there is no cron) | NFR-04 | Should | S |
| 14 | BL-14 | Decorative animations (hero, section reveal, floating hearts/paws) | UX | Could | S |
| 15 | BL-15 | Usability test with 3 friends and fixes | NFR-02 | Could | S |
| 16 | BL-17 | Hero slider (3 slides, manual, shares the scroll-snap engine with the carousel; optional autoplay with pause) | DD-23, FR-02, NFR-03 | Should | M |
| 17 | BL-18 | Scroll-linked motion: walking paw on timeline, hero parallax, draggable fact cards, progress bar (progressive enhancement, reduced-motion off) | DD-24, NFR-03, NFR-06 | Could | M |
| 18 | BL-19 | Graduation countdown + studies progress bar (server-rendered, plural rules in kk/ru/en, date in config) | DD-25, FR-02 | Should | S |
| 19 | BL-20 | Print-friendly CV view (`@media print`, Print/Save as PDF button, private and decorative content hidden) | DD-26, FR-02 | Should | S |
| 20 | BL-21 | Paw-print cursor trail, desktop only, toggle remembered, off under reduced motion | DD-27, NFR-03, NFR-06 | Could | S |
| 21 | BL-16 | Two-factor authentication for owner account | EX-05 | Won't (v1) | — |

---

## 7. Authentication threat model (summary)

**Assets:** private cat photos; user credentials (password hashes); active sessions; contact messages; owner admin rights.

**Actors / attackers considered**
| Actor | Capability | Goal |
|------|-----------|------|
| A1 Anonymous visitor / search engine | Can browse and guess URLs | See private photos |
| A2 Automated bot | Many login / form requests | Guess passwords, spam the contact form |
| A3 Friend with a valid account | Logged in | Reach admin functions, share photo links |
| A4 Network observer (public Wi-Fi) | Reads unencrypted traffic | Steal passwords or session cookies |
| A5 Malicious input sender | Crafted form input | SQL injection, stored XSS in admin message view |

**Threat → control mapping**
| Threat | Control | Verified by |
|-------|--------|------------|
| Direct access to private files (A1, A3 sharing links) | Files not in public path / `.htaccess` deny; served only via session-checked `photo.php`; `Cache-Control: private, no-store` | AC-09, AC-10 |
| Password guessing (A2) | Rate limit, generic errors, strong password rule, slow hash | AC-07, AC-08 |
| Credential/session theft (A4) | HTTPS + HSTS, Secure/HttpOnly/SameSite cookies, session regeneration, idle + absolute timeouts | AC-06, AC-10 |
| Privilege escalation (A3) | Role check (`owner`) on every admin endpoint, server-side | AC-15 |
| Uninvited sign-ups (A1, A2) | Single-use, expiring, random invite codes | AC-13 |
| SQLi / XSS / CSRF (A5) | Prepared statements, output escaping, CSP, CSRF tokens | AC-12, BL-09 |
| Revoked friend keeps access | `is_active` checked on every private request | AC-14 |

**Accepted / out-of-scope risks:** compromise of InfinityFree servers or database; a friend taking screenshots of photos they are allowed to see; a user's own device being infected. These are documented and accepted for a personal, low-value site.
