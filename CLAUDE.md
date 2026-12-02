# CLAUDE.md

@AGENTS.md

The shared project instructions live in **AGENTS.md** (imported above). Everything below is extra guidance for Claude.

## Working style for this project

- **The owner is a student; explain in plain language.** When proposing a design change, give the trade-off in a short table, the same way `06_design_decisions.md` does, and give it a new `DD-xx` ID.
- **Ask before** anything that is hard to undo or that touches personal data:
  - deleting files or uploaded photos;
  - changing the database schema (InfinityFree has no migrations, so the owner must run SQL in phpMyAdmin — write the `ALTER TABLE` for her);
  - loosening any security rule in AGENTS.md §6;
  - adding any personal detail not listed as Public in AGENTS.md §7.
- **Never** read, open, describe or move anything in `photos/` unless the owner asks, and never copy those files into `site/htdocs/`. Private cat photos are uploaded by the owner through the admin page.
- `Requirements .pdf` is the submitted document. Don't edit it; edit the `.md` sources.
- Keep diffs small and in the existing style. PHP: `declare(strict_types=1)`, `final class`, short doc comment with the requirement IDs, templates as `partials/components/*` with a variables doc comment. JS: one ES module per feature with `data-*` hooks, helpers from `modules/utils.js`. CSS: tokens from `:root`, BEM-like class names, one file per component.
- When something appears twice, turn it into a component (AGENTS.md §5) instead of copying it.
- When you change behaviour, mention which FR/NFR/AC/DD IDs are affected in your summary and update the docs in the same change.

## Before you say "done"

Run these and report the results (AGENTS.md §10):

```bash
find site/htdocs -name '*.php' -exec php -l {} \; | grep -v 'No syntax errors'
for f in site/htdocs/assets/js/main.js site/htdocs/assets/js/modules/*.js; do node --check "$f"; done
python3 - <<'EOF'
import json; k=[set(json.load(open(f'site/htdocs/lang/{l}.json'))) for l in ('kk','ru','en')]
print('lang keys match' if k[0]==k[1]==k[2] else ('MISMATCH', k[2]-k[0], k[2]-k[1]))
EOF
# then the end-to-end tests on a fresh SQLite DB (see AGENTS.md §4)
```

If you changed anything visual, take screenshots at 360 px and 1280 px (with `tests/visual.js` or Playwright) and look at them before finishing.

## Handy facts

- Spotify artist IDs (verified): Eminem `7dGJo4pcD2V6oG8kP0tJRR`, The Beatles `3WrFJ7ztbogyGnTHbHJFl2`, Pink Floyd `0k17h0D3J5VfsdmQ1iZtE9`, Elvis Presley `43ZHCT0cAZBISjO8DG9PnE`, 2Pac `1ZwdS5xdxEREPySFridCfh`. They live in `includes/content.php`.
- Owner name, graduation date, DB credentials, storage path, setup token and `print_fun_facts` are all in `config.php` (template: `config.example.php`).
- The admin page is intentionally English-only. Every other page is translated.
- `php -S` ignores `.htaccess`, so the folder-blocking rules can only be verified on the real host.
