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
     • value tabs (About, EDU)                    [data-value-tabs]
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
        .then(done)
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
  /* ---------- Value tabs: one word, photo and line at a time on desktop.
     Hover, focus or click picks one; it also steps on by itself while in view
     until someone interacts. On mobile (cards in a row) nothing switches. ---------- */
  const wide = matchMedia("(min-width: 861px)");
  const calm = matchMedia("(prefers-reduced-motion: reduce)");
  $$("[data-value-tabs]").forEach((vt) => {
    const items = $$(".vt__item", vt);
    let timer = null, touched = false, at = 0;
    const show = (i) => {
      at = i;
      items.forEach((it, n) => {
        it.classList.toggle("is-active", n === i);
        $(".vt__word", it).setAttribute("aria-expanded", String(n === i));
      });
    };
    const stop = () => { clearInterval(timer); timer = null; };
    const start = () => {
      if (touched || timer || calm.matches || !wide.matches) return;
      timer = setInterval(() => show((at + 1) % items.length), 4500);
    };
    items.forEach((it, i) => {
      const w = $(".vt__word", it);
      const pick = () => { touched = true; stop(); if (wide.matches) show(i); };
      w.addEventListener("mouseenter", pick);
      w.addEventListener("focus", pick);
      w.addEventListener("click", pick);
    });
    new IntersectionObserver(([e]) => (e.isIntersecting ? start() : stop()), { threshold: 0.4 }).observe(vt);
  });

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
   the phone booking bar, and goes into every "Book on WhatsApp" message on the page. */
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
    const text = `Hi DRONA, I'd like to book ${pick.dataset.camp || "the Gudauri Ski Camp"}: ${tier} (${hotel}), ${coaching.toLowerCase()}, ${price.replace(/\s/g, "")} per person.`;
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
