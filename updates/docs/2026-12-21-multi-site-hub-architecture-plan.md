---
title: "Detailed Change Specification: Multi-Site Separation & Central Hub"
date: "2026-12-21"
version: "v2.49.0"
category: "Architecture"
tags: ["Architecture", "Multi-Site", "Subdomains", "Library", "Research", "Hub", "Migration"]
summary: "Comprehensive file-by-file change specification for separating Library and Research into standalone sites, moving Learning to learn.domainname.com, and converting the root domain into a central resource hub. Documentation only; no code changes made."
author: "Antigravity & Hesten"
---

# Detailed Change Specification: Multi-Site Separation & Central Hub

> **Note:** Documentation only — no code changes have been made. This document details all architectural, file-level, routing, data-sync, and accessibility changes required to split the current repository into a central hub (`domainname.com`) and three dedicated sites (`learn.domainname.com`, `library.domainname.com`, `research.domainname.com`).

## 1. Target Ecosystem & Domain Responsibilities

- **`domainname.com` (Central Hub):** Ecosystem directory, mission, "Why This Structure?" reasoning & decision log, Updates Portal (`/updates/`), Help Center (`/pages/help-center.php`), and legal/accessibility policies.
- **`learn.domainname.com` (Learning Platform):** Pre-K–12 curriculum (`index.php`, `levels/`, `assessment/`, `student/`), standards explorer, teacher/parent/student hubs, manipulatives, and games.
- **`library.domainname.com` (Digital Library):** Standalone book catalog, subject research desks, Lexile-aware accessible reader, bookmarks, and study notebook (`library/`).
- **`research.domainname.com` (Research Portal):** Open-access academic journals (*DLDR*, *DSMS*), papers, and datasets (`research/`).

## 2. File Disposition Summary

- **Move to `learn.domainname.com`:** Root `index.php` (learning grid) + `src/partials/` (`hero.php`, `resume-banner.php`, `academic-path-header.php`, `learning-grid.php`, `no-results.php`, `doc-modal.php`, `mastery-modals.php`), `levels/`, `assessment/`, `student/`, learning `pages/` (`standards.php`, `teachers.php`, `parents.php`, `profile.php`, `settings.php`, `skills.php`, `games.php`, `manipulatives.php`, `crossword.php`, `word-search.php`, `guides.php`), `assets/data/global-learningLevels.js`, `assets/js/standards/`, and `assets/js/pages/index-main.js`.
- **Promote to `library.domainname.com` root `/`:** `library/` (`index.php`, `about.php`, `book_card.php`, `browse.php`, `cataloge.php`, `how-to.php`, `library_header_nav.php`, `modals.php`, `reading_page.php`, `repository_page.php`, `read/`, `library/assets/`), plus `assets/css/library-main.css` and all 15 `assets/js/library/lib-*.js` modules.
- **Promote to `research.domainname.com` root `/`:** `research/` (`index.php`, `DLDR/`, `DSMS/`, `research/assets/`), plus `assets/css/research-main.css`, `assets/js/research/journal-engine.js`, and `assets/data/research/` (`journals.json`, `dldr-papers.json`, `dsms-papers.json`).
- **Keep on `domainname.com`:** New Hub `index.php`, `updates/` (`index.php`, `feed.php`, `docs/`), `pages/updates.php`, `pages/about.php`, `pages/about-me.php`, `pages/mission.php`, `pages/accessibility.php`, `pages/privacy.php`, `pages/terms-of-use.php`, `pages/contact.php`, `pages/community.php`, `pages/help-center.php`.
- **Per-Site Files:** Each of the 4 sites receives its own `manifest.json`, `service-worker.js`, `pages/offline.php` (or `offline.php`), `robots.txt`, and `sitemap.xml`.

## 3. Key Technical Changes Required

### 3.1 Decoupling `src/header.php` & `src/footer.php`
- `library/*.php` (`index.php`, `about.php`, `cataloge.php`, `how-to.php`) and `research/*.php` (`index.php`, `DLDR/index.php`, `DSMS/index.php`) currently include `src/header.php` and `src/footer.php`.
- Extract a shared UI/WCAG core (`global-tokens.css`, `global-reset.css`, `global-primitives.css`, `global-components.css`, `accommodations.css`, `assetVersion()`, and the UDL/A11y JS runner) parameterized by `$siteName`, `$siteBaseUrl`, `$navItems`, and `$hubUrl`.

### 3.2 Path & Include Adjustments
- **Library:** Remove the `/library` → `/library/` trailing-slash redirect in `library/index.php` (lines 8–16); rewrite `/library/...` paths in `library_header_nav.php`, `bookd.json`, `desk_links.json`, and `edu-side-drawer.json` to root-relative `/...`.
- **Research:** Update `../src/header.php`, `../../src/header.php`, and `../assets/data/research/journals.json` to root-relative paths.
- **Learning:** Update links to `/library/` and `/research/` to `https://library.domainname.com/` and `https://research.domainname.com/`, and add a "Back to Hub" link to `https://domainname.com/`.

### 3.3 Cross-Subdomain Data Sync & Accessibility Continuity
- **Wildcard Cookie for A11y:** Mirror core accessibility preferences (`hesten_parent_accommodations`, contrast, OpenDyslexic, Irlen tint) to a `Domain=.domainname.com; Path=/; SameSite=Lax; Secure` cookie so preferences persist across subdomains.
- **Google Drive Sync (`gdrive-sync.js`):** Add `https://learn.domainname.com` and `https://library.domainname.com` to Google OAuth authorized origins, and ensure `hestens_learning_data.json` merges rather than overwrites keys from other subdomains.

### 3.4 HTTP `301` Redirects on `domainname.com`
- `/library/*` → `https://library.domainname.com/$1`
- `/research/*` → `https://research.domainname.com/$1`
- `/levels/*`, `/assessment/*`, `/student/*`, and learning `pages/*` → `https://learn.domainname.com/...`

## 4. Verification Checklist (When Implemented)
1. Crawl all 4 sites for broken internal/cross-subdomain links.
2. Verify WCAG 2.1/2.2 AA & AAA compliance (keyboard navigation, `:focus-visible`, contrast, OpenDyslexic, Irlen tints, read-aloud) on every site.
3. Verify cross-subdomain A11y cookie persistence between `learn.` and `library.`.
4. Verify independent `service-worker.js` caches and `offline.php` fallbacks per domain.
5. Verify `gdrive-sync.js` merges data safely without clobbering `learn.` mastery/roster records.
