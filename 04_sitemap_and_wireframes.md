# Sitemap & Low-Fidelity Wireframes

Related: FR-01–FR-08, US-01–US-06 (see 01_requirements_specification.md).

## 1. Sitemap

The **public part is one scrolling home page** split into sections (anchors). Login, the private gallery and the admin area are **separate pages**, because they need a server-side access check.

```mermaid
flowchart TD
    HOME["/ (index.php)<br/>Home – one-page public site"]
    HOME --> S1["#about<br/>Hero + About me"]
    HOME --> S2["#education<br/>KBTU · NIS timeline"]
    HOME --> S3["#music<br/>Top Artists carousel"]
    HOME --> S4["#snoopie<br/>Snoopie teaser + 'See more 🔒'"]
    HOME --> S5["#facts<br/>Fun facts & future plans"]
    HOME --> S6["#contact<br/>Contact form"]

    HOME --> LOGIN["/login.php<br/>Log in"]
    LOGIN --> REG["/register.php<br/>Sign up with invite code"]
    LOGIN --> GAL["/gallery.php 🔒<br/>Snoopie's private gallery"]
    GAL --> PHOTO["/photo.php?id=… 🔒<br/>(image endpoint, not a page)"]
    GAL --> LOGOUT["/logout.php"]
    LOGIN --> ADMIN["/admin/ 🔒 owner only<br/>Invites · Users · Photos · Messages"]

    HOME --> PRIV["/privacy.php<br/>Privacy notice"]
    HOME --> E404["404 page"]

    classDef locked fill:#FFD6E5,stroke:#AD1457,color:#4A1D3A;
    class GAL,PHOTO,ADMIN locked;
```

Every page exists in 3 languages through the same URL plus `?lang=kk|ru|en` (see 05_architecture.md §4).

| Page / section | Who can see it | Reached from |
|---------------|---------------|-------------|
| Home sections (#about … #contact) | Everyone | Header menu, scrolling |
| Login, Register | Everyone (Register needs an invite code) | Header "Log in" button, "See more 🔒" on the Snoopie teaser |
| Gallery | Logged-in users | After login, header "Snoopie 🔒" |
| Admin | Owner role only | Header "Admin" (shown only to the owner) |
| Privacy | Everyone | Footer, contact form |

---

## 2. Wireframes — Desktop (≈ 1280 px)

### D1 · Home (top of page)
```
┌──────────────────────────────────────────────────────────────────────────┐
│ ♥ [first name]   About  Education  Music  Snoopie  Facts  Contact   KK|RU|EN  [Log in]│  ← sticky header
├──────────────────────────────────────────────────────────────────────────┤
│                                                                          │
│   ┌──────────────┐     Hi! I'm [first name] ✨                           │
│   │              │     3rd-year IT student at KBTU.                      │
│   │  avatar /    │     I love my cat Snoopie and good music.             │
│   │  illustration│                                                       │
│   │              │     [ Listen to my music ♪ ]  [ Say hi ✉ ]            │
│   └──────────────┘                                                       │
│            ♡        ✿         ♡   (floating decorations)       ↓ scroll  │
├──────────────────────────────────────────────────────────────────────────┤
│  EDUCATION                                                               │
│   ●────────────────────────●──────────────────────────○                  │
│   2018–2024                2024 – now                 2028               │
│   Nazarbayev Intellectual  KBTU · School of IT &      Graduation 🎓       │
│   School · CS & Physics    Engineering · 3rd year                        │
└──────────────────────────────────────────────────────────────────────────┘
```

### D2 · Music section (Top Artists carousel)
```
┌──────────────────────────────────────────────────────────────────────────┐
│  MY TOP ARTISTS ♪                                                        │
│                                                                          │
│          ┌───────┐  ┌───────────────────┐  ┌───────┐                     │
│   [ ‹ ]  │ prev  │  │   (artwork / art) │  │ next  │  [ › ]              │
│          │ card  │  │                   │  │ card  │                     │
│          │(faded)│  │  PINK FLOYD       │  │(faded)│                     │
│          └───────┘  │  "why I love it"  │  └───────┘                     │
│                     │  [ ▶ Play ]       │                                │
│                     └───────────────────┘                                │
│                       ○ ○ ● ○ ○    3 / 5                                 │
│   ┌──────────────────────────────────────────────────────────┐           │
│   │ (player appears here only after ▶ Play is pressed)       │           │
│   └──────────────────────────────────────────────────────────┘           │
└──────────────────────────────────────────────────────────────────────────┘
```

### D3 · Snoopie teaser, Fun facts, Contact, Footer
```
┌──────────────────────────────────────────────────────────────────────────┐
│  MEET SNOOPIE 🐾                                                         │
│  ┌────────────┐   Snoopie is my lovely cat. Friends can see              │
│  │ 1 public   │   more photos after logging in.                          │
│  │ teaser pic │   [ See more photos 🔒 ]                                 │
│  └────────────┘                                                          │
├──────────────────────────────────────────────────────────────────────────┤
│  FUN FACTS & PLANS                                                       │
│  ┌──────────────┐ ┌──────────────┐ ┌──────────────┐                      │
│  │ 🎮 Bought    │ │ 🎧 Top 5     │ │ 🌸 Future    │   (flip cards)       │
│  │   GTA 6      │ │   artists    │ │   plan: be   │                      │
│  │              │ │              │ │   happy      │                      │
│  └──────────────┘ └──────────────┘ └──────────────┘                      │
├──────────────────────────────────────────────────────────────────────────┤
│  SAY HI ✉                                                                │
│  Nickname  [____________________]                                        │
│  Message   [____________________________________]                        │
│            [____________________________________]                        │
│  How can I reply? (optional) [________________]                          │
│  ⓘ Only I can read this. Deleted after 90 days.  [ Send ♥ ]              │
├──────────────────────────────────────────────────────────────────────────┤
│  © 2026 · Privacy · Made with ♥                        KK|RU|EN          │
└──────────────────────────────────────────────────────────────────────────┘
```

### D4 · Login page
```
┌──────────────────────────────────────────────────────────────────────────┐
│ ♥ [first name]                                        KK|RU|EN  [← Home] │
├──────────────────────────────────────────────────────────────────────────┤
│                    ┌──────────────────────────────┐                      │
│                    │   🔒 Friends only            │                      │
│                    │   Username [______________]  │                      │
│                    │   Password [______________] 👁│                      │
│                    │   ⚠ Incorrect username or    │  ← error area        │
│                    │     password                 │                      │
│                    │   [        Log in        ]   │                      │
│                    │   Have an invite? Sign up →  │                      │
│                    └──────────────────────────────┘                      │
└──────────────────────────────────────────────────────────────────────────┘
```

### D5 · Private gallery (logged in)
```
┌──────────────────────────────────────────────────────────────────────────┐
│ ♥ [first name]   Home  Snoopie 🔒                 KK|RU|EN  Hi, @dana ▾ [Log out]│
├──────────────────────────────────────────────────────────────────────────┤
│  SNOOPIE'S CORNER 🐾                                                     │
│  ┌──────┐ ┌──────┐ ┌──────┐ ┌──────┐                                     │
│  │photo │ │photo │ │photo │ │photo │   (grid, 4 columns)                 │
│  └──────┘ └──────┘ └──────┘ └──────┘                                     │
│  caption  caption  caption  caption                                      │
│  ┌──────┐ ┌──────┐ ┌──────┐                                              │
│  │photo │ │photo │ │photo │       click → lightbox (enlarged, ‹ › ✕)     │
│  └──────┘ └──────┘ └──────┘                                              │
└──────────────────────────────────────────────────────────────────────────┘
```

### D6 · Admin (owner only, desktop-first)
```
┌──────────────────────────────────────────────────────────────────────────┐
│ ADMIN   [Invites] [Users] [Photos] [Messages]                  [Log out] │
├──────────────────────────────────────────────────────────────────────────┤
│ Invites: [ + Generate invite ]   code shown once: ••••-••••-••••          │
│  code(hash) | created | expires | used by                                │
│ Users:  username | last login | active [✓] [Deactivate]                  │
│ Photos: [Upload] caption kk/ru/en, alt kk/ru/en | [Delete]               │
│ Messages: nickname | date | text | reply contact | [Delete]              │
└──────────────────────────────────────────────────────────────────────────┘
```

---

## 3. Wireframes — Mobile (≈ 360 px)

### M1 · Home + menu
```
┌──────────────────────┐        ┌──────────────────────┐
│ ♥ name   [KK▾]  [☰]  │        │ ♥ name   [KK▾]  [✕]  │
├──────────────────────┤        ├──────────────────────┤
│   ┌──────────────┐   │        │  About               │
│   │   avatar     │   │        │  Education           │
│   └──────────────┘   │  tap ☰ │  Music               │
│  Hi! I'm [name] ✨   │ ─────► │  Snoopie 🔒          │
│  3rd-year IT student │        │  Fun facts           │
│  at KBTU…            │        │  Contact             │
│ [ Listen to my music]│        │  ──────────────      │
│ [ Say hi ✉         ] │        │  [   Log in    ]     │
│        ↓             │        │  Қаз | Рус | Eng     │
└──────────────────────┘        └──────────────────────┘
  Language: compact dropdown       Full-screen menu,
  in header (always visible)       big 48 px tap rows
```

### M2 · Education (vertical timeline) & Music (swipe)
```
┌──────────────────────┐        ┌──────────────────────┐
│ EDUCATION            │        │ MY TOP ARTISTS ♪     │
│ ● 2018–2024          │        │ ┌──────────────────┐ │
│ │ NIS                │        │ │                  │ │
│ │ CS & Physics       │        │ │   (artwork)      │ │
│ ● 2024 – now         │        │ │   EMINEM         │ │
│ │ KBTU · SITE        │        │ │ "why I love it"  │ │
│ │ 3rd year           │        │ │   [ ▶ Play ]     │ │
│ ○ 2028 🎓            │        │ └──────────────────┘ │
│                      │        │  ← swipe →           │
│                      │        │  ● ○ ○ ○ ○   1 / 5   │
│                      │        │ [‹]            [›]   │
└──────────────────────┘        └──────────────────────┘
   Horizontal timeline            One full-width card;
   turns vertical                 next card's edge peeks
                                  in to hint "swipe me"
```

### M3 · Snoopie teaser, Facts, Contact
```
┌──────────────────────┐
│ MEET SNOOPIE 🐾      │
│ ┌──────────────────┐ │
│ │  teaser photo    │ │
│ └──────────────────┘ │
│ [See more photos 🔒] │
├──────────────────────┤
│ FUN FACTS            │
│ ┌──────────────────┐ │  ← cards stack
│ │ 🎮 Bought GTA 6  │ │    in one column
│ └──────────────────┘ │
│ ┌──────────────────┐ │
│ │ 🌸 Be happy      │ │
│ └──────────────────┘ │
├──────────────────────┤
│ SAY HI ✉             │
│ Nickname             │
│ [__________________] │
│ Message              │
│ [__________________] │
│ [__________________] │
│ Reply contact (opt.) │
│ [__________________] │
│ [      Send ♥      ] │
│ Privacy · © 2026     │
└──────────────────────┘
```

### M4 · Login & Gallery
```
┌──────────────────────┐        ┌──────────────────────┐
│ ♥ name   [KK▾]  [☰]  │        │ ♥ name  [KK▾] [☰]    │
├──────────────────────┤        ├──────────────────────┤
│ 🔒 Friends only      │        │ SNOOPIE'S CORNER 🐾  │
│ Username             │        │ ┌────────┐┌────────┐ │
│ [__________________] │        │ │ photo  ││ photo  │ │
│ Password             │        │ └────────┘└────────┘ │
│ [________________]👁 │        │ ┌────────┐┌────────┐ │
│ ⚠ error message      │        │ │ photo  ││ photo  │ │
│ [     Log in      ]  │        │ └────────┘└────────┘ │
│ Have an invite?      │        │  2 columns; tap →    │
│ Sign up →            │        │  full-screen view,   │
└──────────────────────┘        │  swipe between pics  │
                                └──────────────────────┘
```

## 4. Added 2026-12-02: hero slider & scroll-linked motion (see DD-23, DD-24)

### D1b · Desktop hero slider (replaces the static hero in D1)
```
┌──────────────────────────────────────────────────────────────────────────┐
│ ♥ [name]   About  Education  Music  Snoopie  Facts  Contact   KK|RU|EN [Log in]│
│▓▓▓▓▓▓▓▓░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░ │ ← pink scroll-progress bar
├──────────────────────────────────────────────────────────────────────────┤
│        ┌──────────────┐                                           ┌─────┤
│  [ ‹ ] │   avatar     │   Hi! I'm [name] ✨                       │ next│ [ › ]
│        │              │   3rd-year IT student at KBTU…            │slide│
│        └──────────────┘   [Listen to my music ♪] [Say hi ✉]       │ peek│
│      ♡ (parallax decorations)        ✿                            └─────┤
│                    ● ○ ○        (⏸ only if autoplay is enabled)          │
└──────────────────────────────────────────────────────────────────────────┘
  Slide 2: Snoopie teaser photo + [See more photos 🔒]
  Slide 3: pink vinyl illustration + [Meet my top artists]
```

### M1b · Mobile hero slider
```
┌──────────────────────┐
│ ♥ name   [KK▾]  [☰]  │
│▓▓▓▓░░░░░░░░░░░░░░░░░░│ ← progress bar
├──────────────────────┤
│ ┌────────────────┐┌─ │
│ │   avatar       ││  │ ← next slide peeks in
│ │ Hi! I'm [name] ││  │
│ │ [Music ♪]      ││  │
│ │ [Say hi ✉]     ││  │
│ └────────────────┘└─ │
│   ← swipe →  ● ○ ○   │
└──────────────────────┘
```

### M2b · Education with walking paw (scroll-linked)
```
┌──────────────────────┐    as the user scrolls ↓
│ EDUCATION            │
│ ● 2018–2024 NIS      │    ┃ pink line fills
│ ┃                    │    ┃ behind the paw
│ 🐾 ← paw moves down  │
│ │   with scrolling   │
│ ● 2024 – now KBTU    │
│ │                    │
│ ○ 2028 🎓            │
└──────────────────────┘
 Desktop: same idea horizontally, the paw walks left → right.
 Reduced motion: line fully drawn, paw sits at "now".
```

### M3b · Draggable fun-fact card
```
┌──────────────────────┐
│ FUN FACTS            │
│   ┌──────────────╱   │  ← card tilts and follows the finger,
│   │ 🎮 Bought   ╱    │    springs back on release;
│   │   GTA 6    ╱     │    a long swipe flips it
│   └───────────╱      │
└──────────────────────┘
```

### D7 · Graduation countdown (inside Education, desktop)
```
   ●────────────────────────●═══════════════════🐾──────○
   2018–2024                2024 – now                  2028 🎓
   NIS                      KBTU · SITE          ┌──────────────────────────┐
                                                 │ 🎓 1 year 6 months until │
                                                 │    expected graduation   │
                                                 │ ▓▓▓▓▓▓▓▓▓▓▓▓░░░░░░  59 % │
                                                 └──────────────────────────┘
```
Mobile: the same card sits under the "2028 🎓" point of the vertical timeline.

### D8 · Print-friendly CV (what the A4 printout looks like)
```
┌───────────────────────────────────────────┐
│ [First name]                              │
│ IT student · KBTU                         │
│ ───────────────────────── (thin pink line)│
│ ABOUT                                     │
│ Short bio paragraph…                      │
│ EDUCATION                                 │
│ 2024–2028 (expected)  KBTU, School of IT  │
│                       and Engineering     │
│ 2018–2024             Nazarbayev Intell.  │
│                       School — CS, Physics│
│ INTERESTS                                 │
│ Music (Eminem, The Beatles, Pink Floyd,   │
│ Elvis Presley, 2Pac), my cat              │
│ ───────────────────────────────────────── │
│ Website: <your-site-address>              │
└───────────────────────────────────────────┘
 No menu, no slider, no forms, no private content.
```

### D9 · Footer with paw-trail toggle (desktop)
```
│  © 2026 · Privacy · 🖨 Print CV · 🐾 Paw trail: [ON ●]       KK|RU|EN │
│                    🐾                                                  │
│               🐾       ↖ cursor                                       │
```

## 5. Breakpoints

| Name | Width | Layout changes |
|------|-------|---------------|
| Mobile | < 600 px | Hamburger menu, single column, vertical timeline, 2-column gallery, 1 carousel card |
| Tablet | 600–1023 px | Menu still collapsed, 2-column fact cards, 3-column gallery |
| Desktop | ≥ 1024 px | Full header menu, horizontal timeline, 3 visible carousel cards, 4-column gallery |
