// Products page catalogue: show one card's products (IP phones, PBX, ...) with brand tabs.
// The address keeps the view, so it can be shared: /products#ip-phones/yealink, #all, #all/yeastar.
(function () {
  "use strict";

  var section = document.getElementById("catalogue");
  if (!section) return;

  var cards = Array.prototype.slice.call(section.querySelectorAll("[data-catalogue] .sw-card"));
  var chips = Array.prototype.slice.call(section.querySelectorAll(".sw-chip[data-show]"));
  var tabs = Array.prototype.slice.call(section.querySelectorAll(".sw-tab[data-brand]"));
  var title = section.querySelector("[data-cat-title]");
  var count = section.querySelector("[data-cat-count]");
  var empty = section.querySelector("[data-catalogue-empty]");

  var names = { all: "All products" };
  chips.forEach(function (c) {
    if (c.dataset.show !== "all") names[c.dataset.show] = c.textContent.trim();
  });

  function parse(hash) {
    var parts = (hash || "").replace(/^#/, "").split("/");
    if (!names[parts[0]]) return null; // another anchor on the page (#brands, #cta ...)
    return { cat: parts[0], brand: parts[1] || "" };
  }

  function inCat(card, cat) {
    return cat === "all" || (" " + card.dataset.cards + " ").indexOf(" " + cat + " ") !== -1;
  }

  function apply(view) {
    section.hidden = !view; // the list stays hidden until a card or "Show all" is chosen
    if (!view) return;
    var shown = 0;
    cards.forEach(function (card) {
      var ok = inCat(card, view.cat) && (!view.brand || card.dataset.brand === view.brand);
      card.hidden = !ok;
      if (ok) shown++;
    });

    // Brand tabs: count per brand inside this card; hide brands with nothing here
    tabs.forEach(function (tab) {
      var b = tab.dataset.brand;
      var n = cards.filter(function (c) { return inCat(c, view.cat) && (!b || c.dataset.brand === b); }).length;
      var badge = tab.querySelector("[data-brand-count]");
      if (badge) badge.textContent = "(" + n + ")";
      tab.hidden = b !== "" && n === 0;
      tab.setAttribute("aria-selected", b === view.brand ? "true" : "false");
    });

    chips.forEach(function (c) {
      c.setAttribute("aria-current", c.dataset.show === view.cat ? "true" : "false");
    });

    title.textContent = names[view.cat] + (view.brand ? " · " + tabLabel(view.brand) : "");
    count.textContent = "(" + shown + ")";
    empty.hidden = shown !== 0;
  }

  function tabLabel(brand) {
    var t = tabs.filter(function (x) { return x.dataset.brand === brand; })[0];
    return t ? t.firstChild.textContent.trim() : brand;
  }

  function go(view, scroll) {
    var hash = "#" + view.cat + (view.brand ? "/" + view.brand : "");
    if (location.hash !== hash) history.pushState(null, "", hash);
    apply(view);
    if (scroll) section.scrollIntoView({ behavior: "smooth", block: "start" });
  }

  // Any link with data-show (cards, chips, hero button, brand logos)
  document.addEventListener("click", function (e) {
    var link = e.target.closest("[data-show]");
    if (link) {
      e.preventDefault();
      go({ cat: link.dataset.show, brand: link.dataset.showBrand || "" }, !section.contains(link));
      return;
    }
    var tab = e.target.closest(".sw-tab[data-brand]");
    if (tab && section.contains(tab)) {
      var current = parse(location.hash) || { cat: "all", brand: "" };
      go({ cat: current.cat, brand: tab.dataset.brand }, false);
    }
  });

  window.addEventListener("popstate", function () {
    apply(parse(location.hash));
  });

  var start = parse(location.hash);
  apply(start);
  if (start) section.scrollIntoView({ block: "start" });
})();
