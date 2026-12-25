/* DRONA: the actions worth counting in Google Analytics 4 (see inc/analytics.php).
   whatsapp_click · generate_lead (contact form sent) · contact_click (phone, email)
   coach_view (coach popup) · package_select (Gudauri stay). No personal details are sent. */
(() => {
  "use strict";
  const send = (name, params) => { if (typeof window.gtag === "function") window.gtag("event", name, params); };

  document.addEventListener("click", (e) => {
    const a = e.target.closest?.("a[href]");
    if (!a) return;
    if (/^https:\/\/wa\.me\/\d/.test(a.href)) {
      send("whatsapp_click", { topic: a.dataset.whatsapp || "general", intent: a.dataset.waIntent || "ask" });
    } else if (/^(tel|mailto):/.test(a.href)) {
      send("contact_click", { method: a.href.startsWith("tel:") ? "phone" : "email" });
    }
    const coach = a.matches("a.coach, a.crew__card, a.hero-sport--coach") && new URL(a.href).pathname.split("/").filter(Boolean).pop();
    if (coach) send("coach_view", { coach });
  }, true);

  document.addEventListener("change", (e) => {
    const r = e.target;
    if (r.matches?.("input[type=radio][data-tier]")) send("package_select", { package: `${r.dataset.tier} / ${r.dataset.coaching}` });
  });

  document.addEventListener("drona:lead", (e) => send("generate_lead", { topic: e.detail?.topic || "" }));
})();
