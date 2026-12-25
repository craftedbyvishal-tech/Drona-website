/* ==========================================================================
   DRONA — Inner page behaviours  v0.1
   Runs after drona.js, home.js, camps.js. Everything is null-safe, so the
   one script can load on every page.
     • chip filters (coaches, journal, gallery)  [data-filter-group]
     • coach-run camp filters + empty state      [data-crc-filters]
     • FAQ search                                [data-faq-search]
     • contact: topic cards, ?topic=, form       [data-contact-form]
     • gallery lightbox                          [data-lightbox]
     • article share                             [data-share]
     • checkout (prototype) + confirmation       [data-book-form] [data-confirmed]
     • coach popup (any coach card)               a.coach, a.crew__card
     • hotel photo gallery (camp pages)           .stay-media
     • read more on clamped text (Home)           [data-read-more]
   ========================================================================== */
(() => {
  "use strict";
  const $ = (s, c = document) => c.querySelector(s);
  const $$ = (s, c = document) => [...c.querySelectorAll(s)];
  const toast = (msg, opts) => window.Drona?.toast ? window.Drona.toast(msg, opts) : alert(msg);
  const params = new URLSearchParams(location.search);
  const inr = (n) => "₹ " + Math.round(n).toLocaleString("en-IN");

  /* ---------- Chip filters ---------- */
  $$("[data-filter-group]").forEach((group) => {
    const target = $(group.dataset.filterTarget);
    if (!target) return;
    const key = group.dataset.filterKey || "sport";
    const items = [...target.children];
    const btns = $$("[data-filter]", group);
    const apply = (val) => {
      btns.forEach((b) => b.setAttribute("aria-pressed", String(b.dataset.filter === val)));
      items.forEach((it) => {
        const show = val === "all" || it.dataset[key] === val;
        show ? it.removeAttribute("data-filter-hidden") : it.setAttribute("data-filter-hidden", "");
      });
      // keep a feature card (journal) in step with the filter
      $$(".journal-feature [data-cat]").forEach((f) => (val === "all" || f.dataset.cat === val) ? f.removeAttribute("data-filter-hidden") : f.setAttribute("data-filter-hidden", ""));
    };
    btns.forEach((b) => b.addEventListener("click", () => apply(b.dataset.filter)));
  });

  /* ---------- Coach-run camp filters ---------- */
  const crcForm = $("[data-crc-filters]");
  if (crcForm) {
    const cards = $$("[data-crc-grid] .crc");
    const empty = $("[data-crc-empty]");
    const run = () => {
      const f = Object.fromEntries(new FormData(crcForm));
      let shown = 0;
      cards.forEach((c) => {
        const ok = (f.sport === "all" || c.dataset.sport === f.sport) && (f.level === "all" || c.dataset.level === f.level) && (f.month === "all" || c.dataset.month === f.month);
        ok ? c.removeAttribute("data-filter-hidden") : c.setAttribute("data-filter-hidden", "");
        if (ok) shown++;
      });
      empty.hidden = shown > 0;
    };
    crcForm.addEventListener("change", run);
    run();
  }

  /* ---------- FAQ search ---------- */
  const faqSearch = $("[data-faq-search]");
  if (faqSearch) {
    const groups = $$("[data-faq-group]");
    const empty = $("[data-faq-empty]");
    faqSearch.addEventListener("input", () => {
      const q = faqSearch.value.trim().toLowerCase();
      let any = 0;
      groups.forEach((g) => {
        let n = 0;
        $$(".accordion__item", g).forEach((it) => {
          const hit = !q || it.textContent.toLowerCase().includes(q);
          it.hidden = !hit;
          if (hit) n++;
          if (q && hit) it.open = true;
        });
        g.hidden = n === 0;
        any += n;
      });
      empty.hidden = any > 0;
    });
  }

  /* ---------- Contact: topics, ?topic=, form ---------- */
  const contact = $("[data-contact-form]");
  if (contact) {
    const select = $("#c-topic", contact);
    const cards = $$("[data-topic]");
    const setTopic = (t) => {
      if (!t || ![...select.options].some((o) => o.value === t)) return;
      select.value = t;
      cards.forEach((c) => c.classList.toggle("is-active", c.dataset.topic === t));
    };
    cards.forEach((c) => c.addEventListener("click", () => setTopic(c.dataset.topic)));
    select.addEventListener("change", () => setTopic(select.value));
    setTopic(params.get("topic"));
    // ?sport=Kitesurf (from the homepage sport tiles) pre-fills the sport
    const sportSel = $("#c-sport", contact), sport = params.get("sport");
    if (sportSel && sport) {
      const opt = [...sportSel.options].find((o) => o.value.toLowerCase() === sport.toLowerCase());
      if (opt) sportSel.value = opt.value;
    }
    contact.addEventListener("submit", (e) => {
      e.preventDefault();
      const first = window.Drona.validate(contact);
      if (first) {
        const target = first.closest(".picker") ? $(".picker__btn", first.closest(".picker")) : first;
        window.Drona?.scrollTo ? window.Drona.scrollTo(first.closest(".field, .check") || first, { offset: -140 }) : first.scrollIntoView({ block: "center" });
        setTimeout(() => target.focus({ preventScroll: true }), 350);
        toast("A few things need fixing. They're marked in red.", { type: "error", title: "Almost" });
        return;
      }
      const done = () => { contact.classList.add("is-sent"); $("[data-contact-done]", contact).hidden = false; };
      const err = $("[data-contact-error]", contact);
      if (err) err.hidden = true;
      // On WordPress the message is saved as a Lead and emailed (DRONA Core plugin).
      // The static prototype has no backend, so it only shows the thank-you.
      const url = window.DRONA_WP && window.DRONA_WP.contactUrl;
      if (!url) { done(); return; }
      const btn = $('button[type="submit"]', contact);
      const data = Object.fromEntries(new FormData(contact));
      data.page = location.href;
      if (btn) btn.disabled = true;
      fetch(url, { method: "POST", headers: { "Content-Type": "application/json" }, body: JSON.stringify(data) })
        .then((r) => { if (!r.ok) throw new Error(r.status); return r.json(); })
        .then(() => { done(); document.dispatchEvent(new CustomEvent("drona:lead", { detail: { topic: data.topic || "" } })); })
        .catch(() => { if (err) err.hidden = false; toast("Your message didn't send. Please try again, or WhatsApp us.", { type: "error", title: "Not sent" }); })
        .finally(() => { if (btn) btn.disabled = false; });
    });
    $("[data-contact-again]", contact)?.addEventListener("click", () => {
      contact.reset(); contact.classList.remove("is-sent"); $("[data-contact-done]", contact).hidden = true;
    });
  }

  /* ---------- Gallery lightbox ---------- */
  const lb = $("[data-lightbox-dialog]");
  if (lb) {
    const img = $("img", lb), cap = $("p", lb);
    $$("[data-lightbox]").forEach((b) => b.addEventListener("click", () => {
      img.src = b.dataset.lightbox; img.alt = b.dataset.caption; cap.textContent = b.dataset.caption;
      lb.showModal();
    }));
    $("[data-lightbox-close]", lb).addEventListener("click", () => lb.close());
    lb.addEventListener("click", (e) => { if (e.target === lb) lb.close(); });
  }

  /* ---------- Share ---------- */
  $$("[data-share]").forEach((b) => b.addEventListener("click", async (e) => {
    e.preventDefault();
    if (b.dataset.share === "whatsapp") { window.open(`https://wa.me/?text=${encodeURIComponent(document.title + " " + location.href)}`, "_blank", "noopener"); return; }
    try { await navigator.clipboard.writeText(location.href); toast("Link copied.", { type: "success" }); }
    catch { toast("Couldn't copy. The link is in your address bar."); }
  }));

  /* ---------- Checkout (prototype) ---------- */
  const book = $("[data-book-form]");
  if (book) {
    const steps = $$("[data-book-steps] .steps__item");
    const s1 = $("[data-step='1']", book), s2 = $("[data-step='2']", book);
    const fee = $("[data-fee]"), gst = $("[data-gst]"), total = $("[data-total]"), totalLabel = $("[data-total-label]");
    let discount = 0;
    const roomInput = () => $("input[name=room]:checked", book);
    const totals = () => {
      const base = +(roomInput()?.dataset.price || 0);
      const net = base * (1 - discount);
      // prices are GST-inclusive: show the GST share of the total (5%)
      const tax = net - net / 1.05;
      fee.textContent = inr(net - tax);
      gst.textContent = inr(tax);
      total.textContent = inr(net);
      if (totalLabel) totalLabel.textContent = inr(net);
      return net;
    };
    const pre = params.get("room");
    if (pre) { const r = $(`input[name=room][value="${pre}"]`, book); if (r) r.checked = true; }
    $$("input[name=room]", book).forEach((r) => r.addEventListener("change", totals));
    totals();

    const setStep = (n) => {
      s1.hidden = n !== 1; s2.hidden = n !== 2;
      steps.forEach((s, i) => { s.classList.toggle("is-done", i < n - 1); s.classList.toggle("is-current", i === n - 1); });
      window.Drona?.scrollTo ? window.Drona.scrollTo(book) : book.scrollIntoView();
    };
    book.addEventListener("submit", (e) => {
      e.preventDefault();
      const first = window.Drona.validate(s1);
      const err = $("[data-book-error]", book);
      if (first) {
        const n = $$(".field--error, .check--error", s1).length;
        err.textContent = n === 1 ? "One thing needs fixing. It's marked in red above." : `${n} things need fixing. They're marked in red above.`;
        err.hidden = false;
        const target = first.closest(".picker") ? $(".picker__btn", first.closest(".picker")) : first;
        window.Drona?.scrollTo ? window.Drona.scrollTo(first.closest(".field, .check") || first, { offset: -140 }) : first.scrollIntoView({ block: "center" });
        setTimeout(() => target.focus({ preventScroll: true }), 350);
        return;
      }
      err.hidden = true;
      setStep(2);
    });
    $("[data-book-back]", book).addEventListener("click", () => setStep(1));
    $("[data-book-pay]", book).addEventListener("click", (e) => {
      const btn = e.currentTarget;
      btn.disabled = true; btn.textContent = "Processing…";
      setTimeout(() => {
        const q = new URLSearchParams({
          name: $("#b-name", book).value.trim().split(" ")[0],
          id: "DR-" + Math.floor(10000 + Math.random() * 89999),
          room: roomInput().closest(".option").querySelector(".option__title").textContent,
          paid: inr(totals()),
        });
        location.href = `confirmed/?${q}`;
      }, 900);
    });

    const promo = $("[data-promo]");
    promo?.addEventListener("submit", (e) => {
      e.preventDefault();
      const code = $("input", promo).value.trim().toUpperCase();
      const msg = $("[data-promo-msg]", promo);
      if (code === "FIRSTWAVE") { discount = 0.1; msg.textContent = "FIRSTWAVE applied: 10% off (test code)."; }
      else { discount = 0; msg.textContent = code ? "That code doesn't work. Check the spelling?" : "Enter a code first."; }
      totals();
    });
  }

  /* ---------- Confirmation ---------- */
  const conf = $("[data-confirmed]");
  if (conf) {
    const set = (sel, v) => { const el = $(sel); if (el && v) el.textContent = v; };
    set("[data-first-name]", params.get("name"));
    set("[data-booking-id]", params.get("id"));
    set("[data-room]", params.get("room"));
    set("[data-paid]", params.get("paid"));
  }
  /* ---------- Read more: text clamped to a few lines, opened in place ---------- */
  $$("[data-read-more]").forEach((btn) => {
    const text = document.getElementById(btn.getAttribute("aria-controls"));
    if (!text) return;
    const fits = () => text.scrollHeight <= text.clientHeight + 2;
    if (fits()) { btn.hidden = true; return; }
    btn.addEventListener("click", () => {
      const open = btn.getAttribute("aria-expanded") !== "true";
      btn.setAttribute("aria-expanded", String(open));
      text.classList.toggle("is-open", open);
      btn.textContent = open ? "Read less" : "Read more";
    });
  });
})();

/* ---------- Camp package picker (Gudauri: hotel x coaching) ----------
   The chosen package shows in the summary under the picker, the booking card,
   the phone booking bar, and goes into every "Join the waitlist" message on the page. */
(() => {
  "use strict";
  const pick = document.querySelector("[data-stay-pick]");
  if (!pick) return;
  const radios = [...pick.querySelectorAll('input[type="radio"]')];
  const cards = [...pick.querySelectorAll(".stay-card")];
  let touched = false;
  const update = () => {
    const r = radios.find((x) => x.checked) || radios[0];
    const { tier, hotel, coaching, price } = r.dataset;
    const name = `${tier} · ${hotel} · ${coaching}`;
    cards.forEach((c) => c.classList.toggle("is-selected", c.contains(r)));
    document.querySelectorAll("[data-pick-name]").forEach((el) => { el.textContent = name; });
    document.querySelectorAll("[data-pick-price]").forEach((el) => { el.textContent = price; });
    if (touched) document.querySelectorAll("[data-pick-label]").forEach((el) => { el.textContent = el.dataset.pickLabel || "Your selection, per person"; });
    const text = `Hi DRONA, I'd like to join the waitlist for ${pick.dataset.camp || "the Gudauri Ski Camp"}: ${tier} (${hotel}), ${coaching.toLowerCase()}, ${price.replace(/\s/g, "")} per person.`;
    document.querySelectorAll('a[data-wa-intent="book"]').forEach((a) => {
      const base = (a.getAttribute("href") || "https://wa.me/919870046288").split("?")[0];
      a.href = `${base}?text=${encodeURIComponent(text)}`;
    });
  };
  radios.forEach((r) => r.addEventListener("change", () => { touched = true; update(); }));
  // a click anywhere on a hotel card picks that hotel (keeping shared/private as it was)
  cards.forEach((c) => c.addEventListener("click", (e) => {
    if (e.target.closest("label, input")) return;
    const cur = radios.find((x) => x.checked);
    const same = cur && c.contains(cur);
    if (same) return;
    const want = cur?.dataset.coaching;
    const r = [...c.querySelectorAll("input")].find((x) => x.dataset.coaching === want) || c.querySelector("input");
    r.checked = true; touched = true; update();
  }));
  // run after home.js has set the default WhatsApp links
  if (document.readyState === "complete") update(); else addEventListener("load", update);
})();

/* ---------- Coach popup ----------
   A click on any coach card opens the coach in a popup instead of leaving the page:
   photo, facts and calendar together, no scrolling on desktop. The content is read from
   the coach's own page, so it is the same on the static site and on WordPress. That page
   is hidden: visiting it leads to /coaches/?coach=name, which opens the popup here. */
(() => {
  "use strict";
  const CARDS = "a.coach, a.crew__card";
  const OPENERS = `${CARDS}, a.hero-sport--coach`;   // the Home hero's "Meet …" tiles open it too
  if (!document.querySelector(CARDS) || !window.HTMLDialogElement) return;
  const cache = new Map();
  const load = (url) => {
    if (!cache.has(url)) cache.set(url, fetch(`${url}?popup=1`).then((r) => { if (!r.ok) throw new Error(r.status); return r.text(); })
      .then((t) => new DOMParser().parseFromString(t, "text/html"))
      .catch((e) => { cache.delete(url); throw e; }));
    return cache.get(url);
  };
  const make = (tag, cls, text) => { const el = document.createElement(tag); if (cls) el.className = cls; if (text) el.textContent = text; return el; };

  const dlg = make("dialog", "coach-pop theme-light");
  dlg.setAttribute("data-lenis-prevent", "");
  dlg.setAttribute("aria-labelledby", "coach-pop-name");
  document.body.append(dlg);

  // previous / next / close: stays put while the coach below it changes
  const button = (label, d, fn) => {
    const b = make("button", "coach-pop__btn");
    b.type = "button";
    b.setAttribute("aria-label", label);
    b.innerHTML = `<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="${d}"/></svg>`;
    b.addEventListener("click", fn);
    return b;
  };
  const prev = button("Previous coach", "M19 12H5M11 6l-6 6 6 6", () => go(-1));
  const next = button("Next coach", "M5 12h14M13 6l6 6-6 6", () => go(1));
  const bar = make("div", "coach-pop__bar");
  bar.append(prev, next, button("Close", "M5 5l14 14M19 5L5 19", () => dlg.close()));
  const said = make("p", "sr-only");   // tells screen readers who is showing now
  said.setAttribute("aria-live", "polite");

  // the coaches to move through: the cards on this page, in order, minus any a filter has hidden
  let current = "", request = 0;
  const roster = () => [...new Set([...document.querySelectorAll(CARDS)].filter((a) => a.getClientRects().length).map((a) => a.href))];
  const near = (step) => { const all = roster(); return all[(all.indexOf(current) + step + all.length) % all.length]; };
  const show = (doc, url) => {
    build(doc, url);
    current = url;
    dlg.scrollTop = 0;
    prev.hidden = next.hidden = roster().length < 2;
    [near(1), near(-1)].forEach((u) => u && load(u).catch(() => {}));   // ready before they're asked for
  };
  const go = async (step) => {
    const url = near(step), mine = ++request;
    if (!url || url === current) return;
    let doc;
    try { doc = await load(url); } catch { if (mine === request) location.href = url; return; }
    if (mine !== request || !dlg.open) return;
    show(doc, url);
    said.textContent = dlg.querySelector(".coach-pop__name").textContent;
  };
  dlg.addEventListener("keydown", (e) => {
    if (e.altKey || e.ctrlKey || e.metaKey || e.shiftKey) return;
    if (e.key === "ArrowLeft") go(-1);
    if (e.key === "ArrowRight") go(1);
  });
  let touch = null;
  dlg.addEventListener("touchstart", (e) => { touch = e.touches.length === 1 ? e.touches[0] : null; }, { passive: true });
  dlg.addEventListener("touchend", (e) => {
    if (!touch) return;
    const dx = e.changedTouches[0].clientX - touch.clientX, dy = e.changedTouches[0].clientY - touch.clientY;
    touch = null;
    if (Math.abs(dx) > 60 && Math.abs(dx) > 2 * Math.abs(dy)) go(dx < 0 ? 1 : -1);
  }, { passive: true });

  const build = (doc, url) => {
    // copy a block of the profile without its scroll-in effects
    const take = (sel) => {
      const src = doc.querySelector(`main ${sel}`);
      if (!src) return null;
      const el = document.importNode(src, true);
      [el, ...el.querySelectorAll("*")].forEach((n) => ["data-reveal", "data-split", "data-stagger", "id"].forEach((a) => n.removeAttribute(a)));
      return el;
    };
    const name = doc.querySelector("main .pf2-hero__name")?.textContent.trim();
    if (!name) throw new Error("no profile");
    const h = make("h2", "coach-pop__name", name);
    h.id = "coach-pop-name";
    const info = make("div", "coach-pop__info");
    info.append(...[take(".pf2-hero__kicker"), h, take(".pf2-hero__role"), take(".pf2-hero__line"), take(".coach-facts")].filter(Boolean));

    const cal = make("div", "coach-pop__cal");
    cal.append(make("h3", "coach-pop__label", "On the calendar"));
    const camps = take(".pf-train__camps");
    if (camps) cal.append(camps);

    const story = take(".pf2-story .prose");
    if (story && !story.textContent.includes("[TBC")) {
      const more = make("details", "coach-pop__story");
      more.open = true; // the story shows straight away; it can still be folded
      more.append(make("summary", "", doc.querySelector("main .pf2-story .eyebrow")?.textContent.trim() || "Story"), story);
      cal.append(more);
    }
    const foot = make("div", "coach-pop__foot");
    const priv = make("a", "btn btn--outline", "Private coaching");
    priv.href = doc.querySelector("main .alt-route a")?.getAttribute("href") || "/contact/?topic=private#message";
    foot.append(priv);
    cal.append(foot);

    const body = make("div", "coach-pop__body");
    const photo = take(".pf2-hero__photo");
    if (photo) { photo.className = "shot coach-pop__photo"; body.append(photo); }
    body.append(info, cal);
    const old = dlg.querySelector(".coach-pop__body");
    if (old) old.replaceWith(body); else dlg.append(bar, body, said);
  };

  // the phone's Back button closes the popup instead of leaving the page
  if (history.state?.coachPop) history.replaceState(null, "");
  // closing it steps back one entry; "goingBack" lets the next popup wait for that step to land
  let goingBack = null, landed = null;
  addEventListener("popstate", () => { if (landed) { landed(); return; } if (dlg.open) dlg.close(); });
  dlg.addEventListener("close", () => {
    window.Drona?.pauseScroll?.(false);
    document.documentElement.classList.remove("has-coach-pop");
    if (!history.state?.coachPop) return;
    goingBack = new Promise((done) => { landed = done; setTimeout(done, 1500); }).then(() => { goingBack = landed = null; });
    history.back();
  });
  dlg.addEventListener("click", (e) => { if (e.target === dlg) dlg.close(); });

  document.addEventListener("pointerover", (e) => { const a = e.target.closest?.(OPENERS); if (a) load(a.href).catch(() => {}); });
  const open = async (url) => {
    const doc = await load(url);
    await goingBack;
    if (dlg.open) return;
    request++;
    show(doc, url);
    dlg.showModal();
    dlg.scrollTop = 0;
    window.Drona?.pauseScroll?.(true);
    document.documentElement.classList.add("has-coach-pop");
    history.pushState({ coachPop: true }, "");
  };
  document.addEventListener("click", async (e) => {
    const a = e.target.closest?.(OPENERS);
    if (!a || e.defaultPrevented || e.button || e.metaKey || e.ctrlKey || e.shiftKey || e.altKey) return;
    e.preventDefault();
    try { await open(a.href); } catch { location.href = a.href; }
  });

  // /coaches/?coach=appu (where a coach's hidden page leads): open that coach straight away
  const asked = new URLSearchParams(location.search).get("coach");
  if (asked) {
    history.replaceState(null, "", location.pathname);
    const card = [...document.querySelectorAll(CARDS)].find((a) => new URL(a.href).pathname.split("/").filter(Boolean).pop() === asked);
    if (card) open(card.href).catch(() => {});
  }
})();

/* ---------- Hotel photos: click to see them large, with next / previous ---------- */
(() => {
  "use strict";
  const sets = [...document.querySelectorAll(".stay-media")];
  if (!sets.length || !window.HTMLDialogElement) return;
  const arrow = (d) => `<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="${d}"/></svg>`;
  const dlg = document.createElement("dialog");
  dlg.className = "photo-pop";
  dlg.setAttribute("aria-label", "Hotel photos");
  dlg.innerHTML = `<img alt=""><div class="photo-pop__bar"><p aria-live="polite"></p>
    <button type="button" data-go="-1" aria-label="Previous photo">${arrow("M19 12H5M11 6l-6 6 6 6")}</button>
    <button type="button" data-go="1" aria-label="Next photo">${arrow("M5 12h14M13 6l6 6-6 6")}</button>
    <button type="button" data-close aria-label="Close">${arrow("M5 5l14 14M19 5L5 19")}</button></div>`;
  document.body.append(dlg);
  const big = dlg.querySelector("img"), cap = dlg.querySelector("p");
  let imgs = [], at = 0;
  // the largest file in srcset (WordPress), else the src
  const full = (i) => (i.getAttribute("srcset") || "").split(",").map((s) => s.trim().split(/\s+/))
    .filter((s) => s[1]).sort((a, b) => parseInt(b[1]) - parseInt(a[1]))[0]?.[0] || i.src;
  const show = (n) => {
    at = (n + imgs.length) % imgs.length;
    big.src = full(imgs[at]); big.alt = imgs[at].alt;
    cap.textContent = `${at + 1} / ${imgs.length} · ${imgs[at].alt}`;
  };
  dlg.addEventListener("click", (e) => {
    const b = e.target.closest("button");
    if (b?.dataset.go) show(at + +b.dataset.go);
    else if (b || e.target === dlg) dlg.close();
  });
  dlg.addEventListener("keydown", (e) => {
    if (e.key === "ArrowRight") show(at + 1);
    if (e.key === "ArrowLeft") show(at - 1);
  });
  let x0 = null;
  big.addEventListener("touchstart", (e) => { x0 = e.touches[0].clientX; }, { passive: true });
  big.addEventListener("touchend", (e) => {
    const dx = e.changedTouches[0].clientX - x0;
    if (Math.abs(dx) > 40) show(at + (dx < 0 ? 1 : -1));
  });
  dlg.addEventListener("close", () => window.Drona?.pauseScroll?.(false));
  sets.forEach((set) => {
    const list = [...set.querySelectorAll("img")];
    list.forEach((img, i) => {
      const b = document.createElement("button");
      b.type = "button";
      b.className = "stay-media__btn";
      b.setAttribute("aria-label", `Open photo: ${img.alt}`);
      img.replaceWith(b);
      b.append(img);
      b.addEventListener("click", (e) => {
        e.stopPropagation();               // opening a photo doesn't pick the hotel
        imgs = list; show(i); dlg.showModal(); window.Drona?.pauseScroll?.(true);
      });
    });
    set.insertAdjacentHTML("beforeend", `<span class="stay-media__count" aria-hidden="true">${list.length} photos</span>`);
  });
})();
