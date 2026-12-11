---
title: "Complete Pre-K through Grade 4 ELA Curriculum Buildout & Modular Registry Cleanup Plan"
date: "2026-12-11"
version: "v2.49.0"
category: "Implementation Plan"
tags: ["ELA", "Pre-K", "Kindergarten", "Grade 1", "Grade 2", "Grade 3", "Grade 4", "Digital Library", "Architecture"]
summary: "Comprehensive implementation plan to eliminate the redundant master lessons.json file and complete all remaining ELA grades (Grades 4, 3, 2, 1, Kindergarten, and Pre-K) with companion Digital Library reading pages."
author: "Antigravity & Hesten"
---

# Complete Pre-K through Grade 4 ELA Curriculum Buildout & Modular Registry Cleanup Plan

## 1. Overview & Architectural Scope
This plan completes 100% of the remaining English Language Arts (ELA) curriculum on Hesten's Learning (Grades Pre-K through 4, Levels A–F), alongside a storage and architecture cleanup removing the redundant monolithic `assets/data/lessons.json` registry.

### Key Architectural Actions
1. **Eliminate Redundant `assets/data/lessons.json`**:
   - Migrate the remaining 17 unique lessons (`k-math-m3-a-8`, `k-sci-m1`, `k-soc-m1`) into modular files under `assets/data/lessons/`.
   - Remove `assets/data/lessons.json` and update `src/lesson_renderer.php` to resolve strictly via modular JSONs (`assets/data/lessons/<module>.json`) and standalone lesson JSONs.
2. **Digital Library Reading Invariant**:
   - All literary and informational anchor readings are stored in `library/assets/pages/<slug>.json` with `type: "reading"`.
   - Readings are **never** added to `library/assets/data/books.json` or `bookd.json`, keeping them decoupled from book catalogs and linked directly from ELA lessons.

---

## 2. Remaining ELA Grades Scope

1. **Grade 4 (Level F)** — 7 Modules (`f-ela-m1a` through `f-ela-m4`, `.docx` source):
   - Module 1A: Building Community & Haudenosaunee Culture (*The Six Nations*, *Eagle Song*)
   - Module 1B: Poetry, Poets, and Becoming Writers (*Love That Dog*, Classic Poems)
   - Module 2A: Life in Colonial America & Trades
   - Module 2B: Animal Defense Mechanisms
   - Module 3A: Simple Machines: Force, Effort, and Work
   - Module 3B: Perspectives on the American Revolution (*Divided Loyalties*)
   - Module 4: Suffrage & Voting Rights (*The Hope Chest*)
2. **Grade 3 (Level E)** — 6 Modules (`e-ela-m1` through `e-ela-m4`, `.docx` source):
   - Module 1: Overcoming Learning Challenges (*My Librarian Is a Camel*, *Rain School*)
   - Module 2A: Researching Frogs & Adaptations (*Bullfrog at Magnolia Circle*)
   - Module 2B: World Cultures & Literature (*Exploring Countries*)
   - Module 3A: *Peter Pan* (J.M. Barrie)
   - Module 3B: Wolves in Fact & Fiction (*Lon Po Po*, *Face to Face with Wolves*)
   - Module 4: Freshwater Around the World (*One Well: The Story of Water on Earth*)
3. **Grade 2 (Level D)** — Core Knowledge Language Arts (`.pdf` source):
   - Listening & Learning Domains + Skills Strands (`d-ela-ll`, `d-ela-sk`)
4. **Grade 1 (Level C)** — Core Knowledge Language Arts (`.pdf` source):
   - Listening & Learning Domains + Skills Strands (`c-ela-ll`, `c-ela-sk`)
5. **Kindergarten (Level B)** — Core Knowledge Language Arts (`.pdf` source):
   - Listening & Learning Domains + Skills Strands (`b-ela-ll`, `b-ela-sk`)
6. **Pre-K (Level A)** — Core Knowledge Early Childhood Domains (`.pdf` source):
   - 7 Thematic Domains (`a-ela-d1` through `a-ela-d7`: Classic Tales, All About Me, Families, Animals, Plants, etc.)

---

## 3. Level Hub Routing & Verification
- Enable dynamic `?subject=ela` detection across `levels/f.php`, `levels/e.php`, `levels/d.php`, `levels/c.php`, `levels/b.php`, and `levels/a.php`.
- Register all 6 grades in `assets/data/curriculum-engageny-ela.json`.
- Verify all level hubs, single-lesson routes, and reading pages via PHP CLI.
- Bump platform version to `v2.49.0`, update `#footer-version-modal`, create Help Center guides, and persist walkthrough logs.
