// assets/js/profile.js
document.addEventListener("DOMContentLoaded", () => {
    // 0. Announcement Banner Logic
    const annBanner = document.getElementById('profile-announcement-banner');
    const dismissBtn = document.getElementById('dismiss-announcement-btn');
    if (annBanner && dismissBtn) {
        if (sessionStorage.getItem('profile-announcement-dismissed') === 'true') {
            annBanner.classList.add('hidden');
        }
        dismissBtn.addEventListener('click', () => {
            annBanner.classList.add('hidden');
            sessionStorage.setItem('profile-announcement-dismissed', 'true');
        });
    }

    // 1. Profile Identity Logic
    const profileKey = 'hesten-user-profile';
    const avatarPreview = document.getElementById('profile-avatar-preview');
    const avatarUpload = document.getElementById('profile-avatar-upload');
    const firstNameInput = document.getElementById('profile-first-name');
    const saveBtn = document.getElementById('profile-save-btn');
    const saveMsg = document.getElementById('profile-save-msg');

    let currentProfile = JSON.parse(localStorage.getItem(profileKey)) || {
        firstName: '',
        avatarData: ''
    };

    // Load initial values
    if (currentProfile.firstName) {
        firstNameInput.value = currentProfile.firstName;
    }
    if (currentProfile.avatarData) {
        avatarPreview.src = currentProfile.avatarData;
    }

    // Handle avatar upload with canvas downscaling to protect localStorage quota
    avatarUpload.addEventListener('change', (e) => {
        const file = e.target.files[0];
        if (!file) return;

        const reader = new FileReader();
        reader.onload = (event) => {
            const img = new Image();
            img.onload = () => {
                const maxDim = 192;
                let w = img.width;
                let h = img.height;
                if (w > maxDim || h > maxDim) {
                    if (w > h) {
                        h = Math.round((h * maxDim) / w);
                        w = maxDim;
                    } else {
                        w = Math.round((w * maxDim) / h);
                        h = maxDim;
                    }
                }
                const canvas = document.createElement('canvas');
                canvas.width = w;
                canvas.height = h;
                const ctx = canvas.getContext('2d');
                ctx.drawImage(img, 0, 0, w, h);
                const compressedBase64 = canvas.toDataURL('image/jpeg', 0.85);
                avatarPreview.src = compressedBase64;
                currentProfile.avatarData = compressedBase64;
            };
            img.src = event.target.result;
        };
        reader.readAsDataURL(file);
    });

    // Handle save
    saveBtn.addEventListener('click', () => {
        currentProfile.firstName = firstNameInput.value.trim();
        try {
            localStorage.setItem(profileKey, JSON.stringify(currentProfile));
            window.dispatchEvent(new CustomEvent('hl:profile-updated', { detail: currentProfile }));
            window.dispatchEvent(new CustomEvent('hl:data-sync', { detail: { key: profileKey } }));
            saveMsg.classList.remove('hidden');
            setTimeout(() => saveMsg.classList.add('hidden'), 3000);
        } catch (err) {
            console.warn('Profile save quota error:', err);
            alert('Storage quota exceeded. Please choose a smaller image.');
        }
        
        // Update global header immediately
        const nameEl = document.querySelector('.user-name');
        const avatarEls = document.querySelectorAll('.user-avatar');
        if (nameEl && currentProfile.firstName) nameEl.textContent = currentProfile.firstName;
        if (avatarEls.length > 0 && currentProfile.avatarData) {
            avatarEls.forEach(img => img.src = currentProfile.avatarData);
        }
    });

    // 2. Tabs Logic
    const tabAll = document.getElementById('tab-all-bookmarks');
    const tabBooks = document.getElementById('tab-books');
    const tabLessons = document.getElementById('tab-lessons');
    const tabHl = document.getElementById('tab-highlights');
    const contBooks = document.getElementById('content-books');
    const contHl = document.getElementById('content-highlights');
    const tabBtns = [tabAll, tabBooks, tabLessons, tabHl].filter(Boolean);

    let activeBookmarkCategory = 'all';

    function switchTab(btn, category) {
        tabBtns.forEach(b => b.classList.remove('active'));
        btn.classList.add('active');

        if (category === 'highlights') {
            contHl.classList.remove('hidden');
            contBooks.classList.add('hidden');
        } else {
            contBooks.classList.remove('hidden');
            contHl.classList.add('hidden');
            activeBookmarkCategory = category;
            renderBookmarksList(category);
        }
    }

    if (tabAll) tabAll.addEventListener('click', () => switchTab(tabAll, 'all'));
    if (tabBooks) tabBooks.addEventListener('click', () => switchTab(tabBooks, 'book'));
    if (tabLessons) tabLessons.addEventListener('click', () => switchTab(tabLessons, 'lesson'));
    if (tabHl) tabHl.addEventListener('click', () => switchTab(tabHl, 'highlights'));

    // 3. Stats and List Rendering Logic
    function getUniversalBookmarksList(category) {
        if (window.UniversalBookmarks) {
            return window.UniversalBookmarks.getAll(category);
        }
        // Fallback
        try {
            const raw = localStorage.getItem('hesten_universal_bookmarks') || localStorage.getItem('hesten_library_bookmarks');
            const parsed = JSON.parse(raw) || [];
            if (Array.isArray(parsed) && parsed.length > 0 && typeof parsed[0] === 'string') {
                return parsed.map(id => ({
                    id: id,
                    title: id.replace(/-/g, ' ').replace(/\b\w/g, c => c.toUpperCase()),
                    type: 'book',
                    url: `../library/read/index.php?book=${encodeURIComponent(id)}`,
                    category: 'Literature',
                    icon: 'fa-book'
                }));
            }
            return Array.isArray(parsed) ? parsed : [];
        } catch(e) {
            return [];
        }
    }

    function renderBookmarksList(category) {
        const listBooks = document.getElementById('list-books');
        const emptyBooks = document.getElementById('empty-books');
        const emptyMsg = document.getElementById('empty-bookmarks-msg');
        if (!listBooks || !emptyBooks) return;

        const items = getUniversalBookmarksList(category);

        if (items.length === 0) {
            emptyBooks.classList.remove('hidden');
            listBooks.innerHTML = '';
            if (emptyMsg) {
                if (category === 'book') emptyMsg.textContent = "You haven't saved any books yet.";
                else if (category === 'lesson') emptyMsg.textContent = "You haven't saved any lessons yet.";
                else emptyMsg.textContent = "You haven't saved any items yet.";
            }
        } else {
            emptyBooks.classList.add('hidden');
            listBooks.innerHTML = items.map(item => `
                <a href="${item.url || '#'}" class="profile-list-item">
                    <div class="profile-item-icon" style="background: rgba(99, 102, 241, 0.1); color: #6366f1;">
                        <i class="fas ${item.icon || (item.type === 'book' ? 'fa-book' : (item.type === 'skill' ? 'fa-bullseye' : 'fa-graduation-cap'))}"></i>
                    </div>
                    <div class="profile-item-content">
                        <div class="profile-item-title">${escapeHtml(item.title || item.id)}</div>
                        <div class="profile-item-desc" style="display: flex; gap: 0.5rem; align-items: center; margin-top: 0.2rem;">
                            <span style="font-size: 0.6875rem; font-weight: 700; text-transform: uppercase; background: rgba(0,0,0,0.05); padding: 0.1rem 0.4rem; border-radius: 4px;">${escapeHtml(item.type || 'item')}</span>
                            ${item.category ? `<span style="font-size: 0.75rem; color: var(--color-text-muted);">${escapeHtml(item.category)}</span>` : ''}
                        </div>
                    </div>
                    <button class="profile-item-action" onclick="event.preventDefault(); removeUniversalBookmark('${item.id}')" title="Remove Bookmark">
                        <i class="fas fa-trash"></i>
                    </button>
                </a>
            `).join('');
        }

        // Update stat counter
        const allItems = getUniversalBookmarksList('all');
        const statBm = document.getElementById('stat-bookmarks');
        if (statBm) statBm.textContent = allItems.length;
    }

    // Load Highlights (reader.js saves highlights per-book)
    let allHighlights = [];
    let allNotes = 0;
    for (let i = 0; i < localStorage.length; i++) {
        const key = localStorage.key(i);
        if (key && key.startsWith('hesten_highlights_')) {
            try {
                const hls = JSON.parse(localStorage.getItem(key)) || [];
                hls.forEach(hl => {
                    const match = key.match(/^hesten_highlights_(.+)_chapter_\d+$/);
                    if (match) {
                        hl.bookId = match[1];
                        allHighlights.push(hl);
                        if (hl.note) allNotes++;
                    }
                });
            } catch(e) {}
        }
    }

    // Update Stats
    const statHl = document.getElementById('stat-highlights');
    const statNotes = document.getElementById('stat-notes');
    if (statHl) statHl.textContent = allHighlights.length;
    if (statNotes) statNotes.textContent = allNotes;

    // Render initial bookmarks list
    renderBookmarksList('all');

    // Render Highlights
    const listHl = document.getElementById('list-highlights');
    const emptyHl = document.getElementById('empty-highlights');
    if (listHl && emptyHl) {
        if (allHighlights.length === 0) {
            emptyHl.classList.remove('hidden');
        } else {
            allHighlights.reverse();
            listHl.innerHTML = allHighlights.map(hl => {
                const bookTitle = hl.bookId.replace(/-/g, ' ').replace(/\b\w/g, c => c.toUpperCase());
                return `
                <div class="profile-list-item">
                    <div class="profile-item-icon"><i class="fas fa-highlighter"></i></div>
                    <div class="profile-item-content">
                        <div class="profile-item-title">${bookTitle}</div>
                        <div class="profile-item-desc">"${hl.text}"</div>
                        ${hl.note ? `<div class="profile-item-meta"><i class="fas fa-sticky-note"></i> Note: ${hl.note}</div>` : ''}
                    </div>
                </div>
                `;
            }).join('');
        }
    }

    // Global helper to remove bookmark from profile
    window.removeUniversalBookmark = function(id) {
        if (window.UniversalBookmarks) {
            window.UniversalBookmarks.remove(id);
        } else {
            try {
                const raw = localStorage.getItem('hesten_universal_bookmarks');
                if (raw) {
                    let items = JSON.parse(raw);
                    items = items.filter(it => it.id !== id);
                    localStorage.setItem('hesten_universal_bookmarks', JSON.stringify(items));
                }
            } catch(e) {}
        }
        renderBookmarksList(activeBookmarkCategory);
    };

    window.removeBookmark = window.removeUniversalBookmark;

    function escapeHtml(str) {
        if (!str) return '';
        return String(str)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#039;');
    }

    // 4. Daily Learning Streak & Study Goals Logic
    function initStreakAndGoals() {
        const STREAK_KEY = 'hesten_learning_streak';
        const TODAY_MINS_KEY = 'hesten_today_study_minutes';
        const FOCUS_SESSIONS_KEY = 'hesten_focus_sessions_completed';
        const todayStr = new Date().toISOString().slice(0, 10);

        let streakData = { streak: 1, lastDate: todayStr, history: [todayStr] };
        try {
            const raw = localStorage.getItem(STREAK_KEY);
            if (raw) streakData = JSON.parse(raw);
        } catch(e){}

        if (streakData.lastDate !== todayStr) {
            const lastDateObj = new Date(streakData.lastDate);
            const todayObj = new Date(todayStr);
            const diffDays = Math.round((todayObj - lastDateObj) / (1000 * 60 * 60 * 24));

            if (diffDays === 1) {
                streakData.streak += 1;
                streakData.lastDate = todayStr;
                if (!streakData.history.includes(todayStr)) streakData.history.push(todayStr);
            } else if (diffDays > 1) {
                streakData.streak = 1;
                streakData.lastDate = todayStr;
                streakData.history = [todayStr];
            }
            try { localStorage.setItem(STREAK_KEY, JSON.stringify(streakData)); } catch(e){}
        }

        let todayMinutes = 0;
        try {
            const storedMins = JSON.parse(localStorage.getItem(TODAY_MINS_KEY));
            if (storedMins && storedMins.date === todayStr) {
                todayMinutes = storedMins.minutes || 0;
            } else {
                localStorage.setItem(TODAY_MINS_KEY, JSON.stringify({ date: todayStr, minutes: 0 }));
            }
        } catch(e){}

        const dailyGoalMins = 20;
        const progressPct = Math.min(100, Math.round((todayMinutes / dailyGoalMins) * 100));

        const streakEl = document.getElementById('stat-streak');
        const studyMinsEl = document.getElementById('stat-study-mins');
        const goalFillEl = document.getElementById('goal-progress-fill');
        const goalPctEl = document.getElementById('goal-progress-pct');

        if (streakEl) streakEl.textContent = `${streakData.streak} 🔥`;
        if (studyMinsEl) studyMinsEl.textContent = `${todayMinutes}m`;
        if (goalFillEl) goalFillEl.style.width = `${progressPct}%`;
        if (goalPctEl) goalPctEl.textContent = `${progressPct}% (${todayMinutes}/${dailyGoalMins}m)`;

        let focusCount = 0;
        try { focusCount = parseInt(localStorage.getItem(FOCUS_SESSIONS_KEY), 10) || 0; } catch(e){}

        return {
            streak: streakData.streak,
            todayMinutes: todayMinutes,
            focusSessions: focusCount
        };
    }

    const streakInfo = initStreakAndGoals();

    // 5. Achievements & Gamification Badges
    const badgesContainer = document.getElementById('badges-container');
    if (badgesContainer) {
        const standardsMastery = JSON.parse(localStorage.getItem('hesten_standards_mastery')) || {};
        const standardsTestedCount = Object.keys(standardsMastery).length;
        const standardsMasteredCount = Object.values(standardsMastery).filter(s => s.bestScore >= 80).length;

        const userBookmarks = getUniversalBookmarksList('all');

        const badges = [
            { id: 'first-book', icon: 'fas fa-book', color: 'blue', title: 'First Book', condition: userBookmarks.length >= 1 },
            { id: 'avid-reader', icon: 'fas fa-book-reader', color: 'gold', title: 'Avid Reader', condition: userBookmarks.length >= 5 },
            { id: 'highlighter', icon: 'fas fa-highlighter', color: 'green', title: 'Highlighter', condition: allHighlights.length >= 1 },
            { id: 'scholar', icon: 'fas fa-pen-fancy', color: 'gold', title: 'Scholar', condition: allNotes >= 5 },
            { id: 'std-tester', icon: 'fas fa-crosshairs', color: 'blue', title: 'First Benchmark', condition: standardsTestedCount >= 1 },
            { id: 'std-master', icon: 'fas fa-award', color: 'gold', title: 'Standard Master', condition: standardsMasteredCount >= 3 },
            { id: 'streak-3', icon: 'fas fa-fire', color: 'gold', title: '3-Day Streak', condition: streakInfo.streak >= 3 },
            { id: 'streak-7', icon: 'fas fa-bolt', color: 'purple', title: '7-Day Habit', condition: streakInfo.streak >= 7 },
            { id: 'focus-master', icon: 'fas fa-stopwatch', color: 'green', title: 'Focus Master', condition: streakInfo.focusSessions >= 1 }
        ];

        badgesContainer.innerHTML = badges.map(b => `
            <div class="badge-item ${b.condition ? 'unlocked' : ''}">
                <div class="badge-icon ${b.color}"><i class="${b.icon}"></i></div>
                <div class="badge-title">${b.title}</div>
            </div>
        `).join('');
    }

    // 6. Standard Mastery Tracker Matrix Controller
    function initStandardsMasteryMatrix() {
        const grid = document.getElementById('standards-matrix-grid');
        const emptyState = document.getElementById('standards-empty-state');
        const statTested = document.getElementById('std-stat-tested');
        const statMastered = document.getElementById('std-stat-mastered');
        const statAvg = document.getElementById('std-stat-avg-score');
        const filterContainer = document.getElementById('standards-subject-filters');

        if (!grid || !emptyState) return;

        let masteryData = {};
        try {
            masteryData = JSON.parse(localStorage.getItem('hesten_standards_mastery')) || {};
        } catch(e){}

        const items = Object.values(masteryData);
        const totalTested = items.length;
        const totalMastered = items.filter(i => i.bestScore >= 80).length;
        const totalScoreSum = items.reduce((acc, i) => acc + (i.bestScore || 0), 0);
        const avgScore = totalTested > 0 ? Math.round(totalScoreSum / totalTested) : 0;

        if (statTested) statTested.textContent = totalTested;
        if (statMastered) statMastered.textContent = totalMastered;
        if (statAvg) statAvg.textContent = `${avgScore}%`;

        let activeSubject = 'All';

        const gradeLetterMap = {
            'Pre-K': 'a',
            'Kindergarten': 'b',
            'First Grade': 'c',
            'Second Grade': 'd',
            'Third Grade': 'e',
            'Fourth Grade': 'f',
            'Fifth Grade': 'g',
            'Sixth Grade': 'h',
            'Seventh Grade': 'i',
            'Eighth Grade': 'j',
            'Ninth Grade': 'k',
            'Tenth Grade': 'l',
            'Eleventh Grade': 'm',
            'Twelfth Grade': 'n'
        };

        function inferGradeLetter(code, gradeStr) {
            if (gradeStr && gradeLetterMap[gradeStr]) return gradeLetterMap[gradeStr];
            const c = (code || '').trim();
            if (/^K\./i.test(c) || /\bK\b/i.test(c)) return 'b';
            const m = c.match(/^(\d+)\./) || c.match(/[A-Z]+\.(\d+)\./i);
            if (m) {
                const num = parseInt(m[1], 10);
                const letters = ['b','c','d','e','f','g','h','i','j','k','l','m','n'];
                return letters[num] || 'e';
            }
            return 'e';
        }

        function renderMatrix() {
            const filtered = items.filter(item => {
                if (activeSubject === 'All') return true;
                return (item.subject || '').toLowerCase() === activeSubject.toLowerCase();
            });

            if (filtered.length === 0) {
                grid.innerHTML = '';
                emptyState.style.display = 'block';
                return;
            }

            emptyState.style.display = 'none';
            grid.innerHTML = filtered.map(item => {
                const score = item.bestScore || 0;
                let statusClass = 'review';
                let statusLabel = 'Needs Review';
                let barColor = 'var(--color-error, #ef4444)';

                if (score >= 80) {
                    statusClass = 'mastered';
                    statusLabel = 'Mastered';
                    barColor = 'var(--color-success, #10b981)';
                } else if (score >= 60) {
                    statusClass = 'developing';
                    statusLabel = 'Developing';
                    barColor = 'var(--color-warning, #f59e0b)';
                }

                const gradeLetter = inferGradeLetter(item.standard, item.grade);
                const lastDateStr = item.lastTested ? new Date(item.lastTested).toLocaleDateString(undefined, { month: 'short', day: 'numeric' }) : 'Recent';

                return `
                    <div class="std-matrix-card">
                        <div>
                            <div class="std-matrix-card-header">
                                <span class="std-matrix-badge">${item.standard}</span>
                                <span class="std-matrix-status ${statusClass}">${statusLabel}</span>
                            </div>
                            <div class="std-matrix-subject-label">
                                <i class="fas fa-tag mr-1" style="opacity: 0.7;"></i> ${item.subject} &bull; ${item.grade || 'Core Benchmark'}
                            </div>
                            <div style="display: flex; justify-content: space-between; font-size: 0.8125rem; font-weight: 700; margin-top: 0.5rem;">
                                <span>Proficiency</span>
                                <span style="color: ${barColor};">${score}%</span>
                            </div>
                            <div class="std-matrix-bar-wrap">
                                <div class="std-matrix-bar-fill" style="width: ${score}%; background: ${barColor};"></div>
                            </div>
                        </div>

                        <div class="std-matrix-footer">
                            <span class="std-matrix-meta">
                                <i class="fas fa-history mr-1"></i> ${item.attempts || 1} attempt${(item.attempts || 1) === 1 ? '' : 's'} &bull; ${lastDateStr}
                            </span>
                            <div class="std-matrix-actions">
                                <a href="/levels/${gradeLetter}.php#standard=${encodeURIComponent(item.standard)}" class="std-matrix-btn std-matrix-btn-practice" title="Practice this standard">
                                    <i class="fas fa-book-open"></i> Practice
                                </a>
                                <a href="/assessment/#standard=${encodeURIComponent(item.standard)}" class="std-matrix-btn std-matrix-btn-test" title="Test this standard">
                                    <i class="fas fa-play"></i> Test
                                </a>
                            </div>
                        </div>
                    </div>
                `;
            }).join('');
        }

        // Filter button click handlers
        if (filterContainer) {
            const pills = filterContainer.querySelectorAll('.std-filter-pill');
            pills.forEach(pill => {
                pill.addEventListener('click', () => {
                    pills.forEach(p => p.classList.remove('active'));
                    pill.classList.add('active');
                    activeSubject = pill.dataset.subject || 'All';
                    renderMatrix();
                });
            });
        }

        renderMatrix();
    }

    initStandardsMasteryMatrix();

    // 5. Reading Tracker & Daily Streak Display
    function initReadingTrackerDisplay() {
        let data = {
            totalMinutes: 0,
            todayMinutes: 0,
            currentStreakDays: 1,
            booksRead: []
        };

        try {
            const raw = localStorage.getItem('hesten_reading_tracker');
            if (raw) data = { ...data, ...JSON.parse(raw) };
        } catch (e) {}

        const streakEl = document.getElementById('reading-stat-streak');
        const todayEl = document.getElementById('reading-stat-today');
        const totalEl = document.getElementById('reading-stat-total');
        const booksEl = document.getElementById('reading-stat-books');

        const streak = data.currentStreakDays || 0;
        if (streakEl) streakEl.textContent = `${streak} Day${streak === 1 ? '' : 's'}`;
        if (todayEl) todayEl.textContent = `${data.todayMinutes || 0} min`;
        if (totalEl) {
            const total = data.totalMinutes || 0;
            if (total >= 60) {
                totalEl.textContent = `${(total / 60).toFixed(1)} hrs`;
            } else {
                totalEl.textContent = `${total} min`;
            }
        }
        if (booksEl) booksEl.textContent = (data.booksRead || []).length;
    }

    initReadingTrackerDisplay();
    window.addEventListener('reading-tracker-updated', initReadingTrackerDisplay);

    // 6. Official Student Report Card & Transcript Modal Logic
    function openStudentReportCardModal() {
        const modal = document.getElementById('student-report-card-modal');
        if (!modal) return;

        // 1. Populate Student Name from profile
        const nameEl = document.getElementById('report-student-name');
        if (nameEl) {
            nameEl.textContent = (currentProfile && currentProfile.firstName) ? currentProfile.firstName : 'Student Scholar';
        }

        // 2. Issue Date & Document ID
        const dateEl = document.getElementById('report-issue-date');
        const docIdEl = document.getElementById('report-doc-id');
        const now = new Date();
        if (dateEl) {
            dateEl.textContent = now.toLocaleDateString(undefined, { year: 'numeric', month: 'long', day: 'numeric' });
        }
        if (docIdEl) {
            const seed = Math.abs(now.getTime() % 900000) + 100000;
            docIdEl.textContent = `HL-TR-${seed}`;
        }

        // 3. Standards Mastery data
        let mastery = {};
        try {
            const raw = localStorage.getItem('hesten_standards_mastery');
            if (raw) mastery = JSON.parse(raw);
        } catch (e) {}

        const items = Object.values(mastery);
        const masteredCount = items.filter(item => (item.bestScore || 0) >= 80).length;
        const totalTested = items.length;
        const avgAccuracy = totalTested > 0 ? Math.round(items.reduce((acc, cur) => acc + (cur.bestScore || 0), 0) / totalTested) : 0;

        const masteredMetric = document.getElementById('report-metric-mastered');
        const accuracyMetric = document.getElementById('report-metric-accuracy');
        if (masteredMetric) masteredMetric.textContent = `${masteredCount} / ${totalTested || 0}`;
        if (accuracyMetric) accuracyMetric.textContent = `${avgAccuracy}%`;

        // 4. Reading Tracker data
        let readingData = { totalMinutes: 0, currentStreakDays: 1 };
        try {
            const rawRead = localStorage.getItem('hesten_reading_tracker');
            if (rawRead) readingData = { ...readingData, ...JSON.parse(rawRead) };
        } catch (e) {}

        const readingMetric = document.getElementById('report-metric-reading');
        const streakMetric = document.getElementById('report-metric-streak');
        if (readingMetric) readingMetric.textContent = `${readingData.totalMinutes || 0} min`;
        if (streakMetric) streakMetric.textContent = `${readingData.currentStreakDays || 0} Days`;

        // 4b. Active IEP/504 Accommodations
        const accListEl = document.getElementById('report-acc-list');
        if (accListEl) {
            accListEl.innerHTML = '';
            let accProfile = {};
            try {
                const rawAcc = localStorage.getItem('hl_accommodations_profile');
                if (rawAcc) accProfile = JSON.parse(rawAcc);
            } catch (e) {}

            const activeAccs = [];
            if (accProfile.rulerEnabled) activeAccs.push('Guided Reading Ruler (Visual Tracking)');
            if (accProfile.bionicEnabled) activeAccs.push('Bionic Reading Fixations (Dyslexia Support)');
            if (accProfile.tintEnabled) activeAccs.push(`Screen Color Tint (${(accProfile.tintColor || 'peach').toUpperCase()})`);
            if (accProfile.dyscalculiaEnabled) activeAccs.push('Dyscalculia Math Operator Colorizer');
            if (accProfile.soundscapeActive && accProfile.soundscapeActive !== 'none') {
                activeAccs.push(`Ambient Focus Soundscape (${accProfile.soundscapeActive.toUpperCase()})`);
            }

            if (activeAccs.length === 0) {
                accListEl.innerHTML = '<span style="color: #64748b; font-style: italic;">Standard Universal Design (No specialized accommodations active)</span>';
            } else {
                activeAccs.forEach(acc => {
                    const pill = document.createElement('span');
                    pill.style.cssText = 'background: #e0e7ff; color: #4338ca; padding: 0.25rem 0.65rem; border-radius: 9999px; font-weight: 700; border: 1px solid #c7d2fe;';
                    pill.textContent = acc;
                    accListEl.appendChild(pill);
                });
            }
        }

        // 5. Overall Status
        const statusBadge = document.getElementById('report-overall-status');
        if (statusBadge) {
            if (avgAccuracy >= 80 && masteredCount >= 3) {
                statusBadge.textContent = 'Distinction & Honors';
                statusBadge.style.background = '#dcfce7';
                statusBadge.style.color = '#15803d';
            } else if (avgAccuracy >= 60 || totalTested > 0) {
                statusBadge.textContent = 'Good Standing';
                statusBadge.style.background = '#e0f2fe';
                statusBadge.style.color = '#0369a1';
            } else {
                statusBadge.textContent = 'Enrolled / Introductory';
                statusBadge.style.background = '#f1f5f9';
                statusBadge.style.color = '#475569';
            }
        }

        // 6. Table Rows
        const tbody = document.getElementById('report-table-body');
        if (tbody) {
            if (items.length === 0) {
                tbody.innerHTML = `
                    <tr>
                        <td colspan="5" style="text-align: center; padding: 2rem; color: #64748b; font-style: italic;">
                            No official standards assessments recorded yet. Diagnostic evaluations will be automatically itemized here upon completion.
                        </td>
                    </tr>
                `;
            } else {
                tbody.innerHTML = items.map(item => {
                    const score = item.bestScore || item.percentage || 0;
                    const isMastered = score >= 80;
                    const isProficient = score >= 60 && score < 80;
                    const statusText = isMastered ? 'Mastered' : (isProficient ? 'Proficient' : 'Developing');
                    const badgeBg = isMastered ? '#dcfce7' : (isProficient ? '#fef3c7' : '#ffe4e6');
                    const badgeColor = isMastered ? '#15803d' : (isProficient ? '#b45309' : '#b91c1c');
                    const dateStr = item.lastTested ? new Date(item.lastTested).toLocaleDateString() : 'Active';

                    return `
                        <tr>
                            <td style="font-family: monospace; font-weight: 800; color: #0f172a;">${item.standard}</td>
                            <td style="font-weight: 600;">${item.subject || 'Core General'}</td>
                            <td style="font-weight: 800;">${score}%</td>
                            <td>
                                <span style="display: inline-block; padding: 0.15rem 0.5rem; border-radius: 9999px; background: ${badgeBg}; color: ${badgeColor}; font-weight: 800; font-size: 0.75rem;">
                                    ${statusText}
                                </span>
                            </td>
                            <td style="color: #64748b; font-size: 0.8125rem;">${dateStr}</td>
                        </tr>
                    `;
                }).join('');
            }
        }

        modal.classList.remove('hidden');
        modal.style.display = 'flex';
        document.body.classList.add('modal-open');
    }

    function closeStudentReportCardModal() {
        const modal = document.getElementById('student-report-card-modal');
        if (!modal) return;
        modal.classList.add('hidden');
        modal.style.display = 'none';
        document.body.classList.remove('modal-open');
    }

    // Modal dismiss on Escape key and backdrop click
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            const modal = document.getElementById('student-report-card-modal');
            if (modal && !modal.classList.contains('hidden') && modal.style.display !== 'none') {
                closeStudentReportCardModal();
            }
        }
    });

    const reportCardModalEl = document.getElementById('student-report-card-modal');
    if (reportCardModalEl) {
        reportCardModalEl.addEventListener('click', (e) => {
            if (e.target === reportCardModalEl) {
                closeStudentReportCardModal();
            }
        });
    }

    function printStudentTranscript() {
        document.body.classList.add('printing-transcript');
        window.print();
        setTimeout(() => {
            document.body.classList.remove('printing-transcript');
        }, 1000);
    }

    function renderBadgesAndTrophies() {
        const badgesContainer = document.getElementById('badges-container');
        const trophyContainer = document.getElementById('trophy-showcase-container');

        let gamification = { unlockedBadges: ['first-steps'], xp: 150, level: 2, completedQuests: [] };
        try {
            const raw = localStorage.getItem('hl_gamification_profile');
            if (raw) gamification = { ...gamification, ...JSON.parse(raw) };
        } catch(e) {}

        const unlockedList = gamification.unlockedBadges || ['first-steps'];

        const badges = [
            { id: 'first-steps', title: 'First Steps', icon: 'fa-shoe-prints', color: '#10b981' },
            { id: 'spaced-sensation', title: 'Flashcards', icon: 'fa-layer-group', color: '#8b5cf6' },
            { id: 'deep-reader', title: 'Deep Reader', icon: 'fa-highlighter', color: '#06b6d4' },
            { id: 'polymath', title: 'Polymath', icon: 'fa-globe-americas', color: '#3b82f6' },
            { id: 'week-of-fire', title: '7-Day Fire', icon: 'fa-fire', color: '#f59e0b' },
            { id: 'quiz-sharpshooter', title: 'Sharpshooter', icon: 'fa-bullseye', color: '#ef4444' },
            { id: 'diamond-mastery', title: 'Diamond', icon: 'fa-gem', color: '#22d3ee' },
            { id: 'zen-scholar', title: 'Zen Focus', icon: 'fa-leaf', color: '#84cc16' }
        ];

        if (badgesContainer) {
            badgesContainer.innerHTML = badges.map(b => {
                const isUnlocked = unlockedList.includes(b.id);
                const cls = isUnlocked ? 'badge-item unlocked' : 'badge-item';
                const style = isUnlocked ? `style="border-color: ${b.color}; color: ${b.color};"` : '';
                return `
                    <div class="${cls}" title="${b.title} (${isUnlocked ? 'Unlocked' : 'Locked'})">
                        <div class="badge-icon" ${style}>
                            <i class="fas ${b.icon}"></i>
                        </div>
                        <span class="badge-title">${b.title}</span>
                    </div>
                `;
            }).join('');
        }

        if (trophyContainer) {
            const trophies = [
                { id: 'trophy-math', title: 'Euler Calculus', subject: 'Math', icon: 'fa-square-root-alt', minXp: 100, color: '#3b82f6' },
                { id: 'trophy-ela', title: 'Shakespeare Laureate', subject: 'ELA', icon: 'fa-feather-alt', minXp: 200, color: '#ec4899' },
                { id: 'trophy-science', title: 'Curie Laboratory', subject: 'Science', icon: 'fa-atom', minXp: 300, color: '#10b981' },
                { id: 'trophy-social', title: 'Jeffersonian Archive', subject: 'Social Studies', icon: 'fa-landmark', minXp: 400, color: '#f59e0b' }
            ];

            const currentXp = gamification.xp || 0;
            trophyContainer.innerHTML = trophies.map(t => {
                const earned = currentXp >= t.minXp;
                return `
                    <div style="background: var(--color-bg-surface); border: 1px solid ${earned ? t.color : 'var(--color-border)'}; border-radius: 0.75rem; padding: 0.75rem; text-align: center; opacity: ${earned ? '1' : '0.45'}; transition: transform 0.2s;" title="${t.title} (${earned ? 'Earned' : 'Requires ' + t.minXp + ' XP'})">
                        <div style="font-size: 1.5rem; color: ${earned ? t.color : 'var(--color-text-muted)'}; margin-bottom: 0.25rem;">
                            <i class="fas ${t.icon}"></i>
                        </div>
                        <div style="font-size: 0.75rem; font-weight: 800; color: var(--color-text-main);">${t.title}</div>
                        <div style="font-size: 0.68rem; color: var(--color-text-muted);">${earned ? '🏆 Certified' : t.minXp + ' XP'}</div>
                    </div>
                `;
            }).join('');
        }
    }

    renderBadgesAndTrophies();

    window.openStudentReportCardModal = openStudentReportCardModal;
    window.closeStudentReportCardModal = closeStudentReportCardModal;
    window.printStudentTranscript = printStudentTranscript;
});


