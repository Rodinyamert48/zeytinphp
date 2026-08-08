/* ============================================================
   ZEYTİN EGE — main.js (vanilla)
   Veri katmanı: localStorage override → PHP varsayılan veri
   ============================================================ */
(function () {
  "use strict";

  /* ---------- Veri katmanı ---------- */
  var LS_KEY = "zeytin-site-data";
  var rawData = window.__SITE_DATA__ || { categories: [] };
  var localData = null;

  try {
    var saved = localStorage.getItem(LS_KEY);
    if (saved) {
      var parsed = JSON.parse(saved);
      if (parsed && Array.isArray(parsed.categories)) localData = parsed;
    }
  } catch (e) { /* yoksay */ }

  var data = localData || rawData;

  // localStorage modunda admin değişikliği bu sayfaya da yansır
  window.addEventListener("storage", function (e) {
    if (e.key === LS_KEY && e.newValue) {
      try {
        var p = JSON.parse(e.newValue);
        if (p && Array.isArray(p.categories)) {
          data = p;
          if (typeof window.initMenu === "function") window.initMenu();
          if (typeof window.initInfo === "function") window.initInfo();
        }
      } catch (err) { /* yoksay */ }
    }
  });

  var lang = window.__LANG__ || "tr";
  var T = window.__T__ || {};

  function t(key) { return T[key] || key; }

  /* ---------- Dil geçişi (dinamik UI metinleri) ---------- */
  document.querySelectorAll("[data-i18n]").forEach(function (el) {
    el.textContent = t(el.getAttribute("data-i18n"));
  });
  document.querySelectorAll("[data-i18n-ph]").forEach(function (el) {
    el.placeholder = t(el.getAttribute("data-i18n-ph"));
  });

  /* ---------- Navbar mobil menü ---------- */
  var burger = document.getElementById("navbarBurger");
  var mobile = document.getElementById("navbarMobile");
  if (burger && mobile) {
    burger.addEventListener("click", function () {
      mobile.classList.toggle("open");
    });
  }

  /* ---------- Scroll reveal ---------- */
  var revealEls = document.querySelectorAll(".reveal");
  if ("IntersectionObserver" in window) {
    var io = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        if (entry.isIntersecting) {
          entry.target.classList.add("is-visible");
          io.unobserve(entry.target);
        }
      });
    }, { threshold: 0.12 });
    revealEls.forEach(function (el) { io.observe(el); });
  } else {
    revealEls.forEach(function (el) { el.classList.add("is-visible"); });
  }

  /* ---------- Yardımcılar ---------- */
  function displayName(item) {
    if (lang === "en" && item.nameEn) return item.nameEn;
    if (lang === "de" && item.nameDe) return item.nameDe;
    return item.name;
  }
  function displayTitle(cat) {
    if (lang === "en" && cat.titleEn) return cat.titleEn;
    if (lang === "de" && cat.titleDe) return cat.titleDe;
    return cat.title;
  }
  function formatPrice(p) {
    p = (p || "").trim();
    if (!p) return "";
    if (/[₺TL€$]/.test(p)) return p;
    var n = parseFloat(p.replace(",", "."));
    if (!isNaN(n)) return p + " ₺";
    return p;
  }
  function displayDesc(item) {
    if (lang === "en" && item.descEn) return item.descEn;
    if (lang === "de" && item.descDe) return item.descDe;
    return item.desc || "";
  }
  function waNumber(phone) {
    var d = String(phone || "").replace(/\D/g, "");
    if (!d) return "905073752008";
    if (d[0] === "0") return "90" + d.slice(1);
    if (d.indexOf("90") === 0) return d;
    return "90" + d;
  }

  /* ---------- MENÜ SAYFASI ---------- */
  window.initMenu = function () {
    var tabsEl = document.getElementById("menuTabs");
    var contentEl = document.getElementById("menuContent");
    var searchEl = document.getElementById("menuSearch");
    if (!tabsEl || !contentEl) return;

    var cats = data.categories || [];
    var active = null;
    var hash = (location.hash || "").replace("#", "");
    if (hash && cats.some(function (c) { return c.id === hash; })) active = hash;
    if (!active && cats.length) active = cats[0].id;

    function renderTabs() {
      tabsEl.innerHTML = "";
      cats.forEach(function (cat) {
        var b = document.createElement("button");
        b.className = "menu-tab" + (cat.id === active ? " is-active" : "");
        b.textContent = displayTitle(cat);
        b.addEventListener("click", function () {
          active = cat.id;
          history.replaceState(null, "", "#" + cat.id);
          renderTabs();
          renderCategory(cat);
        });
        tabsEl.appendChild(b);
      });
    }

    function renderCategory(cat) {
      if (!contentEl) return;
      var head = document.createElement("div");
      head.className = "menu-cat-head";
      head.innerHTML =
        '<img class="menu-cat-thumb" src="' + (cat.image || "/foto/izgara.jpg") + '" alt="">' +
        '<div><p class="menu-cat-kicker">' + (cat.kicker || "") + '</p>' +
        '<h2 class="menu-cat-title">' + escapeHtml(displayTitle(cat)) + "</h2>" +
        '<p class="menu-cat-count">' + cat.items.length + " " + t("menu_page_count") + "</p></div>";

      var grid = document.createElement("div");
      grid.className = "menu-items";
      (cat.items || []).forEach(function (item) {
        var row = document.createElement("div");
        row.className = "menu-item";
        var thumb = item.image
          ? '<img class="menu-item__thumb" src="' + escapeHtml(item.image) + '" alt="">'
          : "";
        var desc = displayDesc(item);
        var descHtml = desc
          ? '<span class="menu-item__desc">' + escapeHtml(desc) + "</span>"
          : "";
        var price = formatPrice(item.price);
        var priceHtml = price ? '<span class="menu-item__price">' + escapeHtml(price) + "</span>" : "";
        row.innerHTML =
          '<span class="menu-item__name">' + escapeHtml(displayName(item)) + "</span>" +
          thumb +
          '<span class="menu-item__dots"></span>' +
          priceHtml +
          descHtml;
        grid.appendChild(row);
      });

      contentEl.innerHTML = "";
      contentEl.appendChild(head);
      contentEl.appendChild(grid);
    }

    function renderSearch(q) {
      if (!contentEl) return;
      var matches = [];
      cats.forEach(function (cat) {
        (cat.items || []).forEach(function (item) {
          var hay = (displayName(item) + " " + item.name).toLocaleLowerCase("tr");
          if (hay.indexOf(q) !== -1) matches.push({ cat: cat, item: item });
        });
      });

      contentEl.innerHTML = "";
      var head = document.createElement("div");
      head.className = "menu-cat-head";
      head.innerHTML =
        "<div><h2 class=\"menu-results-title\">\"" + escapeHtml(q) + "\" " + t("menu_results") + "</h2>" +
        '<p class="menu-results-count">' + matches.length + " " + t("menu_page_count") + "</p></div>";
      contentEl.appendChild(head);

      if (!matches.length) {
        var empty = document.createElement("div");
        empty.className = "menu-empty";
        empty.innerHTML = "<p>" + t("menu_no_results") + "</p>";
        contentEl.appendChild(empty);
        return;
      }

      var grid = document.createElement("div");
      grid.className = "menu-items";
      matches.forEach(function (m) {
        var row = document.createElement("div");
        row.className = "menu-item";
        var price = formatPrice(m.item.price);
        row.innerHTML =
          '<span class="menu-item__name">' + escapeHtml(displayName(m.item)) + "</span>" +
          '<span class="menu-item__dots"></span>' +
          (price ? '<span class="menu-item__price">' + escapeHtml(price) + "</span>" : "");
        grid.appendChild(row);
      });
      contentEl.appendChild(grid);
    }

    if (searchEl) {
      searchEl.addEventListener("input", function () {
        var q = searchEl.value.trim().toLocaleLowerCase("tr");
        if (q) {
          renderSearch(q);
        } else {
          renderTabs();
          var cur = cats.find(function (c) { return c.id === active; }) || cats[0];
          if (cur) renderCategory(cur);
        }
      });
    }

    renderTabs();
    var cur = cats.find(function (c) { return c.id === active; }) || cats[0];
    if (cur) renderCategory(cur);
  };

  function escapeHtml(s) {
    var div = document.createElement("div");
    div.textContent = String(s == null ? "" : s);
    return div.innerHTML;
  }

  /* ---------- WHATSAPP FORM ---------- */
  var waForm = document.getElementById("waForm");
  if (waForm) {
    waForm.addEventListener("submit", function (e) {
      e.preventDefault();
      var err = document.getElementById("waError");
      var name = document.getElementById("waName").value.trim();
      var date = document.getElementById("waDate").value;
      var time = document.getElementById("waTime").value;
      var guests = document.getElementById("waGuests").value;
      var note = document.getElementById("waNote").value.trim();

      if (!name || !date || !time) {
        err.textContent = t("contact_wa_error");
        err.hidden = false;
        return;
      }
      err.hidden = true;

      var lines = [
        t("contact_wa_msg"),
        "",
        t("contact_wa_f_name") + ": " + name,
        t("contact_wa_f_date") + ": " + date,
        t("contact_wa_f_time") + ": " + time,
        t("contact_wa_f_guests") + ": " + guests
      ];
      if (note) lines.push(t("contact_wa_f_note") + ": " + note);

      var url = "https://wa.me/" + waNumber(data.phone) + "?text=" + encodeURIComponent(lines.join("\n"));
      window.open(url, "_blank");
      waForm.reset();
      document.getElementById("waGuests").value = "2";
    });
  }

  /* ---------- Kilit / Yönetici modal ---------- */
  var adminModal = document.getElementById("adminModal");
  if (adminModal) {
    document.querySelectorAll("[data-close-modal]").forEach(function (el) {
      el.addEventListener("click", function () { adminModal.hidden = true; });
    });
    var lockForm = document.getElementById("adminLockForm");
    var lockError = document.getElementById("adminLockError");
    var lockBtn = document.getElementById("adminLockBtn");
    if (lockForm) {
      lockForm.addEventListener("submit", function (e) {
        e.preventDefault();
        var pass = document.getElementById("adminLockPass").value;
        lockError.hidden = true;
        lockBtn.disabled = true;
        lockBtn.textContent = t("admin_checking");

        fetch("/admin/?action=login", {
          method: "POST",
          headers: { "Content-Type": "application/x-www-form-urlencoded" },
          body: "password=" + encodeURIComponent(pass)
        }).then(function (res) {
          if (res.redirected || res.ok) {
            window.location.href = "/admin/";
          } else {
            throw new Error("no");
          }
        }).catch(function () {
          lockBtn.disabled = false;
          lockBtn.textContent = t("admin_login");
          lockError.textContent = t("admin_wrong");
          lockError.hidden = false;
        });
      });
    }
  }

  /* ---------- KVKK Çerez banner ---------- */
  var cookieBanner = document.getElementById("cookieBanner");
  if (cookieBanner) {
    var consent = false;
    try { consent = localStorage.getItem("zeytin-cookie-consent") === "accepted"; } catch (e) { /* */ }
    if (!consent) cookieBanner.hidden = false;

    document.getElementById("cookieAccept").addEventListener("click", function () {
      try { localStorage.setItem("zeytin-cookie-consent", "accepted"); } catch (e) { /* */ }
      cookieBanner.hidden = true;
    });
  }

  /* ---------- PWA ---------- */
  if ("serviceWorker" in navigator) {
    window.addEventListener("load", function () {
      navigator.serviceWorker.register("/sw.js").catch(function () { /* opsiyonel */ });
    });
  }

  window.initMenu();
})();
