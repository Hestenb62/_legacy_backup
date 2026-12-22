<?php
if (!headers_sent()) {
    header("X-Content-Type-Options: nosniff");
    header("X-Frame-Options: SAMEORIGIN");
    header("Referrer-Policy: strict-origin-when-cross-origin");
}
?>
<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Ben Here — P2P Student Progress Sharing Pilot</title>
  <link rel="stylesheet" href="styles.css">
</head>
<body>
  <a href="#main-content" class="skip-link">Skip to main content</a>
  <header id="pilot-header" class="site-header"></header>

  <main id="main-content" class="container">
    <section class="hero" aria-labelledby="hero-title">
      <div class="card-header">
        <div>
          <h1 id="hero-title">Ben Here: P2P Student Progress Pilot</h1>
          <p>
            A self-contained ecosystem where students complete mock tests, manage their learning profile, and share live progress directly with teachers or parents over WebRTC Peer-to-Peer DataChannels.
          </p>
        </div>
        <span class="badge badge-info" id="hub-profile-badge">Loading profile...</span>
      </div>
      <div class="btn-group">
        <a href="mock-test.php" class="btn btn-primary">Take Mock Test</a>
        <a href="profile.php" class="btn btn-secondary">Student Profile &amp; P2P Share</a>
        <a href="teacher.php" class="btn btn-secondary">Open Teacher / Parent View</a>
      </div>
    </section>

    <section class="grid grid-3" aria-label="Pilot Ecosystem Pages">
      <article class="card">
        <div class="card-header">
          <h2>1. Mock Test</h2>
          <span class="badge badge-success">UDL Ready</span>
        </div>
        <p>
          Practice Math and ELA standards-aligned questions with read-aloud, step-by-step hints, keyboard shortcuts (1–4), and untimed low-anxiety mode.
        </p>
        <p><strong>Updates:</strong> XP, Level, Standards Mastery, and Test History.</p>
        <a href="mock-test.php" class="btn btn-primary btn-sm">Launch Mock Test</a>
      </article>

      <article class="card">
        <div class="card-header">
          <h2>2. Student Profile &amp; Share</h2>
          <span class="badge badge-info">WebRTC Sender</span>
        </div>
        <p>
          View your mastery scores, XP, and accommodations. Choose exactly what to share and connect peer-to-peer with a teacher or parent using a Room Code or manual SDP code.
        </p>
        <p><strong>Privacy:</strong> Granular toggles for profile, scores, mastery, and accommodations.</p>
        <a href="profile.php" class="btn btn-primary btn-sm">Open Student Profile</a>
      </article>

      <article class="card">
        <div class="card-header">
          <h2>3. Teacher &amp; Parent Hub</h2>
          <span class="badge badge-warning">WebRTC Receiver</span>
        </div>
        <p>
          Receive live student progress over P2P, review standards mastery, record diagnostic notes, and push accommodation updates back to the student.
        </p>
        <p><strong>Tip:</strong> Open this page in a second tab or device to test live P2P sync.</p>
        <a href="teacher.php" class="btn btn-primary btn-sm">Open Teacher / Parent</a>
      </article>
    </section>

    <section class="card" style="margin-top: 24px;" aria-labelledby="how-to-test-title">
      <h2 id="how-to-test-title">Quick 2-Tab P2P Test Guide</h2>
      <ol>
        <li>Open <a href="teacher.php" target="_blank" rel="noopener">Teacher / Parent Hub</a> in a new tab and click <strong>Connect via Room Code</strong> (default code: <code>BEN123</code>).</li>
        <li>Open <a href="profile.php">Student Profile &amp; Share</a> in this tab and click <strong>Connect via Room Code</strong> with the same code (<code>BEN123</code>).</li>
        <li>The two tabs establish a real <strong>WebRTC DataChannel</strong> and exchange student progress live.</li>
        <li>Need to connect across two different devices? Use the <strong>Cross-Device SDP Code</strong> tab on both pages to copy/paste Offer &amp; Answer codes.</li>
      </ol>
    </section>
  </main>

  <footer id="pilot-footer" class="site-footer"></footer>

  <script src="shared.js"></script>
  <script>
    (function () {
      BenHere.renderChrome('home');
      function updateBadge() {
        const p = BenHere.getProfile();
        const g = BenHere.getGamification();
        const el = document.getElementById('hub-profile-badge');
        if (el) {
          el.textContent = `${p.firstName} (Grade ${p.grade}) • Level ${g.level} • ${g.xp} XP`;
        }
      }
      updateBadge();
      window.addEventListener('storage', updateBadge);
      window.addEventListener('hl:data-sync', updateBadge);
    })();
  </script>
</body>
</html>
