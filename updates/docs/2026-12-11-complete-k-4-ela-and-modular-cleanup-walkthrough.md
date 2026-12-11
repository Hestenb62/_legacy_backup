---
title: "Complete Pre-K through Grade 12 ELA Curriculum & Modular Registry Cleanup Walkthrough"
date: "2026-12-11"
version: "v2.49.0"
category: "Walkthrough"
tags: ["ELA", "Pre-K", "Kindergarten", "Grade 1", "Grade 2", "Grade 3", "Grade 4", "Digital Library", "Architecture"]
summary: "Walkthrough of the completion of all remaining ELA grades (Pre-K through Grade 4, 1,356 new lessons, 31 Digital Library reading pages) bringing total ELA coverage to 2,835 lessons across Grades Pre-K–12, alongside retiring the redundant monolithic assets/data/lessons.json file."
author: "Antigravity & Hesten"
---

# Complete Pre-K through Grade 12 ELA Curriculum & Modular Registry Cleanup Walkthrough

## 1. Executive Summary
With the buildout of **Pre-K through Grade 4 (Levels A–F)**, **100% of the EngageNY / Core Knowledge English Language Arts (ELA) curriculum** from **Pre-K through 12th Grade** is now live on Hesten's Learning, totaling **2,835 lessons across 14 grades** and **122 Digital Library reading pages**.

In addition, the redundant monolithic `assets/data/lessons.json` registry was safely retired after migrating its 17 unique legacy entries (`k-math-m3-a-8`, `k-sci-m1`, and `k-soc-m1`) into modular files under `assets/data/lessons/`.

---

## 2. Architecture & Storage Cleanup (`lessons.json` Removal)
- **Audit**: Compared all 3,236 keys in `assets/data/lessons.json` against `assets/data/lessons/*.json`. Identified only 17 keys not present in modular files (`k-math-m3-a-8`, 8 `k-sci-m1` lessons, and 8 `k-soc-m1` lessons).
- **Migration**: Migrated `k-math-m3-a-8` into `assets/data/lessons/k-math-m3.json`, and created `assets/data/lessons/k-sci-m1.json` and `assets/data/lessons/k-soc-m1.json`.
- **Removal & Router Update**: Deleted `assets/data/lessons.json` and updated `src/lesson_renderer.php` to resolve directly from modular JSON files (`assets/data/lessons/<module>.json`) and standalone JSON files.

---

## 3. Newly Built ELA Grades (Levels A–F)

| Level | Grade | Modular Files Built | Lessons |
|---|---|---|---|
| **Level F** | **4th Grade** | `f-ela-m1a.json`, `f-ela-m1b.json`, `f-ela-m2a.json`, `f-ela-m2b.json`, `f-ela-m3a.json`, `f-ela-m3b.json`, `f-ela-m4.json` | **241** |
| **Level E** | **3rd Grade** | `e-ela-m1.json`, `e-ela-m2a.json`, `e-ela-m2b.json`, `e-ela-m3a.json`, `e-ela-m3b.json`, `e-ela-m4.json` | **213** |
| **Level D** | **2nd Grade** | `d-ela-ll.json` (12 Domains, 117 lessons), `d-ela-sk.json` (6 Units, 148 lessons) | **265** |
| **Level C** | **1st Grade** | `c-ela-ll.json` (11 Domains, 114 lessons), `c-ela-sk.json` (7 Units, 160 lessons) | **274** |
| **Level B** | **Kindergarten** | `b-ela-ll.json` (12 Domains, 103 lessons), `b-ela-sk.json` (10 Units, 169 lessons) | **272** |
| **Level A** | **Pre-K** | `a-ela-ll.json` (7 Domains: Classic Tales, All About Me, Families, Animals, Plants, Habitats, Important People) | **91** |
| **Total New** | **Pre-K – Grade 4** | **20 Modular Datasets** | **1,356** |

All 6 level hubs (`levels/a.php` through `levels/f.php`) were updated to support `?subject=ela` dynamic routing.

---

## 4. Digital Library Reading Pages Invariant
- Created **31 new Digital Library reading pages** (14 for Grades 3–4 and 17 for Pre-K–2) in `library/assets/pages/<slug>.json` with `type: "reading"`.
- Verified across all **122 reading pages** on the platform that **zero** reading slugs appear in `library/assets/data/books.json` or `library/assets/data/bookd.json`.

---

## 5. Verification Results (PHP CLI)

```bash
& 'C:\xampp1\php\php.exe' scratch\verify_all_ela.php
```
```
[PASS] Pre-K        (Level A):  1 modules,  91 lessons
[PASS] Kindergarten (Level B):  2 modules, 272 lessons
[PASS] 1st Grade    (Level C):  2 modules, 274 lessons
[PASS] 2nd Grade    (Level D):  2 modules, 265 lessons
[PASS] 3rd Grade    (Level E):  6 modules, 213 lessons
[PASS] 4th Grade    (Level F):  7 modules, 241 lessons
[PASS] 5th Grade    (Level G):  6 modules, 224 lessons
[PASS] 6th Grade    (Level H):  6 modules, 227 lessons
[PASS] 7th Grade    (Level I):  6 modules, 238 lessons
[PASS] 8th Grade    (Level J):  6 modules, 239 lessons
[PASS] 9th Grade    (Level K):  4 modules,  94 lessons
[PASS] 10th Grade   (Level L):  4 modules, 148 lessons
[PASS] 11th Grade   (Level M):  4 modules, 155 lessons
[PASS] 12th Grade   (Level N):  4 modules, 154 lessons

Total ELA lessons across all grades: 2835
[PASS] Redundant assets/data/lessons.json has been removed.
[PASS] Invariant Verified: None of the 122 reading pages appear in book catalogs.
```

All 6 level hubs (`a.php?subject=ela` through `f.php?subject=ela`) were also verified via isolated PHP CLI render tests (`ela_heading=PASS`, `ela_ids=PASS`).

---

## 6. Version & Documentation Sync
- Bumped platform version to **`v2.49.0`** in `src/header.php` and `src/footer.php`.
- Updated `#footer-version-modal` release highlights in `src/footer.php`.
- Created Help Center guide [`assets/text/hc-complete-k-12-ela.md`](file:///c:/Users/Heste/OneDrive/Documents/_legacy_backup/assets/text/hc-complete-k-12-ela.md).
