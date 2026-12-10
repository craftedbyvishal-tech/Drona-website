"""One-off pages that list data (coach-run camps, journal, FAQ, gallery). Kept in
Python so the cards come from the same data as the detail pages."""
from data import CRC, POSTS, CAMPS
from gen import crc_card, post_card, camp_card, crumbs, ARROW

def crc_index():
    cards = "".join(crc_card(c, i) for i, c in enumerate(CRC))
    body = f'''<!-- PART: crc/hero  (only coaches DRONA has trained with, never open operator listings. Outline cards.) -->
<section class="page-hero page-hero--short theme-dark" data-sticky-trigger>
  <div class="page-hero__media" data-speed="0.1"><img src="/assets/img/home/sport-surf.jpg" alt="" fetchpriority="high"></div>
  <div class="container stack page-hero__content">
    {crumbs(("Home", "/"), ("Coach-run Camps", ""))}
    <span class="eyebrow eyebrow--accent" data-reveal>Coach-run camps</span>
    <h1 data-split>Camps run by <span class="text-yellow">our coaches.</span></h1>
    <p class="lead" data-reveal style="--i:4">When one of our coaches runs their own camp, it goes up here. Their camp, their plan, their name on it. We're just the loudest people in the crowd.</p>
  </div>
</section>

<!-- PART: crc/list  (DYNAMIC: cards hide after the camp ends; no live camps = hide grid + filters, show only the empty state) -->
<section class="section theme-terracotta" id="list">
  <div class="container">
    <form class="crc-filters" data-crc-filters aria-label="Filter coach-run camps">
      <div class="field"><label class="field__label" for="f-sport">Sport</label><select class="select" id="f-sport" name="sport"><option value="all">All sports</option><option value="surf">Surf</option><option value="ski">Ski</option><option value="snowboard">Snowboard</option><option value="kitesurf">Kitesurf</option><option value="paragliding">Paragliding</option><option value="bouldering">Bouldering</option></select></div>
      <div class="field"><label class="field__label" for="f-level">Level</label><select class="select" id="f-level" name="level"><option value="all">Any level</option><option value="never">Never done it</option><option value="basics">Know the basics</option><option value="serious">Getting serious</option></select></div>
      <div class="field"><label class="field__label" for="f-month">Month</label><select class="select" id="f-month" name="month"><option value="all">Any month</option><option value="2027-02">Feb 2027</option><option value="2027-03">Mar 2027</option><option value="2027-04">Apr 2027</option></select></div>
    </form>
    <div class="crc-grid" data-crc-grid data-stagger>{cards}</div>
    <div class="empty crc-empty" data-crc-empty hidden>
      <h2>Nothing on right now?</h2>
      <p>They're probably busy coaching. Get first access and we'll tell you the moment the next one goes up.</p>
      <a class="btn" href="#signup-email">Get first access</a>
    </div>
  </div>
</section>

<!-- PART: crc/how -->
<section class="section theme-light">
  <div class="container">
    <div class="home-head"><div class="stack home-head__text"><span class="eyebrow eyebrow--accent" data-reveal>How this works</span><h2 data-split>Their camp. Our applause.</h2></div></div>
    <div class="pick-grid" data-stagger>
      <div class="pick"><span class="pick__q">Our coaches only.</span><p>Only coaches on the DRONA roster get listed here. That's the whole filter, and it's a tough one.</p></div>
      <div class="pick"><span class="pick__q">Their name on it.</span><p>The coach plans the camp, runs it and coaches it. They take your booking and they're responsible on the ground.</p></div>
      <a class="pick" href="#" data-whatsapp="a coach-run camp"><span class="pick__q">Ask us anyway.</span><p>Not sure a camp is right for you? We'll tell you honestly, even if the answer is "not this one".</p><span class="link-arrow">WhatsApp us {ARROW}</span></a>
    </div>
  </div>
</section>

<!-- PART: crc/drona-camps + for-coaches -->
<section class="duo-panels">
  <div class="theme-plum"><div class="stack">
    <span class="eyebrow eyebrow--accent" data-reveal>Want the full DRONA treatment?</span>
    <h2 data-split>A plan for every day. Video analysis. The crew.</h2>
    <p data-reveal style="--i:2">That's a DRONA Camp: the ones we design ourselves, start to finish.</p>
    <a class="btn" href="/camps/" data-reveal style="--i:3">See DRONA Camps</a>
  </div></div>
  <div class="theme-yellow"><div class="stack">
    <span class="eyebrow" data-reveal>For our coaches</span>
    <h2 data-split>Running a camp? Let's get it up here.</h2>
    <p data-reveal style="--i:2">If you coach with DRONA and you're running your own camp, tell us about it. Not coaching with us yet? Start there.</p>
    <div class="cta-duo" data-reveal style="--i:3"><a class="btn" href="/contact/?topic=list#message">Tell us about your camp</a><a class="btn btn--outline" href="/contact/?topic=coach#message">Apply to coach</a></div>
  </div></div>
</section>'''
    return "/coach-run-camps/", {"title": "Coach-run Camps | DRONA", "desc": "Camps run by DRONA coaches. Their camp, their plan, their name on it.", "bar": "default"}, body


def journal_index():
    feat = next(p for p in POSTS if p.get("featured"))
    rest = [p for p in POSTS if p is not feat]
    cats = ["Surf", "Ski", "Breath and apnea", "Training"]
    chips = "".join(f'<button class="chip" type="button" data-filter="{c}" aria-pressed="false">{c}</button>' for c in cats)
    body = f'''<!-- PART: journal/index  (SAMPLE posts except "Why a one-hour lesson…") -->
<section class="journal-hero theme-dark" data-sticky-trigger>
  <div class="container stack" style="--stack-gap:var(--space-5)">
    {crumbs(("Home", "/"), ("Journal", ""))}
    <span class="eyebrow eyebrow--accent" data-reveal>The DRONA journal</span>
    <h1 data-split>Homework. <span class="text-yellow">The good kind.</span></h1>
    <p class="lead" data-reveal style="--i:3">Honest guides, prep and plans from our coaches, so you show up knowing a little more than everyone else in the lineup.</p>
  </div>
</section>
<section class="section theme-light">
  <div class="container">
    <div class="filter-chips" data-filter-group data-filter-target="#posts" data-filter-key="cat" role="group" aria-label="Filter posts by topic">
      <button class="chip" type="button" data-filter="all" aria-pressed="true">All</button>{chips}
    </div>
    <div class="journal-feature">{post_card(feat, "post post--feature")}</div>
    <div class="post-grid" id="posts" data-stagger>{"".join(post_card(p) for p in rest)}</div>
  </div>
</section>
<section class="section theme-yellow">
  <div class="container signup-band">
    <div class="stack" style="--stack-gap:var(--space-3)"><h2>New posts, first.</h2><p>Plus new coaches and camps. One email when something lands. Nothing else.</p></div>
    <a class="btn btn--lg" href="#signup-email">Get first access</a>
  </div>
</section>'''
    return "/journal/", {"title": "The DRONA journal | Homework. The good kind.", "desc": "Honest guides, prep and plans from our coaches.", "bar": "default"}, body


GALLERY = [
    ("surf", "/assets/img/home/camp-surf.jpg", "Surf · Goa · Day 2. Paddling, properly this time."),
    ("ski", "/assets/img/home/camp-ski.jpg", "Ski · Gudauri · Day 4. First full green run."),
    ("surf", "/assets/img/surfer.jpg", "Surf · Goa · Day 8. Picking your own wave."),
    ("apnea", "/assets/img/diver.jpg", "Apnea · Goa · Static, in pairs."),
    ("ski", "/assets/img/home/sport-ski.jpg", "Ski · Gudauri · Day 10. Short turns."),
    ("surf", "/assets/img/home/sport-surf.jpg", "Surf · Goa · Day 6. Weight on the front foot."),
    ("ski", "/assets/img/home/coach-mariam.jpg", "Ski · Gudauri · Mariam calling the next turn."),
    ("surf", "/assets/img/home/coach-appu.jpg", "Surf · Goa · Appu, before the dawn session."),
    ("snowboard", "/assets/img/home/sport-snowboard.jpg", "Snowboard · Private coaching."),
    ("kitesurf", "/assets/img/home/sport-kitesurf.jpg", "Kitesurf · Private coaching."),
    ("paragliding", "/assets/img/home/sport-paragliding.jpg", "Paragliding · First flight."),
    ("bouldering", "/assets/img/home/sport-bouldering.jpg", "Bouldering · Reading the problem."),
    ("ski", "/assets/img/home/coach-toma.jpg", "Ski · Gudauri · Toma on the ridge."),
    ("surf", "/assets/img/home/journal-surf.jpg", "Surf · Goa · Carrying it down."),
    ("surf", "/assets/img/kayak.jpg", "Surf · Goa · Sunrise check."),
    ("ski", "/assets/img/home/journal-gulmarg.jpg", "Ski · Gudauri · First lift up."),
]

def gallery():
    items = "".join(f'''<figure class="gallery__item" data-cat="{c}"><button type="button" data-lightbox="{src}" data-caption="{cap}" aria-label="Open photo: {cap}"><img src="{src}" alt="{cap}" loading="lazy"></button><figcaption>{cap}</figcaption></figure>''' for c, src, cap in GALLERY)
    cats = [("surf", "Surf"), ("ski", "Ski"), ("apnea", "Apnea"), ("snowboard", "Snowboard"), ("kitesurf", "Kitesurf"), ("paragliding", "Paragliding"), ("bouldering", "Bouldering")]
    chips = "".join(f'<button class="chip" type="button" data-filter="{k}" aria-pressed="false">{v}</button>' for k, v in cats)
    body = f'''<!-- PART: gallery  (SAMPLE: stock stand-ins. Only real DRONA camp and coach footage, used with permission, before launch.
     Masonry grid · lightbox on click · "Load more" after 24 items.) -->
<section class="journal-hero theme-dark" data-sticky-trigger>
  <div class="container stack" style="--stack-gap:var(--space-5)">
    {crumbs(("Home", "/"), ("Gallery", ""))}
    <span class="eyebrow eyebrow--accent" data-reveal>Gallery</span>
    <h1 data-split>Proof, <span class="text-yellow">in pictures.</span></h1>
    <p class="lead" data-reveal style="--i:3">Coached moments from DRONA camps. No stock photos. No empty beaches. Just people getting better at something hard.</p>
  </div>
</section>
<section class="section theme-dark section--flush-top">
  <div class="container">
    <div class="filter-chips filter-chips--dark" data-filter-group data-filter-target="#gallery" data-filter-key="cat" role="group" aria-label="Filter photos by sport">
      <button class="chip" type="button" data-filter="all" aria-pressed="true">All</button>{chips}
    </div>
    <div class="gallery" id="gallery">{items}</div>
  </div>
</section>
<dialog class="lightbox" data-lightbox-dialog aria-label="Photo">
  <button class="btn btn--icon lightbox__close" type="button" data-lightbox-close aria-label="Close"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg></button>
  <img src="" alt=""><p></p>
</dialog>
<section class="section theme-yellow">
  <div class="container signup-band">
    <div class="stack" style="--stack-gap:var(--space-3)"><h2>Want to be in the next album?</h2><p>Every DRONA Camp has someone filming. Mostly so your coach can fix your stance. Partly for this.</p></div>
    <div class="cta-duo cta-duo--lg"><a class="btn btn--lg" href="/camps/">Explore camps</a><a class="btn btn--lg btn--outline" href="#" data-toast="Instagram link goes live with the real handle.">Follow on Instagram</a></div>
  </div>
</section>'''
    return "/gallery/", {"title": "Gallery | DRONA", "desc": "Coached moments from DRONA camps.", "bar": "default"}, body


def pages():
    # crc_index() is switched off until the first coach-run camp is live
    return [journal_index(), gallery()]
