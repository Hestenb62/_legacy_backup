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
  <title>Student Profile &amp; P2P Share — Ben Here Pilot</title>
  <link rel="stylesheet" href="styles.css">
</head>
<body>
  <a href="#main-content" class="skip-link">Skip to main content</a>
  <header id="pilot-header" class="site-header"></header>

  <main id="main-content" class="container">
    <h1>Student Profile &amp; P2P Share</h1>
    <p>Manage your learning profile, review your mock test mastery, and share live progress directly with a teacher or parent.</p>

    <div class="grid grid-2">
      <!-- Left Column: Student Profile & Progress -->
      <section class="card" aria-labelledby="profile-heading">
        <div class="card-header">
          <div style="display: flex; align-items: center; gap: 12px;">
            <div class="avatar-circle" id="profile-avatar" aria-hidden="true">B</div>
            <div>
              <h2 id="profile-heading" style="margin-bottom: 2px;">Ben</h2>
              <span class="badge badge-info" id="profile-level-badge">Level 2 &bull; 120 XP</span>
            </div>
          </div>
          <a href="mock-test.php" class="btn btn-secondary btn-sm">Take Mock Test</a>
        </div>

        <form id="profile-form">
          <div class="grid grid-2">
            <div class="form-group">
              <label for="input-name">Student Name</label>
              <input type="text" id="input-name" required maxlength="40">
            </div>
            <div class="form-group">
              <label for="input-grade">Grade Level</label>
              <select id="input-grade">
                <option value="K">Kindergarten</option>
                <option value="1">Grade 1</option>
                <option value="2">Grade 2</option>
                <option value="3">Grade 3</option>
                <option value="4">Grade 4</option>
                <option value="5">Grade 5</option>
                <option value="6">Grade 6</option>
                <option value="7">Grade 7</option>
                <option value="8">Grade 8</option>
              </select>
            </div>
          </div>

          <div class="form-group">
            <label for="input-color">Avatar Color</label>
            <select id="input-color">
              <option value="#1d4ed8">Royal Blue</option>
              <option value="#7c3aed">Violet</option>
              <option value="#0f766e">Teal</option>
              <option value="#be185d">Berry</option>
              <option value="#b45309">Amber</option>
            </select>
          </div>

          <button type="submit" class="btn btn-primary btn-sm">Save Profile</button>
          <span id="profile-save-msg" role="status" aria-live="polite" style="margin-left: 10px; font-weight: 700;"></span>
        </form>

        <hr style="margin: 20px 0; border: 0; border-top: 1px solid var(--border-color);">

        <h3>Standards Mastery</h3>
        <div id="mastery-list" style="margin-bottom: 18px;"></div>

        <h3>Active Accommodations</h3>
        <div id="student-accommodations-list" style="margin-bottom: 18px;"></div>

        <h3>Recent Mock Tests</h3>
        <div id="history-list"></div>
      </section>

      <!-- Right Column: P2P Sharing Controls -->
      <section class="card" aria-labelledby="p2p-heading">
        <div class="card-header">
          <h2 id="p2p-heading">P2P Progress Sharing</h2>
          <span id="p2p-status-badge" class="badge badge-warning" role="status" aria-live="polite">Disconnected</span>
        </div>

        <p id="p2p-status-detail" style="font-size: 0.9rem;">
          Choose what you want to share, then connect to your Teacher or Parent tab/device.
        </p>

        <!-- Privacy / Granular Share Controls -->
        <fieldset style="border: 1px solid var(--border-color); border-radius: var(--radius-sm); padding: 12px; margin-bottom: 16px;">
          <legend style="font-weight: 800; padding: 0 6px;">Data to Share</legend>
          <label class="checkbox-row" for="share-profile">
            <input type="checkbox" id="share-profile" checked>
            <span>Profile Info (Name &amp; Grade)</span>
          </label>
          <label class="checkbox-row" for="share-scores">
            <input type="checkbox" id="share-scores" checked>
            <span>XP, Level &amp; Mock Test Scores</span>
          </label>
          <label class="checkbox-row" for="share-mastery">
            <input type="checkbox" id="share-mastery" checked>
            <span>Standards Mastery Breakdown</span>
          </label>
          <label class="checkbox-row" for="share-accommodations">
            <input type="checkbox" id="share-accommodations" checked>
            <span>Learning Accommodations</span>
          </label>
        </fieldset>

        <!-- Mode Tabs -->
        <div class="tab-list" role="tablist" aria-label="P2P Connection Method">
          <button type="button" class="btn btn-secondary btn-sm tab-btn" role="tab" id="tab-room" aria-selected="true" aria-controls="panel-room">
            Room Code (Same Browser)
          </button>
          <button type="button" class="btn btn-secondary btn-sm tab-btn" role="tab" id="tab-manual" aria-selected="false" aria-controls="panel-manual">
            Cross-Device SDP Code
          </button>
        </div>

        <!-- Tab 1: Room Code -->
        <div id="panel-room" role="tabpanel" aria-labelledby="tab-room">
          <div class="form-group">
            <label for="room-code-input">Shared Room Code</label>
            <input type="text" id="room-code-input" value="BEN123" maxlength="16" aria-describedby="room-help">
            <small id="room-help" style="color: var(--text-muted);">
              Enter the same code on the Teacher/Parent page in another tab to auto-pair over WebRTC.
            </small>
          </div>
          <div class="btn-group">
            <button type="button" class="btn btn-primary" id="btn-room-connect">Connect via Room Code</button>
            <button type="button" class="btn btn-danger" id="btn-disconnect" disabled>Disconnect</button>
            <button type="button" class="btn btn-secondary btn-sm" id="btn-forget-p2p">Forget Saved Codes</button>
          </div>
        </div>

        <!-- Tab 2: Cross-Device Manual SDP -->
        <div id="panel-manual" role="tabpanel" aria-labelledby="tab-manual" hidden>
          <div class="form-group">
            <button type="button" class="btn btn-primary btn-sm" id="btn-create-offer">1. Generate Share Offer Code</button>
          </div>
          <div class="form-group">
            <label for="offer-output">2. Copy &amp; Send Offer Code to Teacher/Parent</label>
            <textarea id="offer-output" class="mono" readonly placeholder="Click 'Generate Share Offer Code' above..."></textarea>
            <button type="button" class="btn btn-secondary btn-sm" id="btn-copy-offer" style="margin-top: 6px;">Copy Offer Code</button>
          </div>
          <div class="form-group">
            <label for="answer-input">3. Paste Answer Code from Teacher/Parent</label>
            <textarea id="answer-input" class="mono" placeholder="Paste the Answer Code here..."></textarea>
            <button type="button" class="btn btn-success btn-sm" id="btn-accept-answer" style="margin-top: 6px;">Complete P2P Connection</button>
          </div>
        </div>

        <hr style="margin: 20px 0; border: 0; border-top: 1px solid var(--border-color);">

        <div class="btn-group">
          <button type="button" class="btn btn-success" id="btn-push-now" disabled>Push Live Update Now</button>
        </div>

        <div id="p2p-log" class="status-banner" role="log" aria-live="polite" style="margin-top: 14px; font-size: 0.9rem;">
          <span>Waiting to connect...</span>
        </div>
      </section>
    </div>
  </main>

  <footer id="pilot-footer" class="site-footer"></footer>

  <script src="shared.js"></script>
  <script>
    (function () {
      BenHere.renderChrome('profile');

      const logEl = document.getElementById('p2p-log');
      const statusBadge = document.getElementById('p2p-status-badge');
      const statusDetail = document.getElementById('p2p-status-detail');
      const pushBtn = document.getElementById('btn-push-now');
      const disconnectBtn = document.getElementById('btn-disconnect');

      function addLog(msg) {
        const time = new Date().toLocaleTimeString();
        logEl.innerHTML = `<span><strong>[${time}]</strong> ${BenHere.escapeHTML(msg)}</span>`;
      }

      function renderProfileData() {
        const p = BenHere.getProfile();
        const g = BenHere.getGamification();
        const m = BenHere.getMastery();
        const acc = BenHere.getAccommodations();
        const hist = BenHere.getTestHistory();

        document.getElementById('profile-heading').textContent = `${p.firstName} (Grade ${p.grade})`;
        document.getElementById('profile-level-badge').textContent = `Level ${g.level} • ${g.xp} XP`;

        const avatar = document.getElementById('profile-avatar');
        avatar.textContent = (p.firstName || 'S').charAt(0).toUpperCase();
        avatar.style.backgroundColor = p.avatarColor || '#1d4ed8';

        document.getElementById('input-name').value = p.firstName || '';
        document.getElementById('input-grade').value = p.grade || '5';
        document.getElementById('input-color').value = p.avatarColor || '#1d4ed8';

        const masteryEl = document.getElementById('mastery-list');
        const codes = Object.keys(m);
        if (codes.length === 0) {
          masteryEl.innerHTML = '<p>No standards recorded yet. Take a mock test to begin.</p>';
        } else {
          masteryEl.innerHTML = codes
            .map((code) => {
              const pct = Number(m[code]) || 0;
              return `
                <div style="margin-bottom: 10px;">
                  <div style="display:flex; justify-content:space-between; font-weight:700; font-size:0.9rem;">
                    <span>${BenHere.escapeHTML(code)}</span>
                    <span>${pct}%</span>
                  </div>
                  <div class="progress-track">
                    <div class="progress-fill" style="width:${pct}%;"></div>
                  </div>
                </div>
              `;
            })
            .join('');
        }

        const accEl = document.getElementById('student-accommodations-list');
        if (acc.length === 0) {
          accEl.innerHTML = '<p style="font-size:0.9rem;">None active. Teachers or parents can send accommodations over P2P.</p>';
        } else {
          accEl.innerHTML = acc
            .map((id) => {
              const found = BenHere.ACCOMMODATION_CATALOG.find((a) => a.id === id);
              return `<span class="badge badge-info" style="margin: 2px 4px 2px 0;">${BenHere.escapeHTML(found ? found.label : id)}</span>`;
            })
            .join('');
        }

        const histEl = document.getElementById('history-list');
        if (hist.length === 0) {
          histEl.innerHTML = '<p style="font-size:0.9rem;">No mock tests completed yet.</p>';
        } else {
          histEl.innerHTML = hist
            .slice(0, 4)
            .map((item) => `
              <div class="status-banner" style="margin-bottom:8px; padding:8px 12px;">
                <span><strong>${BenHere.escapeHTML(item.subject)}</strong>: ${item.correctCount}/${item.total} (${item.scorePct}%)</span>
                <span class="badge badge-success">+${item.xpEarned} XP</span>
              </div>
            `)
            .join('');
        }
      }

      renderProfileData();
      window.addEventListener('storage', renderProfileData);
      window.addEventListener('hl:data-sync', renderProfileData);

      document.getElementById('profile-form').addEventListener('submit', (e) => {
        e.preventDefault();
        BenHere.saveProfile({
          firstName: document.getElementById('input-name').value.trim() || 'Student',
          grade: document.getElementById('input-grade').value,
          avatarColor: document.getElementById('input-color').value
        });
        document.getElementById('profile-save-msg').textContent = 'Saved!';
        setTimeout(() => {
          document.getElementById('profile-save-msg').textContent = '';
        }, 2000);
        pushProgressIfConnected();
      });

      const tabRoom = document.getElementById('tab-room');
      const tabManual = document.getElementById('tab-manual');
      const panelRoom = document.getElementById('panel-room');
      const panelManual = document.getElementById('panel-manual');

      function switchTab(mode, persist = true) {
        const isRoom = mode === 'room';
        tabRoom.setAttribute('aria-selected', isRoom ? 'true' : 'false');
        tabManual.setAttribute('aria-selected', isRoom ? 'false' : 'true');
        panelRoom.hidden = !isRoom;
        panelManual.hidden = isRoom;
        if (persist) {
          BenHere.saveP2PState('student', { mode });
        }
      }

      tabRoom.addEventListener('click', () => switchTab('room'));
      tabManual.addEventListener('click', () => switchTab('manual'));

      // Restore saved P2P state from localStorage (Room Code, mode, share options)
      // Note: SDP Offer/Answer codes are single-use per browser session and cannot survive reload.
      const savedP2P = BenHere.getP2PState('student');
      document.getElementById('room-code-input').value = savedP2P.roomCode || 'BEN123';
      if (savedP2P.shareOptions) {
        document.getElementById('share-profile').checked = savedP2P.shareOptions.includeProfile !== false;
        document.getElementById('share-scores').checked = savedP2P.shareOptions.includeScores !== false;
        document.getElementById('share-mastery').checked = savedP2P.shareOptions.includeMastery !== false;
        document.getElementById('share-accommodations').checked = savedP2P.shareOptions.includeAccommodations !== false;
      }
      if (savedP2P.mode === 'manual') {
        switchTab('manual', false);
      }

      function persistShareOptions() {
        BenHere.saveP2PState('student', { shareOptions: getShareOptions() });
      }
      ['share-profile', 'share-scores', 'share-mastery', 'share-accommodations'].forEach((id) => {
        document.getElementById(id).addEventListener('change', () => {
          persistShareOptions();
          pushProgressIfConnected();
        });
      });

      document.getElementById('room-code-input').addEventListener('input', (e) => {
        BenHere.saveP2PState('student', { roomCode: e.target.value.trim().toUpperCase() });
      });

      function getShareOptions() {
        return {
          includeProfile: document.getElementById('share-profile').checked,
          includeScores: document.getElementById('share-scores').checked,
          includeMastery: document.getElementById('share-mastery').checked,
          includeAccommodations: document.getElementById('share-accommodations').checked
        };
      }

      const peer = new BenHere.P2PPeer({
        role: 'student',
        onStatus: (state, detail) => {
          statusDetail.textContent = detail || state;
          if (state === 'connected') {
            statusBadge.className = 'badge badge-success';
            statusBadge.textContent = 'Connected (P2P)';
            pushBtn.disabled = false;
            disconnectBtn.disabled = false;
            addLog('Connected! Sending initial progress packet...');
            pushProgressIfConnected();
          } else if (state === 'connecting') {
            statusBadge.className = 'badge badge-info';
            statusBadge.textContent = 'Connecting...';
            disconnectBtn.disabled = false;
          } else {
            statusBadge.className = 'badge badge-warning';
            statusBadge.textContent = 'Disconnected';
            pushBtn.disabled = true;
            disconnectBtn.disabled = true;
          }
        },
        onLocalCode: (code) => {
          document.getElementById('offer-output').value = code;
          BenHere.saveP2PState('student', { offerCode: code });
        },
        onMessage: (msg) => {
          if (msg && msg.type === 'hl-teacher-feedback-v1') {
            if (Array.isArray(msg.accommodations)) {
              BenHere.saveAccommodations(msg.accommodations);
            }
            addLog(`Received update from ${msg.senderRole || 'Teacher'}: ${msg.note || 'Accommodations updated.'}`);
            renderProfileData();
          }
        }
      });

      function pushProgressIfConnected() {
        if (peer.state !== 'connected') return;
        const packet = BenHere.buildSharePacket(getShareOptions());
        if (peer.send(packet)) {
          BenHere.saveP2PState('student', { lastSyncedAt: new Date().toISOString() });
          addLog(`Sent progress update (${packet.profile.firstName}, ${Object.keys(packet.mastery).length} standards).`);
        }
      }

      document.getElementById('btn-room-connect').addEventListener('click', () => {
        const code = document.getElementById('room-code-input').value.trim().toUpperCase();
        BenHere.saveP2PState('student', { roomCode: code, autoReconnect: true, mode: 'room' });
        peer.joinRoom(code);
        addLog(`Waiting in room ${code} for Teacher/Parent (auto-reconnect enabled)...`);
      });

      document.getElementById('btn-disconnect').addEventListener('click', () => {
        BenHere.saveP2PState('student', { autoReconnect: false });
        peer.disconnect();
        addLog('P2P session disconnected (auto-reconnect paused).');
      });

      document.getElementById('btn-forget-p2p').addEventListener('click', () => {
        peer.disconnect();
        BenHere.clearP2PState('student');
        document.getElementById('room-code-input').value = 'BEN123';
        document.getElementById('offer-output').value = '';
        document.getElementById('answer-input').value = '';
        addLog('Saved P2P codes cleared.');
      });

      // Auto-reconnect on reload if previously connected via Room Code
      if (savedP2P.autoReconnect && savedP2P.roomCode) {
        peer.joinRoom(savedP2P.roomCode);
        addLog(`Auto-reconnecting to room ${savedP2P.roomCode}...`);
      }

      document.getElementById('btn-push-now').addEventListener('click', pushProgressIfConnected);

      document.getElementById('btn-create-offer').addEventListener('click', async () => {
        const btn = document.getElementById('btn-create-offer');
        btn.disabled = true;
        btn.textContent = 'Generating Offer...';
        try {
          BenHere.saveP2PState('student', { autoReconnect: false, mode: 'manual' });
          await peer.startAsStudentOffer(false);
          addLog('Offer Code generated. Copy and send it to the Teacher/Parent.');
        } catch (err) {
          addLog('Failed to generate Offer Code: ' + err.message);
        } finally {
          btn.disabled = false;
          btn.textContent = '1. Generate Share Offer Code';
        }
      });

      document.getElementById('btn-copy-offer').addEventListener('click', async () => {
        const el = document.getElementById('offer-output');
        if (!el.value) return;
        try {
          await navigator.clipboard.writeText(el.value);
        } catch {
          el.select();
          document.execCommand('copy');
        }
        addLog('Offer Code copied to clipboard.');
      });

      document.getElementById('btn-accept-answer').addEventListener('click', async () => {
        const ans = document.getElementById('answer-input').value;
        if (!ans.trim()) {
          addLog('Please paste the Answer Code from the Teacher/Parent first.');
          return;
        }
        try {
          await peer.acceptAnswerCode(ans);
          addLog('Answer Code accepted. Completing P2P connection...');
        } catch (err) {
          addLog('Could not accept Answer Code: ' + err.message + ' (Click "1. Generate Share Offer Code" first if you reloaded the page.)');
        }
      });
    })();
  </script>
</body>
</html>
