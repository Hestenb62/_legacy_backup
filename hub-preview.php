<?php
/**
 * hub-preview.php
 * Test prototype of the proposed Central Hub (domainname.com) using the site's
 * native header, footer, CSS tokens, aurora hero, and WCAG/UDL accessibility tools.
 * Note: This is a standalone preview page; no existing routes or pages were altered.
 */
$pageTitle = "Central Hub Preview — Hesten's Ecosystem";
$pageDescription = "Preview of the proposed central hub connecting Learning, Digital Library, and Research, plus the reasoning behind each change.";
include 'src/header.php';
?>

<style>
    /* Scoped Hub Preview styles using the site's native CSS tokens */
    .hub-section {
        margin-bottom: 3.5rem;
    }

    .hub-section-header {
        margin-bottom: 1.75rem;
    }

    .hub-section-title {
        font-size: clamp(1.5rem, 2.5vw, 2rem);
        font-weight: 800;
        color: var(--text-primary, inherit);
        margin-bottom: 0.4rem;
    }

    .hub-section-subtitle {
        color: var(--text-secondary, #64748b);
        font-size: 1rem;
        max-width: 46rem;
    }

    .hub-cards-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 1.5rem;
    }

    .hub-card {
        background: var(--bg-card, var(--surface-card, rgba(255, 255, 255, 0.85)));
        border: 1px solid var(--border-color, rgba(148, 163, 184, 0.25));
        border-radius: 1rem;
        padding: 1.75rem;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        gap: 1.25rem;
        transition: transform 0.2s ease, border-color 0.2s ease, box-shadow 0.2s ease;
    }

    .hub-card:hover {
        transform: translateY(-3px);
        border-color: var(--color-primary, #4f46e5);
    }

    .hub-card-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.75rem;
        flex-wrap: wrap;
    }

    .hub-domain-badge {
        font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
        font-size: 0.8rem;
        font-weight: 600;
        padding: 0.25rem 0.65rem;
        border-radius: 9999px;
        background: var(--bg-secondary, rgba(79, 70, 229, 0.1));
        color: var(--color-primary, #4f46e5);
        border: 1px solid var(--border-color, rgba(79, 70, 229, 0.25));
    }

    .hub-audience-tag {
        font-size: 0.8rem;
        font-weight: 600;
        color: var(--text-secondary, #64748b);
    }

    .hub-card-title {
        font-size: 1.35rem;
        font-weight: 700;
        margin: 0.75rem 0 0.5rem;
        display: flex;
        align-items: center;
        gap: 0.6rem;
    }

    .hub-card-desc {
        color: var(--text-secondary, #64748b);
        font-size: 0.95rem;
        line-height: 1.6;
        margin-bottom: 0.75rem;
    }

    .hub-card-list {
        margin: 0;
        padding-left: 1.2rem;
        font-size: 0.88rem;
        color: var(--text-secondary, #64748b);
        line-height: 1.65;
    }

    .hub-reasoning-box {
        background: var(--bg-card, var(--surface-card, rgba(255, 255, 255, 0.85)));
        border: 1px solid var(--border-color, rgba(148, 163, 184, 0.25));
        border-radius: 1rem;
        overflow: hidden;
    }

    .hub-tablist {
        display: flex;
        flex-wrap: wrap;
        border-bottom: 1px solid var(--border-color, rgba(148, 163, 184, 0.25));
        background: var(--bg-secondary, rgba(148, 163, 184, 0.06));
    }

    .hub-tab {
        appearance: none;
        background: transparent;
        border: none;
        border-bottom: 3px solid transparent;
        padding: 0.95rem 1.25rem;
        font-size: 0.95rem;
        font-weight: 600;
        color: var(--text-secondary, #64748b);
        cursor: pointer;
        transition: color 0.15s ease, border-color 0.15s ease;
    }

    .hub-tab:hover {
        color: var(--text-primary, inherit);
    }

    .hub-tab[aria-selected="true"] {
        color: var(--color-primary, #4f46e5);
        border-bottom-color: var(--color-primary, #4f46e5);
    }

    .hub-tab:focus-visible,
    .hub-card a:focus-visible,
    .hub-strip a:focus-visible {
        outline: 3px solid var(--color-primary, #4f46e5);
        outline-offset: 2px;
    }

    .hub-tabpanel {
        padding: 1.75rem;
    }

    .hub-tabpanel[hidden] {
        display: none;
    }

    .hub-tabpanel h3 {
        font-size: 1.2rem;
        font-weight: 700;
        margin-bottom: 0.65rem;
    }

    .hub-tabpanel p {
        color: var(--text-secondary, #64748b);
        line-height: 1.7;
        margin-bottom: 0.85rem;
        max-width: 55rem;
    }

    .hub-benefit-pill {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        font-size: 0.85rem;
        padding: 0.45rem 0.85rem;
        border-radius: 0.5rem;
        background: var(--bg-secondary, rgba(79, 70, 229, 0.08));
        border: 1px solid var(--border-color, rgba(148, 163, 184, 0.25));
    }

    .hub-strip {
        background: var(--bg-card, var(--surface-card, rgba(255, 255, 255, 0.85)));
        border: 1px solid var(--border-color, rgba(148, 163, 184, 0.25));
        border-radius: 1rem;
        padding: 1.75rem;
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 1.25rem;
    }

    .hub-strip-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 0.75rem;
    }
</style>

<!-- AURORA HERO SECTION (Matches existing site styling) -->
<div id="hero-section" class="hero-section">
    <a href="#main-content" class="hero-skip-link">Skip to Ecosystem Hub</a>

    <div class="hero-bg noise-grain" id="hero-bg">
        <div data-speed="0.05" class="hero-blob hero-blob-1"></div>
        <div data-speed="-0.03" class="hero-blob hero-blob-2"></div>
        <div data-speed="0.04" class="hero-blob hero-blob-3"></div>
    </div>

    <div class="container hero-content" style="z-index: 10;">
        <div class="hero-pill animate-reveal" tabindex="0" role="status">
            <span class="hero-ping-dot" aria-hidden="true">
                <span class="ping-anim"></span>
                <span class="ping-core"></span>
            </span>
            <span class="hero-pill-text">TEST HUB PREVIEW · CENTRAL DIRECTORY</span>
        </div>

        <h1 class="hero-title animate-reveal">
            One Mission. <br />
            <span class="hero-title-highlight">Three Focused Sites.</span>
        </h1>

        <p class="hero-subtitle animate-reveal">
            Welcome to the central hub for our educational ecosystem. Explore our dedicated Learning,
            Digital Library, and Research sites—and learn the reasoning behind each change.
        </p>

        <div class="hero-actions animate-reveal">
            <a href="#platforms" class="btn-premium btn-primary">
                <span>Explore Platforms</span>
                <i class="fas fa-arrow-down hero-arrow-icon" aria-hidden="true"></i>
            </a>
            <a href="#reasoning" class="btn-premium btn-secondary">
                <i class="fas fa-lightbulb" style="margin-right: 0.5rem; opacity: 0.8;" aria-hidden="true"></i>
                Why We Separated
            </a>
        </div>

        <div class="hero-stats animate-reveal" role="region" aria-label="Ecosystem Overview">
            <div class="stats-card glass-panel">
                <span class="stat-value text-primary">2,835+</span>
                <span class="stat-label">Pre-K–12 Lessons</span>
            </div>
            <div class="stats-card glass-panel">
                <span class="stat-value text-primary">122+</span>
                <span class="stat-label">Digital Library Texts</span>
            </div>
            <div class="stats-card glass-panel">
                <span class="stat-value text-primary">2</span>
                <span class="stat-label">Research Journals</span>
            </div>
        </div>
    </div>
</div>

<!-- MAIN CONTENT -->
<main class="main-content-container" id="main-content" tabindex="-1">

    <!-- PLATFORM DIRECTORY -->
    <section id="platforms" class="hub-section" aria-labelledby="platforms-heading">
        <div class="hub-section-header">
            <h2 id="platforms-heading" class="hub-section-title">Explore the Ecosystem</h2>
            <p class="hub-section-subtitle">
                Each pillar lives on its own focused site so students, readers, and researchers get a tailored, distraction-free experience.
            </p>
        </div>

        <div class="hub-cards-grid">
            <!-- Learning -->
            <article class="hub-card">
                <div>
                    <div class="hub-card-top">
                        <span class="hub-domain-badge">learn.domainname.com</span>
                        <span class="hub-audience-tag">Students · Parents · Teachers</span>
                    </div>
                    <h3 class="hub-card-title">
                        <i class="fas fa-graduation-cap" aria-hidden="true"></i>
                        Hesten's Learning
                    </h3>
                    <p class="hub-card-desc">
                        Structured Pre-K through Grade 12 curriculum, standards explorer, diagnostics, manipulatives, and synchronized role hubs.
                    </p>
                    <ul class="hub-card-list">
                        <li>Pre-K–12 Math, ELA, Science &amp; Social Studies</li>
                        <li>Parent accommodations &amp; teacher roster sync</li>
                        <li>Untimed, low-anxiety UDL study tools</li>
                    </ul>
                </div>
                <a href="/index.php" class="btn-premium btn-primary" style="justify-content: center;">
                    <span>Launch Learning (Current Root)</span>
                    <i class="fas fa-arrow-right" style="margin-left: 0.5rem;" aria-hidden="true"></i>
                </a>
            </article>

            <!-- Digital Library -->
            <article class="hub-card">
                <div>
                    <div class="hub-card-top">
                        <span class="hub-domain-badge">library.domainname.com</span>
                        <span class="hub-audience-tag">Readers · Educators</span>
                    </div>
                    <h3 class="hub-card-title">
                        <i class="fas fa-book-open" aria-hidden="true"></i>
                        Digital Library
                    </h3>
                    <p class="hub-card-desc">
                        A calm, dedicated digital library featuring subject research desks, Lexile-aware reading views, bookmarks, and study notebooks.
                    </p>
                    <ul class="hub-card-list">
                        <li>122+ accessible reading pages &amp; books</li>
                        <li>OpenDyslexic, bionic reading &amp; Irlen tints</li>
                        <li>Offline-ready reading shelf &amp; citations</li>
                    </ul>
                </div>
                <a href="/library/" class="btn-premium btn-secondary" style="justify-content: center;">
                    <span>Open Digital Library</span>
                    <i class="fas fa-arrow-right" style="margin-left: 0.5rem;" aria-hidden="true"></i>
                </a>
            </article>

            <!-- Research -->
            <article class="hub-card">
                <div>
                    <div class="hub-card-top">
                        <span class="hub-domain-badge">research.domainname.com</span>
                        <span class="hub-audience-tag">Researchers · Academics</span>
                    </div>
                    <h3 class="hub-card-title">
                        <i class="fas fa-microscope" aria-hidden="true"></i>
                        Research &amp; Journals
                    </h3>
                    <p class="hub-card-desc">
                        Open-access publishing portal dedicated to dyslexia, dysgraphia, motor skills, and inclusive educational research.
                    </p>
                    <ul class="hub-card-list">
                        <li>Home of <em>DLDR</em> &amp; <em>DSMS</em> journals</li>
                        <li>Structured papers, abstracts &amp; citations</li>
                        <li>Dedicated scholarly indexing</li>
                    </ul>
                </div>
                <a href="/research/" class="btn-premium btn-secondary" style="justify-content: center;">
                    <span>Explore Research</span>
                    <i class="fas fa-arrow-right" style="margin-left: 0.5rem;" aria-hidden="true"></i>
                </a>
            </article>
        </div>
    </section>

    <!-- REASONING & ARCHITECTURAL TRANSPARENCY -->
    <section id="reasoning" class="hub-section" aria-labelledby="reasoning-heading">
        <div class="hub-section-header">
            <h2 id="reasoning-heading" class="hub-section-title">Why We Separated Each Site</h2>
            <p class="hub-section-subtitle">
                Every structural change is made intentionally to reduce cognitive load and serve each audience better.
            </p>
        </div>

        <div class="hub-reasoning-box">
            <div class="hub-tablist" role="tablist" aria-label="Reasoning for each platform change">
                <button type="button" class="hub-tab" role="tab" id="tab-hub" aria-selected="true" aria-controls="panel-hub">
                    Why a Central Hub?
                </button>
                <button type="button" class="hub-tab" role="tab" id="tab-learn" aria-selected="false" aria-controls="panel-learn" tabindex="-1">
                    Why Move Learning?
                </button>
                <button type="button" class="hub-tab" role="tab" id="tab-library" aria-selected="false" aria-controls="panel-library" tabindex="-1">
                    Why Separate Library?
                </button>
                <button type="button" class="hub-tab" role="tab" id="tab-research" aria-selected="false" aria-controls="panel-research" tabindex="-1">
                    Why Separate Research?
                </button>
            </div>

            <div class="hub-tabpanel" role="tabpanel" id="panel-hub" aria-labelledby="tab-hub">
                <h3>A Single Front Door Without Cognitive Overload</h3>
                <p>
                    As the platform grew to thousands of lessons, a full digital library, and academic journals, putting everything
                    on one homepage made navigation heavier for everyone. Making <code>domainname.com</code> a central hub gives
                    visitors a clear map of the ecosystem, our accessibility mission, and the reasoning behind each decision.
                </p>
                <div class="hub-benefit-pill">
                    <i class="fas fa-check-circle" aria-hidden="true"></i>
                    <span><strong>Key Benefit:</strong> Clear onboarding + a permanent home for updates, policies, and help guides.</span>
                </div>
            </div>

            <div class="hub-tabpanel" role="tabpanel" id="panel-learn" aria-labelledby="tab-learn" hidden>
                <h3>A Focused Pre-K–12 Study Environment (learn.domainname.com)</h3>
                <p>
                    Students, parents, and teachers need a calm, predictable workspace for lessons, diagnostics, standards tracking,
                    and accommodations. Moving Learning to <code>learn.</code> keeps classroom tools front-and-center without
                    competing with library catalogs or research papers.
                </p>
                <div class="hub-benefit-pill">
                    <i class="fas fa-check-circle" aria-hidden="true"></i>
                    <span><strong>Key Benefit:</strong> Faster navigation, dedicated offline lesson caching, and clean student/parent/teacher sync.</span>
                </div>
            </div>

            <div class="hub-tabpanel" role="tabpanel" id="panel-library" aria-labelledby="tab-library" hidden>
                <h3>A Calm, Dedicated Reading Space (library.domainname.com)</h3>
                <p>
                    Readers visiting for books, subject research desks, or Lexile-adjusted texts shouldn't have to wade through
                    grade-level math or teacher rosters. Giving the Digital Library its own site lets reading accommodations—OpenDyslexic,
                    bionic reading, Irlen tints, and study notebooks—take center stage.
                </p>
                <div class="hub-benefit-pill">
                    <i class="fas fa-check-circle" aria-hidden="true"></i>
                    <span><strong>Key Benefit:</strong> Independent offline reading shelf (PWA) and distraction-free reading experience.</span>
                </div>
            </div>

            <div class="hub-tabpanel" role="tabpanel" id="panel-research" aria-labelledby="tab-research" hidden>
                <h3>Academic Credibility &amp; Open Publishing (research.domainname.com)</h3>
                <p>
                    Journals like <em>DLDR</em> and <em>DSMS</em> serve researchers, educators, and clinicians. Separating Research
                    into its own portal gives papers cleaner citations, dedicated scholarly SEO indexing, and room to grow into a
                    full open-access publishing hub while maintaining full WCAG accessibility.
                </p>
                <div class="hub-benefit-pill">
                    <i class="fas fa-check-circle" aria-hidden="true"></i>
                    <span><strong>Key Benefit:</strong> Professional academic presentation with full WCAG AA/AAA accessibility.</span>
                </div>
            </div>
        </div>
    </section>

    <!-- UPDATES & HELP CENTER STRIP -->
    <section class="hub-strip" aria-labelledby="updates-strip-heading">
        <div>
            <h2 id="updates-strip-heading" style="font-size: 1.25rem; font-weight: 700; margin-bottom: 0.25rem;">
                Platform Updates &amp; Help Center
            </h2>
            <p style="color: var(--text-secondary, #64748b); font-size: 0.95rem; margin: 0;">
                Follow every release, architectural proposal, and user guide across the ecosystem.
            </p>
        </div>
        <div class="hub-strip-actions">
            <a href="/updates/" class="btn-premium btn-secondary">
                <i class="fas fa-bullhorn" style="margin-right: 0.5rem;" aria-hidden="true"></i>
                Updates Portal
            </a>
            <a href="/pages/help-center.php" class="btn-premium btn-secondary">
                <i class="fas fa-life-ring" style="margin-right: 0.5rem;" aria-hidden="true"></i>
                Help Center
            </a>
        </div>
    </section>

</main>

<script>
    (function () {
        const tabs = Array.from(document.querySelectorAll('.hub-tab'));
        const panels = Array.from(document.querySelectorAll('.hub-tabpanel'));

        function activateTab(tab) {
            tabs.forEach((t) => {
                const isSelected = t === tab;
                t.setAttribute('aria-selected', String(isSelected));
                t.tabIndex = isSelected ? 0 : -1;
            });
            panels.forEach((p) => {
                p.hidden = p.id !== tab.getAttribute('aria-controls');
            });
        }

        tabs.forEach((tab, index) => {
            tab.addEventListener('click', () => activateTab(tab));
            tab.addEventListener('keydown', (e) => {
                let nextIndex = null;
                if (e.key === 'ArrowRight') nextIndex = (index + 1) % tabs.length;
                if (e.key === 'ArrowLeft') nextIndex = (index - 1 + tabs.length) % tabs.length;
                if (e.key === 'Home') nextIndex = 0;
                if (e.key === 'End') nextIndex = tabs.length - 1;
                if (nextIndex !== null) {
                    e.preventDefault();
                    tabs[nextIndex].focus();
                    activateTab(tabs[nextIndex]);
                }
            });
        });
    })();
</script>

<?php include 'src/footer.php'; ?>
