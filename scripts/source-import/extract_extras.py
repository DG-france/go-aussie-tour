"""Second pass over the downloaded goaussietours.com pages: what the first extractor left out.

    python -I -X utf8 scripts/source-import/extract_extras.py <folder with src/*.html> database/seeders/data/source

Writes extras.json: per tour the "booked" and review numbers shown on the source, the route map and the
"Package Includes" list with its headings; the reviews on each themed page. Text is copied as published.
"""
import html
import json
import os
import re
import sys

SRC, OUT = os.path.join(sys.argv[1], 'src'), sys.argv[2]


def read(name):
    return open(os.path.join(SRC, name + '.html'), encoding='utf-8', errors='replace').read()


def clean(s):
    s = re.sub(r'<(script|style|svg)[\s\S]*?</\1>', ' ', s)
    return re.sub(r'\s+', ' ', html.unescape(re.sub(r'<[^>]+>', ' ', s))).strip()


def norm(t):
    return re.sub(r'[^a-z0-9]+', '', html.unescape(t).lower())


def upload(url):
    return 'src:' + re.sub(r'-\d+x\d+(?=\.\w+$)', '', url.split('/uploads/')[-1])


packages = json.load(open(os.path.join(OUT, 'packages.json'), encoding='utf-8'))
by_title = {norm(p['title']): p['slug'] for p in packages}
extras = {p['slug']: {} for p in packages}

# ---- listing cards: "N People Booked This Month" ... title ... "N Customer Reviews"
for name in ('home', 'self-drive', 'chauffeur-driven', 'coach-tours', 'luxury-tours', 'private-tours'):
    s = read(name)
    for card in re.split(r'(?<!\d)(?=\d+ People Booked This Month)', s)[1:]:
        card = card[:9000]
        booked = int(re.match(r'\d+', card).group(0))
        text = clean('<x>' + card)
        rev = re.search(r'(\d+) Customer Reviews', text)
        titles = [slug for t, slug in by_title.items() if t in norm(text[:400])]
        if titles:
            slug = max(titles, key=len)
            extras[slug].setdefault('booked_month', booked)
            if rev:
                extras[slug].setdefault('reviews', int(rev.group(1)))

# ---- tour pages
for p in packages:
    slug, e = p['slug'], extras[p['slug']]
    s = read('package__' + slug)
    m = re.search(r'PEOPLE GOING[\s\S]{0,1500}?(\d+)\+?\s*Booked', s, re.I)
    if m:
        e['booked_total'] = int(m.group(1))

    # route map: the image in the 5th tab panel
    ids = re.findall(r'aria-controls="(e-n-tab-content-\d+)"', s)
    if len(ids) >= 5:
        k = s.find('id="%s"' % ids[4])
        img = re.search(r'<img[^>]+?src="(https://goaussietours\.com/wp-content/uploads/[^"]+)"', s[k:k + 4000])
        if img:
            e['map'] = upload(img.group(1))

    # "Package Includes" with its headings (headings end with ":")
    a = s.find('Package Includes</h')
    b = s.find('Enquire Now', a)
    if a > 0 and b > a:
        items = []
        for tag, inner in re.findall(r'<(h[2-6]|strong|b|li|p)\b[^>]*>([\s\S]*?)</\1>', s[a:b]):
            text = clean(inner)
            if not text or text in items:
                continue
            if tag == 'li':
                items.append(text)
            elif text.endswith(':') and len(text) < 60:
                items.append(text)
        if any(i.endswith(':') for i in items):
            e['includes'] = items

# ---- what the first pass left empty: highlights written as "•" paragraphs, and the hotel upgrade note
for p in packages:
    slug, e = p['slug'], extras[p['slug']]
    s = read('package__' + slug)
    note = re.search(r'>\s*(Guests may request to upgrade[^<]+)<', s)
    if note:
        e['note'] = clean(note.group(1))
    empty = [h['title'] for h in p['highlights'] if not h['text']]
    a = s.find('Tour Highlights</h')
    if not empty or a < 0:
        continue
    text = clean(re.sub(r'</(p|span|div|li)>', r' \g<0>', s[a:]))
    marks = [(text.find(h['title']), h['title']) for h in p['highlights']]
    marks = sorted(m for m in marks if m[0] >= 0)
    found = {}
    for i, (at, title) in enumerate(marks):
        end = marks[i + 1][0] if i + 1 < len(marks) else at + 900
        body = re.split(r'Overnight:|Accommodations', text[at + len(title):end])[0]
        bullets = [b.strip() for b in body.split('\u2022') if b.strip()]
        if title in empty and bullets:
            found[title] = ' '.join('\u2022 ' + b for b in bullets)[:600]
    if found:
        e['highlights'] = found

# ---- reviews on the themed pages
themes = {}
for theme in ('luxury-tours', 'escorted-tours', 'group-tours', 'honeymoon', 'private-tours', 'senior-tours', 'small-group-tours', 'women-tours'):
    s = read(theme)
    a = s.find('What Our Explorers Say')
    if a < 0:
        continue
    block = s[a:a + 40000]
    intro = re.search(r'<p[^>]*>([\s\S]*?)</p>', block)
    items = []
    for name, rest in re.findall(r'<h2[^>]*>([\s\S]{1,200}?)</h2>([\s\S]{0,2500}?“[\s\S]{0,900}?”)', block):
        quote = re.search(r'“([\s\S]*?)”', rest)
        entry = {'name': clean(name), 'quote': clean(quote.group(1))}
        if entry['name'] and entry not in items:
            items.append(entry)
    themes[theme] = {'intro': clean(intro.group(1)) if intro else '', 'items': items}

# ---- FAQ group headings
topics = {}
group = None
s = read('frequently-asked-questions')
for heading, number, question in re.findall(r'<h[2-5][^>]*>\s*([^<]{3,80}?)\s*</h[2-5]>|>\s*(\d+)\.\s*([^<]{10,140}\?)', s):
    if heading:
        name = html.unescape(heading).strip()
        if name.lower() in ('general information', 'booking & payments', 'tours & itineraries', 'travel requirements', 'on tour'):
            group = name.title() if name.islower() or name == name.lower() else name
    elif group:
        topics.setdefault(html.unescape(question).strip(), group)
print('faq topics', len(topics))

json.dump({'packages': extras, 'themes': themes, 'faq_topics': topics}, open(os.path.join(OUT, 'extras.json'), 'w', encoding='utf-8', newline='\n'), ensure_ascii=False, indent=1)
for key in ('booked_month', 'reviews', 'booked_total', 'map', 'includes'):
    print(key, sum(1 for e in extras.values() if key in e), 'of', len(packages))
print({k: len(v['items']) for k, v in themes.items()})
