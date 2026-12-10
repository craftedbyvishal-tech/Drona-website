/* ==========================================================================
   DRONA — Homepage behaviours  v0.1
   Runs after js/drona.js. Page-specific only:
     • hero film: plays on wide screens with motion allowed; pause + mute
     • hero focus frame: brackets lock on after the intro
     • mobile 50/50 sticky CTA bar once the hero has scrolled away
     • WhatsApp links (number TBC; sport chips pre-fill the message)
     • footer sign-up (not connected yet)
   ========================================================================== */
(() => {
  "use strict";
  const $ = (s, c = document) => c.querySelector(s);
  const $$ = (s, c = document) => [...c.querySelectorAll(s)];
  const reduce = matchMedia("(prefers-reduced-motion: reduce)").matches;

  /* ---------- WhatsApp ----------
     DRONA's WhatsApp (confirmed 9 Dec 2026), international format, digits only.
     data-whatsapp="Sport" pre-fills the message with that sport. */
  const WHATSAPP_NUMBER = "919870046288";
  $$("[data-whatsapp]").forEach((a) => {
    const sport = a.dataset.whatsapp;
    const text = sport ? `Hi DRONA, I'd like to ask about ${sport}.` : "";
    if (WHATSAPP_NUMBER) {
      a.href = `https://wa.me/${WHATSAPP_NUMBER}${text ? `?text=${encodeURIComponent(text)}` : ""}`;
      a.target = "_blank";
      a.rel = "noopener";
    } else {
      a.addEventListener("click", (e) => {
        e.preventDefault();
        window.Drona?.toast(sport ? `Would open WhatsApp, pre-filled with "${sport}".` : "Would open WhatsApp in a new tab.", { title: "Number TBC" });
      });
    }
  });

  /* ---------- Hero film ----------
     No controls: plays muted on wide screens when motion is allowed;
     otherwise the poster stays. The film is never the mobile LCP. */
  const film = $("[data-hero-film]");
  if (film && film.querySelector("source") && !reduce && matchMedia("(min-width: 768px)").matches) {
    film.preload = "auto";
    film.play().then(() => film.classList.add("is-playing")).catch(() => {});
  }

  /* ---------- Mobile sticky CTA bar ---------- */
  const hero = $(".home-hero, [data-sticky-trigger]");   // bar appears once this has scrolled away
  const bar = $("[data-sticky-cta]");
  if (hero && bar) {
    const links = $$("a", bar);
    new IntersectionObserver(([e]) => {
      const show = !e.isIntersecting;
      bar.classList.toggle("is-visible", show);
      bar.setAttribute("aria-hidden", String(!show));
      links.forEach((l) => (l.tabIndex = show ? 0 : -1));
      document.body.classList.toggle("has-sticky-cta", show);
    }, { rootMargin: "0px 0px -40% 0px" }).observe(hero);
  }

  /* ---------- Horizontal rails: prev/next buttons + progress bar ---------- */
  $$("[data-rail-nav]").forEach((nav) => {
    const rail = $(nav.dataset.railNav);
    if (!rail) return;
    const [prev, next] = $$("button", nav);
    const step = () => (rail.firstElementChild?.getBoundingClientRect().width || 300) + parseFloat(getComputedStyle(rail).columnGap || 0);
    const sync = () => {
      const max = rail.scrollWidth - rail.clientWidth;
      prev.disabled = rail.scrollLeft <= 2;
      next.disabled = rail.scrollLeft >= max - 2;
    };
    prev.addEventListener("click", () => rail.scrollBy({ left: -step(), behavior: reduce ? "auto" : "smooth" }));
    next.addEventListener("click", () => rail.scrollBy({ left: step(), behavior: reduce ? "auto" : "smooth" }));
    rail.addEventListener("scroll", sync, { passive: true });
    addEventListener("resize", sync);
    sync();
  });
  $$("[data-rail-progress]").forEach((bar) => {
    const rail = $(bar.dataset.railProgress);
    if (!rail) return;
    const sync = () => {
      const max = Math.max(1, rail.scrollWidth - rail.clientWidth);
      bar.style.setProperty("--thumb", Math.min(1, rail.clientWidth / rail.scrollWidth).toFixed(3));
      bar.style.setProperty("--pos", (rail.scrollLeft / max).toFixed(3));
    };
    rail.addEventListener("scroll", sync, { passive: true });
    addEventListener("resize", sync);
    sync();
  });

  /* ---------- Footer sign-up (prototype: not connected) ---------- */
  const form = $("[data-signup]");
  if (form) form.addEventListener("submit", (e) => {
    e.preventDefault();
    const input = $("input[type=email]", form);
    const field = input.closest(".field");
    const ok = input.value && input.checkValidity();
    field.classList.toggle("field--error", !ok);
    if (!ok) { input.focus(); return; }
    window.Drona?.toast("Sign-up isn't connected yet (prototype).", { type: "success", title: "Looks good" });
    form.reset();
  });
})();
