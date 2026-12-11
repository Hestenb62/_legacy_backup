<!-- Persistent Lower-Right Site Notice Popup (Returns on every page load) -->
<aside id="hl-site-notice"
    class="hl-site-notice no-print print-hidden"
    role="region"
    aria-label="Active Site Notice"
    aria-live="polite">
    <div class="hl-site-notice-header">
        <div class="hl-site-notice-title-wrap">
            <i class="fas fa-exclamation-triangle hl-site-notice-icon" aria-hidden="true"></i>
            <span class="hl-site-notice-title">Active Maintenance Notice</span>
        </div>
        <button type="button"
            id="hl-site-notice-close"
            class="hl-site-notice-close"
            aria-label="Close notice (will reappear on next page load)"
            title="Close notice">
            <i class="fas fa-times" aria-hidden="true"></i>
        </button>
    </div>
    <div class="hl-site-notice-body">
        <p>
            Please note there are currently some <strong>missing or incorrect links</strong> and
            <strong>data sync issues</strong> (including page printing, student mastery, the library, and more).
        </p>
        <p>
            All issues are actively being worked on. If you encounter one, please email
            <a id="hl-site-notice-email"
               href="mailto:admin@hestena62.com?subject=Issue%20Report%20-%20Hesten's%20Learning"
               class="hl-site-notice-link">admin@hestena62.com</a>
            with the details, a screenshot (if you wish), and either the page name or link.
        </p>
    </div>
</aside>

<style>
    .hl-site-notice {
        position: fixed;
        bottom: 1.5rem;
        right: 5.5rem;
        z-index: 65;
        width: min(23rem, calc(100vw - 7rem));
        background-color: var(--color-bg-surface, #ffffff);
        color: var(--color-text-main, #0f172a);
        border: 2px solid var(--color-warning, #d97706);
        border-radius: var(--radius-xl, 1rem);
        box-shadow: var(--shadow-xl, 0 20px 25px -5px rgba(0, 0, 0, 0.2));
        padding: 0.9rem 1rem;
        font-size: 0.875rem;
        line-height: 1.45;
        box-sizing: border-box;
    }

    .hl-site-notice[hidden] {
        display: none !important;
    }

    .hl-site-notice-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.75rem;
        margin-bottom: 0.5rem;
    }

    .hl-site-notice-title-wrap {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        font-weight: 700;
        font-size: 0.95rem;
    }

    .hl-site-notice-icon {
        color: var(--color-warning, #d97706);
        flex-shrink: 0;
    }

    .hl-site-notice-close {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 2rem;
        height: 2rem;
        min-width: 2rem;
        border-radius: var(--radius-md, 0.5rem);
        border: 1px solid var(--color-border, rgba(148, 163, 184, 0.4));
        background-color: transparent;
        color: var(--color-text-main, #0f172a);
        cursor: pointer;
        transition: background-color 0.15s ease, border-color 0.15s ease;
    }

    .hl-site-notice-close:hover {
        background-color: var(--color-bg-elevated, rgba(148, 163, 184, 0.15));
    }

    .hl-site-notice-close:focus-visible,
    .hl-site-notice-link:focus-visible {
        outline: 2px solid var(--color-primary, #4f46e5);
        outline-offset: 2px;
    }

    .hl-site-notice-body p {
        margin: 0 0 0.45rem 0;
    }

    .hl-site-notice-body p:last-child {
        margin-bottom: 0;
    }

    .hl-site-notice-link {
        color: var(--color-primary, #4f46e5);
        font-weight: 700;
        text-decoration: underline;
        word-break: break-word;
    }

    @media (max-width: 639px) {
        .hl-site-notice {
            right: 1rem;
            left: 1rem;
            bottom: 5.5rem;
            width: auto;
        }
    }

    @media print {
        .hl-site-notice {
            display: none !important;
        }
    }
</style>

<script>
    (function () {
        const notice = document.getElementById('hl-site-notice');
        const closeBtn = document.getElementById('hl-site-notice-close');
        const emailLink = document.getElementById('hl-site-notice-email');
        if (!notice || !closeBtn) return;

        // Pre-fill mailto body with current page URL so users have it ready
        if (emailLink) {
            try {
                const pageUrl = encodeURIComponent(window.location.href);
                const pageTitle = encodeURIComponent(document.title || 'Unknown Page');
                emailLink.href = `mailto:admin@hestena62.com?subject=Issue%20Report%20-%20${pageTitle}&body=Page%20Link%3A%20${pageUrl}%0A%0ADetails%3A%20`;
            } catch (e) { }
        }

        function dismissForCurrentView() {
            notice.setAttribute('hidden', '');
        }

        closeBtn.addEventListener('click', dismissForCurrentView);

        notice.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') {
                dismissForCurrentView();
            }
        });
    })();
</script>
