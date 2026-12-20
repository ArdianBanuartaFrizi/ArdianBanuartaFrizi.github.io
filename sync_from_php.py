"""
Sinkronisasi otomatis dari web_porto.php -> index.html.

Semua variabel data berada di web_porto.php sebagai satu-satunya sumber data:
  - Jalankan tanpa argumen           : sinkronkan sekali (update_html.bat)
  - Jalankan dengan --watch          : pantau perubahan web_porto.php otomatis
  - Jalankan dengan --serve          : pantau otomatis + jalankan preview web lokal
"""

from __future__ import annotations

import argparse
import datetime
import functools
import html
import http.server
import json
import re
import socketserver
import sys
import threading
import time
import webbrowser
from pathlib import Path

BASE_DIR = Path(__file__).resolve().parent
PHP_FILE = BASE_DIR / "web_porto.php"
HTML_FILE = BASE_DIR / "index.html"


class PhpParseError(Exception):
    pass


def tokenize_php(src: str) -> list[tuple[str, str]]:
    tokens: list[tuple[str, str]] = []
    i = 0
    n = len(src)

    while i < n:
        ch = src[i]

        if ch.isspace():
            i += 1
            continue

        if src.startswith("//", i) or ch == "#":
            end = src.find("\n", i)
            i = n if end == -1 else end + 1
            continue

        if src.startswith("/*", i):
            end = src.find("*/", i + 2)
            if end == -1:
                raise PhpParseError("Komentar blok /* ... */ tidak ditutup.")
            i = end + 2
            continue

        if ch in ("'", '"'):
            quote = ch
            i += 1
            buf: list[str] = []
            while i < n:
                c = src[i]
                if c == "\\" and i + 1 < n:
                    nxt = src[i + 1]
                    if quote == "'" and nxt in ("'", "\\"):
                        buf.append(nxt)
                    elif quote == '"':
                        escapes = {"n": "\n", "r": "\r", "t": "\t", '"': '"', "\\": "\\", "$": "$"}
                        buf.append(escapes.get(nxt, "\\" + nxt))
                    else:
                        buf.append("\\" + nxt)
                    i += 2
                    continue
                if c == quote:
                    i += 1
                    break
                buf.append(c)
                i += 1
            else:
                raise PhpParseError(f"String dengan tanda kutip {quote} belum ditutup.")
            tokens.append(("STR", "".join(buf)))
            continue

        if src.startswith("=>", i):
            tokens.append(("ARROW", "=>"))
            i += 2
            continue

        if ch in "[](),;={}.":
            tokens.append((ch, ch))
            i += 1
            continue

        if ch.isdigit() or (ch == "-" and i + 1 < n and src[i + 1].isdigit()):
            j = i + 1
            has_dot = False
            while j < n and (src[j].isdigit() or (src[j] == "." and not has_dot)):
                if src[j] == ".":
                    has_dot = True
                j += 1
            tokens.append(("NUM", src[i:j]))
            i = j
            continue

        if ch == "$":
            j = i + 1
            while j < n and (src[j].isalnum() or src[j] == "_"):
                j += 1
            tokens.append(("VAR", src[i + 1 : j]))
            i = j
            continue

        if ch.isalpha() or ch == "_":
            j = i + 1
            while j < n and (src[j].isalnum() or src[j] == "_"):
                j += 1
            tokens.append(("ID", src[i:j]))
            i = j
            continue

        i += 1

    return tokens


class PhpArrayParser:
    def __init__(self, tokens: list[tuple[str, str]]):
        self.tokens = tokens
        self.pos = 0

    def peek(self, offset: int = 0) -> tuple[str, str] | None:
        idx = self.pos + offset
        if 0 <= idx < len(self.tokens):
            return self.tokens[idx]
        return None

    def consume(self, expected: str | None = None) -> tuple[str, str]:
        tok = self.peek()
        if tok is None:
            raise PhpParseError(f"Akhir kode tak terduga (diharapkan {expected}).")
        if expected is not None and tok[0] != expected:
            raise PhpParseError(f"Sintaks tidak sesuai: ditemukan '{tok[1]}', diharapkan '{expected}'.")
        self.pos += 1
        return tok

    def parse_assignments(self) -> dict[str, object]:
        result: dict[str, object] = {}
        brace_depth = 0
        while self.peek() is not None:
            tok = self.peek()
            if tok[0] == "{":
                brace_depth += 1
                self.pos += 1
                continue
            if tok[0] == "}":
                brace_depth = max(0, brace_depth - 1)
                self.pos += 1
                continue
            if brace_depth == 0 and tok[0] == "ID" and tok[1] == "function":
                self.pos += 1
                while self.peek() is not None and self.peek()[0] != "{":
                    self.pos += 1
                continue
            if brace_depth == 0 and tok[0] == "VAR" and self.peek(1) and self.peek(1)[0] == "=":
                var_name = self.consume("VAR")[1]
                self.consume("=")
                value = self.parse_value()
                if self.peek() and self.peek()[0] == ";":
                    self.consume(";")
                result[var_name] = value
            else:
                self.pos += 1
        return result

    def parse_value(self):
        val = self.parse_primary()
        while self.peek() and self.peek()[0] == ".":
            self.consume(".")
            nxt = self.parse_primary()
            val = f"{val}{nxt}"
        return val

    def parse_primary(self):
        tok = self.peek()
        if tok is None:
            raise PhpParseError("Nilai variabel kosong.")

        kind, val = tok
        if kind == "STR":
            self.pos += 1
            return val
        if kind == "NUM":
            self.pos += 1
            return float(val) if "." in val else int(val)
        if kind == "ID":
            if val.lower() == "true":
                self.pos += 1
                return True
            if val.lower() == "false":
                self.pos += 1
                return False
            if val.lower() == "null":
                self.pos += 1
                return None
            if val == "date" and self.peek(1) and self.peek(1)[0] == "(":
                self.consume("ID")
                self.consume("(")
                fmt = self.consume("STR")[1] if self.peek() and self.peek()[0] == "STR" else "Y"
                self.consume(")")
                if fmt == "Y":
                    return str(datetime.date.today().year)
                return datetime.date.today().strftime("%Y-%m-%d")
            if val == "array" and self.peek(1) and self.peek(1)[0] == "(":
                self.consume("ID")
                return self.parse_array("(", ")")
            raise PhpParseError(f"Ekspresi PHP tidak dikenali: '{val}'.")
        if kind == "[":
            return self.parse_array("[", "]")
        raise PhpParseError(f"Token tidak dikenali: '{val}'.")

    def parse_array(self, open_tok: str, close_tok: str):
        self.consume(open_tok)
        items: list[tuple[object | None, object]] = []
        is_assoc = False

        while True:
            tok = self.peek()
            if tok is None:
                raise PhpParseError(f"Array '{open_tok}...{close_tok}' belum ditutup.")
            if tok[0] == close_tok:
                self.consume(close_tok)
                break

            first = self.parse_value()
            if self.peek() and self.peek()[0] == "ARROW":
                is_assoc = True
                self.consume("ARROW")
                second = self.parse_value()
                items.append((first, second))
            else:
                items.append((None, first))

            if self.peek() and self.peek()[0] == ",":
                self.consume(",")
            elif self.peek() and self.peek()[0] == close_tok:
                continue
            else:
                nxt = self.peek()
                got = nxt[1] if nxt else "EOF"
                raise PhpParseError(f"Mungkin lupa tanda koma (,) sebelum '{got}'.")

        if is_assoc:
            out_dict: dict[str, object] = {}
            idx = 0
            for k, v in items:
                if k is None:
                    out_dict[str(idx)] = v
                    idx += 1
                else:
                    out_dict[str(k)] = v
            return out_dict
        return [v for _, v in items]


def e(value: object) -> str:
    return html.escape(str(value), quote=True)


def json_attr(data: object) -> str:
    return html.escape(json.dumps(data, ensure_ascii=False, separators=(",", ":")), quote=True)


def extract_icons(header_php: str) -> dict[str, str]:
    return dict(re.findall(r"case\s+'([a-zA-Z0-9_-]+)'\s*:\s*return\s+'([^']+)';", header_php))


def build_html(data: dict[str, object], icons: dict[str, str]) -> str:
    def render_icon(name: str) -> str:
        return icons.get(
            name,
            '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" '
            'stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/></svg>',
        )

    profile = data["profile"]
    stats = data["stats"]
    educations = data["educations"]
    organizations = data["organizations"]
    skill_categories = data["skill_categories"]
    skills = data["skills"]
    project_categories = data["project_categories"]
    projects = data["projects"]
    design_categories = data["design_categories"]
    designs = data["designs"]
    socials = data["socials"]
    nav_items = data["nav_items"]

    initials_encoded = html.escape(str(profile["initials"]).replace(" ", "+"), quote=True)

    nav_desktop = "\n".join(
        f'          <a href="#{e(item["id"])}" class="nav-link{" active" if i == 0 else ""}">{e(item["label"])}</a>'
        for i, item in enumerate(nav_items)
    )
    nav_mobile = "\n".join(
        f'        <a href="#{e(item["id"])}" class="mobile-nav-link">'
        f'<span>{e(item["label"])}</span>'
        '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" '
        'stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">'
        '<path d="m9 18 6-6-6-6"/></svg></a>'
        for item in nav_items
    )
    hero_socials = "\n".join(
        f'                <a href="{e(s["url"])}" target="_blank" rel="noopener noreferrer" '
        f'class="social-pill" aria-label="{e(s["platform"])}">{render_icon(s["icon"])}'
        f'<span>{e(s["platform"])}</span></a>'
        for s in socials[:4]
    )
    stats_html = "\n".join(
        f'            <div class="overview-card"><div class="overview-num">{e(st["value"])}</div>'
        f'<div class="overview-desc">{e(st["label"])}</div></div>'
        for st in stats
    )
    edu_html = "\n".join(
        f'''            <article class="timeline-item reveal">
              <span class="timeline-dot" aria-hidden="true"></span>
              <div class="edu-card">
                <div class="edu-top">
                  <div>
                    <h3 class="edu-school">{e(ed["school"])}</h3>
                    <p class="edu-degree">{e(ed["degree"])}</p>
                  </div>
                  <span class="edu-period">{e(ed["period"])}</span>
                </div>
                <p class="edu-desc">{e(ed["description"])}</p>
                <div class="edu-meta"><span>📍 {e(ed["location"])}</span><span>★ {e(ed["highlight"])}</span></div>
              </div>
            </article>'''
        for ed in educations
    )
    org_html = "\n".join(
        f'''            <article class="org-card reveal">
              <div class="org-header">
                <div class="org-badge-icon" aria-hidden="true">{e(org["code"])}</div>
                <span class="org-period">{e(org["period"])}</span>
              </div>
              <div>
                <h3 class="org-role">{e(org["role"])}</h3>
                <p class="org-name">{e(org["name"])}</p>
              </div>
              <ul class="org-points">{"".join(f"<li>{e(pt)}</li>" for pt in org["points"])}</ul>
              <div class="org-tags">{"".join(f'<span class="tag">{e(t)}</span>' for t in org["tags"])}</div>
            </article>'''
        for org in organizations
    )
    skill_filters = "\n".join(
        f'            <button type="button" class="filter-btn{" active" if k == "all" else ""}" '
        f'data-filter="{e(k)}" aria-pressed="{"true" if k == "all" else "false"}">{e(v)}</button>'
        for k, v in skill_categories.items()
    )
    skills_html = "\n".join(
        f'''            <article class="skill-card reveal" data-category="{e(s["category"])}">
              <div class="skill-top">
                <div class="skill-identity">
                  <div class="skill-icon" aria-hidden="true">{e(s["code"])}</div>
                  <div>
                    <h3 class="skill-name">{e(s["name"])}</h3>
                    <span class="skill-cat">{e(s["catLabel"])}</span>
                  </div>
                </div>
                <span class="skill-percent">{int(s["level"])}%</span>
              </div>
              <div class="skill-track" role="progressbar" aria-valuenow="{int(s["level"])}" aria-valuemin="0" aria-valuemax="100" aria-label="Tingkat keahlian {e(s["name"])}">
                <div class="skill-fill" data-level="{int(s["level"])}"></div>
              </div>
              <p class="skill-desc">{e(s["desc"])}</p>
            </article>'''
        for s in skills
    )
    proj_filters = "\n".join(
        f'            <button type="button" class="filter-btn{" active" if k == "all" else ""}" '
        f'data-filter="{e(k)}" aria-pressed="{"true" if k == "all" else "false"}">{e(v)}</button>'
        for k, v in project_categories.items()
    )
    proj_html = "\n".join(
        f'''            <article class="project-card reveal" data-category="{e(p["category"])}">
              <div class="project-thumb">
                <img src="{e(p["image"])}" alt="Tampilan projek {e(p["title"])}" loading="lazy" decoding="async">
                <span class="project-cat-badge">{e(p["categoryLabel"])}</span>
              </div>
              <div class="project-body">
                <div class="project-title-row">
                  <h3 class="project-title">{e(p["title"])}</h3>
                  <span class="project-year">{e(p["year"])}</span>
                </div>
                <p class="project-summary">{e(p["summary"])}</p>
                <div class="project-tech">{"".join(f'<span class="tag">{e(t)}</span>' for t in p["tech"])}</div>
                <div class="project-footer">
                  <button type="button" class="card-link-btn" data-project-json="{json_attr(p)}">
                    <span>Detail Studi Kasus</span>
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 5l7 7-7 7"/></svg>
                  </button>
                </div>
              </div>
            </article>'''
        for p in projects
    )
    des_filters = "\n".join(
        f'            <button type="button" class="filter-btn{" active" if k == "all" else ""}" '
        f'data-filter="{e(k)}" aria-pressed="{"true" if k == "all" else "false"}">{e(v)}</button>'
        for k, v in design_categories.items()
    )
    des_html = "\n".join(
        f'''            <button type="button" class="design-card reveal" data-category="{e(d["category"])}" data-design-json="{json_attr(d)}" aria-label="Lihat detail desain {e(d["title"])}">
              <div class="design-media">
                <img src="{e(d["image"])}" alt="Desain {e(d["title"])}" loading="lazy" decoding="async">
                <span class="design-zoom-hint" aria-hidden="true">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="7"/><path d="m21 21-4.3-4.3M11 8v6M8 11h6"/></svg>
                  <span>Perbesar</span>
                </span>
              </div>
              <div class="design-info">
                <div class="design-meta"><span>{e(d["categoryLabel"])}</span><span>{e(d["year"])}</span></div>
                <h3 class="design-title">{e(d["title"])}</h3>
                <p class="design-tools">{e(d["tools"])}</p>
              </div>
            </button>'''
        for d in designs
    )
    social_cards = "\n".join(
        f'''                <a href="{e(s["url"])}" target="_blank" rel="noopener noreferrer" class="social-card">
                  <div class="social-card-icon" aria-hidden="true">{render_icon(s["icon"])}</div>
                  <div class="social-card-body">
                    <div class="social-card-platform">{e(s["platform"])}</div>
                    <div class="social-card-handle">{e(s["handle"])}</div>
                  </div>
                  <svg class="social-card-arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 17 17 7M7 7h10v10"/></svg>
                </a>'''
        for s in socials
    )

    return f'''<!DOCTYPE html>
<html lang="id" data-theme="light">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
  <meta name="description" content="Portofolio pribadi {e(profile["name"])} — {e(profile["role"])}. Menampilkan riwayat pendidikan, pengalaman organisasi, skill, projek, desain, dan sosial media.">
  <meta name="theme-color" content="#f8f7f4">
  <meta name="apple-mobile-web-app-capable" content="yes">
  <meta name="apple-mobile-web-app-status-bar-style" content="default">
  <meta name="format-detection" content="telephone=no">
  <title>{e(profile["name"])} — Portofolio UI/UX</title>
  <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 64 64'%3E%3Crect width='64' height='64' rx='16' fill='%23111827'/%3E%3Ctext x='50%25' y='54%25' text-anchor='middle' dominant-baseline='middle' font-family='Arial,sans-serif' font-weight='700' font-size='26' fill='%23ffffff'%3E{initials_encoded}%3C/text%3E%3C/svg%3E">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
  <a href="#main-content" class="skip-link">Lewati ke konten utama</a>
  <div class="scroll-progress" aria-hidden="true"></div>
  <header class="site-header" id="site-header">
    <div class="container nav-inner">
      <a href="#beranda" class="brand" aria-label="Kembali ke beranda {e(profile["name"])}">
        <span class="brand-mark" aria-hidden="true">{e(profile["initials"])}</span>
        <span>{e(profile["name"])}</span>
      </a>
      <nav class="nav-links" aria-label="Navigasi utama">
{nav_desktop}
      </nav>
      <div class="nav-actions">
        <button type="button" class="icon-btn theme-toggle" aria-label="Ganti mode terang atau gelap" title="Ganti tema">
          <svg class="icon-moon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 12.8A9 9 0 1 1 11.2 3a7 7 0 0 0 9.8 9.8Z"/></svg>
          <svg class="icon-sun" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.93 4.93l1.41 1.41M17.66 17.66l1.41 1.41M2 12h2M20 12h2M4.93 19.07l1.41-1.41M17.66 6.34l1.41-1.41"/></svg>
        </button>
        <button type="button" class="icon-btn mobile-menu-btn" id="mobile-menu-open" aria-label="Buka menu navigasi" aria-controls="mobile-drawer" aria-expanded="false">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M4 7h16M4 12h16M4 17h16"/></svg>
        </button>
      </div>
    </div>
  </header>
  <div class="mobile-drawer-backdrop" id="mobile-drawer-backdrop"></div>
  <aside class="mobile-drawer" id="mobile-drawer" aria-label="Menu navigasi seluler" aria-hidden="true">
    <div class="mobile-drawer-header">
      <div class="brand"><span class="brand-mark">{e(profile["initials"])}</span><span>Menu</span></div>
      <button type="button" class="icon-btn" id="mobile-menu-close" aria-label="Tutup menu">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg>
      </button>
    </div>
    <nav class="mobile-nav-list">
{nav_mobile}
    </nav>
    <div class="mobile-drawer-footer"><strong>{e(profile["name"])}</strong><br>{e(profile["location"])}</div>
  </aside>
  <main id="main-content">
    <section class="hero" id="beranda">
      <div class="container">
        <div class="hero-grid">
          <div class="hero-content">
            <div class="status-badge"><span class="status-dot" aria-hidden="true"></span><span>{e(profile["availability"])}</span></div>
            <div>
              <p class="hero-greeting">{e(profile["greeting"])}</p>
              <h1 class="hero-name">{e(profile["name"])}</h1>
              <p class="hero-role">{e(profile["role"])}</p>
            </div>
            <p class="hero-bio">{e(profile["bio"])}</p>
            <div class="hero-actions">
              <a href="#projek" class="btn btn-primary"><span>Lihat Portofolio</span><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 5l7 7-7 7"/></svg></a>
              <a href="#kontak" class="btn btn-secondary"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/></svg><span>Hubungi Saya</span></a>
            </div>
            <div class="hero-socials" aria-label="Tautan sosial media cepat">
{hero_socials}
            </div>
          </div>
          <div class="hero-visual reveal is-visible">
            <div class="hero-stat-card hero-stat-card--top" aria-hidden="true">
              <div class="stat-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2 2 7l10 5 10-5-10-5Z"/><path d="m2 17 10 5 10-5M2 12l10 5 10-5"/></svg></div>
              <div><div class="stat-value">{e(profile["floating_top"]["value"])}</div><div class="stat-label">{e(profile["floating_top"]["label"])}</div></div>
            </div>
            <div class="portrait-frame">
              <img src="{e(profile["photo"])}" alt="{e(profile["photo_alt"])}" width="420" height="525" loading="eager" decoding="async">
            </div>
            <div class="hero-stat-card hero-stat-card--bottom" aria-hidden="true">
              <div class="stat-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="16 18 22 12 16 6"/><polyline points="8 6 2 12 8 18"/></svg></div>
              <div><div class="stat-value">{e(profile["floating_bot"]["value"])}</div><div class="stat-label">{e(profile["floating_bot"]["label"])}</div></div>
            </div>
          </div>
        </div>
        <div class="overview-strip reveal">
{stats_html}
        </div>
      </div>
    </section>
    <section class="section section-alt" id="pendidikan">
      <div class="container">
        <div class="section-header reveal">
          <span class="section-kicker">01 · Riwayat Pendidikan</span>
          <h2 class="section-title">Perjalanan Akademik</h2>
          <p class="section-subtitle">Latar belakang pendidikan formal yang membentuk fondasi teknis dan cara berpikir desain saya.</p>
        </div>
        <div class="timeline">
{edu_html}
        </div>
      </div>
    </section>
    <section class="section" id="organisasi">
      <div class="container">
        <div class="section-header reveal">
          <span class="section-kicker">02 · Pengalaman Organisasi</span>
          <h2 class="section-title">Kepemimpinan &amp; Kolaborasi</h2>
          <p class="section-subtitle">Peran aktif saya dalam himpunan, komunitas, dan kepanitiaan kampus untuk mengasah komunikasi serta eksekusi tim.</p>
        </div>
        <div class="org-grid">
{org_html}
        </div>
      </div>
    </section>
    <section class="section section-alt" id="skill">
      <div class="container">
        <div class="section-header section-header--split reveal">
          <div>
            <span class="section-kicker">03 · Keahlian &amp; Tools</span>
            <h2 class="section-title">Skill yang Saya Miliki</h2>
            <p class="section-subtitle">Kombinasi antara desain UI/UX, pengembangan front-end responsif, serta fondasi back-end dan kolaborasi.</p>
          </div>
        </div>
        <div class="filter-bar reveal" id="skills-filter" role="group" aria-label="Filter kategori skill">
{skill_filters}
        </div>
        <div class="skills-grid">
{skills_html}
        </div>
      </div>
    </section>
    <section class="section" id="projek">
      <div class="container">
        <div class="section-header section-header--split reveal">
          <div>
            <span class="section-kicker">04 · Portofolio Projek</span>
            <h2 class="section-title">Karya Pengembangan</h2>
            <p class="section-subtitle">Beberapa aplikasi web, mobile, dan sistem informasi yang telah saya rancang dan kembangkan.</p>
          </div>
        </div>
        <div class="filter-bar reveal" id="projects-filter" role="group" aria-label="Filter kategori projek">
{proj_filters}
        </div>
        <div class="projects-grid">
{proj_html}
        </div>
      </div>
    </section>
    <section class="section section-alt" id="desain">
      <div class="container">
        <div class="section-header section-header--split reveal">
          <div>
            <span class="section-kicker">05 · Portofolio Design</span>
            <h2 class="section-title">Galeri Visual &amp; UI/UX</h2>
            <p class="section-subtitle">Klik kartu desain mana saja untuk melihat pratinjau ukuran penuh beserta informasi tools dan konteks projeknya.</p>
          </div>
        </div>
        <div class="filter-bar reveal" id="designs-filter" role="group" aria-label="Filter kategori desain">
{des_filters}
        </div>
        <div class="design-grid">
{des_html}
        </div>
      </div>
    </section>
    <section class="section" id="kontak">
      <div class="container">
        <div class="section-header reveal">
          <span class="section-kicker">06 · Sosial Media &amp; Kontak</span>
          <h2 class="section-title">Mari Terhubung</h2>
          <p class="section-subtitle">Tertarik berdiskusi tentang projek, desain UI/UX, atau kolaborasi organisasi? Hubungi saya melalui platform berikut.</p>
        </div>
        <div class="contact-layout">
          <div class="reveal">
            <div class="social-grid">
{social_cards}
            </div>
            <div class="email-copy-card">
              <div>
                <div class="email-copy-label">EMAIL LANGSUNG</div>
                <div class="email-copy-value">{e(profile["email"])}</div>
              </div>
              <button type="button" class="btn btn-secondary btn-sm" id="copy-email-btn" data-email="{e(profile["email"])}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="9" y="9" width="13" height="13" rx="2"/><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"/></svg>
                <span>Salin Email</span>
              </button>
            </div>
          </div>
          <div class="contact-form-card reveal">
            <h3 class="form-title">Kirim Pesan Cepat</h3>
            <p class="form-subtitle">Form ini akan membuka draf email siap kirim ke alamat email saya.</p>
            <form id="contact-form" data-email="{e(profile["email"])}">
              <div class="form-group">
                <label for="sender-name" class="form-label">Nama Lengkap</label>
                <input type="text" id="sender-name" name="name" class="form-input" placeholder="Masukkan nama Anda" required autocomplete="name">
              </div>
              <div class="form-group">
                <label for="sender-email" class="form-label">Email Anda</label>
                <input type="email" id="sender-email" name="email" class="form-input" placeholder="nama@email.com" required autocomplete="email">
              </div>
              <div class="form-group">
                <label for="sender-message" class="form-label">Pesan</label>
                <textarea id="sender-message" name="message" class="form-textarea" placeholder="Ceritakan singkat tentang projek atau keperluan Anda..." required></textarea>
              </div>
              <button type="submit" class="btn btn-primary" style="width: 100%;">
                <span>Kirim Pesan</span>
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m22 2-7 20-4-9-9-4Z"/><path d="M22 2 11 13"/></svg>
              </button>
            </form>
          </div>
        </div>
      </div>
    </section>
  </main>
  <footer class="site-footer">
    <div class="container footer-inner">
      <div>© {e(profile["year"])} <strong>{e(profile["name"])}</strong>. Dibuat dengan fokus UI/UX responsif.</div>
      <div class="mono" style="font-size: 0.78rem;">Android · iOS · iPadOS · macOS · Windows</div>
    </div>
  </footer>
  <button type="button" class="back-to-top" aria-label="Kembali ke atas">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m18 15-6-6-6 6"/></svg>
  </button>
  <div class="modal-overlay" id="detail-modal" role="dialog" aria-modal="true" aria-labelledby="modal-title" aria-hidden="true">
    <div class="modal-dialog">
      <button type="button" class="modal-close" id="modal-close-btn" aria-label="Tutup jendela detail">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg>
      </button>
      <div class="modal-media" id="modal-media-wrap"><img id="modal-img" src="" alt=""></div>
      <div class="modal-content">
        <div class="modal-badges" id="modal-badges"></div>
        <h3 class="modal-title" id="modal-title"></h3>
        <p class="modal-desc" id="modal-desc"></p>
        <div class="modal-details-grid" id="modal-details-grid"></div>
        <div class="modal-actions" id="modal-actions"></div>
      </div>
    </div>
  </div>
  <div class="toast" id="toast" role="status" aria-live="polite"></div>
  <script src="assets/js/app.js" defer></script>
</body>
</html>
'''


_SYNC_LOCK = threading.Lock()


def sync_once() -> dict[str, object]:
    if not PHP_FILE.exists():
        raise PhpParseError(f"File tidak ditemukan: {PHP_FILE}")

    php_src = PHP_FILE.read_text(encoding="utf-8")
    match = re.search(r"<\?php(.*?)\?>\s*<!DOCTYPE", php_src, re.S)
    if not match:
        match = re.search(r"<\?php(.*?)\?>", php_src, re.S)
    if not match:
        raise PhpParseError("Blok PHP utama di web_porto.php tidak ditemukan.")

    header_php = match.group(1)
    tokens = tokenize_php(header_php)
    data = PhpArrayParser(tokens).parse_assignments()

    required_vars = [
        "profile", "stats", "educations", "organizations",
        "skill_categories", "skills", "project_categories",
        "projects", "design_categories", "designs", "socials", "nav_items",
    ]
    missing = [v for v in required_vars if v not in data]
    if missing:
        raise PhpParseError(f"Variabel PHP tidak lengkap: {', '.join('$' + m for m in missing)}")

    icons = extract_icons(header_php)
    rendered = build_html(data, icons)
    with _SYNC_LOCK:
        HTML_FILE.write_text(rendered, encoding="utf-8")
    return data


class AutoSyncHandler(http.server.SimpleHTTPRequestHandler):
    def do_GET(self):
        path_only = self.path.split("?", 1)[0]
        if path_only in ("/", "/index.html", "/web_porto.php"):
            try:
                sync_once()
            except PhpParseError as err:
                print(f"[PERINGATAN] Gagal sinkron web_porto.php: {err}", file=sys.stderr)
            if path_only == "/web_porto.php":
                self.path = "/index.html"
        return super().do_GET()

    def log_message(self, format: str, *args) -> None:
        # Keep terminal clean unless error
        if args and str(args[1]).startswith(("4", "5")):
            super().log_message(format, *args)


def watch_loop(stop_event: threading.Event) -> None:
    last_mtime = PHP_FILE.stat().st_mtime if PHP_FILE.exists() else 0.0
    while not stop_event.is_set():
        try:
            if PHP_FILE.exists():
                cur_mtime = PHP_FILE.stat().st_mtime
                if cur_mtime != last_mtime:
                    last_mtime = cur_mtime
                    data = sync_once()
                    ts = time.strftime("%H:%M:%S")
                    print(f"[{ts}] Perubahan web_porto.php terdeteksi -> index.html diperbarui ({data['profile']['name']}).")
        except PhpParseError as err:
            print(f"[PERINGATAN] Cek tanda kutip/koma di web_porto.php: {err}", file=sys.stderr)
        stop_event.wait(0.5)


def start_server(port: int, open_browser: bool) -> int:
    data = sync_once()
    stop_event = threading.Event()
    watcher = threading.Thread(target=watch_loop, args=(stop_event,), daemon=True)
    watcher.start()

    handler = functools.partial(AutoSyncHandler, directory=str(BASE_DIR))
    socketserver.TCPServer.allow_reuse_address = True

    httpd = None
    chosen_port = port
    for candidate in range(port, port + 15):
        try:
            httpd = socketserver.TCPServer(("127.0.0.1", candidate), handler)
            chosen_port = candidate
            break
        except OSError:
            continue

    if httpd is None:
        print("[ERROR] Semua port 8080-8094 sedang dipakai.", file=sys.stderr)
        return 1

    url = f"http://127.0.0.1:{chosen_port}/"
    print("=" * 60)
    print("MODE AUTO-SYNC AKTIF")
    print(f"Nama   : {data['profile']['name']}")
    print(f"URL    : {url}")
    print("Cukup edit & simpan (Ctrl+S) web_porto.php, lalu refresh browser (F5).")
    print("index.html juga otomatis ikut terbarui setiap kali web_porto.php disimpan.")
    print("Tekan Ctrl+C untuk berhenti.")
    print("=" * 60)

    if open_browser:
        threading.Timer(0.4, lambda: webbrowser.open(url)).start()

    try:
        httpd.serve_forever()
    except KeyboardInterrupt:
        print("\nServer dihentikan.")
    finally:
        stop_event.set()
        httpd.server_close()
    return 0


def main() -> int:
    parser = argparse.ArgumentParser(description="Sinkronisasi web_porto.php -> index.html")
    parser.add_argument("--watch", action="store_true", help="Pantau perubahan web_porto.php terus-menerus")
    parser.add_argument("--serve", action="store_true", help="Jalankan server preview lokal + auto-sync")
    parser.add_argument("--no-browser", action="store_true", help="Jangan buka browser otomatis saat --serve")
    parser.add_argument("--port", type=int, default=8080, help="Port awal untuk --serve (default: 8080)")
    args = parser.parse_args()

    try:
        if args.serve:
            return start_server(args.port, open_browser=not args.no_browser)

        data = sync_once()
        print("=" * 56)
        print("BERHASIL! index.html sudah disinkronkan dari web_porto.php")
        print(f"Nama   : {data['profile']['name']}")
        print(f"Email  : {data['profile']['email']}")
        print(f"Foto   : {data['profile']['photo']}")
        print(f"Output : {HTML_FILE}")
        print("=" * 56)

        if args.watch:
            print("Memantau perubahan web_porto.php... (Tekan Ctrl+C untuk berhenti)")
            stop_event = threading.Event()
            try:
                watch_loop(stop_event)
            except KeyboardInterrupt:
                stop_event.set()
                print("\nPemantauan dihentikan.")
        return 0
    except PhpParseError as err:
        print(f"[GAGAL MEMBACA PHP] {err}", file=sys.stderr)
        return 1


if __name__ == "__main__":
    raise SystemExit(main())
