/* ============================================================
   ZEYTİN EGE — admin.js (vanilla)
   Veri localStorage'da tutulur (fallback) veya sunucuya gönderilir.
   ============================================================ */
(function () {
  "use strict";

  var data = window.__ADMIN_DATA__ || { categories: [], promoBanner: {} };
  var MODE = window.__ADMIN_MODE__ || "local";
  var LS_KEY = "zeytin-site-data";

  // localStorage modunda veriyi ziyaretçi sayfalarıyla paylaş
  function persist() {
    if (MODE === "local") {
      try { localStorage.setItem(LS_KEY, JSON.stringify(data)); } catch (e) { /* */ }
    }
  }

  function api(action, body) {
    return fetch("/admin/?action=" + action, {
      method: "POST",
      headers: { "Content-Type": "application/json" },
      body: JSON.stringify(body || {})
    }).then(function (r) { return r.json(); });
  }

  function uid() {
    return Math.random().toString(36).slice(2, 9) + Date.now().toString(36);
  }

  /* ---------- Görsel sıkıştırma (max 900px, JPEG .8) ---------- */
  function compressImage(file) {
    return new Promise(function (resolve, reject) {
      var url = URL.createObjectURL(file);
      var img = new Image();
      img.onload = function () {
        URL.revokeObjectURL(url);
        var scale = Math.min(1, 900 / Math.max(img.width, img.height));
        var canvas = document.createElement("canvas");
        canvas.width = Math.round(img.width * scale);
        canvas.height = Math.round(img.height * scale);
        var ctx = canvas.getContext("2d");
        if (!ctx) { reject(new Error("canvas")); return; }
        ctx.fillStyle = "#fff";
        ctx.fillRect(0, 0, canvas.width, canvas.height);
        ctx.drawImage(img, 0, 0, canvas.width, canvas.height);
        resolve(canvas.toDataURL("image/jpeg", 0.8));
      };
      img.onerror = function () { URL.revokeObjectURL(url); reject(new Error("img")); };
      img.src = url;
    });
  }

  // DB modunda sunucuya yükle, local modda base64 döndür
  function uploadImage(file) {
    return compressImage(file).then(function (b64) {
      if (MODE === "db") {
        return api("upload", { file: b64 }).then(function (r) {
          if (r.ok) return r.path;
          throw new Error(r.error || "upload");
        });
      }
      return b64;
    });
  }

  /* ---------- İletişim bilgileri ---------- */
  function collectInfo() {
    data.phone = document.getElementById("aPhone").value;
    data.mapsQuery = document.getElementById("aMaps").value;
    data.address = document.getElementById("aAddress").value;
    data.hoursWeekdays = document.getElementById("aHoursW").value;
    data.hoursSunday = document.getElementById("aHoursS").value;
    data.promoBanner = {
      text: document.getElementById("aPromoText").value,
      enabled: document.getElementById("aPromoOn").checked
    };
  }

  // Tüm ayarları (iletişim + menü) tek seferde kaydet
  window.saveAll = function () {
    collectInfo();
    persist();
    if (MODE === "db") {
      api("save", data).then(function (r) {
        showMsg("saveAllMsg", r.ok ? "Tüm ayarlar kaydedildi ✓" : "Hata: " + (r.error || ""), r.ok);
      });
    } else {
      showMsg("saveAllMsg", "Tüm ayarlar kaydedildi ✓ (localStorage)", true);
    }
  };

  window.saveInfo = function () {
    collectInfo();
    persist();
    if (MODE === "db") {
      api("save", data).then(function (r) {
        showMsg("saveAllMsg", r.ok ? "Kaydedildi ✓" : "Hata: " + (r.error || ""), r.ok);
      });
    } else {
      showMsg("saveAllMsg", "Kaydedildi ✓ (localStorage)", true);
    }
  };

  /* ---------- Menü editörü ---------- */
  function fileButton(onPick) {
    var wrap = document.createElement("span");
    wrap.className = "admin-upload-btn";
    wrap.textContent = "Fotoğraf Seç";
    var input = document.createElement("input");
    input.type = "file";
    input.accept = "image/*";
    input.style.display = "none";
    input.addEventListener("change", function () {
      var f = input.files && input.files[0];
      if (!f) return;
      uploadImage(f).then(onPick).catch(function () { alert("Görsel yüklenemedi."); });
      input.value = "";
    });
    wrap.appendChild(input);
    wrap.addEventListener("click", function () { input.click(); });
    return wrap;
  }

  window.renderMenu = function () {
    var el = document.getElementById("menuEditor");
    if (!el) return;
    el.innerHTML = "";

    data.categories.forEach(function (cat) {
      var box = document.createElement("div");
      box.className = "admin-cat";

      var head = document.createElement("div");
      head.className = "admin-cat-head";
      head.innerHTML =
        '<input class="admin-input" data-f="title" placeholder="Kategori adı" value="' + esc(cat.title) + '">' +
        '<input class="admin-input" data-f="titleEn" placeholder="İngilizce" value="' + esc(cat.titleEn || "") + '">' +
        '<input class="admin-input" data-f="titleDe" placeholder="Almanca" value="' + esc(cat.titleDe || "") + '">';
      head.querySelectorAll("input").forEach(function (inp) {
        inp.addEventListener("input", function () { cat[inp.getAttribute("data-f")] = inp.value; persist(); });
      });
      head.appendChild(fileButton(function (path) {
        cat.image = path;
        persist();
        renderMenu();
      }));
      if (cat.image && cat.image.indexOf("data:") === 0) {
        var thumb = document.createElement("img");
        thumb.className = "admin-thumb";
        thumb.src = cat.image;
        head.appendChild(thumb);
      }

      var delCat = document.createElement("button");
      delCat.className = "admin-remove";
      delCat.textContent = "×";
      delCat.title = "Kategoriyi sil";
      delCat.addEventListener("click", function () {
        data.categories = data.categories.filter(function (c) { return c.id !== cat.id; });
        persist();
        renderMenu();
      });
      head.appendChild(delCat);

      var addItem = document.createElement("button");
      addItem.className = "admin-btn admin-btn--sm";
      addItem.textContent = "+ Ürün";
      addItem.style.marginLeft = "auto";
      addItem.addEventListener("click", function () {
        cat.items.push({ id: uid(), name: "", nameEn: "", nameDe: "", desc: "", price: "", image: "" });
        persist();
        renderMenu();
      });
      head.appendChild(addItem);

      box.appendChild(head);

      cat.items.forEach(function (item) {
        var row = document.createElement("div");
        row.className = "admin-item";
        row.innerHTML =
          '<input class="admin-input" data-f="name" placeholder="Ürün" value="' + esc(item.name) + '">' +
          '<input class="admin-input" data-f="nameEn" placeholder="EN" value="' + esc(item.nameEn || "") + '">' +
          '<input class="admin-input" data-f="nameDe" placeholder="DE" value="' + esc(item.nameDe || "") + '">' +
          '<input class="admin-input" data-f="price" placeholder="Fiyat (₺)" value="' + esc(item.price || "") + '">';
        row.querySelectorAll("input").forEach(function (inp) {
          inp.addEventListener("input", function () { item[inp.getAttribute("data-f")] = inp.value; persist(); });
        });
        if (item.image && item.image.indexOf("data:") === 0) {
          var t = document.createElement("img");
          t.className = "admin-thumb";
          t.src = item.image;
          row.appendChild(t);
        }
        row.appendChild(fileButton(function (path) {
          item.image = path;
          persist();
          renderMenu();
        }));
        var del = document.createElement("button");
        del.className = "admin-remove";
        del.textContent = "×";
        del.addEventListener("click", function () {
          cat.items = cat.items.filter(function (it) { return it.id !== item.id; });
          persist();
          renderMenu();
        });
        row.appendChild(del);
        box.appendChild(row);
      });

      el.appendChild(box);
    });
  };

  window.addCategory = function () {
    var title = document.getElementById("ncTitle").value.trim();
    if (!title) { alert("Kategori adı girin."); return; }
    var img = document.getElementById("ncImage").value.trim();
    data.categories.push({
      id: uid(),
      title: title,
      titleEn: "",
      titleDe: "",
      kicker: "",
      image: img || "",
      items: []
    });
    persist();
    renderMenu();
    document.getElementById("ncTitle").value = "";
    document.getElementById("ncImage").value = "";
  };

  /* ---------- Yedekleme ---------- */
  window.backupData = function () {
    var blob = new Blob([JSON.stringify(data, null, 2)], { type: "application/json" });
    var a = document.createElement("a");
    a.href = URL.createObjectURL(blob);
    a.download = "zeytin-ege-yedek-" + new Date().toISOString().slice(0, 10) + ".json";
    a.click();
    URL.revokeObjectURL(a.href);
    showMsg("bkMsg", "Yedek indirildi ✓", true);
  };

  var restoreFile = document.getElementById("restoreFile");
  if (restoreFile) {
    restoreFile.addEventListener("change", function () {
      var f = restoreFile.files && restoreFile.files[0];
      if (!f) return;
      var reader = new FileReader();
      reader.onload = function () {
        try {
          var parsed = JSON.parse(reader.result);
          if (!parsed.categories || !Array.isArray(parsed.categories)) throw new Error("bad");
          data = parsed;
          persist();
          if (MODE === "db") api("save", data).then(function (r) {
            showMsg("bkMsg", r.ok ? "Geri yüklendi ✓" : "Hata", r.ok);
          });
          renderMenu();
          showMsg("bkMsg", "Geri yüklendi ✓", true);
        } catch (e) {
          showMsg("bkMsg", "Geçersiz yedek dosyası", false);
        }
      };
      reader.readAsText(f);
      restoreFile.value = "";
    });
  }

  /* ---------- Şifre ---------- */
  window.changePassword = function () {
    var cur = document.getElementById("pwCur").value;
    var n1 = document.getElementById("pwNew").value;
    var n2 = document.getElementById("pwNew2").value;
    if (n1.length < 4) { showMsg("pwMsg", "Yeni şifre en az 4 karakter olmalı.", false); return; }
    if (n1 !== n2) { showMsg("pwMsg", "Yeni şifreler eşleşmiyor.", false); return; }
    api("change-password", { currentPassword: cur, newPassword: n1 }).then(function (r) {
      if (r.ok) {
        showMsg("pwMsg", "Şifre güncellendi ✓", true);
        document.getElementById("pwCur").value = "";
        document.getElementById("pwNew").value = "";
        document.getElementById("pwNew2").value = "";
      } else {
        showMsg("pwMsg", r.error || "Mevcut şifre hatalı.", false);
      }
    });
  };

  function showMsg(id, text, ok) {
    var el = document.getElementById(id);
    if (!el) return;
    el.textContent = text;
    el.className = "admin-msg " + (ok ? "ok" : "err");
  }

  function esc(s) {
    var div = document.createElement("div");
    div.textContent = String(s == null ? "" : s);
    return div.innerHTML;
  }

  renderMenu();
})();
