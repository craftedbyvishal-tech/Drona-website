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
})();
