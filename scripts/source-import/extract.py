"""Turns a download of goaussietours.com into the data files `php artisan source:import` loads.

usage: python -I scripts/source-import/extract.py <download-dir> database/seeders/data/source
<download-dir> holds html/*.html (one per source URL, "/" written as "__") and api/{package,posts}.json (WordPress REST).
"""
import html
import json
import os
import re
import sys
from html.parser import HTMLParser

SRC, OUT = sys.argv[1], sys.argv[2]
BASE = 'https://goaussietours.com'
THEMES = ['luxury-tours', 'escorted-tours', 'group-tours', 'honeymoon', 'private-tours', 'senior-tours', 'small-group-tours', 'women-tours']
VOID = {'img', 'br', 'input', 'meta', 'link', 'hr', 'source', 'area', 'base', 'col', 'embed', 'wbr', 'param', 'track'}


def ref(url):
    m = re.search(r'wp-content/uploads/([^"\'\)\s]+)', url or '')
    return 'src:' + m.group(1) if m else None


class Tokens(HTMLParser):
    """The visible page as a flat list of (tag, text, extra) in document order."""

    def __init__(self):
        super().__init__()
        self.skip, self.stack, self.buf, self.out, self.lists = 0, [], '', [], []

    def flush(self):
        text = re.sub(r'\s+', ' ', self.buf).strip()
        self.buf = ''
        if text:
            self.out.append((self.stack[-1] if self.stack else '', text, self.lists[-1] if self.lists else None))

    def handle_starttag(self, tag, attrs):
        a = dict(attrs)
        if tag in ('script', 'style', 'noscript', 'svg'):
            self.skip += 1
            return
        if self.skip:
            return
        if a.get('data-elementor-type'):
            self.flush()
            self.out.append(('==', a['data-elementor-type'], None))
        if tag == 'img':
            self.flush()
            u = ref(a.get('data-lazy-src') or a.get('data-src') or a.get('src'))
            if u:
                self.out.append(('img', u, None))
        style = a.get('style') or ''
        if 'background-image' in style and ref(style):
            self.flush()
            self.out.append(('bg', ref(style), None))
        if tag in ('h1', 'h2', 'h3', 'h4', 'h5', 'h6', 'p', 'li', 'div', 'button', 'summary', 'ul', 'ol'):
            self.flush()
        if tag in ('ul', 'ol'):
            self.lists.append([0])
        if tag == 'li' and self.lists:
            self.lists[-1][0] += 1
        if tag not in VOID:
            self.stack.append(tag)

    def handle_endtag(self, tag):
        if tag in ('script', 'style', 'noscript', 'svg'):
            self.skip = max(0, self.skip - 1)
            return
        if self.skip or tag in VOID:
            return
        if tag in ('h1', 'h2', 'h3', 'h4', 'h5', 'h6', 'p', 'li', 'div', 'button', 'summary'):
            self.flush()
        if tag in ('ul', 'ol') and self.lists:
            self.lists.pop()
        for i in range(len(self.stack) - 1, -1, -1):
            if self.stack[i] == tag:
                del self.stack[i:]
                break

    def handle_data(self, d):
        if not self.skip:
            self.buf += d


def read(name):
    return open(os.path.join(SRC, 'html', name + '.html'), encoding='utf-8', errors='replace').read()


def tokens(name):
    p = Tokens()
    p.feed(read(name))
    p.flush()
    return p.out


def main_content(t):
    """Between the page's own template and the footer."""
    start = next((i for i, x in enumerate(t) if x[0] == '==' and x[1] in ('wp-page', 'single-page', 'single-post')), 0)
    end = next((i for i in range(start, len(t)) if t[i][0] == '==' and t[i][1] == 'footer'), len(t))
    return [x for x in t[start:end] if x[0] != '==']


def meta(s, prop):
    m = re.search(r'<meta (?:property|name)="%s" content="([^"]*)"' % re.escape(prop), s)
    return html.unescape(m.group(1)) if m else ''


def title_of(s):
    return html.unescape(re.search(r'<title>(.*?)</title>', s, re.S).group(1)).strip()


def esc(s):
    return html.escape(s, quote=False)


def api(name):
    return json.load(open(os.path.join(SRC, 'api', name + '.json'), encoding='utf-8'))


# ------------------------------------------------------------------ packages

def destination(slug):
    if any(k in slug for k in ('new-zealand', 'south-island', 'north-island')):
        return 'new-zealand'
    for keys, name in [(('tasmani', 'hobart'), 'tasmania'), (('coral-coast', 'south-west', 'perth', 'pinnacles', 'kimberley'), 'western-australia'),
                       (('red-centre-wine', 'outback-explorer', 'south-australia', 'luxury-wine', 'coasts-caves'), 'south-australia'),
                       (('northern-territory', 'red-centre', 'top-end'), 'northern-territory'), (('queensland', 'cairns'), 'queensland'),
                       (('great-ocean-road',), 'victoria'), (('sydney', 'epicurean', 'laneways', 'essential-australia'), 'new-south-wales')]:
        if any(k in slug for k in keys):
            return name
    return None


def after(t, label, start=0):
    for i in range(start, len(t) - 1):
        if t[i][1].lower() == label.lower():
            return i + 1
    return None


def index_of(t, label, start=0):
    return next((i for i in range(start, len(t)) if t[i][1].lower() == label.lower() and t[i][0] != 'button'), None)


def card_image(title):
    """The photo on the package's card on a listing page."""
    for name in ('self-drive', 'chauffeur-driven', 'coach-tours', 'packages', '_front'):
        t = main_content(tokens(name))
        for i, x in enumerate(t):
            if x[0] == 'h3' and x[1].lower() == title.lower():
                for y in t[max(0, i - 12):i][::-1]:
                    if y[0] in ('bg', 'img'):
                        return y[1]
    return None


def package(p, order):
    slug = p['slug']
    s = read('package__' + slug)
    t = main_content(tokens('package__' + slug))
    title = html.unescape(p['title']['rendered'])
    h1 = next((i for i, x in enumerate(t) if x[0] == 'h1'), 0)
    t = t[h1:]
    summary = next((x[1] for x in t[1:3] if x[0] in ('h3', 'h2') and x[1].lower() != 'duration'), '')
    price_at = after(t, 'Price')
    price = re.sub(r'[^\d]', '', t[price_at][1]) if price_at else ''
    dur_at = after(t, 'Duration')
    dur = re.search(r'(\d+)\s*Days?\W+(\d+)\s*Nights?', t[dur_at][1], re.I) if dur_at else None

    marks = {k: index_of(t, k) for k in ('Itinerary Details', 'Tour Highlights', 'Accommodations', 'Package Includes', 'Enquire Now')}
    # a section ends where the next one that exists begins
    def section(name):
        a = marks[name]
        if a is None:
            return []
        later = [v for v in marks.values() if v is not None and v > a]
        return t[a + 1:min(later) if later else len(t)]

    days = []
    for tag, text, _ in section('Itinerary Details'):
        m = re.fullmatch(r'(?:Day\s*)?(\d+)', text, re.I)
        if m and tag == 'div' and int(m.group(1)) == len(days) + 1:
            days.append({'n': int(m.group(1)), 'title': '', 'paras': [], 'images': []})
        elif not days:
            continue
        elif tag in ('bg', 'img'):
            days[-1]['images'].append(text)
        elif not days[-1]['title']:
            days[-1]['title'] = text
        else:
            days[-1]['paras'].append(text)

    highlights = []
    for tag, text, _ in section('Tour Highlights'):
        if tag == 'button':
            highlights.append({'title': text, 'text': [], 'image': None})
        elif highlights and tag == 'li':
            highlights[-1]['text'].append(text)
        elif highlights and tag in ('bg', 'img') and not highlights[-1]['image']:
            highlights[-1]['image'] = text

    overnights, stays = [], []
    for tag, text, _ in section('Accommodations'):
        if tag == 'li':
            m = re.match(r'(\d+)\s*Nights?\s*(?:in\s+|[–:-]\s*)?(.*)', text, re.I)
            if m:
                overnights.append({'place': m.group(2).rstrip('. '), 'nights': int(m.group(1))})
            else:
                m = re.match(r'(.+?)\s*[–-]\s*(\d+)\s*Nights?\s*(.*)', text, re.I)
                overnights.append({'place': (m.group(1) + ' ' + m.group(3)).strip().rstrip('. '), 'nights': int(m.group(2))} if m else {'place': text.rstrip('. '), 'nights': 1})
        elif tag == 'p' and not text.lower().startswith('accommodation'):
            stays.append(text)

    includes = [x[1] for x in section('Package Includes') if x[0] == 'li']

    # pages built without those headings (the two "Classic North Island Explorer" tours)
    if not days:
        for i, (tag, text, _) in enumerate(t):
            m = re.match(r'DAY\s*(\d+)\s*(.*)', text)
            if m and not any(d['n'] == int(m.group(1)) for d in days):
                paras = []
                for tag2, text2, _ in t[i + 1:]:
                    if re.match(r'DAY\s*\d', text2) or text2.lower() in ('tour highlights', 'accommodations') or tag2 in ('h2', 'h5'):
                        break
                    if tag2 in ('p', 'li', 'div'):
                        paras.append(text2)
                head = m.group(2).strip() or (paras.pop(0) if paras else 'Day ' + m.group(1))
                days.append({'n': int(m.group(1)), 'title': head, 'paras': paras, 'images': []})
    # two pages give no usable Duration: their inclusions ("6 nights' accommodation") then say how long the tour is
    stated = next((int(m.group(1)) for x in includes if (m := re.match(r'(\d+)\s+nights', x, re.I))), 0)
    nights = int(dur.group(2)) if dur else stated or sum(o['nights'] for o in overnights) or max(0, len(days) - 1)

    cover = ref(meta(s, 'og:image')) or card_image(title) or next((d['images'][0] for d in days if d['images']), None)
    types = [c[10:] for c in p['class_list'] if c.startswith('tour-type-')]
    tour_type = next((x for x in ('self-drive', 'chauffeur-driven', 'coach-tours') if x in types), 'self-drive')

    return {
        'slug': slug, 'url': p['link'], 'title': title, 'tour_type': tour_type, 'destination': destination(slug), 'sort': order,
        'summary': summary, 'description': stays, 'price_from': int(price) if price else None, 'nights': nights, 'cover': cover,
        'itinerary': [{'title': d['title'], 'body': '\n'.join(d['paras']), 'images': d['images'][:1]} for d in days],
        'highlights': [{'title': h['title'], 'text': ' '.join(h['text']), 'image': h['image']} for h in highlights],
        'overnights': overnights, 'includes': includes,
    }


# ------------------------------------------------------------------ themed landing pages

def blocks(t):
    """Split a themed page at its eyebrows (a list with a single item)."""
    out = [{'eyebrow': '', 'tokens': []}]
    for tag, text, lst in t:
        single = tag == 'li' and lst and lst[0] == 1 and not re.search(r'★|people booked|customer reviews|itinerary$', text, re.I)
        if single or text.startswith('✦'):
            out.append({'eyebrow': text.lstrip('✦ '), 'tokens': []})
        else:
            out[-1]['tokens'].append((tag, text, lst))
    return out


def photos(slug):
    """Section photos of a rendered page, top to bottom (src/bg.json: backgrounds are set in stylesheets, not the HTML)."""
    path = os.path.join(SRC, 'bg.json')
    if not os.path.exists(path):
        return []
    out = []
    for y, w, u, text in json.load(open(path, encoding='utf-8')).get(slug, []):
        if re.search(r'-300x|icon|Group|separator|logo|Logo|People|Embark', u) or 'BOOKED' in text or '/2025/09/' in '/' + u:
            continue
        if 'src:' + u not in out:
            out.append('src:' + u)
    return out


def theme(slug, packages):
    s = read(slug)
    t = main_content(tokens(slug))
    cut = next((i for i, x in enumerate(t) if x[1] == 'Terms and Conditions'), len(t))
    t = t[:cut]
    titles = {p['title'].lower(): p['slug'] for p in sorted(packages, key=lambda p: p['tour_type'] != 'chauffeur-driven')[::-1]}
    sections, quotes = [], []
    for b in blocks(t):
        toks = [x for x in b['tokens'] if x[0] not in ('img', 'bg')]
        name = b['eyebrow'].lower()
        heads = [x[1] for x in toks]
        if name in ('online booking system', 'trusted network'):
            continue
        if 'traveller reviews' in name or 'What Our Explorers Say' in heads:
            for i, (tag, text, _) in enumerate(toks):
                if tag == 'h2' and i + 1 < len(toks) and toks[i + 1][1].startswith('“'):
                    quotes.append({'name': text, 'quote': toks[i + 1][1].strip('“”')})
            continue
        if 'iconic destinations' in name or 'From Coast to Outback' in heads:
            sections.append({'type': 'places'})
            continue
        # the hero: eyebrow, h1, survey line, reassurance list, then the four perks
        if not sections and any('Complete the Survey' in x for x in heads):
            head = next(x[1] for x in toks if x[0] == 'h3')
            sections.append({'type': 'hero', 'eyebrow': b['eyebrow'], 'title': head, 'text': 'Complete the Survey Below for Exclusive Access to Our Top Package Deals',
                             'trust': [x[1] for x in toks if x[0] == 'li']})
            perks = []
            for i, (tag, text, _) in enumerate(toks):
                if tag == 'h2' and i + 1 < len(toks):
                    perks.append([text, toks[i + 1][1]])
            if perks:
                sections.append({'type': 'perks', 'items': perks})
            continue

        sec = {'type': 'block', 'eyebrow': b['eyebrow'], 'title': '', 'paras': [], 'chips': [], 'items': [], 'packages': [], 'button': ''}
        faqs, card = [], False
        for i, (tag, text, lst) in enumerate(toks):
            low = text.lower()
            if low in titles:
                sec['packages'].append(titles[low])
                card = True
                continue
            if card:  # the rest of a package card
                if tag == 'li' and lst and lst[0] > 4 or low.startswith(('package inclusions', 'get free quote', 'more info', '$', '★', 'custom')) or tag in ('li', 'h2'):
                    continue
                card = False
            if 'people booked' in low or 'customer reviews' in low or low in ('custom-built itinerary', 'custom built itinerary'):
                continue
            if sec['title'].startswith('Frequently Asked'):
                if text.endswith('?') and i + 1 < len(toks):
                    faqs.append([text, toks[i + 1][1]])
                continue
            if re.match(r'^(get a quote|request a |build my|start your|let us handle|plan your|enquire)', low):
                sec['button'] = sec['button'] or text
            elif tag in ('h2', 'h3', 'h4'):
                if not sec['title']:
                    sec['title'] = text
                elif not re.match(r'^\+?[\d\s()-]{7,}$', text):
                    sec['items'].append({'title': text, 'text': '', 'list': []})
            elif tag == 'li':
                (sec['items'][-1]['list'] if sec['items'] else sec['chips']).append(text)
            elif sec['items'] and not sec['items'][-1]['text']:
                sec['items'][-1]['text'] = text
            elif low not in ('consult with our aussie travel specialists',):
                sec['paras'].append(text)
        if faqs:
            sections.append({'type': 'faq', 'eyebrow': b['eyebrow'], 'items': faqs})
        elif sec['title'] or sec['paras']:
            sec['packages'] = list(dict.fromkeys(sec['packages']))
            if len(sec['packages']) == 1:  # the site-wide promo box, not a package list
                sec['packages'] = []
            sections.append(sec)
    pics = photos(slug)
    clean = []
    for sec in sections:
        if sec['type'] != 'block':
            clean.append(sec)
            continue
        sec['items'] = list({(i['title'], i['text']): i for i in sec['items']}.values())  # carousels repeat their slides
        sec['paras'] = [x for x in sec['paras'] if x != '×' and not re.match(r'(?i)plan my |2026 go |discover australia your way|get instant quote|ask us a question', x)]
        sec['chips'] = list(dict.fromkeys(sec['chips']))
        names = [i['title'] for i in sec['items']]
        if 'Doing It Yourself' in names:  # the "with us / on your own" table
            k = names.index('Doing It Yourself')
            head = next((n for n in range(k) if names[n] == 'Go Aussie Tours'), None)
            us = sec['items'][head + 1:k] if head is not None else []
            diy = sec['items'][k + 1:]
            sec['items'] = sec['items'][:head] if head is not None else sec['items'][:k]
            clean.append(sec)
            clean.append({'type': 'compare', 'us_title': 'Go Aussie Tours', 'them_title': 'Doing It Yourself',
                          'us': [[i['title'], i['text']] for i in us], 'them': [[i['title'], i['text']] for i in diy]})
            continue
        clean.append(sec)
    hero = next((x for x in clean if x['type'] == 'hero'), None)
    if hero and pics:
        hero['image'] = pics[0]
    blocks_ = [x for x in clean if x['type'] == 'block']
    if blocks_ and len(pics) > 1:
        blocks_[0]['image'] = pics[1]
    cards = next((x for x in blocks_[1:] if x['items'] and any(i['list'] for i in x['items'])), None)
    if cards:
        rest = pics[2:]
        if len(rest) > len(cards['items']):  # the first of them is the band behind the cards
            rest = rest[1:]
        for item, pic in zip(cards['items'], rest):
            item['image'] = pic
    title = title_of(s).replace(' - Go Aussie Tours', '')
    first = next((p for b in blocks_ for p in b['paras']), '')
    return {'title': title, 'seo_title': f'{title} | Go Aussie Tours',
            'meta_description': first if len(first) <= 155 else first[:152].rsplit(' ', 1)[0] + '…',
            'hero_image': hero.get('image') if hero else None, 'sections': clean}, quotes


# ------------------------------------------------------------------ text pages, FAQs, team, reviews, posts

def legal(slug):
    t = main_content(tokens(slug))
    h1 = next(i for i, x in enumerate(t) if x[0] == 'h1')
    out, items = [], []

    def close():
        if items:
            out.append('<ul>' + ''.join(f'<li>{esc(x)}</li>' for x in items) + '</ul>')
            items.clear()

    for tag, text, _ in t[h1 + 1:]:
        if text.startswith('Complete the Survey Below'):
            continue
        if re.search(r'Embark on Your Next Adventure|What Our Explorers Say|TRAVELLER REVIEWS', text):
            break
        if tag == 'li':
            items.append(text)
        elif tag in ('h2', 'h3', 'h4', 'h5', 'h6'):
            close()
            out.append(f'<h2>{esc(text)}</h2>')
        elif tag not in ('img', 'bg', 'button'):
            close()
            out.append(f'<p>{esc(text)}</p>')
    close()
    return '\n'.join(out)


def faqs():
    t = main_content(tokens('frequently-asked-questions'))
    out, current = [], None
    for tag, text, _ in t:
        if re.search(r'Embark on Your Next Adventure|TRAVELLER REVIEWS', text):
            break
        m = re.match(r'^\d+\.\s*(.+\?)$', text)
        if m:
            current = {'question': m.group(1), 'answer': []}
            out.append(current)
        elif current and tag not in ('h2', 'h3', 'h4', 'img', 'bg', '=='):
            current['answer'].append(f'<li>{esc(text)}</li>' if tag == 'li' else f'<p>{esc(text)}</p>')
    for q in out:
        a = ''.join(q['answer'])
        q['answer'] = re.sub(r'((?:<li>.*?</li>)+)', r'<ul>\1</ul>', a)
    return out


def team():
    t = main_content(tokens('meet-our-team'))
    out = []
    for i, (tag, text, _) in enumerate(t[:-1]):
        if tag == 'h3' and t[i + 1][1].startswith(('Hi,', 'Hey,', 'I’m', "I'm")):
            first = text.split()[0].lower().replace('’', '')
            slug = next((x for x in ('micheal', 'shaun-liszek', 'roman-shepley', 'mike-connolly', 'brian-reidy', 'adam-smith') if x.startswith(first)), None)
            surname = text.split()[0]
            photo = next((x for x in photos('meet-our-team') if x.split('/')[-1].lower().startswith(surname.lower().replace('micheal', 'michael'))), None)
            out.append({'name': text, 'role': 'Travel Consultant', 'bio': t[i + 1][1], 'photo': photo})
    return out


def reviews():
    t = main_content(tokens('about-us'))
    a = next(i for i, x in enumerate(t) if x[1] == 'What Our Explorers Say')
    out = []
    for i in range(a, len(t) - 2):
        if t[i][0] == 'h3' and '★' in t[i + 1][1]:
            out.append({'name': t[i][1], 'quote': t[i + 2][1]})
    return out


def posts():
    out = []
    for p in api('posts'):
        media = p['_embedded'].get('wp:featuredmedia', [{}])[0]
        out.append({'slug': p['slug'], 'url': p['link'], 'date': p['date'], 'title': html.unescape(p['title']['rendered']),
                    'excerpt': re.sub(r'\s+', ' ', html.unescape(re.sub(r'<[^>]+>', ' ', p['excerpt']['rendered']))).strip(),
                    'category': [x['name'] for g in p['_embedded'].get('wp:term', []) for x in g if x['taxonomy'] == 'category'][0],
                    'body': p['content']['rendered'], 'image': ref(media.get('source_url'))})
    return out


# ------------------------------------------------------------------ write

def php(v, depth=1):
    pad = '    ' * depth
    if v is None:
        return 'null'
    if isinstance(v, bool):
        return 'true' if v else 'false'
    if isinstance(v, (int, float)):
        return str(v)
    if isinstance(v, str):
        return "'" + v.replace('\\', '\\\\').replace("'", "\\'") + "'"
    if not v:
        return '[]'
    if isinstance(v, list):
        body = [php(x, depth + 1) for x in v]
    else:
        body = [php(k) + ' => ' + php(x, depth + 1) for k, x in v.items()]
    flat = '[' + ', '.join(body) + ']'
    if len(flat) < 140 and '\n' not in flat:
        return flat
    return '[\n' + ''.join(f'{pad}{x},\n' for x in body) + '    ' * (depth - 1) + ']'


def dump(name, data):
    path = os.path.join(OUT, name)
    os.makedirs(os.path.dirname(path), exist_ok=True)
    with open(path, 'w', encoding='utf-8', newline='\n') as f:
        json.dump(data, f, ensure_ascii=False, indent=1)


packages = [package(p, i) for i, p in enumerate(api('package'))]
dump('packages.json', packages)

quotes = {r['name']: {**r, 'theme': None} for r in reviews()}
styles = {}
for slug in THEMES:
    page, q = theme(slug, packages)
    for x in q:
        quotes.setdefault(x['name'], {**x, 'theme': slug})
    styles[slug] = [s for sec in page['sections'] for s in sec.get('packages', [])]
    path = os.path.join(OUT, 'landings', slug + '.php')
    os.makedirs(os.path.dirname(path), exist_ok=True)
    with open(path, 'w', encoding='utf-8', newline='\n') as f:
        f.write(f'<?php\n\n// Copied from {BASE}/{slug}/ by scripts/source-import/extract.py.\nreturn {php(page)};\n')
dump('styles.json', styles)
dump('testimonials.json', list(quotes.values()))
dump('faqs.json', faqs())
dump('team.json', team())
dump('posts.json', posts())
dump('legal.json', {'terms': legal('terms-and-conditions'), 'privacy': legal('privacy-policy')})

# a short report, so a page that did not parse is noticed
print(len(packages), 'packages')
for p in packages:
    bad = [k for k in ('summary', 'price_from', 'nights', 'cover', 'itinerary', 'highlights', 'overnights', 'includes', 'destination') if not p[k]]
    if bad:
        print('  missing', ','.join(bad), p['slug'])
print('team', len(team()), '| faqs', len(faqs()), '| reviews', len(quotes), '| posts', len(posts()), '| styles', {k: len(v) for k, v in styles.items()})
