/**
 * Ben Here — P2P Student Progress Sharing Pilot
 * Shared Data Layer, Accessibility Manager, & WebRTC P2P Engine
 * Self-contained within "ben here/" while adhering to canonical storage keys.
 */
(function (global) {
  'use strict';

  // Canonical Storage Keys (per data-sync-architecture.md)
  const KEYS = {
    PROFILE: 'hesten-user-profile',
    GAMIFICATION: 'hl_gamification_profile',
    MASTERY: 'hesten_standards_mastery',
    ACCOMMODATIONS: 'hesten_parent_accommodations',
    ROSTER: 'hesten_teacher_roster',
    A11Y: 'hl_accessibility_settings',
    TEST_HISTORY: 'ben_here_test_history',
    PILOT_ID: 'ben_here_student_id',
    P2P_STUDENT_STATE: 'ben_here_p2p_student_state',
    P2P_TEACHER_STATE: 'ben_here_p2p_teacher_state',
    LAST_STUDENT_PACKET: 'ben_here_last_student_packet'
  };

  const ACCOMMODATION_CATALOG = [
    { id: 'untimed-mode', label: 'Untimed Practice (Low-Anxiety)' },
    { id: 'read-aloud', label: 'Auto Read-Aloud Support' },
    { id: 'opendyslexic', label: 'Dyslexia-Friendly Spacing & Font' },
    { id: 'large-text', label: 'Large Text Mode' },
    { id: 'step-hints', label: 'Step-by-Step Hints Enabled' }
  ];

  const AVATAR_COLORS = ['#1d4ed8', '#7c3aed', '#0f766e', '#be185d', '#b45309'];

  // ---------------------------------------------------------------------------
  // Safe JSON Storage Helpers
  // ---------------------------------------------------------------------------
  function readJSON(key, fallback) {
    try {
      const raw = localStorage.getItem(key);
      return raw ? JSON.parse(raw) : fallback;
    } catch {
      return fallback;
    }
  }

  function writeJSON(key, value) {
    localStorage.setItem(key, JSON.stringify(value));
    window.dispatchEvent(new CustomEvent('hl:data-sync', { detail: { key, value } }));
  }

  function getOrCreateStudentId() {
    let id = localStorage.getItem(KEYS.PILOT_ID);
    if (!id) {
      id = 'stu_' + Math.random().toString(36).slice(2, 8);
      localStorage.setItem(KEYS.PILOT_ID, id);
    }
    return id;
  }

  function getProfile() {
    const defaults = {
      id: getOrCreateStudentId(),
      firstName: 'Ben',
      grade: '5',
      avatarColor: '#1d4ed8',
      updatedAt: new Date().toISOString()
    };
    const stored = readJSON(KEYS.PROFILE, {});
    return Object.assign({}, defaults, stored, { id: stored.id || defaults.id });
  }

  function saveProfile(partial) {
    const updated = Object.assign({}, getProfile(), partial, {
      updatedAt: new Date().toISOString()
    });
    writeJSON(KEYS.PROFILE, updated);
    window.dispatchEvent(new CustomEvent('hl:profile-updated', { detail: updated }));
    return updated;
  }

  function getGamification() {
    const defaults = { xp: 120, level: 2, unlockedNodes: ['starter'], questProgress: {} };
    return Object.assign({}, defaults, readJSON(KEYS.GAMIFICATION, {}));
  }

  function addXP(points) {
    const g = getGamification();
    g.xp = Math.max(0, (Number(g.xp) || 0) + points);
    g.level = Math.max(1, Math.floor(g.xp / 100) + 1);
    writeJSON(KEYS.GAMIFICATION, g);
    return g;
  }

  function getMastery() {
    return readJSON(KEYS.MASTERY, {
      '5.NBT.A.1': 80,
      '5.NF.A.1': 65,
      '5.RL.1': 90
    });
  }

  function updateMastery(standardCode, scorePct) {
    const m = getMastery();
    const prev = typeof m[standardCode] === 'number' ? m[standardCode] : null;
    m[standardCode] = prev === null ? scorePct : Math.round((prev + scorePct) / 2);
    writeJSON(KEYS.MASTERY, m);
    return m;
  }

  function getAccommodations() {
    const list = readJSON(KEYS.ACCOMMODATIONS, []);
    return Array.isArray(list) ? list : [];
  }

  function saveAccommodations(list) {
    const clean = Array.from(new Set(Array.isArray(list) ? list : []));
    writeJSON(KEYS.ACCOMMODATIONS, clean);
    window.dispatchEvent(new CustomEvent('hl:accommodations-updated', { detail: clean }));
    return clean;
  }

  function getTestHistory() {
    const list = readJSON(KEYS.TEST_HISTORY, []);
    return Array.isArray(list) ? list : [];
  }

  function recordTestAttempt(attempt) {
    const history = getTestHistory();
    history.unshift(attempt);
    const trimmed = history.slice(0, 20);
    writeJSON(KEYS.TEST_HISTORY, trimmed);
    return trimmed;
  }

  function getRoster() {
    const list = readJSON(KEYS.ROSTER, []);
    return Array.isArray(list) ? list : [];
  }

  function upsertRosterStudent(studentRecord) {
    const roster = getRoster();
    const idx = roster.findIndex((s) => s.id === studentRecord.id || (s.name && s.name === studentRecord.name));
    if (idx >= 0) {
      roster[idx] = Object.assign({}, roster[idx], studentRecord, {
        lastCheck: new Date().toISOString()
      });
    } else {
      roster.unshift(Object.assign({}, studentRecord, {
        lastCheck: new Date().toISOString()
      }));
    }
    writeJSON(KEYS.ROSTER, roster);
    return roster;
  }

  // Build Student Share Payload respecting privacy toggles
  function buildSharePacket(options = {}) {
    const includeProfile = options.includeProfile !== false;
    const includeScores = options.includeScores !== false;
    const includeMastery = options.includeMastery !== false;
    const includeAccommodations = options.includeAccommodations !== false;

    const profile = getProfile();
    const gamification = getGamification();

    return {
      type: 'hl-student-progress-v1',
      sentAt: new Date().toISOString(),
      studentId: profile.id,
      profile: includeProfile
        ? { firstName: profile.firstName, grade: profile.grade, avatarColor: profile.avatarColor }
        : { firstName: 'Anonymous Student', grade: profile.grade, avatarColor: '#475569' },
      gamification: includeScores ? { xp: gamification.xp, level: gamification.level } : null,
      testHistory: includeScores ? getTestHistory().slice(0, 5) : [],
      mastery: includeMastery ? getMastery() : {},
      accommodations: includeAccommodations ? getAccommodations() : []
    };
  }

  // ---------------------------------------------------------------------------
  // Accessibility & UDL Controls
  // ---------------------------------------------------------------------------
  function getA11ySettings() {
    return Object.assign(
      { theme: 'light', dyslexia: false, largeText: false },
      readJSON(KEYS.A11Y, {})
    );
  }

  function applyA11ySettings(settings) {
    const s = Object.assign(getA11ySettings(), settings);
    document.documentElement.setAttribute('data-theme', s.theme || 'light');
    document.documentElement.setAttribute('data-dyslexia', s.dyslexia ? 'true' : 'false');
    document.documentElement.setAttribute('data-text-size', s.largeText ? 'lg' : 'md');
    writeJSON(KEYS.A11Y, s);
    return s;
  }

  function speakText(text) {
    if (!('speechSynthesis' in window)) {
      return false;
    }
    window.speechSynthesis.cancel();
    const utter = new SpeechSynthesisUtterance(text);
    utter.rate = 0.95;
    window.speechSynthesis.speak(utter);
    return true;
  }

  // ---------------------------------------------------------------------------
  // Shared Header & Footer Injection
  // ---------------------------------------------------------------------------
  function renderChrome(activePage) {
    applyA11ySettings({});

    const header = document.getElementById('pilot-header');
    if (header) {
      const navItems = [
        { id: 'home', href: 'index.php', label: 'Pilot Hub' },
        { id: 'test', href: 'mock-test.php', label: 'Mock Test' },
        { id: 'profile', href: 'profile.php', label: 'Student Profile & Share' },
        { id: 'teacher', href: 'teacher.php', label: 'Teacher / Parent' }
      ];

      const s = getA11ySettings();
      header.innerHTML = `
        <div class="header-inner">
          <a href="index.php" class="brand">
            <span class="brand-badge" aria-hidden="true">BH</span>
            <span>Ben Here</span>
            <span class="pilot-tag">P2P Pilot</span>
          </a>
          <nav class="main-nav" aria-label="Pilot navigation">
            ${navItems
              .map(
                (item) =>
                  `<a class="nav-link" href="${item.href}" ${
                    activePage === item.id ? 'aria-current="page"' : ''
                  }>${item.label}</a>`
              )
              .join('')}
          </nav>
          <div class="a11y-bar" role="group" aria-label="Accessibility controls">
            <button type="button" class="btn btn-secondary btn-sm" id="btn-theme-cycle" aria-label="Cycle color theme">
              Theme: ${s.theme === 'high-contrast' ? 'High Contrast' : s.theme === 'dark' ? 'Dark' : 'Light'}
            </button>
            <button type="button" class="btn btn-secondary btn-sm" id="btn-dyslexia-toggle" aria-pressed="${s.dyslexia}">
              Dyslexia Font
            </button>
            <button type="button" class="btn btn-secondary btn-sm" id="btn-textsize-toggle" aria-pressed="${s.largeText}">
              Large Text
            </button>
          </div>
        </div>
      `;

      document.getElementById('btn-theme-cycle').addEventListener('click', () => {
        const order = ['light', 'dark', 'high-contrast'];
        const cur = getA11ySettings().theme;
        const next = order[(order.indexOf(cur) + 1) % order.length];
        applyA11ySettings({ theme: next });
        renderChrome(activePage);
      });

      document.getElementById('btn-dyslexia-toggle').addEventListener('click', () => {
        const cur = getA11ySettings().dyslexia;
        applyA11ySettings({ dyslexia: !cur });
        renderChrome(activePage);
      });

      document.getElementById('btn-textsize-toggle').addEventListener('click', () => {
        const cur = getA11ySettings().largeText;
        applyA11ySettings({ largeText: !cur });
        renderChrome(activePage);
      });
    }

    const footer = document.getElementById('pilot-footer');
    if (footer) {
      footer.innerHTML = `
        <p><strong>Ben Here Pilot Ecosystem</strong> &mdash; Direct WebRTC Peer-to-Peer Progress Sharing (No central server required, WCAG AA/AAA &amp; UDL compliant).</p>
      `;
    }
  }

  // ---------------------------------------------------------------------------
  // WebRTC P2P Engine (Supports Auto-Signaling via BroadcastChannel + Manual SDP)
  // ---------------------------------------------------------------------------
  class P2PPeer {
    /**
     * @param {Object} opts
     * @param {'student'|'teacher'} opts.role
     * @param {(state: string, detail?: string) => void} opts.onStatus
     * @param {(data: any) => void} opts.onMessage
     * @param {(sdpCode: string) => void} [opts.onLocalCode]
     */
    constructor(opts) {
      this.role = opts.role;
      this.onStatus = opts.onStatus || (() => {});
      this.onMessage = opts.onMessage || (() => {});
      this.onLocalCode = opts.onLocalCode || (() => {});
      this.pc = null;
      this.dc = null;
      this.bc = null;
      this.roomCode = null;
      this.state = 'disconnected';
    }

    setState(state, detail = '') {
      this.state = state;
      this.onStatus(state, detail);
    }

    createPeerConnection() {
      this.closeConnectionOnly();
      const config = {
        iceServers: [
          { urls: 'stun:stun.l.google.com:19302' },
          { urls: 'stun:stun1.l.google.com:19302' }
        ]
      };
      this.pc = new RTCPeerConnection(config);

      this.pc.onconnectionstatechange = () => {
        const st = this.pc ? this.pc.connectionState : 'closed';
        if (st === 'connected') {
          this.setState('connected', 'WebRTC DataChannel active');
        } else if (st === 'failed' || st === 'disconnected' || st === 'closed') {
          this.setState('disconnected', 'Connection ' + st);
        }
      };

      if (this.role === 'teacher') {
        this.pc.ondatachannel = (event) => {
          this.attachDataChannel(event.channel);
        };
      }
    }

    attachDataChannel(channel) {
      this.dc = channel;
      this.dc.onopen = () => {
        this.setState('connected', 'P2P DataChannel open');
      };
      this.dc.onclose = () => {
        this.setState('disconnected', 'DataChannel closed');
      };
      this.dc.onmessage = (event) => {
        try {
          const parsed = JSON.parse(event.data);
          this.onMessage(parsed);
        } catch {
          this.onMessage(event.data);
        }
      };
    }

    waitForIceComplete(timeoutMs = 900) {
      return new Promise((resolve) => {
        if (!this.pc || this.pc.iceGatheringState === 'complete') {
          resolve();
          return;
        }
        let settled = false;
        const finish = () => {
          if (settled) return;
          settled = true;
          clearTimeout(timer);
          if (this.pc) {
            this.pc.removeEventListener('icegatheringstatechange', onState);
            this.pc.removeEventListener('icecandidate', onCandidate);
          }
          resolve();
        };
        const timer = setTimeout(finish, timeoutMs);
        const onState = () => {
          if (!this.pc || this.pc.iceGatheringState === 'complete') {
            finish();
          }
        };
        const onCandidate = (ev) => {
          // Once we have a host/srflx candidate or gathering finishes (null), resolve quickly
          if (!ev.candidate) {
            finish();
          }
        };
        this.pc.addEventListener('icegatheringstatechange', onState);
        this.pc.addEventListener('icecandidate', onCandidate);
      });
    }

    encodeSDP(desc) {
      return btoa(unescape(encodeURIComponent(JSON.stringify(desc))));
    }

    decodeSDP(code) {
      return JSON.parse(decodeURIComponent(escape(atob(code.trim()))));
    }

    // Mode A: Auto-signaling via BroadcastChannel (same browser, separate tabs)
    joinRoom(roomCode) {
      this.leaveRoom();
      const clean = (roomCode || '').trim().toUpperCase();
      if (!clean) return;
      this.roomCode = clean;
      this.bc = new BroadcastChannel('ben-here-p2p-' + clean);
      this.setState('connecting', `Listening on room ${clean}...`);

      this.bc.onmessage = async (ev) => {
        const msg = ev.data;
        if (!msg || msg.sender === this.role) return;

        if (msg.type === 'teacher-ready' && this.role === 'student') {
          await this.startAsStudentOffer(true);
        } else if (msg.type === 'student-hello' && this.role === 'teacher') {
          this.bc.postMessage({ type: 'teacher-ready', sender: 'teacher' });
        } else if (msg.type === 'offer' && this.role === 'teacher') {
          const answerCode = await this.acceptOfferCode(msg.code, true);
          this.bc.postMessage({ type: 'answer', sender: 'teacher', code: answerCode });
        } else if (msg.type === 'answer' && this.role === 'student') {
          await this.acceptAnswerCode(msg.code);
        }
      };

      if (this.role === 'teacher') {
        this.bc.postMessage({ type: 'teacher-ready', sender: 'teacher' });
      } else {
        this.bc.postMessage({ type: 'student-hello', sender: 'student' });
      }
    }

    leaveRoom() {
      if (this.bc) {
        this.bc.close();
        this.bc = null;
      }
      this.roomCode = null;
    }

    // Mode B: Manual Offer / Answer SDP for cross-device / cross-browser WebRTC
    async startAsStudentOffer(broadcast = false) {
      if (!broadcast) {
        this.leaveRoom();
      }
      this.createPeerConnection();
      const dc = this.pc.createDataChannel('hl-progress-sync', { ordered: true });
      this.attachDataChannel(dc);
      this.setState('connecting', 'Creating P2P Offer...');

      const offer = await this.pc.createOffer();
      await this.pc.setLocalDescription(offer);
      await this.waitForIceComplete();

      const code = this.encodeSDP(this.pc.localDescription);
      this.onLocalCode(code);
      if (broadcast && this.bc) {
        this.bc.postMessage({ type: 'offer', sender: 'student', code });
      }
      return code;
    }

    async acceptOfferCode(offerCode, broadcast = false) {
      if (!broadcast) {
        this.leaveRoom();
      }
      this.createPeerConnection();
      this.setState('connecting', 'Processing Offer...');
      const desc = this.decodeSDP(offerCode);
      await this.pc.setRemoteDescription(new RTCSessionDescription(desc));

      const answer = await this.pc.createAnswer();
      await this.pc.setLocalDescription(answer);
      await this.waitForIceComplete();

      const code = this.encodeSDP(this.pc.localDescription);
      this.onLocalCode(code);
      if (broadcast && this.bc) {
        this.bc.postMessage({ type: 'answer', sender: 'teacher', code });
      }
      return code;
    }

    async acceptAnswerCode(answerCode) {
      if (!this.pc) throw new Error('No active offer waiting for an answer.');
      const desc = this.decodeSDP(answerCode);
      await this.pc.setRemoteDescription(new RTCSessionDescription(desc));
      this.setState('connecting', 'Completing WebRTC handshake...');
    }

    send(payload) {
      if (this.dc && this.dc.readyState === 'open') {
        this.dc.send(JSON.stringify(payload));
        return true;
      }
      return false;
    }

    closeConnectionOnly() {
      if (this.dc) {
        try { this.dc.close(); } catch {}
        this.dc = null;
      }
      if (this.pc) {
        try { this.pc.close(); } catch {}
        this.pc = null;
      }
    }

    disconnect() {
      this.leaveRoom();
      this.closeConnectionOnly();
      this.setState('disconnected', 'Disconnected');
    }
  }

  function getP2PState(role) {
    const key = role === 'teacher' ? KEYS.P2P_TEACHER_STATE : KEYS.P2P_STUDENT_STATE;
    const defaults = {
      roomCode: 'BEN123',
      mode: 'room',
      autoReconnect: false,
      offerCode: '',
      answerCode: '',
      viewerRole: 'Teacher',
      shareOptions: {
        includeProfile: true,
        includeScores: true,
        includeMastery: true,
        includeAccommodations: true
      },
      lastSyncedAt: null
    };
    return Object.assign({}, defaults, readJSON(key, {}));
  }

  function saveP2PState(role, partial) {
    const key = role === 'teacher' ? KEYS.P2P_TEACHER_STATE : KEYS.P2P_STUDENT_STATE;
    const next = Object.assign({}, getP2PState(role), partial);
    writeJSON(key, next);
    return next;
  }

  function clearP2PState(role) {
    const key = role === 'teacher' ? KEYS.P2P_TEACHER_STATE : KEYS.P2P_STUDENT_STATE;
    localStorage.removeItem(key);
    if (role === 'teacher') {
      localStorage.removeItem(KEYS.LAST_STUDENT_PACKET);
    }
  }

  function escapeHTML(str) {
    return String(str)
      .replace(/&/g, '&amp;')
      .replace(/</g, '&lt;')
      .replace(/>/g, '&gt;')
      .replace(/"/g, '&quot;')
      .replace(/'/g, '&#39;');
  }

  global.BenHere = {
    KEYS,
    ACCOMMODATION_CATALOG,
    AVATAR_COLORS,
    readJSON,
    writeJSON,
    getProfile,
    saveProfile,
    getGamification,
    addXP,
    getMastery,
    updateMastery,
    getAccommodations,
    saveAccommodations,
    getTestHistory,
    recordTestAttempt,
    getRoster,
    upsertRosterStudent,
    buildSharePacket,
    getP2PState,
    saveP2PState,
    clearP2PState,
    getA11ySettings,
    applyA11ySettings,
    speakText,
    renderChrome,
    P2PPeer,
    escapeHTML
  };
})(window);
