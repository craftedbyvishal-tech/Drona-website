/* ==========================================================================
   DRONA — Interaction layer  v2.0
   Vanilla JS, no dependencies. Everything is opt-in via data-attributes, so
   markup stays readable and each behaviour can be dropped independently.

   data-reveal[="up|left|right|scale|clip|slant"]   reveal when in view
   data-stagger                                     children reveal one by one
   data-split                                       words rise out of a mask
   data-count="1200" [data-suffix="+"]              number counts up
   data-scramble                                    text decodes on reveal
   data-eye                                         eye portal blinks open + pupil follows pointer
   data-draw                                        SVG path draws with scroll
   data-scrub                                       manifesto words light up with scroll
   data-speed="0.15"                                parallax
   data-ripple                                      aim pulse at click point
   data-tilt                                        3D tilt
   data-spotlight                                   light follows pointer
   data-cursor="Label"                              reticle shows a label
   data-nav                                         sliding nav indicator
   data-tabs / data-segmented                       tabs + segmented control
   data-accordion                                   smooth <details>
   data-marquee                                     infinite ticker
   data-menu-toggle="#menu"                         full-screen menu
   data-modal-open="#id" / data-modal-close         dialogs
   data-toast="Message" [data-toast-type]           toast on click
   data-chip                                        toggle chip (aria-pressed)
   data-stepper                                     +/- number input
   data-range                                       range with fill + output
   data-itinerary                                   timeline fills with scroll
   data-header                                      hide on scroll down, condense
   data-progress                                    page scroll progress bar
   data-back-to-top                                 show after first screen
   data-rail                                        section index highlights
   data-aim                                         rotate toward pointer
   data-no-smooth (on <html>)                       opt out of Lenis smooth scroll
   Drona.scrollTo(target)                           smooth scroll from your own code
   ========================================================================== */
(() => {
  "use strict";

  const doc = document.documentElement;
  doc.classList.add("js");

  const reduce = matchMedia("(prefers-reduced-motion: reduce)").matches;
  const finePointer = matchMedia("(hover: hover) and (pointer: fine)").matches;
  const $  = (s, c = document) => c.querySelector(s);
  const $$ = (s, c = document) => [...c.querySelectorAll(s)];
  const clamp = (v, a, b) => Math.min(b, Math.max(a, v));
  const lerp = (a, b, t) => a + (b - a) * t;

  /* ---------- Scroll loop: one rAF for every scroll-linked effect ---------- */
  const scrollFns = [];
  let ticking = false;
  const onScroll = (fn) => { scrollFns.push(fn); fn(scrollY); };   // run once now, with the real position
  const runScroll = () => { ticking = false; const y = scrollY; scrollFns.forEach((f) => f(y)); };
  addEventListener("scroll", () => { if (!ticking) { ticking = true; requestAnimationFrame(runScroll); } }, { passive: true });
  addEventListener("resize", () => requestAnimationFrame(runScroll));

  /* ---------- Smooth scroll (Lenis) ----------
     Load /vendor/lenis/lenis.min.js before this file. Default Lenis feel,
     with anchor links handled by Lenis so they glide too and stop below the
     fixed header. Lenis scrolls the real window, so every scroll-linked
     effect here keeps working. Skipped under reduced motion; touch devices
     keep native scrolling (Lenis default). */
  let lenis = null;
  if (window.Lenis && !reduce && !doc.hasAttribute("data-no-smooth")) {
    // anchors: Lenis reads the CSS scroll-padding-top (header height + 16px), so no extra offset here
    lenis = new Lenis({ autoRaf: true, anchors: true });
  }
  const pauseScroll = (on) => { if (lenis) on ? lenis.stop() : lenis.start(); };

  /* ---------- Preloader ---------- */
  const pre = $(".preloader");
  if (pre) {
    const done = () => setTimeout(() => pre.classList.add("is-done"), reduce ? 0 : 900);
    document.readyState === "complete" ? done() : addEventListener("load", done);
  }

  /* ---------- Split text (before reveals so words can stagger) ---------- */
  $$("[data-split]").forEach((el) => {
    const walk = (node) => {
      [...node.childNodes].forEach((n) => {
        if (n.nodeType === 3) {
          const frag = document.createDocumentFragment();
          n.textContent.split(/(\s+)/).forEach((part) => {
            if (!part) return;
            if (/^\s+$/.test(part)) { frag.append(part); return; }
            const w = document.createElement("span");
            w.className = "split-word";
            const inner = document.createElement("span");
            inner.textContent = part;
            w.append(inner);
            frag.append(w);
          });
          n.replaceWith(frag);
        } else if (n.nodeType === 1 && n.tagName !== "BR") walk(n);
      });
    };
    el.setAttribute("aria-label", el.textContent.trim().replace(/\s+/g, " "));
    walk(el);
    $$(".split-word", el).forEach((w, i) => { w.style.setProperty("--i", i); w.setAttribute("aria-hidden", "true"); });
    if (!el.hasAttribute("data-reveal")) el.setAttribute("data-reveal-split", "");
  });

  /* ---------- Stagger index ---------- */
  $$("[data-stagger]").forEach((p) => [...p.children].forEach((c, i) => {
    c.style.setProperty("--i", i);
    if (!c.hasAttribute("data-reveal")) c.setAttribute("data-reveal", p.dataset.stagger || "");
  }));

  /* ---------- Count up ---------- */
  const countUp = (el) => {
    const end = parseFloat(el.dataset.count);
    const dec = (el.dataset.count.split(".")[1] || "").length;
    const suffix = el.dataset.suffix || "";
    const fmt = (v) => v.toLocaleString("en-IN", { minimumFractionDigits: dec, maximumFractionDigits: dec });
    if (reduce) { el.textContent = fmt(end) + suffix; return; }
    const dur = 1600, t0 = performance.now();
    const step = (t) => {
      const p = clamp((t - t0) / dur, 0, 1);
      const e = 1 - Math.pow(1 - p, 4);
      el.textContent = fmt(end * e) + suffix;
      if (p < 1) requestAnimationFrame(step);
    };
    requestAnimationFrame(step);
  };

  /* ---------- Scramble ---------- */
  const glyphs = "ABCDEFGHJKLMNPQRSTUVWXYZ0123456789/<>#";
  const scramble = (el) => {
    const final = el.dataset.scrambleText || el.textContent;
    el.dataset.scrambleText = final;
    if (reduce) return;
    let frame = 0;
    const total = 22;
    const tick = () => {
      el.textContent = final.split("").map((ch, i) => {
        if (ch === " " || i < (frame / total) * final.length) return ch;
        return glyphs[(Math.random() * glyphs.length) | 0];
      }).join("");
      if (++frame <= total) requestAnimationFrame(tick); else el.textContent = final;
    };
    tick();
  };

  /* ---------- Reveal observer ---------- */
  // "clip" / "slant" reveals start fully clipped (zero visible area), which
  // IntersectionObserver reports as never intersecting — so watch their parent.
  const revealSel = "[data-reveal], [data-reveal-split], [data-count], [data-scramble], .highlight";
  const clipped = new Map();   // parent → clipped children waiting on it
  const io = new IntersectionObserver((entries) => {
    entries.forEach((e) => {
      if (!e.isIntersecting) return;
      const el = e.target;
      (clipped.get(el) || []).forEach((c) => c.classList.add("is-in"));
      if (el.matches(revealSel) && !el.matches("[data-reveal='clip'], [data-reveal='slant']")) {
        el.classList.add("is-in");
        if (el.dataset.count !== undefined) countUp(el);
        if (el.hasAttribute("data-scramble")) scramble(el);
      }
      io.unobserve(el);
    });
  }, { threshold: 0.18, rootMargin: "0px 0px -6% 0px" });
  $$(revealSel).forEach((el) => {
    if (el.matches("[data-reveal='clip'], [data-reveal='slant']") && el.parentElement) {
      const p = el.parentElement;
      clipped.set(p, [...(clipped.get(p) || []), el]);
      io.observe(p);
    } else io.observe(el);
  });

  /* ---------- Eye portals ---------- */
  const eyes = $$("[data-eye]");
  if (!reduce) eyes.forEach((el) => el.classList.add("is-closed"));
  const eyeIO = new IntersectionObserver((entries) => entries.forEach((e) => {
    if (e.isIntersecting) { e.target.classList.remove("is-closed"); setTimeout(() => e.target.classList.add("is-open"), 1300); eyeIO.unobserve(e.target); }
  }), { threshold: 0.45 });
  eyes.forEach((el) => eyeIO.observe(el));
  if (finePointer && !reduce) {
    eyes.forEach((el) => {
      el.addEventListener("pointermove", (ev) => {
        const r = el.getBoundingClientRect();
        el.style.setProperty("--px", clamp(((ev.clientX - r.left) / r.width) * 2 - 1, -1, 1).toFixed(3));
        el.style.setProperty("--py", clamp(((ev.clientY - r.top) / r.height) * 2 - 1, -1, 1).toFixed(3));
      });
      el.addEventListener("pointerleave", () => { el.style.setProperty("--px", 0); el.style.setProperty("--py", 0); });
    });
  }

  /* ---------- SVG draw on scroll ---------- */
  const draws = $$("[data-draw]");
  draws.forEach((p) => p.style.setProperty("--len", Math.ceil(p.getTotalLength())));
  if (draws.length) onScroll(() => draws.forEach((p) => {
    if (reduce) { p.style.setProperty("--draw", 1); return; }
    const r = (p.closest("svg") || p).getBoundingClientRect();
    const prog = clamp((innerHeight - r.top) / (innerHeight * 0.6 + r.height * 0.5), 0, 1);
    p.style.setProperty("--draw", prog.toFixed(3));
  }));

  /* ---------- Manifesto scrub ---------- */
  $$("[data-scrub]").forEach((el) => {
    const words = [];
    const walk = (node) => [...node.childNodes].forEach((n) => {
      if (n.nodeType === 3) {
        const frag = document.createDocumentFragment();
        n.textContent.split(/(\s+)/).forEach((part) => {
          if (!part) return;
          if (/^\s+$/.test(part)) return frag.append(part);
          const s = document.createElement("span"); s.className = "word"; s.textContent = part; words.push(s); frag.append(s);
        });
        n.replaceWith(frag);
      } else if (n.nodeType === 1) walk(n);
    });
    walk(el);
    onScroll(() => {
      const r = el.getBoundingClientRect();
      const p = reduce ? 1 : clamp((innerHeight * 0.85 - r.top) / (r.height + innerHeight * 0.35), 0, 1);
      words.forEach((w, i) => w.style.setProperty("--o", clamp(p * words.length - i, 0.18, 1).toFixed(2)));
    });
  });

  /* ---------- Parallax ---------- */
  const para = reduce ? [] : $$("[data-speed]");
  if (para.length) onScroll(() => para.forEach((el) => {
    const r = el.getBoundingClientRect();
    const centre = r.top + r.height / 2 - innerHeight / 2;
    el.style.setProperty("--py", (centre * -parseFloat(el.dataset.speed)).toFixed(1) + "px");
  }));

  /* ---------- Itinerary fill ---------- */
  $$("[data-itinerary]").forEach((list) => {
    const fill = $(".itinerary__fill", list);
    const steps = $$(".itinerary__step", list);
    onScroll(() => {
      const r = list.getBoundingClientRect();
      const p = clamp((innerHeight * 0.6 - r.top) / r.height, 0, 1);
      if (fill) fill.style.setProperty("--progress", p.toFixed(3));
      steps.forEach((s) => s.classList.toggle("is-reached", s.getBoundingClientRect().top < innerHeight * 0.6));
    });
  });

  /* ---------- Header, progress, back to top, rail ---------- */
  const header = $("[data-header]");
  let lastY = 0;
  if (header) onScroll((y) => {
    header.classList.toggle("is-scrolled", y > 40);
    const goingDown = y > lastY + 4, goingUp = y < lastY - 4;
    if (goingDown && y > 320 && !document.body.classList.contains("menu-open")) header.classList.add("is-hidden");
    if (goingUp || y < 120) header.classList.remove("is-hidden");
    doc.classList.toggle("header-hidden", header.classList.contains("is-hidden"));
    lastY = y;
  });
  const bar = $("[data-progress]");
  if (bar) onScroll((y) => bar.style.setProperty("--progress", (y / Math.max(1, doc.scrollHeight - innerHeight)).toFixed(4)));
  const top = $("[data-back-to-top]");
  if (top) {
    onScroll((y) => top.classList.toggle("is-visible", y > innerHeight));
    top.addEventListener("click", () => lenis ? lenis.scrollTo(0) : scrollTo({ top: 0, behavior: reduce ? "auto" : "smooth" }));
  }
  $$("[data-rail]").forEach((rail) => {
    const links = $$("a[href^='#']", rail);
    const targets = links.map((a) => $(a.getAttribute("href"))).filter(Boolean);
    onScroll(() => {
      let current = targets[0];
      targets.forEach((t) => { if (t.getBoundingClientRect().top < innerHeight * 0.4) current = t; });
      links.forEach((a) => a.classList.toggle("is-active", current && a.getAttribute("href") === "#" + current.id));
    });
  });

  /* ---------- Sliding indicators (nav, tabs, segmented) ---------- */
  const moveInd = (host, target, ind) => {
    if (!target) { host.style.setProperty("--ind-o", 0); return; }
    const hr = host.getBoundingClientRect(), tr = target.getBoundingClientRect();
    const inset = ind && ind.dataset.inset ? parseFloat(ind.dataset.inset) : 0;
    host.style.setProperty("--ind-x", tr.left - hr.left + host.scrollLeft + inset + "px");
    host.style.setProperty("--ind-w", tr.width - inset * 2 + "px");
    host.style.setProperty("--ind-o", 1);
  };
  $$("[data-nav]").forEach((nav) => {
    const ind = $(".nav__indicator", nav);
    if (ind) ind.dataset.inset = 12;
    const current = () => $("[aria-current='page']", nav);
    const rest = () => moveInd(nav, current(), ind);
    $$(".nav__link", nav).forEach((a) => a.addEventListener("mouseenter", () => moveInd(nav, a, ind)));
    nav.addEventListener("mouseleave", rest);
    addEventListener("resize", rest);
    document.fonts && document.fonts.ready.then(rest);
    rest();
    // dropdown: click / keyboard toggles
    $$(".nav__item", nav).forEach((item) => {
      const btn = $("[aria-expanded]", item);
      if (!btn) return;
      btn.addEventListener("click", (e) => {
        e.preventDefault();
        const open = !item.classList.contains("is-open");
        $$(".nav__item.is-open", nav).forEach((i) => { i.classList.remove("is-open"); $("[aria-expanded]", i).setAttribute("aria-expanded", "false"); });
        item.classList.toggle("is-open", open);
        btn.setAttribute("aria-expanded", String(open));
      });
    });
    document.addEventListener("click", (e) => { if (!nav.contains(e.target)) $$(".nav__item.is-open", nav).forEach((i) => { i.classList.remove("is-open"); $("[aria-expanded]", i).setAttribute("aria-expanded", "false"); }); });
  });

  $$("[data-tabs]").forEach((tabs) => {
    const list = $(".tabs__list", tabs);
    const btns = $$("[role='tab']", tabs);
    const ind = $(".tabs__indicator", tabs);
    const select = (btn, focus) => {
      btns.forEach((b) => {
        const on = b === btn;
        b.setAttribute("aria-selected", on);
        b.tabIndex = on ? 0 : -1;
        const panel = document.getElementById(b.getAttribute("aria-controls"));
        if (panel) panel.hidden = !on;
      });
      moveInd(list, btn, ind);
      if (focus) btn.focus();
    };
    btns.forEach((b, i) => {
      b.addEventListener("click", () => select(b));
      b.addEventListener("keydown", (e) => {
        const d = e.key === "ArrowRight" ? 1 : e.key === "ArrowLeft" ? -1 : 0;
        if (d) { e.preventDefault(); select(btns[(i + d + btns.length) % btns.length], true); }
      });
    });
    const init = () => select(btns.find((b) => b.getAttribute("aria-selected") === "true") || btns[0]);
    init(); addEventListener("resize", init); document.fonts && document.fonts.ready.then(init);
  });

  $$("[data-segmented]").forEach((seg) => {
    const btns = $$("button", seg);
    const set = (b) => { btns.forEach((x) => x.setAttribute("aria-pressed", x === b)); moveInd(seg, b); seg.dispatchEvent(new CustomEvent("change", { detail: b.value || b.textContent })); };
    btns.forEach((b) => b.addEventListener("click", () => set(b)));
    const init = () => moveInd(seg, btns.find((b) => b.getAttribute("aria-pressed") === "true") || btns[0]);
    init(); document.fonts && document.fonts.ready.then(init);
  });

  /* ---------- Accordion: smooth native <details> ---------- */
  $$("[data-accordion] details").forEach((d) => {
    const summary = $("summary", d);
    const content = $(".accordion__content", d);
    if (!content) return;
    summary.addEventListener("click", (e) => {
      if (reduce) return;
      e.preventDefault();
      if (d.open) {
        const h = content.offsetHeight;
        content.animate({ height: [h + "px", "0px"], opacity: [1, 0] }, { duration: 320, easing: "cubic-bezier(0.65,0,0.35,1)" }).onfinish = () => { d.open = false; };
      } else {
        const group = d.closest("[data-accordion]");
        if (group.hasAttribute("data-single")) $$("details[open]", group).forEach((o) => o !== d && $("summary", o).click());
        d.open = true;
        const h = content.offsetHeight;
        content.animate({ height: ["0px", h + "px"], opacity: [0, 1] }, { duration: 420, easing: "cubic-bezier(0.22,1,0.36,1)" });
      }
    });
  });

  /* ---------- Marquee ---------- */
  $$("[data-marquee]").forEach((m) => {
    const track = $(".marquee__track", m);
    if (!track) return;
    const clone = track.cloneNode(true);
    clone.setAttribute("aria-hidden", "true");
    m.append(clone);
  });

  /* ---------- Full-screen menu ---------- */
  $$("[data-menu-toggle]").forEach((btn) => {
    const menu = $(btn.dataset.menuToggle);
    if (!menu) return;
    $$(".menu__link", menu).forEach((l, i) => l.style.setProperty("--i", i));
    const set = (open) => {
      btn.setAttribute("aria-expanded", open);
      menu.classList.toggle("is-open", open);
      menu.setAttribute("aria-hidden", !open);
      document.body.classList.toggle("menu-open", open);
      document.body.classList.toggle("is-locked", open);
      pauseScroll(open);
      if (open) setTimeout(() => $(".menu__link", menu)?.focus(), 300);
    };
    btn.addEventListener("click", () => set(btn.getAttribute("aria-expanded") !== "true"));
    $$("a", menu).forEach((a) => a.addEventListener("click", () => set(false)));
    addEventListener("keydown", (e) => { if (e.key === "Escape" && menu.classList.contains("is-open")) { set(false); btn.focus(); } });
  });

  /* ---------- Modal (native dialog with exit animation) ---------- */
  const closeModal = (dlg) => {
    if (reduce) return dlg.close();
    dlg.classList.add("is-closing");
    dlg.addEventListener("animationend", () => { dlg.classList.remove("is-closing"); dlg.close(); }, { once: true });
  };
  $$("[data-modal-open]").forEach((b) => b.addEventListener("click", () => { const d = $(b.dataset.modalOpen); if (d) { d.showModal(); pauseScroll(true); } }));
  $$("dialog.modal").forEach((dlg) => {
    dlg.setAttribute("data-lenis-prevent", "");          // let the dialog scroll on its own
    dlg.addEventListener("close", () => pauseScroll(false));
    $$("[data-modal-close]", dlg).forEach((b) => b.addEventListener("click", () => closeModal(dlg)));
    dlg.addEventListener("click", (e) => { if (e.target === dlg) closeModal(dlg); });
    dlg.addEventListener("cancel", (e) => { e.preventDefault(); closeModal(dlg); });
  });

  /* ---------- Toasts ---------- */
  const icons = {
    success: '<svg viewBox="0 0 12 12" fill="none" stroke="currentColor" stroke-width="2"><path d="M2 6.5l2.5 2.5L10 3.5"/></svg>',
    error: '<svg viewBox="0 0 12 12" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 3l6 6M9 3l-6 6"/></svg>',
    info: '<svg viewBox="0 0 12 12" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 5v4M6 3v.01"/></svg>',
  };
  const toast = (msg, opts = {}) => {
    let region = $(".toast-region");
    if (!region) { region = document.createElement("div"); region.className = "toast-region"; region.setAttribute("role", "status"); region.setAttribute("aria-live", "polite"); document.body.append(region); }
    const type = opts.type || "info";
    const dur = opts.duration || 4000;
    const t = document.createElement("div");
    t.className = `toast toast--${type}`;
    t.style.setProperty("--toast-dur", dur + "ms");
    t.innerHTML = `<span class="toast__icon">${icons[type] || icons.info}</span><div>${opts.title ? `<p class="toast__title"></p>` : ""}<p class="toast__msg"></p></div><button class="toast__close" aria-label="Dismiss">✕</button><span class="toast__timer"></span>`;
    if (opts.title) $(".toast__title", t).textContent = opts.title;
    $(".toast__msg", t).textContent = msg;
    const remove = () => { t.classList.add("is-leaving"); setTimeout(() => t.remove(), 300); };
    $(".toast__close", t).addEventListener("click", remove);
    $(".toast__timer", t).addEventListener("animationend", remove);
    region.append(t);
    return t;
  };
  $$("[data-toast]").forEach((b) => b.addEventListener("click", () => toast(b.dataset.toast, { type: b.dataset.toastType, title: b.dataset.toastTitle })));

  /* ---------- Chips, stepper, range, loading buttons ---------- */
  $$("[data-chip]").forEach((c) => c.addEventListener("click", () => c.setAttribute("aria-pressed", c.getAttribute("aria-pressed") !== "true")));
  $$("[data-stepper]").forEach((s) => {
    const out = $("output", s), min = +s.dataset.min || 0, max = +s.dataset.max || 99;
    $$("button", s).forEach((b) => b.addEventListener("click", () => {
      const v = clamp(+out.value + (+b.dataset.step), min, max);
      if (v === +out.value) return;
      out.value = v; out.textContent = v;
      out.classList.remove("is-tick"); void out.offsetWidth; out.classList.add("is-tick");
    }));
  });
  $$("[data-range]").forEach((r) => {
    const out = r.dataset.range ? $(r.dataset.range) : null;
    const fmt = r.dataset.format || "{v}";
    const upd = () => {
      r.style.setProperty("--fill", ((r.value - r.min) / (r.max - r.min)) * 100 + "%");
      if (out) out.textContent = fmt.replace("{v}", (+r.value).toLocaleString("en-IN"));
    };
    r.addEventListener("input", upd); upd();
  });
  $$("[data-loading]").forEach((b) => b.addEventListener("click", () => {
    if (b.classList.contains("is-loading")) return;
    const label = b.innerHTML;
    b.classList.add("is-loading");
    setTimeout(() => {
      b.classList.remove("is-loading"); b.classList.add("is-done");
      b.textContent = b.dataset.loading || "Done";
      setTimeout(() => { b.classList.remove("is-done"); b.innerHTML = label; }, 1800);
    }, 1400);
  }));

  /* ---------- Pointer effects (fine pointers, motion allowed) ---------- */
  if (finePointer && !reduce) {
    // Ripple / aim pulse
    $$("[data-ripple], .btn").forEach((b) => b.addEventListener("pointerdown", (e) => {
      const r = b.getBoundingClientRect();
      const p = document.createElement("span");
      p.className = "btn__pulse";
      p.style.left = e.clientX - r.left + "px";
      p.style.top = e.clientY - r.top + "px";
      b.append(p);
      p.addEventListener("animationend", () => p.remove());
    }));

    // Tilt
    $$("[data-tilt]").forEach((el) => {
      const max = parseFloat(el.dataset.tilt) || 6;
      el.addEventListener("pointermove", (e) => {
        const r = el.getBoundingClientRect();
        const x = (e.clientX - r.left) / r.width - 0.5, y = (e.clientY - r.top) / r.height - 0.5;
        el.classList.add("is-tilting");
        el.style.setProperty("--ry", (x * max).toFixed(2) + "deg");
        el.style.setProperty("--rx", (-y * max).toFixed(2) + "deg");
      });
      el.addEventListener("pointerleave", () => { el.classList.remove("is-tilting"); el.style.setProperty("--rx", "0deg"); el.style.setProperty("--ry", "0deg"); });
    });

    // Spotlight
    $$("[data-spotlight]").forEach((el) => el.addEventListener("pointermove", (e) => {
      const r = el.getBoundingClientRect();
      el.style.setProperty("--mx", e.clientX - r.left + "px");
      el.style.setProperty("--my", e.clientY - r.top + "px");
    }));

    // Aim: rotate toward pointer
    const aims = $$("[data-aim]");
    if (aims.length) addEventListener("pointermove", (e) => aims.forEach((el) => {
      const r = el.getBoundingClientRect();
      const a = Math.atan2(e.clientY - (r.top + r.height / 2), e.clientX - (r.left + r.width / 2)) * 180 / Math.PI;
      el.style.setProperty("--aim", a.toFixed(1) + "deg");
    }), { passive: true });

    // Reticle cursor
    if (doc.hasAttribute("data-reticle")) {
      const ret = document.createElement("div");
      ret.className = "reticle is-hidden";
      ret.setAttribute("aria-hidden", "true");
      ret.innerHTML = '<span class="reticle__dot"></span><span class="reticle__frame"><i></i><i></i><i></i><i></i><span class="reticle__label"></span></span>';
      document.body.append(ret);
      doc.classList.add("has-reticle");
      const frame = $(".reticle__frame", ret), label = $(".reticle__label", ret);
      const SIZE = 34, PAD = 6;
      let mx = -100, my = -100, fx = -100, fy = -100, fw = SIZE, fh = SIZE, target = null;
      const sel = "a, button, [data-cursor], label, summary, .chip, input[type=range]";
      addEventListener("pointermove", (e) => {
        mx = e.clientX; my = e.clientY;
        ret.classList.remove("is-hidden");
        const t = e.target.closest("[data-cursor]") || e.target.closest(sel);
        if (t !== target) {
          target = t;
          ret.classList.toggle("is-locked", !!t && !t.matches("[data-cursor-free]"));
          const text = t && t.dataset.cursor;
          label.textContent = text || "";
          ret.classList.toggle("has-label", !!text);
        }
      }, { passive: true });
      document.addEventListener("pointerleave", () => ret.classList.add("is-hidden"));
      addEventListener("pointerdown", () => ret.classList.add("is-down"));
      addEventListener("pointerup", () => ret.classList.remove("is-down"));
      const loop = () => {
        let tx, ty, tw, th;
        if (target && target.isConnected && !target.matches("[data-cursor-free]")) {
          const r = target.getBoundingClientRect();
          const big = r.width > 420 || r.height > 260;   // big cards: keep a free reticle with label
          if (big) { tw = th = SIZE + 22; tx = mx - tw / 2; ty = my - th / 2; }
          else { tw = r.width + PAD * 2; th = r.height + PAD * 2; tx = r.left - PAD; ty = r.top - PAD; }
        } else { tw = th = SIZE; tx = mx - SIZE / 2; ty = my - SIZE / 2; }
        fx = lerp(fx, tx, 0.22); fy = lerp(fy, ty, 0.22); fw = lerp(fw, tw, 0.22); fh = lerp(fh, th, 0.22);
        ret.style.setProperty("--dx", mx + "px"); ret.style.setProperty("--dy", my + "px");
        ret.style.setProperty("--rx", fx + "px"); ret.style.setProperty("--ry", fy + "px");
        frame.style.width = fw + "px"; frame.style.height = fh + "px";
        requestAnimationFrame(loop);
      };
      loop();
    }
  }

  /* ---------- Custom dropdowns ----------
     Every select.select gets a branded button + option list in place of the
     system menu. The real <select> stays in the DOM (hidden) and is the source
     of truth, so validation, form submit, reset and scripts that set .value
     keep working. Keyboard: Enter/Space/Down opens; Up/Down/Home/End move;
     Enter/Space picks; Esc closes; typing jumps to an option. */
  const CHEVRON = '<svg viewBox="0 0 12 8" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><path d="M1 1.5l5 5 5-5"/></svg>';
  const TICK = '<svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M3 8.5l3.2 3L13 4.5"/></svg>';
  let dropdownId = 0;
  $$("select.select").forEach((sel) => {
    if (sel.multiple || sel.closest(".picker")) return;
    const id = "dd" + ++dropdownId;
    const label = sel.id ? $(`label[for="${sel.id}"]`) : null;
    const wrap = document.createElement("div");
    wrap.className = "picker";
    sel.parentNode.insertBefore(wrap, sel);
    wrap.appendChild(sel);
    sel.classList.add("picker__native");
    sel.tabIndex = -1;
    sel.setAttribute("aria-hidden", "true");

    const btn = document.createElement("button");
    btn.type = "button";
    btn.className = "select picker__btn";
    btn.id = id + "-btn";
    btn.setAttribute("aria-haspopup", "listbox");
    btn.setAttribute("aria-expanded", "false");
    btn.innerHTML = `<span class="picker__value"></span>${CHEVRON}`;
    if (label) { label.htmlFor = btn.id; btn.setAttribute("aria-labelledby", `${label.id || (label.id = id + "-label")} ${btn.id}`); }

    const list = document.createElement("ul");
    list.className = "picker__list";
    list.id = id + "-list";
    list.setAttribute("role", "listbox");
    list.tabIndex = -1;
    if (label) list.setAttribute("aria-labelledby", label.id);
    btn.setAttribute("aria-controls", list.id);
    wrap.append(btn, list);

    // Options that only prompt ("Pick one", value "") show as a placeholder, not as a choice
    const opts = [...sel.options];
    const items = opts.map((o, i) => {
      const li = document.createElement("li");
      li.id = `${id}-o${i}`;
      li.className = "picker__opt";
      li.setAttribute("role", "option");
      li.innerHTML = `<span>${o.textContent}</span>${TICK}`;
      if (o.disabled) li.setAttribute("aria-disabled", "true");
      list.appendChild(li);
      return li;
    });

    let active = -1;
    const isPlaceholder = () => sel.value === "" && sel.selectedIndex <= 0;
    const render = () => {
      const i = sel.selectedIndex;
      $(".picker__value", btn).textContent = opts[i]?.textContent || "";
      wrap.classList.toggle("is-placeholder", isPlaceholder());
      wrap.classList.toggle("has-value", !isPlaceholder());
      items.forEach((li, j) => li.setAttribute("aria-selected", j === i ? "true" : "false"));
      wrap.classList.toggle("is-invalid", !!sel.closest(".field--error"));
    };
    const setActive = (i) => {
      active = clamp(i, 0, items.length - 1);
      items.forEach((li, j) => li.classList.toggle("is-active", j === active));
      list.setAttribute("aria-activedescendant", items[active].id);
      const li = items[active];
      if (li.offsetTop < list.scrollTop) list.scrollTop = li.offsetTop;
      else if (li.offsetTop + li.offsetHeight > list.scrollTop + list.clientHeight) list.scrollTop = li.offsetTop + li.offsetHeight - list.clientHeight;
    };
    const open = () => {
      if (wrap.classList.contains("is-open")) return;
      $$(".picker.is-open").forEach((d) => d !== wrap && d.dispatchEvent(new Event("picker:close")));
      wrap.classList.add("is-open");
      // open upwards when there is no room below
      const r = btn.getBoundingClientRect();
      wrap.classList.toggle("is-up", innerHeight - r.bottom < 280 && r.top > innerHeight - r.bottom);
      btn.setAttribute("aria-expanded", "true");
      setActive(Math.max(0, sel.selectedIndex));
      list.focus({ preventScroll: true });
    };
    const close = (refocus = true) => {
      if (!wrap.classList.contains("is-open")) return;
      wrap.classList.remove("is-open");
      btn.setAttribute("aria-expanded", "false");
      list.removeAttribute("aria-activedescendant");
      if (refocus) btn.focus({ preventScroll: true });
    };
    const pick = (i) => {
      if (opts[i]?.disabled) return;
      const changed = sel.selectedIndex !== i;
      sel.selectedIndex = i;
      if (changed) { sel.dispatchEvent(new Event("input", { bubbles: true })); sel.dispatchEvent(new Event("change", { bubbles: true })); }
      sel.closest(".field")?.classList.remove("field--error");
      render();
      close();
    };
    wrap.addEventListener("picker:close", () => close(false));

    btn.addEventListener("click", () => (wrap.classList.contains("is-open") ? close() : open()));
    btn.addEventListener("keydown", (e) => {
      if (["ArrowDown", "ArrowUp", "Enter", " "].includes(e.key)) { e.preventDefault(); open(); }
    });
    let typed = "", typedAt = 0;
    list.addEventListener("keydown", (e) => {
      const k = e.key;
      if (k === "ArrowDown") { e.preventDefault(); setActive(active + 1); }
      else if (k === "ArrowUp") { e.preventDefault(); setActive(active - 1); }
      else if (k === "Home") { e.preventDefault(); setActive(0); }
      else if (k === "End") { e.preventDefault(); setActive(items.length - 1); }
      else if (k === "Enter" || k === " ") { e.preventDefault(); pick(active); }
      else if (k === "Escape") { e.preventDefault(); close(); }
      else if (k === "Tab") { pick(active); }
      else if (k.length === 1) {
        const now = Date.now();
        typed = (now - typedAt > 700 ? "" : typed) + k.toLowerCase(); typedAt = now;
        const hit = opts.findIndex((o) => o.textContent.trim().toLowerCase().startsWith(typed));
        if (hit > -1) setActive(hit);
      }
    });
    list.addEventListener("mousemove", (e) => {
      const li = e.target.closest(".picker__opt");
      if (li) setActive(items.indexOf(li));
    });
    list.addEventListener("click", (e) => {
      const li = e.target.closest(".picker__opt");
      if (li) pick(items.indexOf(li));
    });
    list.addEventListener("focusout", (e) => { if (!wrap.contains(e.relatedTarget)) close(false); });
    document.addEventListener("pointerdown", (e) => { if (!wrap.contains(e.target)) close(false); });

    // Keep the button in step when other code changes the real select
    const proto = Object.getOwnPropertyDescriptor(HTMLSelectElement.prototype, "value");
    const protoIdx = Object.getOwnPropertyDescriptor(HTMLSelectElement.prototype, "selectedIndex");
    Object.defineProperty(sel, "value", { get() { return proto.get.call(this); }, set(v) { proto.set.call(this, v); render(); } });
    Object.defineProperty(sel, "selectedIndex", { get() { return protoIdx.get.call(this); }, set(v) { protoIdx.set.call(this, v); render(); } });
    sel.addEventListener("change", render);
    sel.form?.addEventListener("reset", () => setTimeout(render));
    // Validation focuses the first bad field: send that focus to the button
    sel.addEventListener("focus", () => btn.focus());
    sel.addEventListener("invalid", () => setTimeout(render));
    new MutationObserver(render).observe(sel.closest(".field") || wrap, { attributes: true, attributeFilter: ["class"] });
    render();
  });

  /* ---------- Form validation ----------
     Inline messages under each field. A field is checked when you leave it,
     re-checked as you type once it has shown an error, and every field in a
     step is checked by Drona.validate(scope) (returns the first bad field).
     Messages come from the field's label and type; data-msg-required,
     data-msg-range, data-msg-format and data-msg-same override them. */
  // the "filled" look keys off :placeholder-shown, so every field needs a placeholder
  $$(".input:not([placeholder]), .textarea:not([placeholder])").forEach((el) => el.setAttribute("placeholder", " "));

  const fieldName = (el) => {
    const lab = el.id ? $(`label[for="${el.id}"]`) : null;
    const pick = el.closest(".picker");
    const text = (lab || (pick && $(".field__label", el.closest(".field"))))?.textContent || el.name || "this";
    const t = text.replace(/\s*\(optional\)\s*/i, "").replace(/[?:]\s*$/, "").trim();
    // "Full name" -> "full name", but keep "WhatsApp" and other capitalised words
    return /^[A-Z][a-z]*(\s|$)/.test(t) ? t[0].toLowerCase() + t.slice(1) : t;
  };
  // "Enter your full name", but "Enter their name" / "Choose your level in this sport"
  const ask = (verb, name) => (/^(your|their|my)\b/i.test(name) ? `${verb} ${name}.` : `${verb} your ${name}.`);
  const messageFor = (el) => {
    const v = el.validity, d = el.dataset, name = fieldName(el);
    const empty = v.valueMissing || (el.required && typeof el.value === "string" && !el.value.trim() && el.type !== "checkbox" && el.type !== "radio");
    if (el.type === "checkbox" && !el.checked && el.required) return d.msgRequired || "Please tick this box to continue.";
    if (el.type === "radio" && v.valueMissing) return d.msgRequired || "Please choose one.";
    if (empty) return d.msgRequired || ask(el.tagName === "SELECT" ? "Choose" : "Enter", name);
    if (v.badInput) return "Enter numbers only.";
    if (v.rangeUnderflow || v.rangeOverflow) return d.msgRange || `Enter a number between ${el.min} and ${el.max}.`;
    if (v.tooShort) return `That looks too short. Enter at least ${el.minLength} characters.`;
    if (v.typeMismatch || v.patternMismatch) {
      if (d.msgFormat) return d.msgFormat;
      if (el.type === "email") return "Enter a valid email address, like name@example.com.";
      if (el.type === "tel") return "Enter a valid phone number with country code, like +91 98765 43210.";
      return `Check your ${name}.`;
    }
    return "Please check this.";
  };
  const errorSlot = (el) => {
    const field = el.closest(".field") || el.closest(".check") || el.closest("[role=radiogroup]");
    if (!field) return null;
    let msg = field.classList.contains("field") ? $(":scope > .field__error", field) : field.nextElementSibling?.classList.contains("field__error") ? field.nextElementSibling : null;
    if (!msg) {
      msg = document.createElement("span");
      msg.className = "field__error";
      msg.id = (el.id || el.name || "f") + "-error";
      msg.setAttribute("aria-live", "polite");
      msg.hidden = true;
      if (field.classList.contains("field")) {
        const hint = $(":scope > .field__hint", field);
        hint ? hint.before(msg) : field.append(msg);
      } else field.after(msg);
    }
    return { field, msg };
  };
  const validateField = (el) => {
    if (el.disabled || el.type === "hidden" || el.type === "submit" || el.closest("[hidden]")) return true;
    el.setCustomValidity("");
    if (el.dataset.notSame && el.value.trim()) {
      const other = $(el.dataset.notSame);
      const digits = (s) => s.replace(/\D/g, "").slice(-10);
      if (other && digits(other.value) && digits(other.value) === digits(el.value)) el.setCustomValidity(el.dataset.msgSame || "This can't be the same as before.");
    }
    if (el.required && typeof el.value === "string" && el.type !== "checkbox" && el.type !== "radio" && el.value && !el.value.trim()) el.setCustomValidity(ask("Enter", fieldName(el)));
    // the browser only enforces minlength on typed text; also catch pasted and autofilled values
    if (!el.validity.customError && el.minLength > 0 && el.value.trim() && el.value.trim().length < el.minLength) {
      el.setCustomValidity(`That looks too short. Enter at least ${el.minLength} characters.`);
    }
    const ok = el.checkValidity();
    const slot = errorSlot(el);
    if (!slot) return ok;
    const { field, msg } = slot;
    const text = ok ? "" : (el.validity.customError ? el.validationMessage : messageFor(el));
    msg.innerHTML = ok ? "" : `<svg viewBox="0 0 16 16" width="14" height="14" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><circle cx="8" cy="8" r="6.5"/><path d="M8 4.8v3.6M8 10.9v.1"/></svg><span>${text}</span>`;
    msg.hidden = ok;
    field.classList.toggle("field--error", !ok);
    if (field.classList.contains("check")) field.classList.toggle("check--error", !ok);
    const hint = field.classList.contains("field") ? $(":scope > .field__hint", field) : null;
    if (hint) hint.hidden = !ok;
    el.setAttribute("aria-invalid", String(!ok));
    const ids = (el.getAttribute("aria-describedby") || "").split(" ").filter((x) => x && x !== msg.id);
    if (!ok) ids.unshift(msg.id);
    ids.length ? el.setAttribute("aria-describedby", ids.join(" ")) : el.removeAttribute("aria-describedby");
    return ok;
  };
  const validate = (scope) => {
    let first = null;
    const seenRadio = new Set();
    $$("input, select, textarea", scope).forEach((el) => {
      if (el.type === "radio") { if (seenRadio.has(el.name)) return; seenRadio.add(el.name); }
      el.dataset.touched = "1";
      if (!validateField(el) && !first) first = el;
    });
    return first;
  };
  $$("form").forEach((form) => {
    form.addEventListener("focusout", (e) => {
      const el = e.target;
      if (!el.matches?.("input, select, textarea") || el.type === "radio") return;
      // leaving an empty field you never typed in stays quiet until submit
      if (!el.dataset.touched && !el.value) return;
      el.dataset.touched = "1";
      validateField(el);
    });
    const recheck = (e) => {
      const el = e.target;
      if (!el.matches?.("input, select, textarea")) return;
      if (el.type === "checkbox" || el.tagName === "SELECT" || el.closest(".field--error, .check--error")) validateField(el);
      // a change to my number can fix or break "not the same as my number"
      $$(`[data-not-same="#${el.id}"]`, form).forEach((o) => o.dataset.touched && validateField(o));
    };
    form.addEventListener("input", recheck);
    form.addEventListener("change", recheck);
    form.addEventListener("reset", () => setTimeout(() => $$(".field__error", form).forEach((m) => {
      m.hidden = true;
      m.closest(".field")?.classList.remove("field--error");
      $$("[data-touched]", form).forEach((el) => { delete el.dataset.touched; el.removeAttribute("aria-invalid"); });
      $$(".field__hint", form).forEach((h) => (h.hidden = false));
      $$(".check--error", form).forEach((c) => c.classList.remove("check--error"));
    })));
  });

  /* ---------- Public API ---------- */
  window.Drona = { toast, closeModal, pauseScroll, lenis, validate, validateField, scrollTo: (target, opts) => lenis ? lenis.scrollTo(target, opts) : (typeof target === "number" ? scrollTo({ top: target }) : $(target)?.scrollIntoView()) };
})();
