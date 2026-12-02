# Design Decisions — explained simply, with trade-offs

Each decision has an ID (DD-xx), what we decided, *why* in plain words, and its **trade-off**: what we give up. Yes, every design decision has trade-offs; writing them down shows that the choice was deliberate.

---

## A. Look & feel

### DD-01 White → pink theme (clean white base, pink accents)
*Updated 2026-12-02: changed from "all pink" to mostly white with pink accents.*

**What:** the site is mostly **white**, and pink is used as the accent colour: soft white-to-pink gradients, pink buttons, links, icons, hearts and highlights. Rounded corners, hearts/paws/sparkles as decoration. Rough proportion **60 % white · 30 % very light pink · 10 % strong pink**.

| Token | Colour | Used for | Contrast (measured) |
|------|--------|---------|--------------------|
| White | `#FFFFFF` | main page background, cards | — |
| Pink Mist | `#FFF5F8` | every second section background (white / mist / white…) | — |
| Soft Pink | `#FFE4EE` | end colour of gradients, badges, card hover, active menu item | — |
| Candy | `#F48FB1` | **decoration only** (hearts, blobs, dividers, illustrations) | 2.2:1 on White, too low for text ❌ |
| Rose | `#C2185B` | main buttons (white text), links, active dots, focus ring | white on Rose **5.87:1** ✅ · Rose on White **5.87:1** ✅ · on Soft Pink **4.92:1** ✅ |
| Berry | `#AD1457` | button hover/pressed, small headings accent | white on Berry **6.97:1** ✅ |
| Ink | `#2E2A32` | main text (dark grey with a hint of purple, softer than pure black) | on White **14.06:1** ✅ · on Soft Pink **11.77:1** ✅ |
| Gray | `#6B6470` | secondary text (dates, captions, hints), form field borders | on White **5.7:1** ✅ · on Soft Pink **4.78:1** ✅ |
| Line | `#F3D3DF` | thin decorative dividers only | 1.4:1, **not** for input borders (they need ≥ 3:1 → use Gray) |

**How the white → pink looks in practice:**
- **Hero:** vertical gradient from White at the top to Soft Pink at the bottom (`linear-gradient(180deg, #FFFFFF 0%, #FFE4EE 100%)`), with Candy hearts floating on it.
- **Sections** alternate White and Pink Mist, so the page has a gentle rhythm instead of one flat colour.
- **Cards** are white with a very soft pink shadow (`0 8px 24px rgba(194, 24, 91, .08)`) and rounded 20 px corners.
- **Buttons:** solid Rose with white text (main action) or white with a Rose border and Rose text (secondary action).
- **Header:** white with slight transparency and blur when scrolling; the pink progress bar sits under it.
- **Footer:** Soft Pink → White gradient, as a mirror of the hero.

**Why:** a white base looks cleaner and more modern, makes Snoopie's photos and the artist illustrations stand out, and keeps text very easy to read. Pink stays the clear identity colour but doesn't tire the eyes.

**Rule for text on gradients:** text must pass contrast against the **darkest** point of the gradient (Soft Pink). All text colours above pass there too.

**Trade-offs:**
| Option | Pros | Cons |
|-------|------|------|
| All-pink (previous version) | Very "girlie", strong personality | Tiring for the eyes, photos blend in, harder to keep contrast |
| ✅ White → pink (chosen) | Clean, readable, photos pop, modern | Less intense "pink world"; risk of looking plain if pink accents are too few → use gradients + decorations generously |
| Pure white + one pink accent | Minimal, very professional | Loses the girlie feel you asked for |

### DD-02 Fonts that speak Kazakh
**What:** one rounded, friendly font for headings and one very readable font for body text, both self-hosted. Candidates to test: Nunito, Comfortaa, Rubik, Montserrat Alternates. **The rule:** type the test line `Әә Ғғ Ққ Ңң Өө Ұұ Үү Һһ Іі` and reject any font where a letter falls back to a different typeface.
**Why:** cute script fonts often lack Kazakh letters, which makes Kazakh text look broken.
**Trade-off:** fewer "cute" fonts to choose from; self-hosting adds ~50–100 KB but avoids Google tracking and is faster.

### DD-03 Illustrations instead of artist photos
**What:** each artist card gets a simple drawn/SVG illustration in the site's colours (e.g. a pink vinyl, a prism for Pink Floyd, a yellow-submarine-style shape, a microphone).
**Why:** press photos are copyrighted; drawings are legal, consistent and lightweight.
**Trade-off:** less instantly recognisable than real photos; takes some time to draw.

---

## B. Animations (what moves, and why)

General rules for **all** animations:
- Animate only `transform` and `opacity`; the browser can do these smoothly (60 fps) even on cheap phones.
- Each animation is short: **150–400 ms** for UI feedback, up to ~800 ms for the first hero entrance.
- If the visitor's device has **"Reduce motion"** turned on, every animation is turned off or replaced by a simple fade (`prefers-reduced-motion`).
- Nothing flashes more than 3 times per second (seizure safety).
- Animations never block the content: text is readable even before an animation finishes.

### DD-04 Hero entrance
**What:** when the page opens, the avatar pops in slightly (scale 0.9 → 1) and the greeting slides up and fades in, one line after another (stagger 100 ms). The "✨" sparkle twinkles once.
**Why:** makes a friendly first impression and leads the eye to the name, then to the buttons.
**Trade-off:** if it is too slow it delays reading; we keep it ≤ 800 ms total and run it once.

### DD-05 Greeting that cycles through languages (idea)
**What:** under the main greeting, a small line rotates "Сәлем! → Привет! → Hi!" every 3 seconds with a soft fade.
**Why:** shows immediately that the site is trilingual — a fun, personal touch.
**Trade-off:** moving text can distract and screen readers may re-read it. We mark it `aria-hidden` (the real greeting is static), pause it on hover/focus, and disable it under reduced motion.

### DD-06 Floating decorations
**What:** 6–10 small hearts, paws and sparkles slowly drift in the hero background.
**Why:** gives the "girlie" mood without images.
**Trade-off:** constant motion costs battery and can annoy. We use few elements, pure CSS, pause them when the hero is scrolled out of view, and turn them off under reduced motion.

### DD-07 Sections appear as you scroll ("reveal")
**What:** each section fades in and moves up 20 px the first time it enters the screen (uses `IntersectionObserver`). The education timeline line "draws itself" from left to right (top to bottom on mobile).
**Why:** gives a sense of progress and story while scrolling.
**Trade-off:** if JavaScript fails, content must not stay invisible. We hide sections only after JS has loaded, so without JS everything is simply visible.

### DD-08 Top Artists carousel — the main interactive feature
**What it does:**
- **Phone:** one big card in the middle; the edge of the next card peeks in from the right so people understand they can swipe. Swiping moves cards with your finger and snaps to the nearest card.
- **Desktop:** three cards visible: the active one is big and bright, the neighbours are smaller and faded. Arrow buttons ‹ ›, dots and keyboard ← → also work.
- The active card tilts slightly in 3D and its illustration "breathes" (gentle scale).
- When you press **▶ Play**, the illustration turns into a **spinning pink vinyl record**, and the official player (Spotify/YouTube) appears under the card. Switching cards stops the record.
- Counter "3 / 5" and dots show where you are.

**How it's built:** the base is native CSS **scroll-snap** (the browser handles swipe physics and it works without JS); JavaScript adds arrows, dots, keyboard, tilt and the vinyl animation.

**Why:** you wanted swipe + listen; scroll-snap gives smooth, native-feeling swipe on every phone with very little code and good accessibility.

**Trade-offs:**
| Option | Pros | Cons |
|-------|------|------|
| ✅ Scroll-snap + JS extras (chosen) | Native smooth swipe, accessible, light, works without JS | Fewer "crazy" effects |
| Tinder-style card stack (swipe card away) | Very fun and "app-like" | Harder on desktop, less accessible, more code, users can't see what's next |
| Carousel library (Swiper.js) | Lots of features ready | ~40 KB+ extra, another dependency to maintain |

### DD-09 Click-to-load music player
**What:** before you press Play, the card shows our own pink "Play" button. Only then the official Spotify/YouTube player is loaded inside the card.
**Why:** (1) privacy — Spotify/YouTube can't track visitors who never press Play; (2) speed — 5 embedded players would add several MB to page load; (3) legal — music is played by the official service, not hosted by us.
**Trade-off:** one extra tap to start music, and the player's own design (green Spotify / red YouTube) doesn't fully match our pink theme. Spotify embeds may play only a preview for visitors not logged in to Spotify.
*Alternative considered:* our own pink audio player — rejected because we have no legal audio files to play.

### DD-10 Micro-interactions
**What:** buttons grow slightly and get a soft shadow on hover, "squish" when pressed; the heart on "Send ♥" does a small heartbeat after a message is sent; form fields glow pink on focus; fun-fact cards flip on tap/hover to show the back side.
**Why:** instant feedback tells users "your click worked".
**Trade-off:** flip cards hide content on the back — so the back side is also reachable with keyboard (Enter/Space) and screen readers read both sides.

### DD-11 Snoopie gallery lightbox
**What:** tapping a photo zooms it smoothly to full screen; swipe or arrows go to next/previous; Esc or ✕ closes; a little paw-print loading animation shows while the image loads.
**Why:** photos look best large, especially on phones.
**Trade-off:** custom lightbox = more JS to test for accessibility (focus trap, Esc, alt text). Kept small (~3 KB).

### DD-12 Easter egg: "meow" (idea, optional)
**What:** clicking the small cat icon in the footer shows a speech bubble "Мияу! / Мяу! / Meow!" in the current language.
**Why:** personality; friends love finding hidden things.
**Trade-off:** pure fun, no user value — so it's "Could have" in the backlog and costs no extra downloads (no sound file).

---

## C. Structure & navigation

### DD-13 Public part = one scrolling page
**What:** About, Education, Music, Snoopie teaser, Facts, Contact are sections of one page; header links jump to them.
**Why:** the site is small; one page is quick to browse on a phone (just scroll), loads once, and suits the "story about me" format.
**Trade-off:** one long page; separate pages would be better for search engines and for very big content. We still give each section its own anchor link (`/#music`) so it can be shared.

### DD-14 Hamburger menu on mobile (not a bottom tab bar)
**Why:** six sections + login + language don't fit in a bottom bar; full-screen menu with big rows is easy to tap.
**Trade-off:** menu items are hidden behind one extra tap. To compensate, the language switcher stays visible in the header, and the hero has two big shortcut buttons (Music, Say hi).

### DD-15 Language switcher always visible
**What:** `Қаз | Рус | Eng` in the header on desktop; compact dropdown `KK ▾` on mobile; also in the footer.
**Why:** a Kazakh speaker landing on an English page must find their language in 1 tap without opening a menu.
**Trade-off:** takes header space on small screens; we use 2-letter codes on mobile to save space. We avoid flags, because languages ≠ countries (Russian isn't only Russia, Kazakh is Kazakhstan's language but Russian is too).

---

## D. Technology, security & storage

### DD-16 Plain PHP + vanilla JS, no framework
**Why:** InfinityFree has no build tools and limited resources; plain code is fast, easy to upload via FTP and easy for a teacher to read.
**Trade-off:** we write things a framework (Laravel, React) would give for free — routing, templating, CSRF helpers — and must be careful to do them securely ourselves.

### DD-17 Server-side translation (PHP picks the language)
**Why:** no flash of the wrong language, works without JS, every language has its own URL, PHP error messages are translated too.
**Trade-off:** switching language reloads the page (≈ 0.3–1 s) instead of switching instantly with JavaScript.

### DD-18 Invite-only accounts (not open sign-up, not one shared password)
| Option | Pros | Cons |
|-------|------|------|
| ✅ Personal accounts via invite code (chosen) | Real access control, can revoke one friend, audit who logged in | You must generate and send invites; friends must remember a password |
| One shared password for everyone | Super simple | Can't revoke one person; password spreads; doesn't meet "real access control" well |
| Open registration | No work for you | Strangers can sign up → private photos are no longer private |

### DD-19 Login rate limit (5 tries / 15 min)
**Why:** stops bots from guessing passwords.
**Trade-off:** an attacker could deliberately lock out a friend's username for 15 minutes. We accept this (low-value site, short lock), and the limit is per username + IP so it mostly hits the attacker.

### DD-20 Private photos served through `photo.php`
**Why:** a photo is only sent after the server checks the session — a copied link is useless to strangers.
**Trade-off:** slower than serving files directly (PHP runs for every image, browser can't cache them long-term). Fine for a small gallery; we compress photos to WebP ≤ 300 KB and lazy-load them.

### DD-21 Contact form instead of showing email/phone
**Why:** protects your personal data and works without email sending (hosting blocks `mail()`).
**Trade-off:** you must log in to the admin page to read messages (no instant notification). Possible later improvement: a "📬 3 new messages" badge in the admin header.

### DD-22 No analytics, no trackers
**Why:** privacy for friends, no cookie banner, faster site.
**Trade-off:** you won't know how many people visited. If you want a number later, a simple self-made counter (only total visits, no personal data) can be added.

---

## E. Sliders and motion that follows scrolling (added 2026-12-02)

### DD-23 Hero slider: yes, but the visitor controls it
**What:** the top of the page (hero) becomes a slider with **3 slides**, each leading to a section:
1. **"Hi! I'm [name] ✨"**: avatar, short intro and buttons [Listen to my music ♪] and [Say hi ✉]. This is the most important slide and always comes first.
2. **"Snoopie's human 🐾"**: the one *public* teaser photo of Snoopie and the button [See more photos 🔒]. Private photos never appear here.
3. **"Music lover ♪"**: the pink vinyl illustration and the button [Meet my top artists], which scrolls down to the carousel.

How it moves:
- **Phone:** swipe left/right; the next slide's edge peeks in so people know they can swipe.
- **Desktop:** arrows ‹ ›, dots, keyboard ← →, and mouse drag.
- **Transition:** the slide moves sideways while its text fades in (≈ 400 ms). Each slide has a slightly different white → pink gradient (e.g. white→soft pink, white→pink mist, white→candy-tinted), so the colour shifts gently as you swipe.
- **Autoplay is OFF by default.** If you really want autoplay: change slides every **6 s** with a visible ⏸ Pause button. Pause on hover, on keyboard focus and when the tab is hidden. Stop *forever* after the visitor touches the slider. Never autoplay under reduced motion. (WCAG 2.2.2 requires a pause control for anything that moves automatically for more than 5 s.)
- **Built with the same scroll-snap engine as the artist carousel (DD-08).** One piece of code, two sliders, so it is easier to maintain.

**Why:** it is a fun, compact way to show the three main things about you (you, Snoopie, music) at first glance, and it matches the "app-like", girlie style.

**Trade-offs:**
| Option | Pros | Cons |
|-------|------|------|
| Static hero (one screen) | Fastest, simplest, nothing missed | Less playful |
| ✅ Manual slider, no autoplay (recommended) | Playful, visitor is in control, accessible | Many visitors only ever see slide 1, so key info must be there |
| Autoplay slider | Shows all slides without effort | Text changes while people read; distracting; needs a pause button; worse for screen readers and slow phones |

**Performance rule:** slide 1 is normal HTML that loads first, because it is the page's main visible content (counts for LCP, the "main content loaded" speed score). Images on slides 2–3 load lazily, so the slider adds almost nothing to load time.

### DD-24 Blocks that move while you scroll/swipe (scroll-linked motion)
"One block moves when the user swipes the screen" can be built in a few ways. The chosen set is gentle and does **not** take control of scrolling away from the user.

**a) Snoopie's paw walks along the education timeline (main effect) 🐾**
As you scroll through the Education section, a small paw/cat icon travels along the timeline line from *NIS 2018* → *KBTU 2024* → *2028 🎓*. The line fills with pink behind it. On mobile the timeline is vertical, so the paw walks down; on desktop it walks right.
*Why:* it turns scrolling into a small story ("my path") and works as a progress indicator.

**b) Light parallax in the hero**
When you scroll down, the floating hearts/paws move slower than the text, and the avatar moves a little faster. This creates a feeling of depth. Movement is small (max ~40 px).

**c) Cards that follow your finger (fun-fact cards)**
On mobile you can drag a fun-fact card sideways; it tilts with your finger and **springs back** when you let go (rubber-band effect). A big enough swipe flips it to show the back side. Tap and keyboard (Enter) still work.

**d) Pink scroll-progress bar**
A thin pink line at the very top of the screen grows as you scroll the page.

**How it's built:** CSS **scroll-driven animations** (`animation-timeline: scroll()` / `view()`) where the browser supports them. Support differs between browsers, so check caniuse.com before coding. Where they aren't supported, a small JS fallback (`IntersectionObserver` + `requestAnimationFrame`) is used, and in the worst case the elements simply stay still. Only `transform`/`opacity` are animated. Everything is turned off under `prefers-reduced-motion`.

**Rejected: "scroll-jacking" / sticky horizontal section.** Here the page stops scrolling down and a block slides sideways instead. It looks impressive on desktop, but on phones it feels like the page is "stuck", it breaks the normal swipe gesture and confuses keyboard and screen-reader users.

**Trade-offs of scroll-linked motion in general:**
- ➕ Feels alive and modern; rewards scrolling; strengthens the playful style.
- ➖ Can cause motion sickness → must respect reduced motion; amplitudes kept small.
- ➖ Costs CPU/battery on cheap phones → only transform/opacity, few moving elements, nothing animates off-screen.
- ➖ Browser support differs → progressive enhancement (the site must look correct with no motion at all).
- ➖ More things to test on real devices (iPhone Safari, Android Chrome).

---

## F. Extra features adopted 2026-12-02

### DD-25 Countdown to graduation 🎓
**What:** in the Education timeline, next to the "2028 🎓" point, a small pink card shows:
- **"1 year 6 months until graduation"** (months and days, no ticking seconds), and
- a thin **progress bar "Studies completed: 59 %"**, measured from the start of studies (Sept 2024) to graduation.
- After the date has passed, it changes to **"Graduated! 🎓"** with a little confetti burst (once).

**How it works:**
- The **graduation date is a setting** in `config.php` (e.g. `GRADUATION_DATE = 2028-06-30`). This is a placeholder: put in the real date once KBTU announces it.
- **PHP calculates the text on the server**, so it is correct even without JavaScript. JS only refreshes it if the page stays open past midnight.
- **Three languages with correct grammar:**
  - Russian changes the word ending with the number: *1 месяц, 2 месяца, 5 месяцев*.
  - Kazakh does not pluralise after numbers: *5 ай*.
  - So the texts come from the translation files with plural rules (`Intl.PluralRules` in JS, an equivalent small helper in PHP), never from simply adding "s".
- **Accessibility:** the countdown is not a live region and doesn't change every second, so screen readers aren't spammed. Under reduced motion, the bar is drawn without animation and there is no confetti.

**Why:** a personal, motivating touch that connects to your story ("my path → my future").

**Trade-offs:**
- Needs an exact date. A wrong date is a small "false claim", so label it "expected graduation".
- A seconds-ticking timer looks more exciting but is distracting and wastes battery, so we use days/months only.
- Plural rules in 3 languages add a little complexity.

### DD-26 Print-friendly CV view 🖨
**What:** ~~a button **"Print / Save as PDF"** in the About section and footer~~ — *update 2026-12-02: the owner removed both buttons. The print stylesheet stays, so printing the page from the browser (Ctrl/Cmd + P) still gives the clean summary below.* Printing opens the browser's print dialog. A special **print stylesheet** (`@media print`) turns the same page into a clean 1-page summary:

| Shown in print | Hidden in print |
|---------------|----------------|
| Name, short bio | Header menu, language switcher, slider arrows/dots |
| Education (KBTU 2024–2028, NIS 2018–2024, CS & Physics) | Floating decorations, paw trail, progress bar |
| Interests + top artists as a plain comma list | Music players, carousel animations |
| Expected graduation date | Contact form, login button |
| Website address (printed as text) | **Anything private** (gallery links, Snoopie private photos) |
| Fun facts: **optional** (hidden by default, owner can switch on) | Easter eggs |

**Design of the printout:** white paper, black/dark-grey text, pink used only for thin lines and headings (saves ink and looks neat); A4 size, 2 cm margins, body text 11 pt; no page breaks inside a section; links printed as readable text, not "click here".
**Language:** prints in the currently selected language, so you get a Kazakh, Russian or English CV from the same page.

**Why:** one website = also a quick CV for internships and applications, with no separate document to keep updated.

**Trade-offs:**
- The playful content ("bought GTA 6", "become happy") looks unprofessional on a CV, so fun facts are excluded from print by default.
- The printout looks slightly different in each browser (Chrome vs Safari), so test both.
- A print stylesheet is less flexible than a separately designed PDF, but there's no second copy to keep in sync.
- **Honesty rule:** the CV view only contains real, verifiable facts.

### DD-27 Paw-print cursor trail 🐾 (desktop only)
**What:** on desktop, when you move the mouse, small pink paw prints appear behind the cursor, alternating left and right, slightly rotated in the direction of movement like real cat steps. They fade out after about 0.6 s.

**Rules that keep it cute, not annoying:**
- **Only on devices with a real mouse.** Phones and tablets never get it (`(hover: hover) and (pointer: fine)`).
- **A toggle 🐾 On/Off** sits in the footer and the header menu. The choice is remembered in the browser (`localStorage`, with a safe fallback if storage is blocked).
- **ON by default on desktop**, except when the visitor has "Reduce motion" enabled. Then it's OFF and the toggle can still turn it on.
- **Paused:**
  - over text fields and forms (login, contact), so it doesn't distract while typing;
  - inside the private gallery lightbox;
  - in print.
- **Performance:**
  - Max **8 paws** on screen, reusing the same 8 elements (no new elements created all the time).
  - A new paw only after the mouse moves ~40 px.
  - Animates only `transform`/`opacity`, driven by `requestAnimationFrame`.
- **Accessibility:** paws are `aria-hidden` and `pointer-events: none`, so they never block clicks or screen readers.

**Why:** a direct reference to Snoopie: your cat "walks" across the website with the visitor.

**Trade-offs:**
- Some people find cursor effects distracting, which is why there's an easy, remembered off switch.
- It uses a little CPU on old laptops; the limits above keep this small.
- It's purely decorative and adds no information, so it is "Could have" in the backlog and is built last.

---

### DD-28 Code split into reusable components (added 2026-12-02)
**What:** one big `main.js` (~480 lines), one big `main.css` and a long `index.php` were split into small pieces that each do one job:
- **JavaScript:** 11 ES modules in `assets/js/modules/` (`slider.js`, `music.js`, `lightbox.js`, …) and a 25-line entry `main.js` that starts them. Loaded with `<script type="module">`; no build tool needed.
- **CSS:** `base.css` (colour tokens, reset), `layout.css`, `effects.css` and one file per component in `css/components/`. Each page loads only what it uses (the admin page doesn't download the slider styles, the home page doesn't download the admin styles).
- **PHP templates:** `render('components/form_field', [...])` builds a piece of HTML from a small template. The same `form_field` is used by the contact, login and register forms, the same `slider_controls` by the hero and the artist carousel, and the same `lang_switch` by the header and footer. `index.php` went from ~300 lines to 41.

**Why:** easier to read, change and test. A bug in the slider is fixed in one file and the fix applies to both sliders. Adding a new section or form needs no copy-paste (NFR-07 maintainability).

**Trade-offs:**
| | Pros | Cons |
|---|---|---|
| ✅ Many small files (chosen) | Clear responsibilities, reuse, smaller diffs, easier for teammates and teachers to review | More HTTP requests (home: 11 CSS + 12 JS small files). Fine with HTTP/2, slightly slower on old HTTP/1.1 connections |
| One big file each (before) | Fewest requests | Hard to find things, easy to break unrelated features, copy-pasted markup |
| Build tool (Vite/webpack) bundling the modules | Small files to edit + one file to download | Needs Node and a build step, which InfinityFree can't run and the constraints forbid (C-01) |

**Note on caching:** imported JS modules can't carry a `?v=` version, so `.htaccess` tells browsers to re-check `.js` files on every visit (a quick "304 Not Modified" when unchanged). That way visitors never get a mix of old and new modules after an update.
**Checked:** all 74 automated tests pass, and screenshots before/after are pixel-identical on phone (360 px) and desktop (1440 px).

---

### DD-29 Notebook-scrapbook redesign with interactive stickers and tabs (added 2026-12-02)
*Inspired by the layout idea of an author's site the owner liked. Only the **idea** is reused. All artwork, text and photos are our own.*

**What changed:**
- **Notebook paper background:** very light pink with faint blue ruled lines and pink margin lines (CSS only, no images).
- **Hero:**
  - Aizere's photo as a **polaroid** with washi tape. It straightens and lifts on hover.
  - The name in a big **Lora** serif with a beating heart and a hand-drawn underline.
  - A handwritten-style tagline (Lora italic).
  - **7 stickers** around it: KBTU cap, IELTS 7.0 rosette, Snoopie photo, Android phone, Istanbul concert ticket, GTA 6 controller, "on repeat" vinyl. Their shapes and colours are self-drawn SVG; a CSS filter gives them a white die-cut outline.
- **Sticker behaviour:**
  - They float gently, wiggle and grow on hover, and show a small "→ Achievements" bubble.
  - On a mouse they drift slightly with the pointer (parallax).
  - On click they **pop** and **open the matching tab**.
- **Tabs replace separate sections.** **Experience** (work + education timelines, countdown), **Achievements** (IELTS 7.0, Kanye West concert in Istanbul, GTA 6 as flip cards with sticker art) and **Interests** (Snoopie + music carousel).
  - The tabs look like **notebook index tabs** and follow the WAI-ARIA tabs pattern: arrow keys, Home/End, `aria-selected`.
  - Menu links and stickers (`#experience`, `#achievements`, `#interests`) open the right tab, and the Back button works.
  - **Without JavaScript** the tab bar is hidden and all panels are shown one after another.
- **Contact** sits on a **torn paper note** (CSS `clip-path`) with glitter washi tape. It's slightly tilted and **pops up** (straightens and lifts) on hover, and stays still while typing. It has three privacy points with icons: only I read it, deleted after 90 days, no email needed.
- **About** is a taped **index card** with ruled lines.
- **Font:** Lora (SIL Open Font License), **self-hosted**, cut down to Latin + Russian + **Kazakh letters**. That's 2 files, about 150 KB, with no Google requests. This replaces the system-font choice in DD-02 for headings; body text stays the system font.
- **Photos:** the owner chose to publish her photo and one Snoopie photo. Both were cropped (the city background is mostly removed) and re-encoded, which **strips all metadata**. Four of the original cat photos contained **GPS coordinates**; those were never published. GPS-free copies were prepared for upload to the private gallery.
- **Replaced:** the hero slider (DD-23) and the separate Education / Music / Snoopie / Fun-facts sections. The slider component is still used for the music carousel.

**Why:** a scrapbook look is personal, playful and "girlie" without being all pink. Stickers turn the first screen into a menu you can play with. Tabs keep a long one-page site short on phones.

**Trade-offs:**
| | Pros | Cons |
|---|---|---|
| ✅ Stickers as navigation | Fun, memorable, invites exploring | Decorative elements must stay accessible: each sticker is a real link with a translated `aria-label`; animations stop under reduced motion |
| ✅ Tabs | Short page, clear grouping | Content in hidden tabs isn't seen at a glance; we compensate with stickers and menu links that open tabs, and print shows all tabs |
| ✅ Self-hosted Lora | Strong character, Kazakh letters, no tracking | +150 KB on first visit (cached afterwards) |
| ✅ Real photos | Personal, trustworthy | Privacy: tight crops, metadata removed, no other people, only one public cat photo; the rest stays in the private gallery |
| Torn paper via clip-path | No images needed, sharp at any size | The tear pattern is the same on every visit |

### DD-30 Proof photos on achievement cards + Cooking interest (added 2026-12-02)

**What:**
- Tapping an achievement card still flips it (DD-10), but the back now shows a **proof photo** with a short explanation under it, instead of a single line of text.
- The Interests tab gets a third block, **Cooking**: four small taped polaroids (pasta, big dinner, waffles, muffins) between Snoopie and music.
- Photos are public files in `assets/img/achievements/` and `assets/img/cooking/`, listed in `includes/content.php`. Texts and alt texts are in `lang/*.json`.

**Privacy work on the photos:**
- All were re-encoded to small WebP files, which **removes all metadata**. Every original JPEG contained **GPS coordinates**.
- The IELTS folder shows the name, birth date and candidate number, so that area is **blurred**.
- The two selfies were mirrored (text was backwards) and were flipped back.
- Wine bottles were cropped out of the waffles photo. The concert photo was cropped to the stage; the crowd is only seen from behind.
- The two HEIC originals (IELTS, muffins) were converted to JPEG first (kept in `photos/converted_from_heic/`, which is not in Git).

**Why:** a photo makes an achievement believable and more personal than a sentence. Cooking photos show a new side of the owner.

**Trade-offs:**
| | Pros | Cons |
|---|---|---|
| ✅ Photo on the back of the flip card | Reuses the existing component and gesture; nothing new to learn | Cards are taller (400 px on desktop); the photo is small, with no zoom (a lightbox inside a button isn't valid HTML) |
| ✅ Public, pre-processed images | Fast (25–70 KB each), no login needed, no metadata | Anyone can save them; only the owner's own photos are used, with personal details blurred |
| ✅ Cooking as polaroids | Matches the scrapbook style (DD-29) | 4 more images on the page; they load lazily, only when the Interests tab is opened |

---

## G. More ideas you may add (all optional, "Could have")

| Idea | What it is | Trade-off |
|------|-----------|----------|
| "Now playing" mini bar | Small sticky bar at the bottom while music plays, with ⏸ and artist name | More JS; must not cover content on small phones |
| Dark "night pink" mode | Dark plum background with pink text, auto from system setting + toggle | Second palette to check for contrast; more CSS to maintain |
| Snoopie "fact of the day" | Random cute fact about Snoopie in the private gallery | Needs 3-language texts for each fact |
| PWA "Add to Home Screen" | Site can be installed like an app with a pink icon | Manifest + service worker; caching must never store private photos |
