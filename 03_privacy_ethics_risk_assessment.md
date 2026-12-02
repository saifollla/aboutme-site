# Privacy & Ethical Risk Assessment

Scale: Likelihood / Impact = Low · Medium · High. Residual = risk left after mitigation.

| ID | Risk area | What could go wrong | L | I | Mitigation | Residual |
|----|----------|--------------------|---|---|-----------|----------|
| PE-01 | **Oversharing** | Combining public facts (full name + school + city + schedule + photos) lets a stranger locate or impersonate the owner; photo metadata (GPS) reveals home address; friends' faces published without consent. | M | H | Content inventory with Public/Private/Omitted classification; first name only by default; no schedule, address, birth date or city; EXIF/GPS stripped from every image; other people only with written consent and only in the private area; review the page source and Git history before each release. | Low |
| PE-02 | **Copyright & trademarks** | Using artist press photos, album covers, song files, lyrics, university or game logos without permission → takedown or host suspension. | M | M | Only own photos/illustrations; music through official embed players (no rehosted audio, no lyrics); open-licensed icons/fonts with licence files kept; institutions and games named in text only; every asset listed with source + licence in the content inventory. | Low |
| PE-03 | **False or misleading claims** | Exaggerated achievements, wrong official names/dates, or jokes read as facts (e.g. "bought GTA 6" listed next to real achievements) mislead visitors or future employers; AI-generated text may invent facts. | M | M | Only state verifiable facts about yourself (KBTU 2024–2028, NIS 2018–2024); label humorous items clearly as "Fun facts"; check official spelling of institution names in kk/ru/en; never let AI-generated text add facts you didn't provide; date the page ("last updated"). | Low |
| PE-04 | **Bias & quality in generated text** | AI tools / machine translation produce stereotyped wording (e.g. clichés about "girlie" interests), unequal quality across languages (Kazakh often weaker), wrong formality level, or inconsistent meaning between kk/ru/en versions. | H | M | Treat AI output as a draft only; owner rewrites in own voice; native-speaker review of Kazakh and Russian; compare the three versions side by side for the same meaning; the pink style is the owner's personal choice and the text should describe the owner, not gender stereotypes; avoid gendered assumptions about visitors in UI text. | Low–M |
| PE-05 | **Account security** | Weak/reused passwords, brute-force attacks, session theft on public Wi-Fi, leaked DB credentials in Git, invite codes shared publicly, owner account takeover → private photos exposed and admin abused. | M | H | HTTPS + HSTS; bcrypt/argon2 hashing; min. 10-char passwords; rate limiting; secure session cookies with timeouts; single-use expiring invite codes; owner can deactivate accounts; `config.php` with DB password excluded from Git; owner uses a unique password from a password manager and enables 2FA on the InfinityFree and email accounts; the cat's name is never used as a password/security answer. | Low–M |
| PE-06 | **Third-party tracking** | Spotify/YouTube embeds and external fonts set cookies or log visitor IPs. | H | L | Click-to-load embeds; self-hosted fonts; no analytics; disclose embeds in the privacy notice. | Low |
| PE-07 | **Contact-form data** | Visitors' messages (possibly with their own contact data) leak or are kept forever; spam floods. | M | M | Only nickname + message required, reply contact optional; stored in DB visible only to owner; deleted after 90 days; honeypot + rate limit + CSRF; output escaped when displayed. | Low |

## Contact method (without exposing unnecessary personal data)

**Primary — on-site contact form** (FR-07):
- Fields: *Nickname* (required), *Message* (required, ≤ 1000 chars), *How can I reply? (optional — e.g. your Telegram @username or email)*.
- Messages are stored in the site's database and read by the owner in the admin page; the owner's own email or phone number never appears on the site or in the page source.
- A short notice under the form (in kk/ru/en): *"Your message is visible only to the site owner and is deleted after 90 days. Don't include sensitive information."*

**Optional secondary** — a dedicated contact address created only for this site (e.g. a separate email alias), shown as text, never the owner's personal/university email or phone. If used, obfuscate it (e.g. rendered by JS or as an image-free "name [at] domain" form) to reduce scraping.

**Not used:** phone number, home address, personal Instagram/WhatsApp, university email.
