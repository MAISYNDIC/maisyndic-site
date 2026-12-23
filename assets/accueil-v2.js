/* Visite de l'espace copropriétaire : une situation à la fois sur ordinateur, à faire glisser sur téléphone. */
(function () {
  var racine = document.querySelector("[data-v2-espace]");
  if (!racine) return;
  var onglets = [].slice.call(racine.querySelectorAll("[role=tab]"));
  var pans = [].slice.call(racine.querySelectorAll(".v2-pan"));
  var large = window.matchMedia("(min-width: 1001px)");
  racine.classList.add("est-prete");
  function choisir(n, focus) {
    onglets.forEach(function (o, i) {
      o.setAttribute("aria-selected", i === n ? "true" : "false");
      o.tabIndex = i === n ? 0 : -1;
      pans[i].classList.toggle("est-actif", i === n);
    });
    if (focus) onglets[n].focus();
  }
  function roles() {
    pans.forEach(function (p, i) {
      if (large.matches) { p.setAttribute("role", "tabpanel"); p.setAttribute("aria-labelledby", onglets[i].id); }
      else { p.removeAttribute("role"); p.removeAttribute("aria-labelledby"); }
    });
  }
  onglets.forEach(function (o, i) {
    o.addEventListener("click", function () { choisir(i); });
    o.addEventListener("keydown", function (e) {
      var d = { ArrowDown: 1, ArrowRight: 1, ArrowUp: -1, ArrowLeft: -1 }[e.key];
      var n = e.key === "Home" ? 0 : e.key === "End" ? onglets.length - 1 : d ? (i + d + onglets.length) % onglets.length : -1;
      if (n < 0) return;
      e.preventDefault();
      choisir(n, true);
    });
  });
  large.addEventListener("change", roles);
  roles();
})();

/* Prix moyen pour un seul logement : le total de l'immeuble (minimum compris) divisé par le nombre de logements. */
(function () {
  var calc = document.querySelector("[data-calc]"), sortie = document.querySelector("[data-v2-lot]");
  if (!calc || !sortie) return;
  var langue = { fr: "fr-FR", de: "de-LU", en: "en-GB", pt: "pt-PT" }[document.documentElement.lang.slice(0, 2)] || "fr-FR"; /* comme site.js */
  function maj() {
    var lots = Math.min(200, Math.max(2, parseInt(calc.querySelector("#calc-lots").value, 10) || 2));
    var f = calc.querySelector("input[name='calc-plan']:checked");
    if (!f) return;
    var t = JSON.parse(f.getAttribute("data-tiers") || "[]").filter(function (x) { return x[0] === null || lots <= x[0]; })[0];
    if (!t) return;
    var total = Math.max(t[1] * lots, parseFloat(f.getAttribute("data-min")) || 0);
    sortie.textContent = new Intl.NumberFormat(langue, { style: "currency", currency: "EUR" }).format(total / lots);
  }
  calc.addEventListener("calc:update", maj);
  maj();
})();
