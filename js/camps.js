/* ==========================================================================
   DRONA — Camps behaviours  v0.1
   Runs after js/drona.js + js/home.js (WhatsApp links, sticky bar, sign-up).
     • listing: sport filter chips (counts + show/hide, keeps ?sport= in the URL)
     • detail: places meter in the booking card
   ========================================================================== */
(() => {
  "use strict";
  const $ = (s, c = document) => c.querySelector(s);
  const $$ = (s, c = document) => [...c.querySelectorAll(s)];

  /* ---------- Sport filter (listing) ---------- */
  const filter = $("[data-camp-filter]");
  const list = $("[data-camp-list]");
  if (filter && list) {
    const cards = $$(".camp:not(.camp--next)", list);
    const btns = $$("[data-filter]", filter);
    const empty = document.createElement("p");
    empty.className = "camp-list__empty";
    empty.hidden = true;
    list.append(empty);

    // counts per sport; hide chips for sports with no live camp
    btns.forEach((b) => {
      const key = b.dataset.filter;
      const n = key === "all" ? cards.length : cards.filter((c) => c.dataset.sport === key).length;
      const out = $(`[data-count-for="${key}"]`, b);
      if (out) out.textContent = String(n).padStart(2, "0");
      if (key !== "all" && !n) b.hidden = true;
    });

    const apply = (key) => {
      btns.forEach((b) => b.setAttribute("aria-pressed", String(b.dataset.filter === key)));
      let shown = 0;
      cards.forEach((c) => {
        const on = key === "all" || c.dataset.sport === key;
        c.hidden = !on;
        if (on) shown++;
      });
      empty.hidden = shown > 0;
      empty.textContent = shown ? "" : "Nothing on the calendar for this one yet. Get on the list and you'll hear first.";
      const url = new URL(location.href);
      key === "all" ? url.searchParams.delete("sport") : url.searchParams.set("sport", key);
      history.replaceState(null, "", url);
    };
    btns.forEach((b) => b.addEventListener("click", () => apply(b.dataset.filter)));
    const start = new URLSearchParams(location.search).get("sport");
    if (start && btns.some((b) => b.dataset.filter === start && !b.hidden)) apply(start);
  }

  /* ---------- Places meter (detail) ---------- */
  $$("[data-seats]").forEach((bar) => {
    const total = +bar.dataset.seats || 12;
    const taken = Math.min(total, +bar.dataset.taken || 0);
    bar.innerHTML = Array.from({ length: total }, (_, i) => `<i${i < taken ? ' class="is-taken"' : ""}></i>`).join("");
  });

  /* ---------- Photo slideshow (camp pages) ----------
     An endless strip: the photo set is copied once before and once after the
     real one. Whenever scrolling settles inside a copy, the track jumps
     (invisibly) to the same photo in the middle set, so it keeps rotating in
     either direction instead of rewinding. Arrows step one photo; mouse drag,
     trackpad and touch swipe scroll it; it advances every 5s and pauses on
     hover, focus or any interaction. No autoplay with reduced motion. */
  $$("[data-slides]").forEach((box) => {
    const track = $(".slides__track", box);
    const nav = $("[data-slides-nav]", box);
    if (!track) return;
    const originals = $$(".slides__item", track);
    const n = originals.length;
    const reduce = matchMedia("(prefers-reduced-motion: reduce)").matches;
    const bar = $(".rail-progress", box);
    if (bar) bar.style.setProperty("--thumb", (1 / Math.max(1, n)).toFixed(4));
    if (n < 2) return;

    // copies before and after: decorative, so hidden from screen readers and tab order
    const copy = (it) => {
      const c = it.cloneNode(true);
      c.setAttribute("aria-hidden", "true");
      c.classList.add("slides__item--copy");
      const img = $("img", c);
      if (img) { img.alt = ""; img.loading = "eager"; img.removeAttribute("fetchpriority"); }
      return c;
    };
    originals.forEach((it) => track.appendChild(copy(it)));
    originals.slice().reverse().forEach((it) => track.prepend(copy(it)));
    const items = $$(".slides__item", track);              // [copies | originals | copies]
    const pad = () => parseFloat(getComputedStyle(track).scrollPaddingLeft) || 0;
    const leftOf = (i) => items[i].offsetLeft - items[0].offsetLeft;
    const setW = () => leftOf(n) - leftOf(0);                // width of one full set
    const nearest = () => {
      const x = track.scrollLeft + 4;
      let i = 0;
      items.forEach((_, j) => { if (leftOf(j) <= x) i = j; });
      return i;
    };
    const jump = (left) => {                                  // instant, no smooth scroll, no snap fight
      track.style.scrollBehavior = "auto"; track.style.scrollSnapType = "none";
      track.scrollLeft = left;
      requestAnimationFrame(() => { track.style.scrollBehavior = ""; track.style.scrollSnapType = ""; });
    };
    // keep the view inside the middle set
    const recentre = () => {
      const w = setW(), x = track.scrollLeft;
      if (x < w - 2) jump(x + w);
      else if (x >= 2 * w - 2) jump(x - w);
    };
    const progress = () => {
      if (!bar) return;
      const i = ((nearest() % n) + n) % n;
      bar.style.setProperty("--pos", (n > 1 ? i / (n - 1) : 0).toFixed(4));
    };
    jump(setW());                                             // start on the first real photo
    addEventListener("resize", () => jump(leftOf(n + (((nearest() % n) + n) % n))));

    // after any scroll comes to rest: recentre, update the progress line
    let settle = null;
    track.addEventListener("scroll", () => {
      progress();
      clearTimeout(settle);
      settle = setTimeout(() => { if (!down) recentre(); }, 140);
    }, { passive: true });

    let heldUntil = 0;
    const hold = () => { heldUntil = Date.now() + 8000; };   // pause autoplay after any interaction
    const go = (i) => {
      recentre();
      track.scrollTo({ left: leftOf(i), behavior: reduce ? "auto" : "smooth" });
    };
    const step = (d) => { recentre(); go(nearest() + d); };
    const next = () => step(1);
    const prev = () => step(-1);
    const [prevBtn, nextBtn] = nav ? $$("button", nav) : [];
    prevBtn?.addEventListener("click", () => { prev(); hold(); });
    nextBtn?.addEventListener("click", () => { next(); hold(); });
    track.addEventListener("keydown", (e) => {
      if (e.key === "ArrowRight") { e.preventDefault(); next(); hold(); }
      if (e.key === "ArrowLeft") { e.preventDefault(); prev(); hold(); }
    });

    // mouse drag (touch and trackpads scroll natively)
    let down = null, moved = false;
    track.addEventListener("pointerdown", (e) => {
      if (e.pointerType !== "mouse" || e.button !== 0) return;
      down = { x: e.clientX, left: track.scrollLeft }; moved = false;
    });
    addEventListener("pointermove", (e) => {
      if (!down) return;
      const dx = e.clientX - down.x;
      if (!moved && Math.abs(dx) > 4) { moved = true; track.classList.add("is-dragging"); }
      if (moved) track.scrollLeft = down.left - dx;
    });
    addEventListener("pointerup", () => {
      if (!down) return;
      const start = down.left;
      down = null;
      if (moved) {
        track.classList.remove("is-dragging");
        // settle on the photo the drag was heading for
        const i = nearest() + (track.scrollLeft > start ? 1 : 0);
        go(i);
        hold();
      }
    });
    track.addEventListener("click", (e) => { if (moved) { e.preventDefault(); e.stopPropagation(); moved = false; } }, true);
    progress();

    // autoplay
    if (reduce) return;
    let hovered = false, kbFocus = false, inView = false;
    const tick = () => { if (!hovered && !kbFocus && inView && Date.now() > heldUntil) next(); };
    box.addEventListener("pointerenter", (e) => { if (e.pointerType === "mouse") hovered = true; });
    box.addEventListener("pointerleave", () => (hovered = false));
    // keyboard users get a still slideshow; a mouse click on an arrow only pauses briefly (hold)
    box.addEventListener("focusin", (e) => (kbFocus = e.target.matches(":focus-visible")));
    box.addEventListener("focusout", () => (kbFocus = false));
    track.addEventListener("wheel", hold, { passive: true });
    track.addEventListener("touchstart", hold, { passive: true });
    new IntersectionObserver(([e]) => { inView = e.isIntersecting; }, { threshold: 0.5 }).observe(track);
    setInterval(tick, 5000);
  });

  /* ---------- Booking bars (camp pages) ----------
     Both appear once the head's Book / WhatsApp buttons have scrolled off the
     top of the screen: the bottom bar on wide screens (.camp-aside .book-card,
     see css/camps.css) and the .sticky-cta bar on phones and tablets. */
  const campCta = $("[data-camp-cta]");
  const campCard = $(".camp-aside .book-card");
  const mobileBar = $("[data-sticky-cta]");
  if (campCta && (campCard || mobileBar)) {
    const wide = matchMedia("(min-width: 1201px)");
    let past = false;
    const setBar = (el, show, bodyClass) => {
      if (!el) return;
      el.classList.toggle("is-visible", show);
      el.setAttribute("aria-hidden", String(!show));
      $$("a", el).forEach((l) => (l.tabIndex = show ? 0 : -1));
      document.body.classList.toggle(bodyClass, show);
    };
    const sync = () => {
      setBar(campCard, past && wide.matches, "has-camp-bar");
      setBar(mobileBar, past && !wide.matches, "has-sticky-cta");
    };
    new IntersectionObserver(([e]) => { past = !e.isIntersecting && e.boundingClientRect.top < 0; sync(); }).observe(campCta);
    wide.addEventListener("change", sync);
  }
})();
