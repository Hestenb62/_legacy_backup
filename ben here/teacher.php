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
  <title>Teacher &amp; Parent Hub — Ben Here Pilot</title>
  <link rel="stylesheet" href="styles.css">
</head>
<body>
  <a href="#main-content" class="skip-link">Skip to main content</a>
  <header id="pilot-header" class="site-header"></header>

  <main id="main-content" class="container">
    <div class="card-header">
      <div>
        <h1>Teacher &amp; Parent P2P Receiver</h1>
        <p>Connect directly with a student to receive live progress, review standards mastery, and send back accommodations.</p>
      </div>
      <div class="form-group" style="min-width: 200px; margin-bottom: 0;">
        <label for="viewer-role-select">Viewing As</label>
        <select id="viewer-role-select">
          <option value="Teacher">Teacher</option>
          <option value="Parent">Parent / Guardian</option>
        </select>
      </div>
    </div>

    <div class="grid grid-2">
      <!-- Left: P2P Receiver Controls -->
      <section class="card" aria-labelledby="receiver-heading">
        <div class="card-header">
          <h2 id="receiver-heading">Connect to Student</h2>
          <span id="teacher-p2p-badge" class="badge badge-warning" role="status" aria-live="polite">Disconnected</span>
        </div>

        <p id="teacher-p2p-detail" style="font-size: 0.9rem;">
          Join the student's Room Code or paste their Offer Code to start receiving live updates.
        </p>

        <div class="tab-list" role="tablist" aria-label="Receiver Connection Method">
          <button type="button" class="btn btn-secondary btn-sm tab-btn" role="tab" id="t-tab-room" aria-selected="true" aria-controls="t-panel-room">
            Room Code (Same Browser)
          </button>
          <button type="button" class="btn btn-secondary btn-sm tab-btn" role="tab" id="t-tab-manual" aria-selected="false" aria-controls="t-panel-manual">
            Cross-Device SDP Code
          </button>
        </div>

        <div id="t-panel-room" role="tabpanel" aria-labelledby="t-tab-room">
          <div class="form-group">
            <label for="t-room-code">Shared Room Code</label>
            <input type="text" id="t-room-code" value="BEN123" maxlength="16">
          </div>
          <div class="btn-group">
            <button type="button" class="btn btn-primary" id="t-btn-connect">Connect via Room Code</button>
            <button type="button" class="btn btn-danger" id="t-btn-disconnect" disabled>Disconnect</button>
            <button type="button" class="btn btn-secondary btn-sm" id="t-btn-forget">Forget Saved Codes</button>
          </div>
        </div>

        <div id="t-panel-manual" role="tabpanel" aria-labelledby="t-tab-manual" hidden>
          <div class="form-group">
            <label for="t-offer-input">1. Paste Student Offer Code</label>
            <textarea id="t-offer-input" class="mono" placeholder="Paste Student's Offer Code here..."></textarea>
            <button type="button" class="btn btn-primary btn-sm" id="t-btn-accept-offer" style="margin-top: 6px;">2. Accept &amp; Generate Answer Code</button>
          </div>
          <div class="form-group">
            <label for="t-answer-output">3. Copy &amp; Send Answer Code Back to Student</label>
            <textarea id="t-answer-output" class="mono" readonly placeholder="Answer Code will appear here..."></textarea>
            <button type="button" class="btn btn-secondary btn-sm" id="t-btn-copy-answer" style="margin-top: 6px;">Copy Answer Code</button>
          </div>
        </div>

        <div id="teacher-log" class="status-banner" role="log" aria-live="polite" style="margin-top: 14px; font-size: 0.9rem;">
          <span>Waiting for student connection...</span>
        </div>
      </section>

      <!-- Right: Live Student Dossier & Bidirectional Sync -->
      <section class="card" aria-labelledby="dossier-heading">
        <div class="card-header">
          <h2 id="dossier-heading">Live Student Dossier</h2>
          <button type="button" class="btn btn-secondary btn-sm" id="btn-export-json">Export JSON Report</button>
        </div>

        <div id="active-student-empty">
          <p>No student connected yet. Once a student shares their data over P2P, their live profile, test scores, and mastery will appear here.</p>
        </div>

        <div id="active-student-view" hidden>
          <div class="status-banner">
            <div>
              <strong id="d-student-name">Ben</strong>
              <span class="badge badge-info" id="d-student-xp">120 XP</span>
            </div>
            <span id="d-last-sync" style="font-size: 0.85rem; color: var(--text-muted);">Synced just now</span>
          </div>

          <h3>Standards Mastery</h3>
          <div id="d-mastery-list" style="margin-bottom: 16px;"></div>

          <h3>Recent Mock Tests</h3>
          <div id="d-history-list" style="margin-bottom: 16px;"></div>

          <hr style="margin: 16px 0; border: 0; border-top: 1px solid var(--border-color);">

          <h3>Send Accommodations &amp; Note Back to Student</h3>
          <div id="d-accommodations-boxes" style="margin-bottom: 12px;"></div>
          <div class="form-group">
            <label for="d-teacher-note">Encouragement / Diagnostic Note</label>
            <input type="text" id="d-teacher-note" placeholder="e.g., Great job on 5.NBT.A.1! Let's practice fractions next.">
          </div>
          <button type="button" class="btn btn-success" id="btn-send-feedback" disabled>Send Update to Student (P2P)</button>
        </div>
      </section>
    </div>

    <!-- Roster Table -->
    <section class="card" style="margin-top: 24px;" aria-labelledby="roster-heading">
      <div class="card-header">
        <h2 id="roster-heading">Saved Classroom / Family Roster</h2>
        <button type="button" class="btn btn-secondary btn-sm" id="btn-clear-roster">Clear Pilot Roster</button>
      </div>
      <div class="table-wrap">
        <table>
          <thead>
            <tr>
              <th>Student</th>
              <th>Grade</th>
              <th>XP / Level</th>
              <th>Avg Mastery</th>
              <th>Accommodations</th>
              <th>Last Synced</th>
            </tr>
          </thead>
          <tbody id="roster-tbody"></tbody>
        </table>
      </div>
    </section>
  </main>

  <footer id="pilot-footer" class="site-footer"></footer>

  <script src="shared.js"></script>
  <script>
    (function () {
      BenHere.renderChrome('teacher');

      const badge = document.getElementById('teacher-p2p-badge');
      const detailEl = document.getElementById('teacher-p2p-detail');
      const logEl = document.getElementById('teacher-log');
      const disconnectBtn = document.getElementById('t-btn-disconnect');
      const sendFeedbackBtn = document.getElementById('btn-send-feedback');

      let currentPacket = null;

      function addLog(msg) {
        const time = new Date().toLocaleTimeString();
        logEl.innerHTML = `<span><strong>[${time}]</strong> ${BenHere.escapeHTML(msg)}</span>`;
      }

      const tabRoom = document.getElementById('t-tab-room');
      const tabManual = document.getElementById('t-tab-manual');
      const panelRoom = document.getElementById('t-panel-room');
      const panelManual = document.getElementById('t-panel-manual');

      function switchTab(mode, persist = true) {
        const isRoom = mode === 'room';
        tabRoom.setAttribute('aria-selected', isRoom ? 'true' : 'false');
        tabManual.setAttribute('aria-selected', isRoom ? 'false' : 'true');
        panelRoom.hidden = !isRoom;
        panelManual.hidden = isRoom;
        if (persist) {
          BenHere.saveP2PState('teacher', { mode });
        }
      }

      tabRoom.addEventListener('click', () => switchTab('room'));
      tabManual.addEventListener('click', () => switchTab('manual'));

      const savedTeacherP2P = BenHere.getP2PState('teacher');
      document.getElementById('t-room-code').value = savedTeacherP2P.roomCode || 'BEN123';
      document.getElementById('viewer-role-select').value = savedTeacherP2P.viewerRole || 'Teacher';
      if (savedTeacherP2P.mode === 'manual') {
        switchTab('manual', false);
      }

      document.getElementById('t-room-code').addEventListener('input', (e) => {
        BenHere.saveP2PState('teacher', { roomCode: e.target.value.trim().toUpperCase() });
      });

      document.getElementById('viewer-role-select').addEventListener('change', (e) => {
        BenHere.saveP2PState('teacher', { viewerRole: e.target.value });
      });

      function renderDossier(packet) {
        currentPacket = packet;
        document.getElementById('active-student-empty').hidden = true;
        document.getElementById('active-student-view').hidden = false;

        const p = packet.profile || {};
        document.getElementById('d-student-name').textContent = `${p.firstName || 'Student'} (Grade ${p.grade || '?'})`;
        document.getElementById('d-student-xp').textContent = packet.gamification
          ? `Level ${packet.gamification.level} • ${packet.gamification.xp} XP`
          : 'Scores hidden';
        document.getElementById('d-last-sync').textContent = 'Synced ' + new Date(packet.sentAt).toLocaleTimeString();

        const m = packet.mastery || {};
        const codes = Object.keys(m);
        document.getElementById('d-mastery-list').innerHTML = codes.length
          ? codes
              .map((code) => {
                const pct = Number(m[code]) || 0;
                return `
                  <div style="margin-bottom:8px;">
                    <div style="display:flex; justify-content:space-between; font-weight:700; font-size:0.9rem;">
                      <span>${BenHere.escapeHTML(code)}</span>
                      <span>${pct}%</span>
                    </div>
                    <div class="progress-track"><div class="progress-fill" style="width:${pct}%;"></div></div>
                  </div>
                `;
              })
              .join('')
          : '<p style="font-size:0.9rem;">No mastery data shared.</p>';

        const hist = packet.testHistory || [];
        document.getElementById('d-history-list').innerHTML = hist.length
          ? hist
              .map(
                (h) => `
                  <div class="status-banner" style="margin-bottom:6px; padding:8px 12px;">
                    <span><strong>${BenHere.escapeHTML(h.subject)}</strong>: ${h.correctCount}/${h.total} (${h.scorePct}%)</span>
                    <span class="badge badge-success">+${h.xpEarned} XP</span>
                  </div>
                `
              )
              .join('')
          : '<p style="font-size:0.9rem;">No recent mock tests shared.</p>';

        const activeAcc = Array.isArray(packet.accommodations) ? packet.accommodations : [];
        document.getElementById('d-accommodations-boxes').innerHTML = BenHere.ACCOMMODATION_CATALOG.map(
          (item) => `
            <label class="checkbox-row" for="acc-${item.id}">
              <input type="checkbox" id="acc-${item.id}" value="${item.id}" ${activeAcc.includes(item.id) ? 'checked' : ''}>
              <span>${BenHere.escapeHTML(item.label)}</span>
            </label>
          `
        ).join('');

        const avgMastery = codes.length
          ? Math.round(codes.reduce((sum, c) => sum + (Number(m[c]) || 0), 0) / codes.length)
          : 0;

        BenHere.upsertRosterStudent({
          id: packet.studentId,
          name: p.firstName || 'Student',
          grade: p.grade || '5',
          xp: packet.gamification ? packet.gamification.xp : 0,
          level: packet.gamification ? packet.gamification.level : 1,
          avgMastery,
          standards: m,
          accommodations: activeAcc
        });
        renderRoster();
      }

      function renderRoster() {
        const roster = BenHere.getRoster();
        const tbody = document.getElementById('roster-tbody');
        if (roster.length === 0) {
          tbody.innerHTML = '<tr><td colspan="6">No students synced yet.</td></tr>';
          return;
        }
        tbody.innerHTML = roster
          .map(
            (s) => `
              <tr>
                <td><strong>${BenHere.escapeHTML(s.name)}</strong></td>
                <td>Grade ${BenHere.escapeHTML(s.grade)}</td>
                <td>${s.xp || 0} XP (Lvl ${s.level || 1})</td>
                <td>${s.avgMastery != null ? s.avgMastery + '%' : '—'}</td>
                <td>${Array.isArray(s.accommodations) && s.accommodations.length ? s.accommodations.length + ' active' : 'None'}</td>
                <td>${s.lastCheck ? new Date(s.lastCheck).toLocaleTimeString() : '—'}</td>
              </tr>
            `
          )
          .join('');
      }

      renderRoster();
      window.addEventListener('storage', renderRoster);

      const peer = new BenHere.P2PPeer({
        role: 'teacher',
        onStatus: (state, detail) => {
          detailEl.textContent = detail || state;
          if (state === 'connected') {
            badge.className = 'badge badge-success';
            badge.textContent = 'Connected (P2P)';
            disconnectBtn.disabled = false;
            sendFeedbackBtn.disabled = false;
            addLog('WebRTC DataChannel open! Ready to receive student progress.');
          } else if (state === 'connecting') {
            badge.className = 'badge badge-info';
            badge.textContent = 'Connecting...';
            disconnectBtn.disabled = false;
          } else {
            badge.className = 'badge badge-warning';
            badge.textContent = 'Disconnected';
            disconnectBtn.disabled = true;
            sendFeedbackBtn.disabled = true;
          }
        },
        onLocalCode: (code) => {
          document.getElementById('t-answer-output').value = code;
          BenHere.saveP2PState('teacher', { answerCode: code });
        },
        onMessage: (msg) => {
          if (msg && msg.type === 'hl-student-progress-v1') {
            BenHere.writeJSON(BenHere.KEYS.LAST_STUDENT_PACKET, msg);
            renderDossier(msg);
            addLog(`Received live progress from ${msg.profile ? msg.profile.firstName : 'Student'}.`);
          }
        }
      });

      // Restore last received student dossier if present in localStorage
      const lastPacket = BenHere.readJSON(BenHere.KEYS.LAST_STUDENT_PACKET, null);
      if (lastPacket) {
        renderDossier(lastPacket);
      }

      document.getElementById('t-btn-connect').addEventListener('click', () => {
        const code = document.getElementById('t-room-code').value.trim().toUpperCase();
        BenHere.saveP2PState('teacher', { roomCode: code, autoReconnect: true, mode: 'room' });
        peer.joinRoom(code);
        addLog(`Listening in room ${code} (auto-reconnect enabled)...`);
      });

      document.getElementById('t-btn-disconnect').addEventListener('click', () => {
        BenHere.saveP2PState('teacher', { autoReconnect: false });
        peer.disconnect();
        addLog('Disconnected (auto-reconnect paused).');
      });

      document.getElementById('t-btn-forget').addEventListener('click', () => {
        peer.disconnect();
        BenHere.clearP2PState('teacher');
        document.getElementById('t-room-code').value = 'BEN123';
        document.getElementById('t-offer-input').value = '';
        document.getElementById('t-answer-output').value = '';
        document.getElementById('active-student-empty').hidden = false;
        document.getElementById('active-student-view').hidden = true;
        currentPacket = null;
        addLog('Saved P2P codes and cached dossier cleared.');
      });

      if (savedTeacherP2P.autoReconnect && savedTeacherP2P.roomCode) {
        peer.joinRoom(savedTeacherP2P.roomCode);
        addLog(`Auto-reconnecting to room ${savedTeacherP2P.roomCode}...`);
      }

      document.getElementById('t-btn-accept-offer').addEventListener('click', async () => {
        const offer = document.getElementById('t-offer-input').value;
        if (!offer.trim()) {
          addLog('Please paste a Student Offer Code first.');
          return;
        }
        const btn = document.getElementById('t-btn-accept-offer');
        btn.disabled = true;
        btn.textContent = 'Generating Answer...';
        try {
          BenHere.saveP2PState('teacher', { autoReconnect: false, mode: 'manual' });
          await peer.acceptOfferCode(offer, false);
          addLog('Answer Code generated. Copy and send it back to the student.');
        } catch (err) {
          addLog('Invalid Offer Code: ' + err.message);
        } finally {
          btn.disabled = false;
          btn.textContent = '2. Accept & Generate Answer Code';
        }
      });

      document.getElementById('t-btn-copy-answer').addEventListener('click', async () => {
        const el = document.getElementById('t-answer-output');
        if (!el.value) return;
        try {
          await navigator.clipboard.writeText(el.value);
        } catch {
          el.select();
          document.execCommand('copy');
        }
        addLog('Answer Code copied to clipboard.');
      });

      document.getElementById('btn-send-feedback').addEventListener('click', () => {
        const checkedBoxes = Array.from(
          document.querySelectorAll('#d-accommodations-boxes input[type="checkbox"]:checked')
        ).map((el) => el.value);
        const note = document.getElementById('d-teacher-note').value.trim();
        const role = document.getElementById('viewer-role-select').value;

        const ok = peer.send({
          type: 'hl-teacher-feedback-v1',
          senderRole: role,
          accommodations: checkedBoxes,
          note: note || `${role} updated your accommodations.`
        });

        if (ok) {
          addLog(`Sent accommodations & note back to student over P2P.`);
          document.getElementById('d-teacher-note').value = '';
        }
      });

      document.getElementById('btn-export-json').addEventListener('click', () => {
        const data = currentPacket || BenHere.getRoster();
        const blob = new Blob([JSON.stringify(data, null, 2)], { type: 'application/json' });
        const url = URL.createObjectURL(blob);
        const a = document.createElement('a');
        a.href = url;
        a.download = 'ben-here-progress-report.json';
        a.click();
        URL.revokeObjectURL(url);
      });

      document.getElementById('btn-clear-roster').addEventListener('click', () => {
        BenHere.writeJSON(BenHere.KEYS.ROSTER, []);
        renderRoster();
      });
    })();
  </script>
</body>
</html>
