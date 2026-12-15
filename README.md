<div align="center">

<img src="icon.png" alt="Baloch Diamond WordPress Theme" width="720">

# 💎 Baloch Diamond WordPress Theme

A premium, highly-customizable WordPress theme inspired by the timeless beauty of Balochi needlework artistry. Where tradition meets modern web design. Fully optimized for blogging, portfolio showcases, WooCommerce storefronts, and bbPress community forums.

[![WordPress](https://img.shields.io/badge/WordPress-6.0%2B-blue.svg)](https://wordpress.org)
[![Tested](https://img.shields.io/badge/Tested%20up%20to-7.0-blue.svg)](https://wordpress.org)
[![PHP](https://img.shields.io/badge/PHP-7.4%2B-purple.svg)](https://php.net)
[![License](https://img.shields.io/badge/License-GPL%20v2-green.svg)](https://www.gnu.org/licenses/gpl-2.0.html)
[![Version](https://img.shields.io/badge/Version-1.7.2-orange.svg)](../../releases/latest)
[![Downloads](https://img.shields.io/github/downloads/balochscript/baloch-diamond/total.svg?color=teal)](../../releases)

[⬇️ Download Latest](../../releases/latest) • [🌐 Live Site](https://balochscript.com) • [📋 Changelog](CHANGELOG.md) • [🐛 Report Bug](../../issues)

</div>

---

## 📸 Theme Preview

![Baloch Diamond Theme Screenshot](baloch-diamond/screenshot.png)

*The 3-column layout in action: Shop sidebar (left), Blog with hero slider (center), Community Hub (right) — all arranged with drag & drop, no code.*

---

## ✨ Features

### 🏗️ Multi-Column Layout Builder
- **1 / 2 / 3-Column Front Page** — Drag any section into a Left or Right sidebar zone straight from the Customizer sorter; sidebar columns appear automatically.
- **Zone-Aware Drag & Drop Sorter** — Three connected drop zones (⬅️ Left / ▣ Main / ➡️ Right) with eye-toggle show/hide per section. The single source of truth for section visibility.
- **Proportional Columns** — `fr`-based widths keep the chosen layout on every screen size with zero pixel settings; only real phones stack the sidebars.
- **Compact Sidebar Presentation** — Sections dropped into a sidebar automatically switch to a compact vertical style (the Shop grid even becomes a horizontal swipe row).
- **Independent Sidebar Scrolling** — Tall sticky sidebars scroll inside their own box without moving the page.

### 📰 Blog & Pagination
- **Standard Numbered Pagination (default)** — WordPress `paginate_links()` right on the front page (`/page/2/`, `/page/3/`, …). No extra "Blog" page needed; smart fallback if a Posts page is deleted.
- **Three Pagination Modes** — Numbered / Archive-Link button / AJAX Load More.
- **Paged-View Section Filtering** — On `/page/2/`+ show only the Blog grid plus admin-selected sections (Hero Slider on by default); page 1 always shows the full layout.
- **🏷️ Topics, 🔖 Popular Tags & 🗄️ Site Archive sections** — Category cards (image or icon tiles), pill-style tag cloud, and monthly archive with site statistics. All hidden by default; enable with one click.

### 🎨 Design & Layout
- **Balochi-Inspired Patterns** — Elegant, geometric SVG pattern backdrops reflecting traditional needlework (also on sidebar columns).
- **Geometric Background Patterns** — 35 pattern styles (global) with theme/custom colors, opacity, size, animation type/speed, and apply-to (sections / all sections / whole page). Includes per-section front-page overrides for 12 sections.
- **Animated Dividers** — 30 divider styles with 26 placement locations (header/footer/front-page sections), rendered cleanly with transparent/no-overlap styling.
- **Customizable Color Schemes** — 5 preset palettes (Ocean Breeze, Desert Sunset, Forest Green, Royal Purple, and Baloch Diamond Default) or complete custom colors.
- **Slider Overlay Control** — Pick any color AND strength (0–100%) for the gradient band behind hero-slide titles.
- **Hero Slider Effects** — 10 selectable transition effects for the hero slider.
- **Card Animations & Touch Effects** — 11 card animation styles and 10 touch/hover reaction styles for blog/portfolio/shop cards, with per-context controls, speed, and color settings.
- **Product Discount Badges** — 11 visual discount badge styles for product cards.
- **Interactive Palette Switcher** — A clean frontend sliding palette widget for previewing theme colors on-the-fly, with an instant "Reset to Default" button.
- **Responsive Megamenu** — Style any drop-down into a 4-column full-width grid menu decorated with needlework motifs by adding the `megamenu` CSS class.
- **Skeleton Shimmer Loading** — Shimmering placeholders that transition beautifully into loaded content.
- **Block Editor Ready** — Custom block styles (Diamond Gradient button, Embroidered Border quote), a "Diamond CTA Banner" pattern, and editor styles that match the front end.

### 🌗 Dark/Light Mode
- One-click theme toggle, saved locally in the visitor's browser, respecting WooCommerce, bbPress, and custom blocks.
- **Admin-selectable default mode** — Light, Dark, or Auto (follows the visitor's OS preference), applied before first paint (no flash).
- **Custom mode colors** — Replace white/navy with ANY background color; card, border and text shades are derived automatically with WCAG-safe contrast.

### 🔌 Advanced Integrations
- **WooCommerce Marketplace Section** — Shop showcase with grid / horizontal slider / single-big layouts. Highlights on-sale, recent, featured, or popular products with ratings and dynamic pricing.
- **bbPress Discussion Board Section** — Latest forum topics with reply counters, author metadata, and categories — 5 display modes + 6 fully editable stats.
- **Community Members Showcase** — Up to 8 artisans/creators with name, role, avatar upload, and profile links.
- **Header Account & Cart** — Quick-access icons for My Account and Shopping Cart (with live item count badge) when WooCommerce is active.

### 🛡️ Security & Comment Protection
- **Security-audited** — escaped output everywhere, nonce-protected AJAX, kses-filtered comments at display time, clamped AJAX inputs, ABSPATH guards.
- **Comment Protection Customizer section** — strip all HTML from comments, reject comments containing links, blocked-words list (multibyte-safe), min/max comment length, optional enforcement for logged-in users.
- **Repository-friendly** — no pages created programmatically; uses the WordPress Starter Content API and never touches reading settings on its own.

### 🌐 Safety, Performance & i18n
- **XSS Hardened** — Fully sanitizes search query strings and general template functions.
- **Multibyte UTF-8 Support** — Calculates estimated reading times correctly for Persian, Arabic, and Balochi.
- **Automatic cache-busting** — `filemtime`-based asset versions, so CDNs (e.g. Cloudflare) never serve stale CSS/JS after an update.
- **Translation Ready** — POT + 31 locale translations included (`ar, bn_BD, cs_CZ, de_DE, el, es_ES, es_MX, fa_IR, fr_FR, he_IL, hi_IN, hu_HU, id_ID, it_IT, ja, ko_KR, ms_MY, nl_NL, pl_PL, pt_BR, pt_PT, ro_RO, ru_RU, sv_SE, th, tr_TR, uk, ur, vi, zh_CN, zh_TW`).
- No jQuery dependencies on the front end (Vanilla JS).

---

## 📦 Installation

### Method 1: WordPress Dashboard
1. Download the latest release **`baloch-diamond.zip`** from the [Releases](../../releases/latest) tab.
2. Go to **Appearance → Themes → Add New → Upload Theme**.
3. Upload `baloch-diamond.zip` and click **Activate**.

### Method 2: FTP/File Manager
1. Extract `baloch-diamond.zip`.
2. Upload the `baloch-diamond` folder to `/wp-content/themes/`.
3. Go to **Appearance → Themes** and activate **Baloch Diamond**.

---

## ⚙️ Setup After Activation

### 1. Arrange Your Layout
Go to **Appearance → Customize → 💎 Baloch Diamond Settings → 📋 Sections Order & Visibility**. Drag sections between the Left / Main / Right zones, reorder them, and toggle visibility with the eye icon.

### 2. Set Homepage *(optional)*
The theme works out of the box with either reading mode. For a classic setup, go to **Settings → Reading** and select "A static page". The blog section's Numbered pagination needs **no** extra Blog page.

### 3. Customize Everything
**Appearance → Customize → 💎 Baloch Diamond Settings** — colors, fonts, sliders, sections, dark/light modes, comment protection, and more (19 setting panels).

### 4. Create Megamenus
Go to **Appearance → Menus**. Under **Screen Options** (top right), check **CSS Classes**. Add the class `megamenu` to any top-level menu item to expand its submenu into a full-width, 4-column needlework grid.

### 5. Enable Localizer / Languages
Compatible with Loco Translate and Poedit. The theme textdomain is `baloch-diamond`.

---

## 🎨 Customizer Sections

| Section | Options |
|---------|---------|
| 📋 Sections Order & Visibility | Drag & drop between Left/Main/Right zones, eye-toggle show/hide (single source of truth), paged-view section filtering |
| 🎨 Theme Colors | Pre-designed scheme presets, custom color pickers, Balochi embroidery decoration |
| 🔤 Typography & Fonts | Body font, Heading font, RTL-specific font selection, custom .woff2 uploads |
| 🚀 Advanced Core Features | Animated patterns toggle, skeleton shimmer toggle |
| ⚙️ Advanced Options | Dark/light toggle visibility, **default theme mode (Light/Dark/Auto)**, **custom light & dark background colors** |
| 🛍️ Shop Showcase | Layout type (grid/slider/single-big), query filter (Recent/Sale/Featured/Popular), product count, 12 manual product selectors |
| 💬 Forum Showcase | Display mode (5 modes: topics/categories/featured/live-stats/cta), count limit, 6 editable stats, 3 quick action buttons |
| 👥 Community Members | Title/badge, up to 8 custom members (name, role, avatar, profile link) |
| 📌 Header | 5 display modes, solid/gradient/image headers, gradient direction + **Account & Cart icons** |
| 🖼️ Hero Slider | Source selection, slide count, custom post IDs, height presets, **overlay color & strength (0–100%)**, **10 transition effects** |
| 💼 Portfolio | 12 custom items, layout/columns/card styles, filter tabs |
| 📝 Blog | Element toggles, read-more labels, **pagination mode (Numbered/Archive-Link/Load More)** |
| 🏷️ Topics / 🔖 Tags / 🗄️ Archive | Category cards (image or icon tiles), tag cloud, monthly archive + site stats (hidden by default) |
| 📚 Resources | 10 card items with custom SVG icon selectors |
| 👥 Team | 8 custom member cards, role, biography, photo shapes, social links |
| 📧 Newsletter | Title, description, placeholder, CTA button text |
| 🎬 Card Animations & Touch | 11 card animation styles + 10 touch/hover reactions, per-context controls, speed & colors |
| 🏷️ Discount Badges | 11 discount badge visual styles |
| ➖ Dividers | 30 divider styles, 26 placement locations (header/footer/front-page) |
| 🧩 Background Patterns | 35 geometric patterns, theme/custom colors, opacity/size/animation, apply scope + 12 per-section overrides |
| 📄 Page Settings | Hero Slider & Newsletter toggles for static pages |
| 🛡️ Comment Protection | Strip HTML, block links, blocked words, min/max length, logged-in enforcement |
| 🦶 Footer | Logo, about/copyright texts, colors, layouts (1–4 col), 8 social networks + 3 widget areas |

---

## 📁 File Structure

    baloch-diamond/
    ├── style.css
    ├── functions.php
    ├── index.php
    ├── front-page.php (multi-column zone layout + paged-view filtering)
    ├── header.php (Account + Cart icons, flash-free theme mode)
    ├── footer.php (footer widget areas)
    ├── single.php
    ├── page.php (minimal: slider + content + newsletter)
    ├── home.php
    ├── archive.php
    ├── search.php
    ├── 404.php
    ├── comments.php (standard comment_form)
    ├── searchform.php
    ├── screenshot.png
    ├── readme.txt
    ├── inc/
    │   ├── customizer.php (all section controls + zone sorter)
    │   ├── template-functions.php (comment renderer, visibility/pattern helpers)
    │   ├── card-animations.php (card animations, touch effects, discount badges)
    │   └── dividers.php (animated divider styles/locations)
    ├── template-parts/
    │   ├── hero-slider.php
    │   ├── section-shop.php (3 layouts, sidebar-aware)
    │   ├── section-forum.php (5 modes + 6 stats)
    │   ├── section-members.php
    │   ├── section-portfolio.php
    │   ├── section-blog.php (3 pagination modes)
    │   ├── section-topics.php (category cards)
    │   ├── section-tags.php (tag cloud)
    │   ├── section-archive.php (monthly archive + stats)
    │   ├── section-resources.php
    │   ├── section-team.php
    │   ├── section-newsletter.php
    │   ├── content.php
    │   ├── content-single.php
    │   └── content-none.php
    ├── assets/
    │   ├── css/
    │   │   ├── dividers.css
    │   │   └── editor-style.css
    │   └── js/
    │       ├── main.js
    │       ├── card-animations.js
    │       ├── sections-sorter.js (multi-zone drag & drop)
    │       └── customizer-preview.js
    └── languages/
        ├── baloch-diamond.pot
        └── *.po / *.mo (31 locales)

---

## 🚀 Release Workflow

Releases are automated via GitHub Actions. Pushing a tag (e.g. `v1.7.2`) will:

1. 🌐 Refresh the translation `.pot` file (`update_pot.py`)
2. 🤐 Build `baloch-diamond.zip`
3. 🚀 Create a GitHub Release and attach the ZIP

See [CHANGELOG.md](CHANGELOG.md) for full version history.

---

## 📄 License

Licensed under the [GNU General Public License v2 or later](https://www.gnu.org/licenses/gpl-2.0.html).

All bundled SVG icons and Balochi needlework patterns are original works by the Baloch Script Team (GPLv2+). Google Fonts are loaded under the SIL Open Font License 1.1.

---

<div align="center">

**Crafted with 💎 inspired by Balochi art & culture**

Made with ❤️ by the [Baloch Script Team](https://balochscript.com)

</div>
