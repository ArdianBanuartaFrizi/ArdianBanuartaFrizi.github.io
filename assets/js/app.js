/* ==========================================================================
   Portofolio UI/UX — Interactive Controller + Auto-Reader web_porto.php
   ========================================================================== */

(function () {
  "use strict";

  const root = document.documentElement;
  const body = document.body;
  const header = document.querySelector(".site-header");
  const progressBar = document.querySelector(".scroll-progress");
  const backToTopBtn = document.querySelector(".back-to-top");
  const toastEl = document.getElementById("toast");
  const themeMeta = document.querySelector('meta[name="theme-color"]');

  let toastTimer = null;
  let lastFocusedEl = null;

  /* ---------- HTML Escaping Helper ---------- */
  function esc(val) {
    return String(val ?? "")
      .replace(/&/g, "&amp;")
      .replace(/</g, "&lt;")
      .replace(/>/g, "&gt;")
      .replace(/"/g, "&quot;")
      .replace(/'/g, "&#039;");
  }

  /* ---------- Client-Side PHP Variable Reader (untuk Live Server / HTTP) ---------- */
  function tokenizePhp(src) {
    const tokens = [];
    let i = 0;
    const n = src.length;

    while (i < n) {
      const ch = src[i];
      if (/\s/.test(ch)) {
        i++;
        continue;
      }
      if (src.startsWith("//", i) || ch === "#") {
        const end = src.indexOf("\n", i);
        i = end === -1 ? n : end + 1;
        continue;
      }
      if (src.startsWith("/*", i)) {
        const end = src.indexOf("*/", i + 2);
        if (end === -1) throw new Error("Unclosed comment");
        i = end + 2;
        continue;
      }
      if (ch === "'" || ch === '"') {
        const quote = ch;
        i++;
        let buf = "";
        while (i < n) {
          const c = src[i];
          if (c === "\\" && i + 1 < n) {
            const nxt = src[i + 1];
            if (quote === "'" && (nxt === "'" || nxt === "\\")) {
              buf += nxt;
            } else if (quote === '"') {
              const map = { n: "\n", r: "\r", t: "\t", '"': '"', "\\": "\\", $: "$" };
              buf += map[nxt] ?? "\\" + nxt;
            } else {
              buf += "\\" + nxt;
            }
            i += 2;
            continue;
          }
          if (c === quote) {
            i++;
            break;
          }
          buf += c;
          i++;
        }
        tokens.push(["STR", buf]);
        continue;
      }
      if (src.startsWith("=>", i)) {
        tokens.push(["ARROW", "=>"]);
        i += 2;
        continue;
      }
      if ("[](),;={}.".includes(ch)) {
        tokens.push([ch, ch]);
        i++;
        continue;
      }
      if (/[0-9]/.test(ch) || (ch === "-" && i + 1 < n && /[0-9]/.test(src[i + 1]))) {
        let j = i + 1;
        let hasDot = false;
        while (j < n && (/[0-9]/.test(src[j]) || (src[j] === "." && !hasDot))) {
          if (src[j] === ".") hasDot = true;
          j++;
        }
        tokens.push(["NUM", src.slice(i, j)]);
        i = j;
        continue;
      }
      if (ch === "$") {
        let j = i + 1;
        while (j < n && /[a-zA-Z0-9_]/.test(src[j])) j++;
        tokens.push(["VAR", src.slice(i + 1, j)]);
        i = j;
        continue;
      }
      if (/[a-zA-Z_]/.test(ch)) {
        let j = i + 1;
        while (j < n && /[a-zA-Z0-9_]/.test(src[j])) j++;
        tokens.push(["ID", src.slice(i, j)]);
        i = j;
        continue;
      }
      i++;
    }
    return tokens;
  }

  function parsePhpAssignments(tokens) {
    let pos = 0;
    const peek = (off = 0) => tokens[pos + off] || null;
    const consume = (exp) => {
      const tok = peek();
      if (!tok || (exp && tok[0] !== exp)) {
        throw new Error(`Unexpected token: expected ${exp}, got ${tok ? tok[1] : "EOF"}`);
      }
      pos++;
      return tok;
    };

    function parseArray(openTok, closeTok) {
      consume(openTok);
      const items = [];
      let isAssoc = false;

      while (true) {
        const tok = peek();
        if (!tok) throw new Error("Unclosed array");
        if (tok[0] === closeTok) {
          consume(closeTok);
          break;
        }
        const first = parseValue();
        if (peek() && peek()[0] === "ARROW") {
          isAssoc = true;
          consume("ARROW");
          const second = parseValue();
          items.push([first, second]);
        } else {
          items.push([null, first]);
        }
        if (peek() && peek()[0] === ",") {
          consume(",");
        } else if (peek() && peek()[0] === closeTok) {
          continue;
        } else {
          throw new Error("Missing comma in PHP array");
        }
      }

      if (isAssoc) {
        const obj = {};
        let idx = 0;
        for (const [k, v] of items) {
          obj[k === null ? String(idx++) : String(k)] = v;
        }
        return obj;
      }
      return items.map(([, v]) => v);
    }

    function parsePrimary() {
      const tok = peek();
      if (!tok) throw new Error("Empty value");
      const [kind, val] = tok;
      if (kind === "STR") {
        pos++;
        return val;
      }
      if (kind === "NUM") {
        pos++;
        return val.includes(".") ? parseFloat(val) : parseInt(val, 10);
      }
      if (kind === "ID") {
        const low = val.toLowerCase();
        if (low === "true") { pos++; return true; }
        if (low === "false") { pos++; return false; }
        if (low === "null") { pos++; return null; }
        if (val === "date" && peek(1)?.[0] === "(") {
          consume("ID");
          consume("(");
          const fmt = peek()?.[0] === "STR" ? consume("STR")[1] : "Y";
          consume(")");
          const now = new Date();
          return fmt === "Y" ? String(now.getFullYear()) : now.toISOString().slice(0, 10);
        }
        if (val === "array" && peek(1)?.[0] === "(") {
          consume("ID");
          return parseArray("(", ")");
        }
        throw new Error(`Unsupported PHP expression: ${val}`);
      }
      if (kind === "[") return parseArray("[", "]");
      throw new Error(`Unexpected token: ${val}`);
    }

    function parseValue() {
      let val = parsePrimary();
      while (peek()?.[0] === ".") {
        consume(".");
        val = `${val}${parsePrimary()}`;
      }
      return val;
    }

    const vars = {};
    let braceDepth = 0;
    while (peek()) {
      const tok = peek();
      if (tok[0] === "{") { braceDepth++; pos++; continue; }
      if (tok[0] === "}") { braceDepth = Math.max(0, braceDepth - 1); pos++; continue; }
      if (braceDepth === 0 && tok[0] === "ID" && tok[1] === "function") {
        pos++;
        while (peek() && peek()[0] !== "{") pos++;
        continue;
      }
      if (braceDepth === 0 && tok[0] === "VAR" && peek(1)?.[0] === "=") {
        const name = consume("VAR")[1];
        consume("=");
        vars[name] = parseValue();
        if (peek()?.[0] === ";") consume(";");
      } else {
        pos++;
      }
    }
    return vars;
  }

  function extractPhpIcons(headerPhp) {
    const icons = {};
    const re = /case\s+'([a-zA-Z0-9_-]+)'\s*:\s*return\s+'([^']+)';/g;
    let m;
    while ((m = re.exec(headerPhp)) !== null) {
      icons[m[1]] = m[2];
    }
    return icons;
  }

  function renderPhpDataToDom(data, icons) {
    const {
      profile, stats, educations, organizations,
      skill_categories, skills, project_categories, projects,
      design_categories, designs, socials, nav_items
    } = data;

    if (!profile || !stats || !educations || !organizations || !skills || !projects || !designs || !socials) {
      return;
    }

    const iconHtml = (name) =>
      icons[name] ||
      '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/></svg>';

    // Head metadata, title, & favicon
    document.title = `${profile.name} — Portofolio UI/UX`;
    const metaDesc = document.querySelector('meta[name="description"]');
    if (metaDesc) {
      metaDesc.setAttribute(
        "content",
        `Portofolio pribadi ${profile.name} — ${profile.role}. Menampilkan riwayat pendidikan, pengalaman organisasi, skill, projek, desain, dan sosial media.`
      );
    }
    const favicon = document.querySelector('link[rel="icon"]');
    if (favicon && profile.initials) {
      const initTxt = encodeURIComponent(String(profile.initials));
      favicon.href = `data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 64 64'%3E%3Crect width='64' height='64' rx='16' fill='%23111827'/%3E%3Ctext x='50%25' y='54%25' text-anchor='middle' dominant-baseline='middle' font-family='Arial,sans-serif' font-weight='700' font-size='26' fill='%23ffffff'%3E${initTxt}%3C/text%3E%3C/svg%3E`;
    }

    // Navbar brand & mobile drawer brand
    document.querySelectorAll(".brand").forEach((brandEl, idx) => {
      const mark = brandEl.querySelector(".brand-mark");
      if (mark) mark.textContent = profile.initials;
      if (idx === 0) {
        brandEl.setAttribute("aria-label", `Kembali ke beranda ${profile.name}`);
        const spans = brandEl.querySelectorAll("span");
        if (spans[1]) spans[1].textContent = profile.name;
      }
    });

    if (Array.isArray(nav_items)) {
      const navLinks = document.querySelector(".nav-links");
      if (navLinks) {
        navLinks.innerHTML = nav_items
          .map((item, i) => `<a href="#${esc(item.id)}" class="nav-link${i === 0 ? " active" : ""}">${esc(item.label)}</a>`)
          .join("");
      }
      const mobileNav = document.querySelector(".mobile-nav-list");
      if (mobileNav) {
        mobileNav.innerHTML = nav_items
          .map(
            (item) =>
              `<a href="#${esc(item.id)}" class="mobile-nav-link"><span>${esc(item.label)}</span>` +
              '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m9 18 6-6-6-6"/></svg></a>'
          )
          .join("");
      }
    }

    const drawerFooter = document.querySelector(".mobile-drawer-footer");
    if (drawerFooter) {
      drawerFooter.innerHTML = `<strong>${esc(profile.name)}</strong><br>${esc(profile.location)}`;
    }

    // 1. Hero section
    const badgeSpan = document.querySelector(".status-badge span:last-child");
    if (badgeSpan) badgeSpan.textContent = profile.availability;
    const greetingEl = document.querySelector(".hero-greeting");
    if (greetingEl) greetingEl.textContent = profile.greeting;
    const nameEl = document.querySelector(".hero-name");
    if (nameEl) nameEl.textContent = profile.name;
    const roleEl = document.querySelector(".hero-role");
    if (roleEl) roleEl.textContent = profile.role;
    const bioEl = document.querySelector(".hero-bio");
    if (bioEl) bioEl.textContent = profile.bio;

    const heroSocials = document.querySelector(".hero-socials");
    if (heroSocials) {
      heroSocials.innerHTML = socials
        .slice(0, 4)
        .map(
          (s) =>
            `<a href="${esc(s.url)}" target="_blank" rel="noopener noreferrer" class="social-pill" aria-label="${esc(s.platform)}">` +
            `${iconHtml(s.icon)}<span>${esc(s.platform)}</span></a>`
        )
        .join("");
    }

    const topStatVal = document.querySelector(".hero-stat-card--top .stat-value");
    const topStatLbl = document.querySelector(".hero-stat-card--top .stat-label");
    if (topStatVal && profile.floating_top) topStatVal.textContent = profile.floating_top.value;
    if (topStatLbl && profile.floating_top) topStatLbl.textContent = profile.floating_top.label;

    const botStatVal = document.querySelector(".hero-stat-card--bottom .stat-value");
    const botStatLbl = document.querySelector(".hero-stat-card--bottom .stat-label");
    if (botStatVal && profile.floating_bot) botStatVal.textContent = profile.floating_bot.value;
    if (botStatLbl && profile.floating_bot) botStatLbl.textContent = profile.floating_bot.label;

    const portraitImg = document.querySelector(".portrait-frame img");
    if (portraitImg) {
      portraitImg.src = profile.photo;
      portraitImg.alt = profile.photo_alt || `Foto profil ${profile.name}`;
    }

    const overviewStrip = document.querySelector(".overview-strip");
    if (overviewStrip) {
      overviewStrip.innerHTML = stats
        .map(
          (st) =>
            `<div class="overview-card"><div class="overview-num">${esc(st.value)}</div>` +
            `<div class="overview-desc">${esc(st.label)}</div></div>`
        )
        .join("");
    }

    // 2. Pendidikan
    const timelineEl = document.querySelector("#pendidikan .timeline");
    if (timelineEl) {
      timelineEl.innerHTML = educations
        .map(
          (ed) =>
            `<article class="timeline-item reveal"><span class="timeline-dot" aria-hidden="true"></span>` +
            `<div class="edu-card"><div class="edu-top"><div>` +
            `<h3 class="edu-school">${esc(ed.school)}</h3>` +
            `<p class="edu-degree">${esc(ed.degree)}</p>` +
            `</div><span class="edu-period">${esc(ed.period)}</span></div>` +
            `<p class="edu-desc">${esc(ed.description)}</p>` +
            `<div class="edu-meta"><span>📍 ${esc(ed.location)}</span><span>★ ${esc(ed.highlight)}</span></div></div></article>`
        )
        .join("");
    }

    // 3. Organisasi
    const orgGrid = document.querySelector("#organisasi .org-grid");
    if (orgGrid) {
      orgGrid.innerHTML = organizations
        .map(
          (org) =>
            `<article class="org-card reveal"><div class="org-header">` +
            `<div class="org-badge-icon" aria-hidden="true">${esc(org.code)}</div>` +
            `<span class="org-period">${esc(org.period)}</span></div>` +
            `<div><h3 class="org-role">${esc(org.role)}</h3><p class="org-name">${esc(org.name)}</p></div>` +
            `<ul class="org-points">${(org.points || []).map((pt) => `<li>${esc(pt)}</li>`).join("")}</ul>` +
            `<div class="org-tags">${(org.tags || []).map((t) => `<span class="tag">${esc(t)}</span>`).join("")}</div></article>`
        )
        .join("");
    }

    // 4. Skill
    if (skill_categories) {
      const skillFilter = document.getElementById("skills-filter");
      if (skillFilter) {
        skillFilter.innerHTML = Object.entries(skill_categories)
          .map(
            ([k, lbl]) =>
              `<button type="button" class="filter-btn${k === "all" ? " active" : ""}" data-filter="${esc(k)}" aria-pressed="${k === "all" ? "true" : "false"}">${esc(lbl)}</button>`
          )
          .join("");
      }
    }
    const skillsGrid = document.querySelector("#skill .skills-grid");
    if (skillsGrid) {
      skillsGrid.innerHTML = skills
        .map((s) => {
          const lvl = parseInt(s.level, 10) || 0;
          return (
            `<article class="skill-card reveal" data-category="${esc(s.category)}"><div class="skill-top">` +
            `<div class="skill-identity"><div class="skill-icon" aria-hidden="true">${esc(s.code)}</div>` +
            `<div><h3 class="skill-name">${esc(s.name)}</h3><span class="skill-cat">${esc(s.catLabel)}</span></div></div>` +
            `<span class="skill-percent">${lvl}%</span></div>` +
            `<div class="skill-track" role="progressbar" aria-valuenow="${lvl}" aria-valuemin="0" aria-valuemax="100" aria-label="Tingkat keahlian ${esc(s.name)}">` +
            `<div class="skill-fill" data-level="${lvl}"></div></div>` +
            `<p class="skill-desc">${esc(s.desc)}</p></article>`
          );
        })
        .join("");
    }

    // 5. Projek
    if (project_categories) {
      const projFilter = document.getElementById("projects-filter");
      if (projFilter) {
        projFilter.innerHTML = Object.entries(project_categories)
          .map(
            ([k, lbl]) =>
              `<button type="button" class="filter-btn${k === "all" ? " active" : ""}" data-filter="${esc(k)}" aria-pressed="${k === "all" ? "true" : "false"}">${esc(lbl)}</button>`
          )
          .join("");
      }
    }
    const projectsGrid = document.querySelector("#projek .projects-grid");
    if (projectsGrid) {
      projectsGrid.innerHTML = projects
        .map(
          (p) =>
            `<article class="project-card reveal" data-category="${esc(p.category)}"><div class="project-thumb">` +
            `<img src="${esc(p.image)}" alt="Tampilan projek ${esc(p.title)}" loading="lazy" decoding="async">` +
            `<span class="project-cat-badge">${esc(p.categoryLabel)}</span></div>` +
            `<div class="project-body"><div class="project-title-row"><h3 class="project-title">${esc(p.title)}</h3>` +
            `<span class="project-year">${esc(p.year)}</span></div>` +
            `<p class="project-summary">${esc(p.summary)}</p>` +
            `<div class="project-tech">${(p.tech || []).map((t) => `<span class="tag">${esc(t)}</span>`).join("")}</div>` +
            `<div class="project-footer"><button type="button" class="card-link-btn" data-project-json="${esc(JSON.stringify(p))}">` +
            `<span>Detail Studi Kasus</span><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 5l7 7-7 7"/></svg></button></div></div></article>`
        )
        .join("");
    }

    // 6. Desain
    if (design_categories) {
      const desFilter = document.getElementById("designs-filter");
      if (desFilter) {
        desFilter.innerHTML = Object.entries(design_categories)
          .map(
            ([k, lbl]) =>
              `<button type="button" class="filter-btn${k === "all" ? " active" : ""}" data-filter="${esc(k)}" aria-pressed="${k === "all" ? "true" : "false"}">${esc(lbl)}</button>`
          )
          .join("");
      }
    }
    const designGrid = document.querySelector("#desain .design-grid");
    if (designGrid) {
      designGrid.innerHTML = designs
        .map(
          (d) =>
            `<button type="button" class="design-card reveal" data-category="${esc(d.category)}" data-design-json="${esc(JSON.stringify(d))}" aria-label="Lihat detail desain ${esc(d.title)}">` +
            `<div class="design-media"><img src="${esc(d.image)}" alt="Desain ${esc(d.title)}" loading="lazy" decoding="async">` +
            `<span class="design-zoom-hint" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="7"/><path d="m21 21-4.3-4.3M11 8v6M8 11h6"/></svg><span>Perbesar</span></span></div>` +
            `<div class="design-info"><div class="design-meta"><span>${esc(d.categoryLabel)}</span><span>${esc(d.year)}</span></div>` +
            `<h3 class="design-title">${esc(d.title)}</h3><p class="design-tools">${esc(d.tools)}</p></div></button>`
        )
        .join("");
    }

    // 7. Sosial Media & Email & Footer
    const socialGrid = document.querySelector("#kontak .social-grid");
    if (socialGrid) {
      socialGrid.innerHTML = socials
        .map(
          (s) =>
            `<a href="${esc(s.url)}" target="_blank" rel="noopener noreferrer" class="social-card">` +
            `<div class="social-card-icon" aria-hidden="true">${iconHtml(s.icon)}</div>` +
            `<div class="social-card-body"><div class="social-card-platform">${esc(s.platform)}</div>` +
            `<div class="social-card-handle">${esc(s.handle)}</div></div>` +
            `<svg class="social-card-arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 17 17 7M7 7h10v10"/></svg></a>`
        )
        .join("");
    }

    const emailValueEl = document.querySelector(".email-copy-value");
    if (emailValueEl) emailValueEl.textContent = profile.email;
    const copyEmailBtn = document.getElementById("copy-email-btn");
    if (copyEmailBtn) copyEmailBtn.setAttribute("data-email", profile.email);
    const contactForm = document.getElementById("contact-form");
    if (contactForm) contactForm.setAttribute("data-email", profile.email);

    const footerCopy = document.querySelector(".footer-inner div:first-child");
    if (footerCopy) {
      footerCopy.innerHTML = `© ${esc(profile.year)} <strong>${esc(profile.name)}</strong>. Dibuat dengan fokus UI/UX responsif.`;
    }
  }

  async function trySyncFromPhp() {
    if (!window.location.protocol.startsWith("http")) return;
    try {
      const controller = new AbortController();
      const timer = setTimeout(() => controller.abort(), 1500);
      const res = await fetch("web_porto.php", { cache: "no-store", signal: controller.signal });
      clearTimeout(timer);
      if (!res.ok) return;

      const text = await res.text();
      if (!text.trimStart().startsWith("<?php")) return;

      const m = text.match(/<\?php([\s\S]*?)\?>\s*<!DOCTYPE/) || text.match(/<\?php([\s\S]*?)\?>/);
      if (!m) return;

      const headerPhp = m[1];
      const vars = parsePhpAssignments(tokenizePhp(headerPhp));
      const icons = extractPhpIcons(headerPhp);
      renderPhpDataToDom(vars, icons);
    } catch (_) {
      /* Jika file:// atau server tidak mengembalikan PHP mentah, pakai HTML fallback */
    }
  }

  /* ---------- Toast Notification ---------- */
  function showToast(message) {
    if (!toastEl) return;
    toastEl.textContent = message;
    toastEl.classList.add("show");
    clearTimeout(toastTimer);
    toastTimer = setTimeout(() => {
      toastEl.classList.remove("show");
    }, 2800);
  }

  /* ---------- Theme Toggle (Light / Dark) ---------- */
  function applyTheme(theme) {
    root.setAttribute("data-theme", theme);
    if (themeMeta) {
      themeMeta.setAttribute("content", theme === "dark" ? "#0c0e12" : "#f8f7f4");
    }
    try {
      localStorage.setItem("portfolio-theme", theme);
    } catch (_) {
      /* ignore storage restrictions */
    }
  }

  function initTheme() {
    let stored = null;
    try {
      stored = localStorage.getItem("portfolio-theme");
    } catch (_) {
      stored = null;
    }
    if (stored === "dark" || stored === "light") {
      applyTheme(stored);
    } else if (window.matchMedia && window.matchMedia("(prefers-color-scheme: dark)").matches) {
      applyTheme("dark");
    } else {
      applyTheme("light");
    }

    document.querySelectorAll(".theme-toggle").forEach((btn) => {
      btn.addEventListener("click", () => {
        const next = root.getAttribute("data-theme") === "dark" ? "light" : "dark";
        applyTheme(next);
        showToast(next === "dark" ? "Mode gelap diaktifkan" : "Mode terang diaktifkan");
      });
    });
  }

  /* ---------- Mobile Drawer Navigation ---------- */
  function initMobileDrawer() {
    const openBtn = document.getElementById("mobile-menu-open");
    const closeBtn = document.getElementById("mobile-menu-close");
    const drawer = document.getElementById("mobile-drawer");
    const backdrop = document.getElementById("mobile-drawer-backdrop");
    if (!openBtn || !drawer || !backdrop) return;

    function openDrawer() {
      drawer.classList.add("open");
      backdrop.classList.add("open");
      drawer.setAttribute("aria-hidden", "false");
      openBtn.setAttribute("aria-expanded", "true");
      body.classList.add("modal-open");
    }

    function closeDrawer() {
      drawer.classList.remove("open");
      backdrop.classList.remove("open");
      drawer.setAttribute("aria-hidden", "true");
      openBtn.setAttribute("aria-expanded", "false");
      body.classList.remove("modal-open");
    }

    openBtn.addEventListener("click", openDrawer);
    if (closeBtn) closeBtn.addEventListener("click", closeDrawer);
    backdrop.addEventListener("click", closeDrawer);

    drawer.querySelectorAll("a").forEach((link) => {
      link.addEventListener("click", closeDrawer);
    });

    document.addEventListener("keydown", (e) => {
      if (e.key === "Escape" && drawer.classList.contains("open")) {
        closeDrawer();
      }
    });
  }

  /* ---------- Scroll UI (Header, Progress Bar, Scrollspy, Back-to-top) ---------- */
  function initScrollUI() {
    const sections = Array.from(document.querySelectorAll("main section[id]"));
    const navLinks = Array.from(document.querySelectorAll(".nav-link, .mobile-nav-link"));

    function onScroll() {
      const scrollY = window.scrollY || window.pageYOffset;
      const docHeight = document.documentElement.scrollHeight - window.innerHeight;
      const progress = docHeight > 0 ? Math.min(100, Math.max(0, (scrollY / docHeight) * 100)) : 0;

      if (progressBar) {
        progressBar.style.width = `${progress}%`;
      }
      if (header) {
        header.classList.toggle("scrolled", scrollY > 18);
      }
      if (backToTopBtn) {
        backToTopBtn.classList.toggle("visible", scrollY > 420);
      }

      let activeId = sections.length ? sections[0].id : "";
      const marker = scrollY + 140;
      for (const section of sections) {
        if (section.offsetTop <= marker) {
          activeId = section.id;
        }
      }
      navLinks.forEach((link) => {
        const href = link.getAttribute("href") || "";
        link.classList.toggle("active", href === `#${activeId}`);
      });
    }

    window.addEventListener("scroll", onScroll, { passive: true });
    onScroll();

    if (backToTopBtn) {
      backToTopBtn.addEventListener("click", () => {
        window.scrollTo({ top: 0, behavior: "smooth" });
      });
    }
  }

  /* ---------- Scroll Reveal & Animated Skill Bars ---------- */
  function initRevealAnimations() {
    const reveals = document.querySelectorAll(".reveal");
    const skillFills = document.querySelectorAll(".skill-fill");

    if (!("IntersectionObserver" in window)) {
      reveals.forEach((el) => el.classList.add("is-visible"));
      skillFills.forEach((bar) => {
        bar.style.width = `${bar.getAttribute("data-level") || 0}%`;
      });
      return;
    }

    const revealObserver = new IntersectionObserver(
      (entries) => {
        entries.forEach((entry) => {
          if (entry.isIntersecting) {
            entry.target.classList.add("is-visible");
            revealObserver.unobserve(entry.target);
          }
        });
      },
      { threshold: 0.12, rootMargin: "0px 0px -30px 0px" }
    );

    reveals.forEach((el) => revealObserver.observe(el));

    const skillObserver = new IntersectionObserver(
      (entries) => {
        entries.forEach((entry) => {
          if (entry.isIntersecting) {
            const bar = entry.target;
            bar.style.width = `${bar.getAttribute("data-level") || 0}%`;
            skillObserver.unobserve(bar);
          }
        });
      },
      { threshold: 0.2 }
    );

    skillFills.forEach((bar) => skillObserver.observe(bar));
  }

  /* ---------- Generic Filter Bars ---------- */
  function initFilterBar(barSelector, itemSelector) {
    const bar = document.querySelector(barSelector);
    if (!bar) return;
    const buttons = bar.querySelectorAll(".filter-btn");
    const items = document.querySelectorAll(itemSelector);

    buttons.forEach((btn) => {
      btn.addEventListener("click", () => {
        const filter = btn.getAttribute("data-filter") || "all";

        buttons.forEach((b) => {
          const isActive = b === btn;
          b.classList.toggle("active", isActive);
          b.setAttribute("aria-pressed", String(isActive));
        });

        items.forEach((item) => {
          const cat = item.getAttribute("data-category") || "";
          const show = filter === "all" || cat === filter;
          item.classList.toggle("is-hidden", !show);
          if (show) {
            item.classList.add("is-visible");
            const fill = item.querySelector(".skill-fill");
            if (fill) {
              fill.style.width = `${fill.getAttribute("data-level") || 0}%`;
            }
          }
        });
      });
    });
  }

  /* ---------- Project & Design Detail Modal ---------- */
  function initModal() {
    const overlay = document.getElementById("detail-modal");
    const closeBtn = document.getElementById("modal-close-btn");
    const mediaWrap = document.getElementById("modal-media-wrap");
    const mediaImg = document.getElementById("modal-img");
    const badgesWrap = document.getElementById("modal-badges");
    const titleEl = document.getElementById("modal-title");
    const descEl = document.getElementById("modal-desc");
    const detailsGrid = document.getElementById("modal-details-grid");
    const actionsWrap = document.getElementById("modal-actions");
    if (!overlay || !titleEl) return;

    function createDetailItem(label, value) {
      const box = document.createElement("div");
      const lbl = document.createElement("div");
      lbl.className = "modal-detail-label";
      lbl.textContent = label;
      const val = document.createElement("div");
      val.className = "modal-detail-value";
      val.textContent = value;
      box.append(lbl, val);
      return box;
    }

    function openModal(trigger, data, type) {
      lastFocusedEl = trigger;
      mediaWrap.classList.toggle("modal-media--design", type === "design");
      mediaImg.src = data.image || "";
      mediaImg.alt = data.title || "";
      titleEl.textContent = data.title || "";
      descEl.textContent = type === "project" ? data.fullDesc || data.summary || "" : data.desc || "";

      badgesWrap.innerHTML = "";
      const catBadge = document.createElement("span");
      catBadge.className = "edu-period";
      catBadge.textContent = data.categoryLabel || data.category || "";
      badgesWrap.appendChild(catBadge);

      if (data.year) {
        const yearBadge = document.createElement("span");
        yearBadge.className = "tag mono";
        yearBadge.textContent = data.year;
        badgesWrap.appendChild(yearBadge);
      }

      detailsGrid.innerHTML = "";
      if (type === "project") {
        if (data.role) detailsGrid.appendChild(createDetailItem("Peran", data.role));
        if (data.tech && data.tech.length) {
          detailsGrid.appendChild(createDetailItem("Teknologi", data.tech.join(", ")));
        }
        if (data.challenge) detailsGrid.appendChild(createDetailItem("Tantangan", data.challenge));
        if (data.result) detailsGrid.appendChild(createDetailItem("Hasil", data.result));
      } else {
        if (data.client) detailsGrid.appendChild(createDetailItem("Klien / Konteks", data.client));
        if (data.tools) detailsGrid.appendChild(createDetailItem("Tools Desain", data.tools));
        if (data.deliverables) detailsGrid.appendChild(createDetailItem("Output", data.deliverables));
        if (data.year) detailsGrid.appendChild(createDetailItem("Tahun", data.year));
      }

      actionsWrap.innerHTML = "";
      if (type === "project") {
        if (data.demoUrl && data.demoUrl !== "#") {
          const demoBtn = document.createElement("a");
          demoBtn.className = "btn btn-primary btn-sm";
          demoBtn.href = data.demoUrl;
          demoBtn.target = "_blank";
          demoBtn.rel = "noopener noreferrer";
          demoBtn.textContent = "Lihat Demo";
          actionsWrap.appendChild(demoBtn);
        }
        if (data.repoUrl && data.repoUrl !== "#") {
          const repoBtn = document.createElement("a");
          repoBtn.className = "btn btn-secondary btn-sm";
          repoBtn.href = data.repoUrl;
          repoBtn.target = "_blank";
          repoBtn.rel = "noopener noreferrer";
          repoBtn.textContent = "Source Code";
          actionsWrap.appendChild(repoBtn);
        }
      } else if (data.behanceUrl && data.behanceUrl !== "#") {
        const viewBtn = document.createElement("a");
        viewBtn.className = "btn btn-primary btn-sm";
        viewBtn.href = data.behanceUrl;
        viewBtn.target = "_blank";
        viewBtn.rel = "noopener noreferrer";
        viewBtn.textContent = "Lihat Studi Kasus";
        actionsWrap.appendChild(viewBtn);
      }

      const closeAction = document.createElement("button");
      closeAction.type = "button";
      closeAction.className = "btn btn-secondary btn-sm";
      closeAction.textContent = "Tutup";
      closeAction.addEventListener("click", closeModal);
      actionsWrap.appendChild(closeAction);

      overlay.classList.add("open");
      overlay.setAttribute("aria-hidden", "false");
      body.classList.add("modal-open");
      if (closeBtn) closeBtn.focus();
    }

    function closeModal() {
      overlay.classList.remove("open");
      overlay.setAttribute("aria-hidden", "true");
      body.classList.remove("modal-open");
      if (lastFocusedEl && typeof lastFocusedEl.focus === "function") {
        lastFocusedEl.focus();
      }
    }

    document.querySelectorAll("[data-project-json]").forEach((btn) => {
      btn.addEventListener("click", () => {
        try {
          const data = JSON.parse(btn.getAttribute("data-project-json"));
          openModal(btn, data, "project");
        } catch (_) {
          showToast("Gagal membuka detail projek");
        }
      });
    });

    document.querySelectorAll("[data-design-json]").forEach((btn) => {
      btn.addEventListener("click", () => {
        try {
          const data = JSON.parse(btn.getAttribute("data-design-json"));
          openModal(btn, data, "design");
        } catch (_) {
          showToast("Gagal membuka pratinjau desain");
        }
      });
    });

    if (closeBtn) closeBtn.addEventListener("click", closeModal);
    overlay.addEventListener("click", (e) => {
      if (e.target === overlay) closeModal();
    });
    document.addEventListener("keydown", (e) => {
      if (e.key === "Escape" && overlay.classList.contains("open")) {
        closeModal();
      }
    });
  }

  /* ---------- Copy Email Button ---------- */
  function initCopyEmail() {
    const copyBtn = document.getElementById("copy-email-btn");
    if (!copyBtn) return;

    copyBtn.addEventListener("click", async () => {
      const email = copyBtn.getAttribute("data-email") || "";
      if (!email) return;

      try {
        if (navigator.clipboard && navigator.clipboard.writeText) {
          await navigator.clipboard.writeText(email);
        } else {
          const input = document.createElement("input");
          input.value = email;
          document.body.appendChild(input);
          input.select();
          document.execCommand("copy");
          input.remove();
        }
        showToast("Email disalin ke clipboard!");
      } catch (_) {
        showToast("Tidak dapat menyalin otomatis. Email: " + email);
      }
    });
  }

  /* ---------- Contact Form (Validation + Mailto Draft) ---------- */
  function initContactForm() {
    const form = document.getElementById("contact-form");
    if (!form) return;

    form.addEventListener("submit", (e) => {
      e.preventDefault();
      const targetEmail = form.getAttribute("data-email") || "hello@example.com";
      const name = (form.querySelector("#sender-name")?.value || "").trim();
      const email = (form.querySelector("#sender-email")?.value || "").trim();
      const message = (form.querySelector("#sender-message")?.value || "").trim();

      if (!name || !email || !message) {
        showToast("Mohon lengkapi semua kolom pesan.");
        return;
      }

      const subject = encodeURIComponent(`Halo dari ${name} — Portofolio`);
      const bodyText = encodeURIComponent(`Nama: ${name}\nEmail: ${email}\n\nPesan:\n${message}`);
      window.location.href = `mailto:${targetEmail}?subject=${subject}&body=${bodyText}`;
      showToast("Membuka aplikasi email Anda...");
      form.reset();
    });
  }

  /* ---------- Boot ---------- */
  document.addEventListener("DOMContentLoaded", async () => {
    await trySyncFromPhp();
    initTheme();
    initMobileDrawer();
    initScrollUI();
    initRevealAnimations();
    initFilterBar("#skills-filter", ".skill-card");
    initFilterBar("#projects-filter", ".project-card");
    initFilterBar("#designs-filter", ".design-card");
    initModal();
    initCopyEmail();
    initContactForm();
  });
})();
