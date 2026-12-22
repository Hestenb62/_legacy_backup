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
  <title>Mock Test — Ben Here Pilot</title>
  <link rel="stylesheet" href="styles.css">
</head>
<body>
  <a href="#main-content" class="skip-link">Skip to main content</a>
  <header id="pilot-header" class="site-header"></header>

  <main id="main-content" class="container">
    <div class="status-banner" role="region" aria-label="Student and test status">
      <div>
        <strong id="student-banner-name">Student: Ben</strong>
        <span class="badge badge-info" id="student-banner-xp">120 XP</span>
        <span class="badge badge-success" id="untimed-badge">Untimed Mode</span>
      </div>
      <div class="btn-group">
        <button type="button" class="btn btn-secondary btn-sm" id="btn-read-question">
          Read Question Aloud
        </button>
        <button type="button" class="btn btn-secondary btn-sm" id="btn-toggle-hint" aria-expanded="false">
          Show Hint
        </button>
      </div>
    </div>

    <!-- Setup Screen -->
    <section id="setup-panel" class="card" aria-labelledby="setup-title">
      <h1 id="setup-title">Interactive Mock Test</h1>
      <p>
        Choose a subject focus below. Your results automatically update your Student Profile, XP, and Standards Mastery so you can share them via P2P.
      </p>

      <div class="grid grid-2">
        <div class="form-group">
          <label for="subject-select">Subject Track</label>
          <select id="subject-select">
            <option value="mixed">Mixed Diagnostic (Math &amp; ELA)</option>
            <option value="math">Mathematics (Number &amp; Fractions)</option>
            <option value="ela">English Language Arts (Reading &amp; Vocabulary)</option>
          </select>
        </div>

        <div class="form-group">
          <label class="checkbox-row" for="chk-untimed">
            <input type="checkbox" id="chk-untimed" checked>
            <span>Untimed / Low-Anxiety Mode (Recommended)</span>
          </label>
          <label class="checkbox-row" for="chk-auto-read">
            <input type="checkbox" id="chk-auto-read">
            <span>Automatically read each new question aloud</span>
          </label>
        </div>
      </div>

      <button type="button" class="btn btn-primary" id="btn-start-test">Start Mock Test</button>
    </section>

    <!-- Quiz Screen -->
    <section id="quiz-panel" class="card" hidden aria-labelledby="question-heading">
      <div class="card-header">
        <div>
          <span class="badge badge-info" id="question-standard">5.NBT.A.1</span>
          <span id="question-counter" style="font-weight: 700; margin-left: 8px;">Question 1 of 4</span>
        </div>
        <span id="timer-display" class="badge badge-warning" hidden>Time: 0:00</span>
      </div>

      <div class="progress-track" role="progressbar" aria-valuemin="0" aria-valuemax="100" aria-valuenow="0" id="quiz-progress-bar" aria-label="Test progress">
        <div class="progress-fill" id="quiz-progress-fill" style="width: 0%;"></div>
      </div>

      <h2 id="question-heading" style="margin-top: 18px;">Question text</h2>

      <div id="hint-box" class="status-banner" hidden style="border-color: var(--info); background: var(--info-bg);">
        <span id="hint-text"></span>
      </div>

      <div id="options-container" role="radiogroup" aria-labelledby="question-heading" style="margin-top: 14px;"></div>

      <p style="font-size: 0.85rem; color: var(--text-muted);">
        Keyboard shortcuts: Press <strong>1–4</strong> to select an option, <strong>Enter</strong> to check or continue.
      </p>

      <div id="feedback-box" class="status-banner" role="status" aria-live="polite" hidden></div>

      <div class="btn-group" style="margin-top: 12px;">
        <button type="button" class="btn btn-primary" id="btn-submit-answer" disabled>Check Answer</button>
        <button type="button" class="btn btn-success" id="btn-next-question" hidden>Next Question</button>
      </div>
    </section>

    <!-- Results Screen -->
    <section id="results-panel" class="card" hidden aria-labelledby="results-title">
      <h2 id="results-title">Mock Test Complete!</h2>
      <div id="results-summary" class="status-banner" role="status" aria-live="polite"></div>

      <h3>Standards Breakdown</h3>
      <div id="results-breakdown" class="grid grid-2" style="margin-bottom: 18px;"></div>

      <div class="btn-group">
        <a href="profile.php" class="btn btn-primary">Share Progress via P2P</a>
        <button type="button" class="btn btn-secondary" id="btn-retake">Take Another Test</button>
        <a href="index.php" class="btn btn-secondary">Back to Pilot Hub</a>
      </div>
    </section>
  </main>

  <footer id="pilot-footer" class="site-footer"></footer>

  <script src="shared.js"></script>
  <script>
    (function () {
      BenHere.renderChrome('test');

      const QUESTION_BANK = [
        {
          id: 'q1',
          subject: 'math',
          standard: '5.NBT.A.1',
          prompt: 'In the number 4,528.3, what is the value of the digit 5?',
          options: ['50', '500', '5,000', '0.5'],
          answerIndex: 1,
          hint: 'Count place values from the decimal point: ones (8), tens (2), hundreds (5).',
          explanation: 'The digit 5 is in the hundreds place, so its value is 500.'
        },
        {
          id: 'q2',
          subject: 'math',
          standard: '5.NF.A.1',
          prompt: 'What is 1/2 + 1/4?',
          options: ['2/6', '1/6', '3/4', '2/4'],
          answerIndex: 2,
          hint: 'Rewrite 1/2 with a denominator of 4: 1/2 = 2/4.',
          explanation: '1/2 is equivalent to 2/4. Adding 2/4 + 1/4 equals 3/4.'
        },
        {
          id: 'q3',
          subject: 'ela',
          standard: '5.RL.1',
          prompt: 'When citing evidence from a story to support an inference, what is the best approach?',
          options: [
            'Guess based on the book cover only',
            'Quote or paraphrase specific details from the text',
            'Use only your personal opinion without examples',
            'Skip directly to the last sentence'
          ],
          answerIndex: 1,
          hint: 'Strong readers point directly to words or events written by the author.',
          explanation: 'Citing specific quotes or details from the text proves your inference.'
        },
        {
          id: 'q4',
          subject: 'ela',
          standard: '5.L.4',
          prompt: 'In the sentence "The arid desert had almost no rain all year," what does "arid" mean?',
          options: ['Very dry', 'Flooded', 'Freezing cold', 'Crowded'],
          answerIndex: 0,
          hint: 'Use the context clue "almost no rain all year".',
          explanation: '"Almost no rain all year" shows that arid means very dry.'
        },
        {
          id: 'q5',
          subject: 'math',
          standard: '5.OA.A.1',
          prompt: 'Evaluate the expression: (6 + 4) × 3',
          options: ['18', '24', '30', '13'],
          answerIndex: 2,
          hint: 'Always solve inside parentheses first.',
          explanation: '6 + 4 = 10, and 10 × 3 = 30.'
        },
        {
          id: 'q6',
          subject: 'ela',
          standard: '5.RI.2',
          prompt: 'What is the main idea of an informational paragraph?',
          options: [
            'The longest word in the paragraph',
            'The central point the author wants you to understand',
            'A random minor detail',
            'The page number'
          ],
          answerIndex: 1,
          hint: 'Ask yourself: "What is this whole paragraph mostly about?"',
          explanation: 'The main idea is the central point supported by the key details.'
        }
      ];

      let activeQuestions = [];
      let currentIdx = 0;
      let selectedOption = null;
      let checked = false;
      let results = [];
      let timerHandle = null;
      let secondsElapsed = 0;

      // Auto-reconnect P2P in background if student previously connected via Room Code
      const savedP2P = BenHere.getP2PState('student');
      let bgPeer = null;
      if (savedP2P.autoReconnect && savedP2P.roomCode) {
        bgPeer = new BenHere.P2PPeer({
          role: 'student',
          onMessage: (msg) => {
            if (msg && msg.type === 'hl-teacher-feedback-v1' && Array.isArray(msg.accommodations)) {
              BenHere.saveAccommodations(msg.accommodations);
              refreshHeaderStatus();
            }
          }
        });
        bgPeer.joinRoom(savedP2P.roomCode);
      }

      const setupPanel = document.getElementById('setup-panel');
      const quizPanel = document.getElementById('quiz-panel');
      const resultsPanel = document.getElementById('results-panel');

      function refreshHeaderStatus() {
        const p = BenHere.getProfile();
        const g = BenHere.getGamification();
        const acc = BenHere.getAccommodations();
        document.getElementById('student-banner-name').textContent = `Student: ${p.firstName} (Grade ${p.grade})`;
        document.getElementById('student-banner-xp').textContent = `${g.xp} XP • Lvl ${g.level}`;

        if (acc.includes('untimed-mode')) {
          document.getElementById('chk-untimed').checked = true;
        }
        if (acc.includes('read-aloud')) {
          document.getElementById('chk-auto-read').checked = true;
        }
      }

      refreshHeaderStatus();
      window.addEventListener('storage', refreshHeaderStatus);

      document.getElementById('btn-start-test').addEventListener('click', () => {
        const subj = document.getElementById('subject-select').value;
        const untimed = document.getElementById('chk-untimed').checked;
        document.getElementById('untimed-badge').textContent = untimed ? 'Untimed Mode' : 'Timed Mode';

        activeQuestions = subj === 'mixed'
          ? QUESTION_BANK.slice(0, 4)
          : QUESTION_BANK.filter((q) => q.subject === subj);

        currentIdx = 0;
        results = [];
        secondsElapsed = 0;
        clearInterval(timerHandle);

        const timerEl = document.getElementById('timer-display');
        if (!untimed) {
          timerEl.hidden = false;
          timerEl.textContent = 'Time: 0:00';
          timerHandle = setInterval(() => {
            secondsElapsed++;
            const mins = Math.floor(secondsElapsed / 60);
            const secs = String(secondsElapsed % 60).padStart(2, '0');
            timerEl.textContent = `Time: ${mins}:${secs}`;
          }, 1000);
        } else {
          timerEl.hidden = true;
        }

        setupPanel.hidden = true;
        resultsPanel.hidden = true;
        quizPanel.hidden = false;
        renderQuestion();
      });

      function renderQuestion() {
        const q = activeQuestions[currentIdx];
        selectedOption = null;
        checked = false;

        document.getElementById('question-standard').textContent = q.standard;
        document.getElementById('question-counter').textContent = `Question ${currentIdx + 1} of ${activeQuestions.length}`;
        document.getElementById('question-heading').textContent = q.prompt;
        document.getElementById('hint-text').textContent = 'Hint: ' + q.hint;
        document.getElementById('hint-box').hidden = true;
        document.getElementById('btn-toggle-hint').setAttribute('aria-expanded', 'false');
        document.getElementById('btn-toggle-hint').textContent = 'Show Hint';

        const pct = Math.round((currentIdx / activeQuestions.length) * 100);
        document.getElementById('quiz-progress-fill').style.width = pct + '%';
        document.getElementById('quiz-progress-bar').setAttribute('aria-valuenow', String(pct));

        const fb = document.getElementById('feedback-box');
        fb.hidden = true;
        fb.textContent = '';

        document.getElementById('btn-submit-answer').disabled = true;
        document.getElementById('btn-submit-answer').hidden = false;
        document.getElementById('btn-next-question').hidden = true;

        const container = document.getElementById('options-container');
        container.innerHTML = '';
        q.options.forEach((opt, idx) => {
          const btn = document.createElement('button');
          btn.type = 'button';
          btn.className = 'btn option-btn';
          btn.setAttribute('role', 'radio');
          btn.setAttribute('aria-checked', 'false');
          btn.dataset.index = String(idx);
          btn.textContent = `${idx + 1}. ${opt}`;
          btn.addEventListener('click', () => selectOption(idx));
          container.appendChild(btn);
        });

        if (document.getElementById('chk-auto-read').checked) {
          readCurrentQuestion();
        }
      }

      function selectOption(idx) {
        if (checked) return;
        selectedOption = idx;
        const buttons = document.querySelectorAll('#options-container .option-btn');
        buttons.forEach((b, i) => {
          const isSel = i === idx;
          b.classList.toggle('selected', isSel);
          b.setAttribute('aria-checked', isSel ? 'true' : 'false');
        });
        document.getElementById('btn-submit-answer').disabled = false;
      }

      function checkAnswer() {
        if (selectedOption === null || checked) return;
        checked = true;
        const q = activeQuestions[currentIdx];
        const isCorrect = selectedOption === q.answerIndex;
        results.push({ standard: q.standard, correct: isCorrect });

        const buttons = document.querySelectorAll('#options-container .option-btn');
        buttons.forEach((b, i) => {
          b.disabled = true;
          if (i === q.answerIndex) b.classList.add('correct');
          if (i === selectedOption && !isCorrect) b.classList.add('incorrect');
        });

        const fb = document.getElementById('feedback-box');
        fb.hidden = false;
        fb.style.borderColor = isCorrect ? 'var(--success)' : 'var(--danger)';
        fb.style.background = isCorrect ? 'var(--success-bg)' : 'var(--danger-bg)';
        fb.innerHTML = `<strong>${isCorrect ? 'Correct!' : 'Not quite.'}</strong> ${BenHere.escapeHTML(q.explanation)}`;

        document.getElementById('btn-submit-answer').hidden = true;
        const nextBtn = document.getElementById('btn-next-question');
        nextBtn.hidden = false;
        nextBtn.textContent = currentIdx === activeQuestions.length - 1 ? 'Finish & Save Results' : 'Next Question';
        nextBtn.focus();
      }

      function finishTest() {
        clearInterval(timerHandle);
        quizPanel.hidden = true;
        resultsPanel.hidden = false;

        const correctCount = results.filter((r) => r.correct).length;
        const total = results.length;
        const scorePct = Math.round((correctCount / total) * 100);
        const xpEarned = correctCount * 25 + 15;

        BenHere.addXP(xpEarned);
        const byStandard = {};
        results.forEach((r) => {
          if (!byStandard[r.standard]) byStandard[r.standard] = { right: 0, total: 0 };
          byStandard[r.standard].total++;
          if (r.correct) byStandard[r.standard].right++;
        });

        Object.keys(byStandard).forEach((std) => {
          const pct = Math.round((byStandard[std].right / byStandard[std].total) * 100);
          BenHere.updateMastery(std, pct);
        });

        const subj = document.getElementById('subject-select').value;
        BenHere.recordTestAttempt({
          id: 'test_' + Date.now(),
          date: new Date().toISOString(),
          subject: subj.toUpperCase(),
          scorePct,
          correctCount,
          total,
          xpEarned
        });

        refreshHeaderStatus();

        if (bgPeer && bgPeer.state === 'connected') {
          const packet = BenHere.buildSharePacket(savedP2P.shareOptions || {});
          bgPeer.send(packet);
        }

        document.getElementById('results-summary').innerHTML = `
          <div>
            <strong>Score: ${correctCount}/${total} (${scorePct}%)</strong> &mdash; Earned <strong>+${xpEarned} XP</strong>!
            Results are saved to your Student Profile and ready for P2P sharing.
          </div>
        `;

        const breakdownEl = document.getElementById('results-breakdown');
        breakdownEl.innerHTML = Object.keys(byStandard)
          .map((std) => {
            const item = byStandard[std];
            const pct = Math.round((item.right / item.total) * 100);
            return `
              <div class="card">
                <strong>Standard ${BenHere.escapeHTML(std)}</strong>
                <p>${item.right} / ${item.total} correct (${pct}%)</p>
                <div class="progress-track">
                  <div class="progress-fill" style="width: ${pct}%;"></div>
                </div>
              </div>
            `;
          })
          .join('');
      }

      function readCurrentQuestion() {
        const q = activeQuestions[currentIdx];
        if (!q) return;
        const text = `${q.prompt} Options: ${q.options.map((o, i) => `Option ${i + 1}: ${o}`).join('. ')}`;
        BenHere.speakText(text);
      }

      document.getElementById('btn-submit-answer').addEventListener('click', checkAnswer);
      document.getElementById('btn-next-question').addEventListener('click', () => {
        if (currentIdx < activeQuestions.length - 1) {
          currentIdx++;
          renderQuestion();
        } else {
          finishTest();
        }
      });

      document.getElementById('btn-read-question').addEventListener('click', readCurrentQuestion);
      document.getElementById('btn-toggle-hint').addEventListener('click', () => {
        const box = document.getElementById('hint-box');
        const btn = document.getElementById('btn-toggle-hint');
        const willShow = box.hidden;
        box.hidden = !willShow;
        btn.setAttribute('aria-expanded', willShow ? 'true' : 'false');
        btn.textContent = willShow ? 'Hide Hint' : 'Show Hint';
      });

      document.getElementById('btn-retake').addEventListener('click', () => {
        resultsPanel.hidden = true;
        setupPanel.hidden = false;
      });

      document.addEventListener('keydown', (e) => {
        if (quizPanel.hidden) return;
        if (['INPUT', 'TEXTAREA', 'SELECT'].includes(document.activeElement.tagName)) return;
        if (['1', '2', '3', '4'].includes(e.key)) {
          const idx = Number(e.key) - 1;
          if (activeQuestions[currentIdx] && idx < activeQuestions[currentIdx].options.length) {
            selectOption(idx);
          }
        } else if (e.key === 'Enter' && !checked && selectedOption !== null) {
          if (document.activeElement.id !== 'btn-submit-answer') {
            checkAnswer();
          }
        }
      });
    })();
  </script>
</body>
</html>
