"""Pages built from data + a template. See build.py for how pages are assembled."""
from data import SPORTS, CAMPS, COACHES, COACH, CRC, CRC_BY, POSTS, POST
from posts import BODIES
from legal import LEGAL
from pathlib import Path

ROOT = Path(__file__).resolve().parent.parent

ARROW = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>'
SEP = '<i class="breadcrumbs__sep" aria-hidden="true"></i>'


def crumbs(*items):
    out = []
    for i, (label, href) in enumerate(items):
        out.append(f'<span aria-current="page">{label}</span>' if i == len(items) - 1 else f'<a href="{href}">{label}</a>')
    return f'<nav class="breadcrumbs" aria-label="Breadcrumb">{SEP.join(out)}</nav>'


def camp_card(slug, i=0, cls="theme-light"):
    c = CAMPS[slug]
    return f'''<article class="camp {cls}" data-reveal style="--i:{i}">
        <div class="camp__media">
          <img src="{c["img"]}" alt="{c["img_alt"]}" loading="lazy">
          <span class="tag tag--yellow camp__badge"><span class="tag__dot" aria-hidden="true"></span>Waitlist open</span>
        </div>
        <div class="camp__body">
          <span class="camp__kicker">DRONA Camp · {c["sport"]}</span>
          <h3 class="camp__title"><a href="/camps/{slug}/" data-cursor-free>{c["title"]}</a></h3>
          <p class="camp__pitch">{c["where"]} · {c["dates"]} · {c["length"]}</p>
          <div class="camp__foot">
            <span class="camp__price"><small>From, per person</small>{c["from"]}</span>
            <a class="btn btn--sm" href="/camps/{slug}/">See the camp</a>
          </div>
        </div>
      </article>'''


def crc_card(c, i=0):
    co = COACH[c["coach"]]
    return f'''<a class="crc" href="/coach-run-camps/{c["slug"]}/" data-sport="{c["sport"].lower()}" data-level="{c["level_key"]}" data-month="{c["month"]}" style="--i:{i}">
        <span class="crc__avatar"><img src="{co["img"]}" alt="" loading="lazy"></span>
        <span class="crc__body">
          <span class="crc__by">Run by {c["by"]}</span>
          <span class="crc__name">{c["name"]}</span>
          <span class="crc__meta">{c["where"]} · {c["dates"]} · {c["length"]}</span>
          <span class="crc__meta"><b>{c["level"]}</b> · From {c["price"]}</span>
          <span class="crc__go">See the camp {ARROW}</span>
        </span>
      </a>'''


def post_card(p, cls="post"):
    return f'''<article class="{cls}" data-cat="{p["cat"]}">
        <div class="post__media"><img src="{p["img"]}" alt="{p["img_alt"]}" loading="lazy"></div>
        <div class="post__text">
          <p class="post__meta"><span class="tag tag--yellow">{p["cat"]}</span><span>{p["mins"]} min read</span><span>{p["date"]}</span></p>
          <h3 class="post__title"><a href="/journal/{p["slug"]}/" data-cursor="Read">{p["title"]}</a></h3>
          <p class="post__excerpt">{p["dek"]}</p>
          <span class="post__by">By {p["author"]}</span>
        </div>
      </article>'''


# ---------------------------------------------------------------------------
def shot(src, cap, cls="shot", eager=False):
    """An image slot. With no photo yet it shows the caption: the shot list."""
    lazy = "" if eager else ' loading="lazy"'
    if src and src.startswith("/") and not (ROOT / src.lstrip("/")).exists():
        src = None  # photo not added yet: show the caption (the shot list) instead of a broken image
    img = f'<img src="{src}" alt="{cap}"{lazy}>' if src else ""
    return f'<figure class="{cls}">{img}<figcaption class="shot__cap">{cap}</figcaption></figure>'


def coach_card(c, h="h3"):
    """One card everywhere (Home, Coaches, profiles): photo, sport, name, one line."""
    return f'''<a class="coach" href="/coaches/{c["slug"]}/" data-sport="{c["sport"].lower()}">
        {shot(c.get("card_photo") or c["photo"], c["name"])}
        <span class="coach__sport">{c["sport"]}{" · " + c["country"] if c.get("country") else ""}</span>
        <{h} class="coach__name">{c["name"]}</{h}>
        <span class="coach__line">{c["line"]}</span>
        {f'<span class="coach__learn">{c["learn"]}</span>' if c.get("learn") else '<!-- [TBC: client] learn line -->'}
        <span class="coach__more">See profile</span>
      </a>'''


def camp_row(slug):
    """A DRONA Camp as one row: what it is, when, who for, from what price."""
    c = CAMPS[slug]
    return f'''<article class="camp-row">
          {shot(c["img"], c["img_alt"])}
          <div class="stack camp-row__body">
            <span class="camp-row__kicker">{c["kicker"]}</span>
            <h3><a href="/camps/{slug}/">{c["title"]}</a></h3>
            <p class="camp-row__meta">{c["meta"]}</p>
            <div class="camp-row__foot">
              <span class="price-from">From<b>{c["from"]}</b></span>
              <a class="btn btn--sm" href="/camps/{slug}/">See the camp</a>
            </div>
          </div>
        </article>'''


def sport_tiles():
    """The sports in the Home hero ({{sport_tiles}}): open camp, else coach, else WhatsApp."""
    out = []
    for s in SPORTS:
        camp = next((slug for slug, c in CAMPS.items() if c["sport"] == s["key"]), None)
        coach = next((c for c in COACHES if c["sport"] == s["key"]), None)
        cls, go = "hero-sport", "Ask on WhatsApp"
        link = f'href="https://wa.me/919870046288" data-whatsapp="{s["name"].lower()} coaching"'
        if camp:
            cls, go, link = "hero-sport hero-sport--open", "See the camp", f'href="/camps/{camp}/"'
        elif coach:
            cls += " hero-sport--coach"   # opens the coach popup
            go, link = f'Meet {coach["first"]}', f'href="/coaches/{coach["slug"]}/"'
        out.append(f'<li><a class="{cls}" {link}><img src="{s["img"]}" alt=""><span class="hero-sport__name">{s["name"]}</span><span class="hero-sport__go">{go}</span></a></li>')
    return "\n      ".join(out)


def coach_profile(c):
    """Coach profile, redesigned Dec 2026 (client: "on phone it's not looking good").
    Mobile first: portrait on top, then name, credentials as a compact strip, a short story
    beside one action photo, what you can train with them, and the other coaches as a rail.
    Profiles only: no booking or messaging the coach directly."""
    others = [o for o in COACHES if o["slug"] != c["slug"]]
    rows = ([(", ".join(c["quals"]), "Qualifications")] if c["quals"] else []) + c["stats"]
    facts = "".join(f"<div><dt>{k}</dt><dd>{v}</dd></div>" for v, k in rows)
    story = "".join(f"<p>{p}</p>" for p in c["story"])
    pics = [(src, cap) for src, cap in c["photos"] if src and (ROOT / src.lstrip("/")).exists()]
    sid = f'{c["slug"]}-photos'
    items = "".join(f'<figure class="shot slides__item"><img src="{src}" alt="{cap}" loading="lazy"></figure>' for src, cap in pics)
    nav = f'''<div class="slides__controls"><div class="rail-progress"><i></i></div><div class="rail-nav" data-slides-nav="#{sid}"><button class="btn btn--icon btn--outline" type="button" aria-label="Previous photo"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M19 12H5M11 6l-6 6 6 6"/></svg></button><button class="btn btn--icon btn--outline" type="button" aria-label="Next photo">{ARROW}</button></div></div>''' if len(pics) > 1 else ""
    photos = f'''<div class="slides pf2-slides" data-slides><div class="slides__track" id="{sid}" tabindex="0" role="region" aria-label="Photos of {c["first"]}">{items}</div>{nav}</div>''' if pics else ""
    camps = "".join(camp_row(s) for s in c["camps"]) or f'<div class="camp-row camp-row--empty"><span class="camp-row__kicker">Coming soon</span><p>Camps with {c["first"]} will be listed here.</p></div>'
    roster = "".join(coach_card(o) for o in others)
    first = c["first"]
    pronoun = c.get("story_label", "His story")
    # no story yet ([TBC]): a plain heading beside the photos, never the placeholder
    story_text = (f'<h2 data-split>{first} in photos.</h2>' if "[TBC" in c["story_h"] + story else
                  f'''<span class="eyebrow" data-reveal>{pronoun}</span>
      <h2 data-split>{c["story_h"]}</h2>
      <div class="stack prose" data-reveal style="--i:2">{story}</div>''')
    return f"/coaches/{c['slug']}/", {"title": c["seo_title"], "desc": c["desc"], "bar": "default", "chrome": "light",
        # hidden page: it only feeds the coach popup, so a visit goes to /coaches/ with that popup open
        "noindex": True, "head": f'<script>location.replace("/coaches/?coach={c["slug"]}")</script>'}, f'''<!-- PART: coach/hero -->
<section class="theme-light pf2-hero">
  <div class="container">
    {crumbs(("Home", "/"), ("Coaches", "/coaches/"), (first, ""))}
    <div class="pf2-hero__grid">
      {shot(c["photo"], c["photo_cap"], "shot pf2-hero__photo", eager=True)}
      <div class="stack pf2-hero__text">
        <span class="pf2-hero__kicker" data-reveal>{c["sport"]} · {c["country"]}</span>
        <h1 class="pf2-hero__name" data-split>{c["name"]}</h1>
        <span class="pf2-hero__role" data-reveal style="--i:2">{c["badge"]}</span>
        <p class="pf2-hero__line" data-reveal style="--i:3">{c["hero"]}</p>
        <a class="btn btn--lg pf2-hero__cta" href="#train" data-reveal style="--i:4">Train with {first}</a>
      </div>
    </div>
  </div>
</section>

<!-- PART: coach/credentials -->
<section class="theme-light pf2-creds">
  <div class="container">
    <dl class="coach-facts" data-stagger>{facts}</dl>
  </div>
</section>

<!-- PART: coach/story  (a short quote from the coach can sit here once they give one in
     their own words. Never write one for them.) -->
<section class="section theme-yellow pf2-story">
  <div class="container pf2-story__grid">
    <div class="stack pf2-story__text">
      {story_text}
    </div>
    <div class="pf2-story__photos">{photos}</div>
  </div>
</section>

<!-- PART: coach/train  (DYNAMIC: the DRONA Camps this coach is on; each hides when it ends.) -->
<section class="section theme-plum pf-train" id="train">
  <div class="container">
    <div class="stack pf-train__head">
      <span class="eyebrow eyebrow--accent" data-reveal>Train with {first}</span>
      <h2 data-split>On the calendar.</h2>
    </div>
    <div class="pf-train__grid">
      <div class="pf-train__camps">{camps}</div>
      <div class="stack alt-route" data-reveal>
        <span class="alt-route__label">DRONA Private</span>
        <h3>Prefer training built around you?</h3>
        <p>Get in touch, and we'll plan a private residential training programme with {first}.</p>
        <a class="btn btn--outline" href="/contact/?topic=private#message">Get in touch</a>
      </div>
    </div>
  </div>
</section>

<!-- PART: coach/others  (a swipeable rail on phones) -->
<section class="section theme-light pf2-others">
  <div class="container">
    <div class="rule-head"><h2>Meet the other coaches</h2><a class="link-arrow" href="/coaches/">All coaches {ARROW}</a></div>
    <div class="coach-grid pf2-others__rail" data-stagger>{roster}</div>
  </div>
</section>'''


# ---------------------------------------------------------------------------
def journal_post(p):
    more = [q for q in POSTS if q["slug"] != p["slug"]][:3]
    href, label, line = p["link"]
    sample = "" if p["slug"] == "why-a-one-hour-lesson-wont-teach-you-to-surf" else "<!-- SAMPLE article: written for testing; replace with the real post -->\n"
    body = f'''{sample}<!-- PART: journal/post  (Article schema) -->
<article class="article">
  <header class="article-hero theme-dark">
    <div class="container container--narrow stack" style="--stack-gap:var(--space-5)">
      {crumbs(("Home", "/"), ("Journal", "/journal/"), (p["cat"], ""))}
      <span class="eyebrow eyebrow--accent" data-reveal>{p["cat"]} · Guides</span>
      <h1 data-split>{p["title"]}</h1>
      <p class="lead" data-reveal style="--i:3">{p["dek"]}</p>
      <p class="article__by" data-reveal style="--i:4"><b>{p["author"]}</b> · {p["date"]} · {p["mins"]} min read</p>
    </div>
  </header>
  <div class="container article__cover"><img src="{p["img"]}" alt="{p["img_alt"]}"></div>
  <div class="theme-light">
    <div class="container container--narrow article__body prose">
      {BODIES[p["slug"]]}
      <aside class="article__cta">
        <div><span class="eyebrow">Want the structure?</span><b>{line}</b></div>
        <a class="btn" href="{href}">{label}</a>
      </aside>
      <div class="article__share">
        <span>Share</span>
        <a class="btn btn--sm btn--outline" href="#" data-share="whatsapp">WhatsApp</a>
        <button class="btn btn--sm btn--outline" type="button" data-share="copy">Copy link</button>
      </div>
    </div>
  </div>
</article>

<section class="section theme-light section--ruled">
  <div class="container">
    <div class="home-head"><div class="stack home-head__text"><span class="eyebrow eyebrow--accent">Keep reading</span><h2 data-split>More homework.</h2></div></div>
    <div class="post-grid" data-stagger>{"".join(post_card(q) for q in more)}</div>
  </div>
</section>'''
    ld = f'''<script type="application/ld+json">{{"@context":"https://schema.org","@type":"Article","headline":"{p["title"]}","author":{{"@type":"Person","name":"{p["author"]}"}},"publisher":{{"@type":"Organization","name":"DRONA"}},"image":"{p["img"]}"}}</script>'''
    return f"/journal/{p['slug']}/", {"title": f"{p['title']} | DRONA journal", "desc": p["dek"], "head": ld}, body


# ---------------------------------------------------------------------------
def crc_page(c):
    co = COACH[c["coach"]]
    days = "".join(f'''<details class="accordion__item"{" open" if i == 0 else ""}><summary class="accordion__summary"><span><small>{d}</small>{t}</span><span class="accordion__icon" aria-hidden="true"></span></summary><div class="accordion__content"><div>{txt}</div></div></details>''' for i, (d, t, txt) in enumerate(c["days"]))
    body = f'''<!-- SAMPLE coach-run camp, for testing the template. Coach-run camps are OUTLINED, never filled. -->
<section class="page-hero page-hero--camp theme-dark" data-sticky-trigger>
  <div class="page-hero__media" data-speed="0.1"><img src="{c["img"]}" alt="" fetchpriority="high"></div>
  <div class="container stack page-hero__content">
    {crumbs(("Home", "/"), ("Coach-run Camps", "/coach-run-camps/"), (c["name"], ""))}
    <div class="page-hero__tags" data-reveal><span class="tag">Coach-run camp · {c["sport"]}</span><span class="tag">{c["level"]}</span></div>
    <h1 data-split>{c["name"]}</h1>
    <p class="lead" data-reveal style="--i:3">Run by {co["name"]} · {c["where"]} · {c["length"]}</p>
    <div class="cta-duo cta-duo--lg" data-reveal style="--i:4">
      <a class="btn btn--lg" href="#dates">Book this camp</a>
      <a class="btn btn--lg btn--outline" href="#" data-whatsapp="{c["name"]}">Ask us about it</a>
    </div>
  </div>
</section>

<section class="section section--sm theme-light" style="padding-bottom:0">
  <div class="container">
    <div class="crc-why" data-reveal><span class="eyebrow eyebrow--accent">Why it's here</span><p>{c["why"]}</p></div>
    <dl class="facts">
      <div><dt>Sport</dt><dd>{c["sport"]}</dd></div><div><dt>Level</dt><dd>{c["level"]}</dd></div>
      <div><dt>Where</dt><dd>{c["where"]}</dd></div><div><dt>When</dt><dd>{c["dates"]}</dd></div>
      <div><dt>Group</dt><dd>{c["group"]}</dd></div><div><dt>Length</dt><dd>{c["length"]}</dd></div>
      <div><dt>Run by</dt><dd>{co["name"]}</dd></div><div><dt>From</dt><dd>{c["price"]}</dd></div>
    </dl>
  </div>
</section>

<div class="theme-light"><div class="container camp-main crc-main">
  <section>
    <div class="stack block-head"><span class="eyebrow eyebrow--accent">What you'll work on</span><h2 data-split>The coach's plan.</h2><p class="lead">{c["overview"]}</p></div>
    <ul class="crc-skills" role="list">{"".join(f"<li>{s}</li>" for s in c["skills"])}</ul>
  </section>
  <section>
    <div class="stack block-head"><span class="eyebrow eyebrow--accent">Day by day</span><h2 data-split>How the week runs.</h2></div>
    <div class="accordion days" data-accordion>{days}</div>
  </section>
  <section>
    <div class="inc">
      <div class="inc__yes"><h3>Included</h3><ul role="list">{"".join(f"<li>{s}</li>" for s in c["inc"])}</ul></div>
      <div class="inc__no"><h3>Not included</h3><ul role="list">{"".join(f"<li>{s}</li>" for s in c["exc"])}</ul></div>
    </div>
  </section>
  <section>
    <div class="crc-coach">
      <img src="{co["img"]}" alt="{co["name"]}" loading="lazy">
      <div class="stack" style="--stack-gap:var(--space-3)"><span class="eyebrow eyebrow--accent">Your coach</span><h2>{co["name"]}</h2><p>{co["line"]}</p><a class="link-arrow" href="/coaches/{co["slug"]}/">See the profile {ARROW}</a></div>
    </div>
  </section>
  <section id="dates">
    <div class="stack block-head"><span class="eyebrow eyebrow--accent">Dates and prices</span><h2 data-split>One date. Small group.</h2></div>
    <div class="crc-date">
      <span><b>{c["dates"]}</b></span><span>{c["group"]}</span><span class="crc-date__price">{c["price"]} <small>per person</small></span>
      <a class="btn btn--outline" href="#" data-toast="Bookings for coach-run camps are taken by the coach. This opens their booking page." data-toast-type="success">Book with {co["first"]}</a>
    </div>
    <p class="refunds">Run by {co["name"]}. The coach takes the booking and is responsible on the ground. DRONA lists the camp because we rate the coach.</p>
  </section>
</div></div>

<section class="section theme-plum">
  <div class="container">
    <div class="home-head"><div class="stack home-head__text"><span class="eyebrow eyebrow--accent">Fancy a DRONA Camp instead?</span><h2 data-split>The full DRONA treatment.</h2></div><a class="btn btn--outline" href="/camps/">See all DRONA Camps</a></div>
    <div class="camp-list">{camp_card("ski-camp-gudauri-georgia")}</div>
  </div>
</section>'''
    return f"/coach-run-camps/{c['slug']}/", {"title": f"{c['name']}, run by {co['name']} | DRONA", "desc": c["overview"], "bar": "default"}, body


# ---------------------------------------------------------------------------
def legal_page(key):
    L = LEGAL[key]
    cur = ' aria-current="page"'
    tabs = "".join(f'<a href="/{k}/"{cur if k == key else ""}>{LEGAL[k]["short"]}</a>' for k in LEGAL)
    toc = "".join(f'<a href="#s{i+1}">{i+1}. {h}</a>' for i, (h, _) in enumerate(L["sections"]))
    secs = "".join(f'<section id="s{i+1}"><h2>{i+1}. {h}</h2>{t}</section>' for i, (h, t) in enumerate(L["sections"]))
    body = f'''<!-- DRAFT FOR DEVELOPMENT ONLY. Lawyer wording replaces all of it before launch. noindex until then. -->
<section class="legal-hero theme-dark">
  <div class="container stack" style="--stack-gap:var(--space-5)">
    {crumbs(("Home", "/"), (L["short"], ""))}
    <nav class="legal-tabs" aria-label="Legal pages">{tabs}</nav>
    <h1 data-split>{L["title"]}</h1>
    <p class="lead">{L["intro"]}</p>
    <p class="legal-updated">Last updated: 1 December 2026 · <span class="tag tag--yellow">Draft</span></p>
  </div>
</section>
<div class="theme-light"><div class="container legal">
  <nav class="legal__toc rail" data-rail aria-label="Contents"><b>Contents</b>{toc}</nav>
  <div class="legal__body prose">{secs}</div>
</div></div>'''
    return f"/{key}/", {"title": f"{L['title']} | DRONA", "desc": L["intro"], "noindex": True}, body


# ---------------------------------------------------------------------------
def book_page(slug):
    c = CAMPS[slug]
    rooms = "".join(f'''<label class="option"><input type="radio" name="room" value="{k}" data-price="{n}" required{" checked" if i == 0 else ""}><span class="option__title">{label}</span><span class="option__meta">{p} per person</span></label>''' for i, (k, label, p, n) in enumerate(c["rooms"]))
    inc = "".join(f"<li>{x}</li>" for x in c["included"])
    lead = COACH[c["lead_coach"]]
    body = f'''<!-- PART: book/checkout  (noindex. Guest checkout. Payment step is SIMULATED in this prototype:
     the real build hands over to the payment partner's secure window.) -->
<section class="book theme-light">
  <div class="container">
    <div class="book__head stack" style="--stack-gap:var(--space-4)">
      {crumbs(("DRONA Camps", "/camps/"), (c["name"], f"/camps/{slug}/"), ("Book", ""))}
      <h1>Lock in your spot.</h1>
      <p class="lead">Three quick steps. Takes about two minutes.</p>
      <div class="steps" data-book-steps><span class="steps__item is-current">1 · About you</span><span class="steps__item">2 · Payment</span><span class="steps__item">3 · You're in</span></div>
    </div>
    <div class="book__grid">
      <form class="book__form" data-book-form data-camp="{slug}" novalidate>
        <fieldset class="book__step" data-step="1">
          <legend class="book__legend">Step 1 · About you</legend>
          <div class="form-grid">
            <div class="field form-grid__full"><label class="field__label" for="b-name">Full name</label><input class="input" id="b-name" name="name" autocomplete="name" placeholder="Your full name" required minlength="2"></div>
            <div class="field"><label class="field__label" for="b-email">Email address</label><input class="input" id="b-email" name="email" type="email" autocomplete="email" placeholder="you@example.com" required pattern="[^@\s]+@[^@\s]+\.[^@\s]{{2,}}"></div>
            <div class="field"><label class="field__label" for="b-wa">WhatsApp number</label><input class="input" id="b-wa" name="whatsapp" type="tel" autocomplete="tel" placeholder="+91 98765 43210" required pattern="^\\+?[0-9 ]{{8,16}}$"></div>
            <div class="field"><label class="field__label" for="b-age">Age</label><input class="input" id="b-age" name="age" type="number" inputmode="numeric" min="18" max="99" placeholder="e.g. 28" required data-msg-range="This camp is for ages 18 to 99."><span class="field__hint">This camp is for 18+.</span></div>
            <div class="field"><label class="field__label" for="b-city">City</label><input class="input" id="b-city" name="city" autocomplete="address-level2" placeholder="e.g. Mumbai" required minlength="2"></div>
            <div class="field"><label class="field__label" for="b-level">Your level in this sport</label><select class="select" id="b-level" name="level" required><option value="">Choose one</option><option>Never done it</option><option>Done a few lessons</option><option>Comfortable on my own</option></select></div>
            <div class="field"><label class="field__label" for="b-gender">Gender (optional)</label><select class="select" id="b-gender" name="gender"><option>Prefer not to say</option><option>Woman</option><option>Man</option><option>Another identity</option></select></div>
            <div class="field form-grid__full"><label class="field__label" for="b-diet">Dietary needs (optional)</label><input class="input" id="b-diet" name="diet" placeholder="Vegetarian, allergies, anything we should know"></div>
          </div>
          <h3 class="book__sub">Your room</h3>
          <div class="book__rooms" role="radiogroup" aria-label="Room type">{rooms}</div>
          <h3 class="book__sub">Emergency contact</h3>
          <div class="form-grid">
            <div class="field"><label class="field__label" for="b-ec-name">Their name</label><input class="input" id="b-ec-name" name="ec_name" placeholder="Their full name" required minlength="2"></div>
            <div class="field"><label class="field__label" for="b-ec-phone">Their phone number</label><input class="input" id="b-ec-phone" name="ec_phone" type="tel" placeholder="+91 98765 43210" required pattern="^\\+?[0-9 ]{{8,16}}$" data-not-same="#b-wa" data-msg-same="Give us someone else's number, not your own."></div>
          </div>
          <div class="book__checks">
            <label class="check"><input type="checkbox" name="fit" required> <span>I meet this camp's requirements ({c["requirement"].lower()}), and I'm fit and well enough to train.</span></label>
            <label class="check"><input type="checkbox" name="terms" required> <span>I've read and accept the <a class="link" href="/terms/" target="_blank">terms</a>, <a class="link" href="/refunds/" target="_blank">refund and cancellation policy</a> and <a class="link" href="/waiver/" target="_blank">liability waiver</a>.</span></label>
          </div>
          <p class="book__error" data-book-error hidden>A few things need fixing. They're marked in red above.</p>
          <button class="btn btn--lg" type="submit">Continue to payment {ARROW}</button>
          <p class="field__hint">Payment opens in our payment partner's secure window. UPI, cards or netbanking.</p>
        </fieldset>

        <fieldset class="book__step" data-step="2" hidden>
          <legend class="book__legend">Step 2 · Payment</legend>
          <div class="pay-sim">
            <span class="tag tag--yellow">Test mode</span>
            <p>In the live site this is the payment partner's secure window (Razorpay). Nothing is charged in this prototype.</p>
            <div class="book__rooms">
              <label class="option"><input type="radio" name="pay" value="upi" checked><span class="option__title">UPI</span><span class="option__meta">GPay, PhonePe, Paytm, any UPI app</span></label>
              <label class="option"><input type="radio" name="pay" value="card"><span class="option__title">Card</span><span class="option__meta">Visa, Mastercard, RuPay</span></label>
              <label class="option"><input type="radio" name="pay" value="nb"><span class="option__title">Netbanking</span><span class="option__meta">All major Indian banks</span></label>
            </div>
            <div class="book__pay-actions">
              <button class="btn btn--lg" type="button" data-book-pay>Pay <span data-total-label>₹ 0</span> (test)</button>
              <button class="btn btn--lg btn--ghost" type="button" data-book-back>Back to your details</button>
            </div>
          </div>
        </fieldset>
      </form>

      <aside class="book__summary">
        <div class="summary theme-dark">
          <span class="eyebrow eyebrow--accent">Your booking</span>
          <img src="{c["img"]}" alt="" loading="lazy">
          <b class="summary__camp">{c["name"]}</b>
          <span class="summary__meta">{c["dates"]} · {c["where"]} · {c["coach"]}</span>
          <dl class="summary__lines">
            <div><dt>Camp fee</dt><dd data-fee>{c["rooms"][0][2]}</dd></div>
            <div><dt>GST (5%)</dt><dd data-gst>—</dd></div>
            <div class="summary__total"><dt>Total</dt><dd data-total>—</dd></div>
          </dl>
          <details class="summary__inc"><summary>What's included</summary><ul role="list">{inc}</ul></details>
          <form class="summary__code" data-promo><label class="field__label" for="b-code">Have a code?</label><div><input class="input" id="b-code" name="code" placeholder="e.g. FIRSTWAVE"><button class="btn btn--sm btn--outline" type="submit">Apply</button></div><span class="field__hint" data-promo-msg>Try FIRSTWAVE for a test discount.</span></form>
          <p class="summary__help">Questions before you pay? <a href="#" data-whatsapp="booking {c["name"]}">WhatsApp us</a>.</p>
        </div>
      </aside>
    </div>
  </div>
</section>'''
    meta = {"title": f"Book: {c['name']} | DRONA", "desc": "Lock in your spot.", "noindex": True, "bar": "none"}
    confirmed = f'''<!-- PART: book/confirmed  (noindex; reached after payment. Name, booking ID and total come from the URL in this prototype.) -->
<section class="confirmed theme-dark has-watermark">
  <div class="container container--narrow stack" style="--stack-gap:var(--space-6)" data-confirmed>
    <h1 data-split>You're in, <span class="text-yellow" data-first-name>friend</span>!</h1>
    <p class="lead">Booking <b data-booking-id>DR-0000</b> is confirmed. Everything's on its way to your email and WhatsApp.</p>
    <dl class="summary__lines confirmed__lines">
      <div><dt>Camp</dt><dd>{c["name"]}</dd></div><div><dt>Dates</dt><dd>{c["dates"]}</dd></div>
      <div><dt>Room</dt><dd data-room>—</dd></div><div class="summary__total"><dt>Paid</dt><dd data-paid>—</dd></div>
    </dl>
    <p>Next up: your pre-camp checklist lands 7 days before you start. Until then, rest up. You'll want the legs.</p>
    <div class="cta-duo cta-duo--lg"><button class="btn btn--lg" type="button" data-toast="The invoice PDF is generated by the payment system in the live site." data-toast-type="success">Download invoice</button><a class="btn btn--lg btn--outline" href="#" data-whatsapp="my booking">WhatsApp us</a></div>
  </div>
</section>
<section class="section theme-light">
  <div class="container">
    <div class="home-head"><div class="stack home-head__text"><span class="eyebrow eyebrow--accent">Meet your coach while you wait</span><h2>{lead["name"]}</h2><p class="lead">{lead["line"]}</p></div><a class="btn" href="/coaches/{lead["slug"]}/">See the profile</a></div>
  </div>
</section>'''
    return [(f"/book/{slug}/", meta, body),
            (f"/book/{slug}/confirmed/", {"title": "You're in | DRONA", "desc": "Booking confirmed.", "noindex": True, "bar": "none"}, confirmed)]


def pages():
    import pages_gen2
    out = pages_gen2.pages()
    out += [coach_profile(c) for c in COACHES]
    out += [journal_post(p) for p in POSTS]
    # coach-run camps: switched off until the first real one is live (About has the line)
    # Hidden for now (Dec 2026): legal pages until the client signs them off, and online
    # booking, which runs on WhatsApp for the time being. Uncomment to bring them back.
    # out += [legal_page(k) for k in LEGAL]
    # for slug in CAMPS:
    #     out += book_page(slug)
    return out
