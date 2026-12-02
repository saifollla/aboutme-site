"""End-to-end tests against the local PHP server (acceptance criteria AC-01..AC-15 + NFR-05)."""
import http.cookiejar, urllib.request, urllib.parse, urllib.error, re, sqlite3, glob, os, io, sys, subprocess

BASE = os.environ.get('TEST_BASE', 'http://127.0.0.1:8080')
DB = os.environ.get('TEST_DB', 'dev.sqlite')
results = []

def check(name, cond, info=''):
    results.append((name, bool(cond), info))
    print(('PASS ' if cond else 'FAIL ') + name + ('' if cond else f'  -> {info}'))

class NoRedirect(urllib.request.HTTPRedirectHandler):
    def redirect_request(self, *a, **k): return None

def client():
    jar = http.cookiejar.CookieJar()
    op = urllib.request.build_opener(urllib.request.HTTPCookieProcessor(jar), NoRedirect)
    return op, jar

def req(op, path, data=None, headers=None, files=None):
    h = dict(headers or {})
    body = None
    if files:
        boundary = '----testboundary7MA4YWxk'
        parts = []
        for k, v in (data or {}).items():
            parts.append(f'--{boundary}\r\nContent-Disposition: form-data; name="{k}"\r\n\r\n{v}\r\n'.encode())
        for k, (fname, content, ctype) in files.items():
            parts.append(f'--{boundary}\r\nContent-Disposition: form-data; name="{k}"; filename="{fname}"\r\nContent-Type: {ctype}\r\n\r\n'.encode() + content + b'\r\n')
        parts.append(f'--{boundary}--\r\n'.encode())
        body = b''.join(parts)
        h['Content-Type'] = 'multipart/form-data; boundary=' + boundary
    elif data is not None:
        body = urllib.parse.urlencode(data).encode()
    r = urllib.request.Request(BASE + path, data=body, headers=h)
    try:
        resp = op.open(r)
    except urllib.error.HTTPError as e:
        resp = e
    content = resp.read()
    return resp.status if hasattr(resp, 'status') else resp.code, resp.headers, content

def text(b): return b.decode('utf-8', 'replace')
def csrf(html):
    m = re.search(r'name="_csrf" value="([0-9a-f]+)"', html); return m.group(1) if m else ''

# ---------- AC-01 / AC-02: languages ----------
op, jar = client()
for lang, word in [('kk', 'Мен туралы'), ('ru', 'Обо мне'), ('en', 'About me')]:
    s, h, b = req(op, f'/?lang={lang}')
    t = text(b)
    check(f'AC-01 home in {lang}: 200 + <html lang> + text', s == 200 and f'<html lang="{lang}">' in t and word in t, s)
check('AC-01 lang cookie set', any(c.name == 'lang' and c.value == 'en' for c in jar))
op2, jar2 = client()
req(op2, '/?lang=kk')
s, h, b = req(op2, '/')
check('AC-02 language remembered without ?lang', '<html lang="kk">' in text(b))
op3, _ = client()
s, h, b = req(op3, '/', headers={'Accept-Language': 'ru-RU,ru;q=0.9,en;q=0.5'})
check('FR-01 browser language detection (ru)', '<html lang="ru">' in text(b))
s, h, b = req(op3, '/?lang=xx<script>')
check('FR-01 invalid lang ignored safely', s == 200 and '<script>' not in text(b).split('<body')[0])

# ---------- Headers & content ----------
s, h, b = req(op, '/?lang=en')
home = text(b)
check('NFR-05 CSP header', "default-src 'self'" in (h.get('Content-Security-Policy') or ''))
check('NFR-05 X-Content-Type-Options', h.get('X-Content-Type-Options') == 'nosniff')
check('NFR-05 Referrer-Policy', bool(h.get('Referrer-Policy')))
check('NFR-05 X-Frame-Options DENY', h.get('X-Frame-Options') == 'DENY')
check('AC-04 no third-party player before Play', '<iframe' not in home and 'open.spotify.com/embed' in home)
check('AC-11 no email/phone in page source', not re.search(r'[\w.+-]+@[\w-]+\.[\w.]+', home) and not re.search(r'\+?7[\s-]?\(?7\d{2}', home))
check('FR-02 sections + tabs present', all(f'id="{i}"' in home for i in ['about', 'experience', 'achievements', 'interests', 'contact', 'music', 'snoopie']))
check('DD-29 tabs are accessible (tablist, tabs, panels)', 'role="tablist"' in home and home.count('role="tab"') == 3 and home.count('role="tabpanel"') == 3)
check('DD-29 tab bar hidden without JS (panels stacked)', re.search(r'role="tablist"[^>]*hidden', home) is not None)
check('DD-29 seven stickers link to tabs', len(re.findall(r'data-sticker', home)) == 7 and all(f'href="#{x}" data-sticker' in home for x in ['experience', 'achievements', 'interests']))
check('DD-29 stickers have accessible names', len(re.findall(r'data-sticker\s+aria-label="[^"]+"', home)) == 7)
ach_imgs = re.findall(r'<img class="fact__photo" src="([^"]+)"[^>]*alt="([^"]+)"', home)
check('DD-30 three achievement cards show a proof photo with alt text', len(ach_imgs) == 3)
check('DD-30 cooking interest with four photos', 'id="cooking"' in home and home.count('assets/img/cooking/') == 4)
_bad = []
for src in [x[0] for x in ach_imgs] + re.findall(r'src="([^"]*assets/img/cooking/[^"]+)"', home):
    st, _, body = req(client()[0], src.split('?')[0] if src.startswith('/') else '/' + src.split('?')[0])
    if st != 200 or b'EXIF' in body[:4096] or b'GPS' in body[:4096]: _bad.append((src, st))
check('DD-30 public photos load and carry no EXIF/GPS', not _bad, _bad)
check('content: work, IELTS, concert, GTA', all(s in home for s in ['Android developer', 'Tutor', 'IELTS 7.0', 'Kanye West', 'GTA 6']))
check('public photos have alt text', 'alt="Photo of Aizere"' in home and 'alt="Snoopie the cat"' in home)
check('self-hosted font only (no Google Fonts)', 'fonts.googleapis' not in home and 'fonts.gstatic' not in home)
check('FR-03 five artists', all(a in home for a in ['Eminem', 'The Beatles', 'Pink Floyd', 'Elvis Presley', '2Pac']))
check('DD-25 countdown text', 'until expected graduation' in home and '<progress' in home)
m = re.search(r'Studies completed: (\d+)%', home); check('DD-25 progress %', m is not None, m and m.group(1))
s, h, b = req(op, '/?lang=ru'); t = text(b)
check('DD-25 Russian plural form', re.search(r'До ожидаемого выпуска: 1 год \d+ месяц', t) is not None, re.findall(r'До ожидаемого выпуска: [^<]+', t))
s, h, b = req(op, '/?lang=kk'); t = text(b)
check('DD-25 Kazakh countdown', re.search(r'1 жыл \d+ ай қалды', t) is not None, re.findall(r'бітіруге дейін [^<]+', t))
s, h, b = req(op, '/does-not-exist.php')
check('404 for unknown page', s == 404)

# ---------- Setup ----------
s, h, b = req(op, '/setup.php')
tok = csrf(text(b))
s, h, b = req(op, '/setup.php', {'_csrf': tok, 'token': 'wrong', 'username': 'aizere', 'password': 'owner-pass-12345', 'password2': 'owner-pass-12345'})
check('setup rejects wrong token', 'Wrong setup token' in text(b))
s, h, b = req(op, '/setup.php', {'_csrf': tok, 'token': 'test-token-123', 'username': 'aizere', 'password': 'owner-pass-12345', 'password2': 'owner-pass-12345'})
check('setup creates owner', 'Done!' in text(b), text(b)[:300])
s, h, b = req(op, '/setup.php')
check('setup locked after owner exists (404)', s == 404)

# ---------- AC-09: private content when logged out ----------
anon, _ = client()
s, h, b = req(anon, '/gallery.php?lang=en')
check('AC-09 gallery redirects to login', s in (302, 303) and 'login.php' in (h.get('Location') or ''), (s, h.get('Location')))
s, h, b = req(anon, '/photo.php?id=1')
check('AC-09 photo.php 403 without session, no image bytes', s == 403 and b.startswith(b'Forbidden'))
s, h, b = req(anon, '/admin/')
check('admin redirects anonymous to login', s in (302, 303))

# ---------- Owner login (AC-06) ----------
own, ojar = client()
s, h, b = req(own, '/login.php?lang=en')
sid_before = [c.value for c in ojar if c.name == 'aboutme_sid']
check('login page no-store', 'no-store' in (h.get('Cache-Control') or ''))
s, h, b = req(own, '/login.php?lang=en', {'_csrf': csrf(text(b)), 'username': 'aizere', 'password': 'owner-pass-12345'})
check('AC-06 owner login redirects to gallery', s == 303 and 'gallery.php' in h.get('Location', ''), (s, h.get('Location')))
sc = h.get_all('Set-Cookie') or []
sess = [c for c in sc if c.startswith('aboutme_sid=') and 'deleted' not in c]
check('AC-06 session cookie HttpOnly + SameSite=Lax', any('HttpOnly' in c and 'SameSite=Lax' in c for c in sess), sc)
sid_after = [c.value for c in ojar if c.name == 'aboutme_sid']
check('R-03 session id regenerated on login', sid_before != sid_after, (sid_before, sid_after))
s, h, b = req(own, '/gallery.php?lang=en')
check('gallery 200 for owner + no-store', s == 200 and 'no-store' in h.get('Cache-Control', '') and "Snoopie&#039;s corner" in text(b))

# ---------- Admin: invites, photo upload ----------
s, h, b = req(own, '/admin/')
check('owner sees admin', s == 200 and 'Generate invite' in text(b))
t = csrf(text(b))
s, h, b = req(own, '/admin/', {'_csrf': t, 'action': 'invite_create', 'tab': 'invites'})
s, h, b = req(own, '/admin/')
m = re.search(r'<code>([A-Z0-9]{5}(?:-[A-Z0-9]{5}){3})</code>', text(b))
invite = m.group(1) if m else ''
check('AC-13 invite generated (>=16 chars, shown once)', len(invite.replace('-', '')) >= 16, invite)
s, h, b = req(own, '/admin/')
check('AC-13 invite not shown again', invite not in text(b))
con = sqlite3.connect(DB)
row = con.execute('SELECT code_hash, expires_at, created_at FROM invites').fetchone()
check('invite stored only as hash', row and invite.replace('-', '') not in row[0] and len(row[0]) == 64)

# test image with fake GPS EXIF marker
subprocess.run(['convert', '-size', '1200x900', 'gradient:#FFE4EE-#C2185B', '-set', 'comment', 'GPS-SECRET-LOCATION', '/tmp/test-cat.jpg'], check=True)
img = open('/tmp/test-cat.jpg', 'rb').read()
check('test image contains metadata marker', b'GPS-SECRET-LOCATION' in img)
t = csrf(text(b))
s, h, b = req(own, '/admin/', {'_csrf': t, 'action': 'photo_upload', 'tab': 'photos', 'alt_kk': 'Снупи ұйықтап жатыр', 'alt_ru': 'Снупи спит', 'alt_en': 'Snoopie sleeping',
                                 'caption_kk': 'Ұйқышыл', 'caption_ru': 'Соня', 'caption_en': 'Sleepy', 'sort_order': '0'},
                files={'photo': ('cat.jpg', img, 'image/jpeg')})
check('photo upload redirects', s == 303, s)
files = glob.glob(os.path.join(os.environ.get('TEST_PRIVATE', 'private'), '*'))
check('FR-08 photo + thumbnail stored with random names', len(files) == 2 and all(re.search(r'/[a-f0-9]{32}(_t)?\.(webp|jpg)$', f) for f in files), files)
check('PE-01 metadata stripped on upload', all(b'GPS-SECRET-LOCATION' not in open(f, 'rb').read() for f in files))
pid = con.execute('SELECT id FROM photos').fetchone()[0]
s, h, b = req(own, f'/photo.php?id={pid}')
check('FR-06 photo served to logged-in user', s == 200 and h.get('Content-Type') in ('image/webp', 'image/jpeg') and len(b) > 1000, (s, h.get('Content-Type')))
check('photo Cache-Control private,no-store', 'no-store' in h.get('Cache-Control', ''))
s, h, b = req(own, f'/photo.php?id={pid}&size=thumb')
check('thumbnail served', s == 200)
s, h, b = req(anon, f'/photo.php?id={pid}')
check('AC-09 existing photo still 403 for anonymous', s == 403 and b'RIFF' not in b and b'\xff\xd8' not in b)
s, h, b = req(anon, f'/photo.php?id={pid}&size=thumb')
check('AC-09 thumbnail 403 for anonymous', s == 403)

# ---------- Register with invite (FR-04) ----------
fr, fjar = client()
s, h, b = req(fr, '/register.php?lang=en')
tk = csrf(text(b))
s, h, b = req(fr, '/register.php?lang=en', {'_csrf': tk, 'code': invite, 'username': 'dana', 'password': 'short', 'password2': 'short'})
check('register: short password rejected', s == 422 and 'at least' not in '' and '10–128' in text(b))
s, h, b = req(fr, '/register.php?lang=en', {'_csrf': tk, 'code': invite.lower(), 'username': 'dana', 'password': 'my cat is the best', 'password2': 'my cat is the best'})
check('FR-04 register with invite works (case-insensitive code)', s == 303 and 'login.php' in h.get('Location', ''), (s, text(b)[:200]))
fr2, _ = client()
s, h, b = req(fr2, '/register.php?lang=en'); tk2 = csrf(text(b))
s, h, b = req(fr2, '/register.php?lang=en', {'_csrf': tk2, 'code': invite, 'username': 'eve', 'password': 'another long pass', 'password2': 'another long pass'})
check('AC-13 invite is single-use', 'invalid or has expired' in text(b))
check('password stored as hash', con.execute("SELECT password_hash FROM users WHERE username='dana'").fetchone()[0].startswith('$2y$'))

# ---------- Friend login, admin forbidden (AC-15) ----------
s, h, b = req(fr, '/login.php?lang=en'); tk = csrf(text(b))
s, h, b = req(fr, '/login.php?lang=en', {'_csrf': tk, 'username': 'dana', 'password': 'my cat is the best'})
check('friend login ok', s == 303)
s, h, b = req(fr, '/gallery.php?lang=en')
check('friend sees gallery with photo', s == 200 and 'Snoopie sleeping' in text(b))
s, h, b = req(fr, '/admin/')
check('AC-15 friend gets 403 on admin', s == 403)

# ---------- AC-14: owner deactivates friend ----------
s, h, b = req(own, '/admin/'); t = csrf(text(b))
fid = con.execute("SELECT id FROM users WHERE username='dana'").fetchone()[0]
req(own, '/admin/', {'_csrf': t, 'action': 'user_toggle', 'tab': 'users', 'id': str(fid)})
s, h, b = req(fr, '/gallery.php?lang=en')
check('AC-14 deactivated friend is logged out of private pages', s in (302, 303) and 'login.php' in h.get('Location', ''))
s, h, b = req(fr, f'/photo.php?id={pid}')
check('AC-14 deactivated friend cannot load photos', s == 403)
req(own, '/admin/', {'_csrf': t, 'action': 'user_toggle', 'tab': 'users', 'id': str(fid)})  # re-activate

# ---------- AC-07 / AC-08: wrong password + rate limit ----------
bf, _ = client()
s, h, b = req(bf, '/login.php?lang=en'); tk = csrf(text(b))
s, h, b = req(bf, '/login.php?lang=en', {'_csrf': tk, 'username': 'dana', 'password': 'wrong-password'})
t1 = text(b)
s2, h2, b2 = req(bf, '/login.php?lang=en', {'_csrf': tk, 'username': 'nobody-here', 'password': 'wrong-password'})
check('AC-07 generic error, same for unknown user', 'Incorrect username or password.' in t1 and 'Incorrect username or password.' in text(b2))
s, h, b = req(bf, '/login.php?lang=ru', {'_csrf': tk, 'username': 'dana', 'password': 'wrong'})
check('AC-07 error in current language (ru)', 'Неверное имя пользователя или пароль.' in text(b))
for _ in range(3):
    req(bf, '/login.php?lang=en', {'_csrf': tk, 'username': 'dana', 'password': 'wrong'})
s, h, b = req(bf, '/login.php?lang=en', {'_csrf': tk, 'username': 'dana', 'password': 'my cat is the best'})
check('AC-08 blocked after 5 failures even with correct password', s == 429 and 'Too many attempts' in text(b), (s, re.findall(r'alert[^>]*>([^<]+)', text(b))))
s, h, b = req(bf, '/login.php?lang=en', {'_csrf': tk, 'username': "' OR '1'='1' -- ", 'password': "' OR '1'='1"})
check('R-04 SQL injection attempt fails safely', s in (401, 429) and 'Incorrect' in text(b) or 'Too many' in text(b))
s, h, b = req(bf, '/login.php?lang=en', {'username': 'aizere', 'password': 'owner-pass-12345'})
check('NFR-05 POST without CSRF token rejected', s == 400)

# ---------- Contact form (AC-11, AC-12) ----------
cf, _ = client()
s, h, b = req(cf, '/?lang=en'); tk = csrf(text(b))
before = con.execute('SELECT COUNT(*) FROM messages').fetchone()[0]
s, h, b = req(cf, '/contact.php?lang=en', {'nickname': 'x', 'message': 'no csrf'})
check('AC-12 no CSRF → rejected', s == 400)
s, h, b = req(cf, '/contact.php?lang=en', {'_csrf': tk, 'website': 'http://spam', 'nickname': 'bot', 'message': 'buy now'})
check('AC-12 honeypot → not stored', con.execute('SELECT COUNT(*) FROM messages').fetchone()[0] == before)
s, h, b = req(cf, '/contact.php?lang=en', {'_csrf': tk, 'nickname': '', 'message': ''})
s, h, b = req(cf, '/?lang=en')
check('validation errors shown + linked to fields', 'aria-invalid="true"' in text(b) and 'c-nickname-err' in text(b))
xss = '<script>alert(1)</script><img src=x onerror=alert(2)>'
s, h, b = req(cf, '/contact.php?lang=kk', {'_csrf': tk, 'nickname': 'Аружан', 'message': 'Сәлем! ' + xss, 'reply': '@aru'})
check('contact redirect back to #contact', s == 303 and h.get('Location', '').endswith('#contact'))
s, h, b = req(cf, '/?lang=kk')
check('AC-11 confirmation in Kazakh', 'Рахмет! Хабарламаңыз жіберілді.' in text(b))
check('AC-11 message stored', con.execute('SELECT COUNT(*) FROM messages').fetchone()[0] == before + 1)
req(cf, '/contact.php?lang=en', {'_csrf': tk, 'nickname': 'a', 'message': 'two'})
req(cf, '/contact.php?lang=en', {'_csrf': tk, 'nickname': 'a', 'message': 'three'})
req(cf, '/contact.php?lang=en', {'_csrf': tk, 'nickname': 'a', 'message': 'four'})
s, h, b = req(cf, '/?lang=en')
check('AC-12 4th message in 10 min rejected', 'Too many messages' in text(b) and con.execute('SELECT COUNT(*) FROM messages').fetchone()[0] == before + 3)
ip_stored = con.execute('SELECT ip_hash FROM messages LIMIT 1').fetchone()[0]
check('NFR-04 IP stored only as hash', '127.0.0.1' not in ip_stored and len(ip_stored) == 64)
s, h, b = req(own, '/admin/')
check('R-04 XSS in message is escaped in admin', '<script>alert(1)</script>' not in text(b) and '&lt;script&gt;' in text(b))

# ---------- AC-10: logout ----------
s, h, b = req(own, '/gallery.php?lang=en'); tk = csrf(text(b))
s, h, b = req(own, '/logout.php?lang=en', {'_csrf': tk})
check('logout redirects to login', s == 303)
s, h, b = req(own, '/gallery.php?lang=en')
check('AC-10 after logout gallery requires login', s in (302, 303))
s, h, b = req(own, f'/photo.php?id={pid}')
check('AC-10 after logout photo 403', s == 403)

# ---------- AC-10: idle timeout (edit the session file) ----------
s, h, b = req(fr, '/login.php?lang=en'); tk = csrf(text(b))
fr3, fjar3 = client()
s, h, b = req(fr3, '/login.php?lang=en'); tk = csrf(text(b))
con.execute('DELETE FROM login_attempts'); con.commit()
s, h, b = req(fr3, '/login.php?lang=en', {'_csrf': tk, 'username': 'dana', 'password': 'my cat is the best'})
sid = [c.value for c in fjar3 if c.name == 'aboutme_sid'][0]
sess_path = None
for d in [subprocess.run(['php', '-r', 'echo session_save_path() ?: sys_get_temp_dir();'], capture_output=True, text=True).stdout, '/tmp', '/var/lib/php/sessions']:
    if d and os.path.exists(os.path.join(d, 'sess_' + sid)): sess_path = os.path.join(d, 'sess_' + sid)
if sess_path:
    data = open(sess_path).read()
    data = re.sub(r'seen_at\|i:\d+', 'seen_at|i:1000', data)
    open(sess_path, 'w').write(data)
    s, h, b = req(fr3, '/gallery.php?lang=en')
    check('AC-10 session expires after 30 min idle', s in (302, 303) and 'login.php' in h.get('Location', ''))
    s, h, b = req(fr3, h.get('Location', '/login.php'))
    check('AC-10 "session expired" message shown', 'Your session has expired' in text(b))
else:
    check('AC-10 idle timeout (session file found)', False, 'session file not found')

# ---------- Private pages not indexable ----------
s, h, b = req(anon, '/login.php?lang=en')
check('login page noindex', 'noindex' in text(b))
s, h, b = req(anon, '/privacy.php?lang=kk')
check('privacy page in Kazakh', s == 200 and 'Құпиялылық туралы ескерту' in text(b))

passed = sum(1 for r in results if r[1])
print(f'\n{passed}/{len(results)} checks passed')
sys.exit(0 if passed == len(results) else 1)
