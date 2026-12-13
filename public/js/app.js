document.addEventListener('DOMContentLoaded', () => {
  const roomsDataEl = document.getElementById('rooms-data');
  const configEl = document.getElementById('app-config');

  const ROOMS = JSON.parse(roomsDataEl.textContent);
  const config = {
    csrfToken: document.querySelector('meta[name="csrf-token"]').content,
    storeScoreUrl: configEl.dataset.storeUrl,
    resetScoreUrl: configEl.dataset.resetUrl
  };

  const THEME_PALETTES = {
    mono: [
      { bg: '#18181b', border: '#000000' },
      { bg: '#27272a', border: '#09090b' },
      { bg: '#3f3f46', border: '#18181b' },
      { bg: '#18181b', border: '#000000' },
      { bg: '#09090b', border: '#000000' }
    ],
    dark: [
      { bg: '#27272a', border: '#09090b' },
      { bg: '#3f3f46', border: '#18181b' },
      { bg: '#27272a', border: '#09090b' },
      { bg: '#3f3f46', border: '#18181b' },
      { bg: '#18181b', border: '#000000' }
    ],
    classic: [
      { bg: '#58CC02', border: '#46A302' },
      { bg: '#1CB0F6', border: '#1899D6' },
      { bg: '#CE82FF', border: '#A855F7' },
      { bg: '#FF9600', border: '#E08200' },
      { bg: '#FF4B4B', border: '#DC2626' }
    ]
  };

  const THEME_ORDER = ['mono', 'dark', 'classic'];
  const THEME_NAMES = { mono: 'Hitam Putih', dark: 'Dark Noir', classic: 'Klasik' };

  const state = {
    theme: 'mono',
    freePlayCount: 5,
    isFreePlay: false,
    unlockedUnit: 1,
    completedUnits: [],
    xp: 0,
    streak: 0,
    hearts: 5,
    activeRoom: null,
    activeQuestions: [],
    qIndex: 0,
    selectedOpt: null,
    arrangedWords: [],
    checked: false,
    correctCount: 0,
    unitStartMs: 0
  };

  let pendingStartAction = null;
  let allLeaderboards = JSON.parse(document.getElementById('lb-initial-data')?.textContent || '[]');
  let activeLbFilter = 'all';

  const STORAGE_KEY = 'kumatense_progress_v1';

  function saveProgress() {
    try {
      const nameInput = document.getElementById('player-name');
      localStorage.setItem(STORAGE_KEY, JSON.stringify({
        unlockedUnit: state.unlockedUnit,
        completedUnits: state.completedUnits,
        xp: state.xp,
        streak: state.streak,
        theme: state.theme,
        playerName: nameInput ? nameInput.value : 'Kelompok 5'
      }));
    } catch {}
  }

  function loadProgress() {
    try {
      const raw = localStorage.getItem(STORAGE_KEY);
      if (!raw) return;
      const saved = JSON.parse(raw);
      if (typeof saved.unlockedUnit === 'number') state.unlockedUnit = Math.max(1, saved.unlockedUnit);
      if (Array.isArray(saved.completedUnits)) state.completedUnits = saved.completedUnits;
      if (typeof saved.xp === 'number') state.xp = saved.xp;
      if (typeof saved.streak === 'number') state.streak = saved.streak;
      if (saved.playerName) {
        const nameInput = document.getElementById('player-name');
        if (nameInput) nameInput.value = saved.playerName;
      }
      if (saved.theme) applyTheme(saved.theme);
    } catch {}
  }

  function updateStats() {
    document.getElementById('stat-streak').textContent = state.streak;
    document.getElementById('stat-xp').textContent = `${state.xp} XP`;
    document.getElementById('stat-hearts').textContent = state.hearts;
  }

  function applyTheme(nextTheme) {
    state.theme = nextTheme;
    document.body.setAttribute('data-theme', nextTheme);
    const sel = document.getElementById('theme-select');
    if (sel) sel.value = nextTheme;
    const lbl = document.getElementById('theme-top-label');
    if (lbl) lbl.textContent = THEME_NAMES[nextTheme] || 'Hitam Putih';
    renderPath();
    saveProgress();
  }

  function openNamePrompt(actionFn) {
    pendingStartAction = actionFn;
    const sidebarInput = document.getElementById('player-name');
    const modalInput = document.getElementById('modal-player-name');
    modalInput.value = sidebarInput ? sidebarInput.value : 'Kelompok 5';
    document.getElementById('name-prompt-overlay').classList.remove('hidden');
    setTimeout(() => modalInput.focus(), 50);
  }

  function renderPath() {
    const container = document.getElementById('units-container');
    const offsets = ['translate-x-0', 'translate-x-8 sm:translate-x-12', 'translate-x-0', '-translate-x-8 sm:-translate-x-12', 'translate-x-0'];
    const palette = THEME_PALETTES[state.theme] || THEME_PALETTES.mono;

    container.innerHTML = ROOMS.map((r, idx) => {
      const theme = palette[idx % palette.length];
      const isDone = state.completedUnits.includes(r.room_number);
      const isUnlocked = r.room_number <= state.unlockedUnit;
      const offset = offsets[idx % offsets.length];
      const nodeBg = isDone ? '#111827' : (isUnlocked ? theme.bg : '#e4e4e7');
      const nodeBorder = isDone ? '#000000' : (isUnlocked ? theme.border : '#d4d4d8');
      const nodeIcon = isDone ? '✓' : (isUnlocked ? '▶' : '🔒');
      const textCol = isUnlocked || isDone ? 'text-white' : 'text-zinc-400';

      return `
        <div class="space-y-6">
          <div class="rounded-2xl p-4 sm:p-5 text-white flex items-center justify-between gap-3 shadow-sm" style="background:${theme.bg}; border-bottom: 4px solid ${theme.border};">
            <div>
              <div class="text-lg sm:text-xl font-black">${r.title}</div>
              <div class="text-xs sm:text-sm font-bold opacity-85">${r.badge}</div>
            </div>
            <button type="button" data-guide-jump="1"
              class="duo-btn-3d px-3.5 py-2 rounded-xl bg-white/15 hover:bg-white/25 border-b-2 border-black/30 text-xs font-black uppercase tracking-wide shrink-0 cursor-pointer">
              📖 Panduan
            </button>
          </div>

          <div class="flex flex-col items-center py-2">
            ${isUnlocked && !isDone ? '<div class="animate-float mb-2 px-3 py-1 rounded-xl bg-white border-2 border-zinc-900 text-xs font-black uppercase text-zinc-900 shadow-sm">Mulai!</div>' : ''}
            <button type="button" data-start-room="${r.room_number}" ${isUnlocked ? '' : 'disabled'}
              class="duo-btn-3d ${offset} w-20 h-20 rounded-full flex items-center justify-center text-2xl font-black ${textCol} shadow-md ${isUnlocked ? 'cursor-pointer' : 'cursor-not-allowed'}"
              style="background:${nodeBg}; border-bottom: 6px solid ${nodeBorder};">
              ${nodeIcon}
            </button>
            <div class="text-muted mt-2 text-xs font-extrabold ${isUnlocked ? 'text-zinc-600' : 'text-zinc-400'}">
              ${r.questions.length} Soal • ${isDone ? 'Selesai' : (isUnlocked ? 'Siap Dimainkan' : 'Terkunci')}
            </div>
          </div>
        </div>
      `;
    }).join('');

    container.querySelectorAll('[data-start-room]').forEach(btn => {
      btn.addEventListener('click', () => {
        const roomNum = Number(btn.dataset.startRoom);
        openNamePrompt(() => window.QuizEngine.startRoom(roomNum));
      });
    });

    container.querySelectorAll('[data-guide-jump]').forEach(btn => {
      btn.addEventListener('click', () => switchNav('guide'));
    });
  }

  function renderLbRows(rows) {
    const el = document.getElementById('lb-list');
    const filtered = activeLbFilter === 'all'
      ? rows
      : rows.filter(r => r.mode_slug === activeLbFilter);

    if (!filtered.length) {
      el.innerHTML = '<div class="surface-muted p-6 rounded-2xl border-2 border-zinc-200 bg-zinc-50 text-center text-sm font-bold text-zinc-400">Belum ada skor pada kategori ini.</div>';
      return;
    }

    el.innerHTML = filtered.slice(0, 15).map((row, i) => {
      const m = String(Math.floor(row.duration_seconds / 60)).padStart(2, '0');
      const s = String(row.duration_seconds % 60).padStart(2, '0');
      return `
        <div class="surface-card flex items-center justify-between p-4 rounded-2xl border-2 border-zinc-200 bg-white">
          <div class="flex items-center gap-3">
            <span class="w-8 h-8 rounded-xl bg-zinc-900 text-white font-black flex items-center justify-center text-sm">${i + 1}</span>
            <div>
              <div class="font-extrabold text-sm">${row.player_name}</div>
              <div class="text-muted text-xs font-bold text-zinc-400">${row.mode_label || 'Unit'} • Akurasi ${row.accuracy}% • ${m}:${s}</div>
            </div>
          </div>
          <div class="font-black text-sm">${row.score} XP</div>
        </div>
      `;
    }).join('');
  }

  function setLeaderboards(rows) {
    allLeaderboards = rows;
    renderLbRows(allLeaderboards);
  }

  function switchNav(target) {
    ['learn', 'freeplay', 'guide', 'leaderboard'].forEach(v => {
      document.getElementById(`view-${v}`).classList.toggle('hidden', v !== target);
    });
    document.querySelectorAll('.nav-item').forEach(el => {
      const act = el.dataset.nav === target;
      el.className = act
        ? 'nav-item w-full flex items-center gap-3.5 px-4 py-3 rounded-2xl border-2 border-zinc-900 bg-zinc-900 text-white font-extrabold text-sm tracking-wide uppercase transition cursor-pointer'
        : 'nav-item w-full flex items-center gap-3.5 px-4 py-3 rounded-2xl border-2 border-transparent hover:bg-zinc-100 text-zinc-500 font-extrabold text-sm tracking-wide uppercase transition cursor-pointer';
    });
    document.querySelectorAll('.nav-item-mob').forEach(el => {
      const act = el.dataset.nav === target;
      el.classList.toggle('text-zinc-900', act);
      el.classList.toggle('text-zinc-400', !act);
    });
  }

  window.TenseApp = { ROOMS, config, state, updateStats, renderPath, renderLbRows, setLeaderboards, switchNav, saveProgress };

  // Name Prompt Modal Listeners
  document.getElementById('btn-name-cancel').addEventListener('click', () => {
    pendingStartAction = null;
    document.getElementById('name-prompt-overlay').classList.add('hidden');
  });

  document.getElementById('btn-name-start').addEventListener('click', () => {
    const modalInput = document.getElementById('modal-player-name');
    const sidebarInput = document.getElementById('player-name');
    const chosen = modalInput.value.trim() || 'Kelompok 5';
    if (sidebarInput) sidebarInput.value = chosen;
    saveProgress();
    document.getElementById('name-prompt-overlay').classList.add('hidden');
    if (pendingStartAction) {
      const fn = pendingStartAction;
      pendingStartAction = null;
      fn();
    }
  });

  document.getElementById('player-name')?.addEventListener('input', saveProgress);

  // Nav & Free Play Listeners
  document.querySelectorAll('[data-nav]').forEach(b => b.addEventListener('click', () => switchNav(b.dataset.nav)));

  document.querySelectorAll('.fp-count-btn').forEach(btn => {
    btn.addEventListener('click', () => {
      state.freePlayCount = Number(btn.dataset.fpCount);
      document.querySelectorAll('.fp-count-btn').forEach(b => {
        const act = b === btn;
        b.classList.toggle('border-zinc-900', act);
        b.classList.toggle('bg-zinc-900', act);
        b.classList.toggle('text-white', act);
        b.classList.toggle('border-zinc-200', !act);
        b.classList.toggle('bg-white', !act);
        b.classList.toggle('text-zinc-600', !act);
      });
    });
  });

  document.querySelectorAll('.fp-start-btn').forEach(btn => {
    btn.addEventListener('click', () => {
      const mode = btn.dataset.fpMode;
      openNamePrompt(() => window.QuizEngine.startFreePlay(mode, state.freePlayCount));
    });
  });

  // Leaderboard Tabs
  document.querySelectorAll('.lb-tab-btn').forEach(btn => {
    btn.addEventListener('click', () => {
      activeLbFilter = btn.dataset.lbFilter;
      document.querySelectorAll('.lb-tab-btn').forEach(b => {
        const act = b === btn;
        b.classList.toggle('border-zinc-900', act);
        b.classList.toggle('bg-zinc-900', act);
        b.classList.toggle('text-white', act);
        b.classList.toggle('border-zinc-200', !act);
        b.classList.toggle('bg-white', !act);
        b.classList.toggle('text-zinc-600', !act);
      });
      renderLbRows(allLeaderboards);
    });
  });

  document.getElementById('btn-guide-back').addEventListener('click', () => switchNav('learn'));
  document.getElementById('btn-quiz-action').addEventListener('click', () => window.QuizEngine.handleAction());
  document.getElementById('btn-quiz-close').addEventListener('click', () => document.getElementById('quiz-overlay').classList.add('hidden'));
  document.getElementById('btn-quiz-hint').addEventListener('click', () => document.getElementById('quiz-hint-box').classList.toggle('hidden'));
  document.getElementById('btn-comp-done').addEventListener('click', () => {
    document.getElementById('complete-overlay').classList.add('hidden');
    renderPath();
  });

  // Theme & Sound Listeners (Desktop + Mobile)
  document.getElementById('theme-select')?.addEventListener('change', (e) => applyTheme(e.target.value));

  document.getElementById('btn-theme-top')?.addEventListener('click', () => {
    const idx = THEME_ORDER.indexOf(state.theme);
    const next = THEME_ORDER[(idx + 1) % THEME_ORDER.length];
    applyTheme(next);
  });

  document.getElementById('btn-sound')?.addEventListener('click', () => {
    window.SFX.on = !window.SFX.on;
    document.getElementById('sound-icon').textContent = window.SFX.on ? '🔊' : '🔇';
    document.getElementById('sound-label').textContent = window.SFX.on ? 'Suara: ON' : 'Suara: OFF';
    const topIcon = document.getElementById('sound-top-icon');
    if (topIcon) topIcon.textContent = window.SFX.on ? '🔊' : '🔇';
    if (window.SFX.on) window.SFX.ok();
  });

  document.getElementById('btn-sound-top')?.addEventListener('click', () => {
    document.getElementById('btn-sound').click();
  });

  // Leaderboard Reset with Admin PIN
  document.getElementById('btn-reset-lb').addEventListener('click', () => {
    document.getElementById('lb-error-msg').classList.add('hidden');
    document.getElementById('lb-confirm').classList.remove('hidden');
  });

  document.getElementById('btn-lb-no').addEventListener('click', () => {
    document.getElementById('admin-pin-input').value = '';
    document.getElementById('lb-error-msg').classList.add('hidden');
    document.getElementById('lb-confirm').classList.add('hidden');
  });

  document.getElementById('btn-lb-yes').addEventListener('click', async () => {
    const pin = document.getElementById('admin-pin-input').value;
    const errEl = document.getElementById('lb-error-msg');
    errEl.classList.add('hidden');

    try {
      const res = await fetch(config.resetScoreUrl, {
        method: 'DELETE',
        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': config.csrfToken },
        body: JSON.stringify({ admin_pin: pin })
      });
      const json = await res.json();
      if (!res.ok) {
        errEl.textContent = json.message || 'PIN Admin salah!';
        errEl.classList.remove('hidden');
        return;
      }
      document.getElementById('admin-pin-input').value = '';
      document.getElementById('lb-confirm').classList.add('hidden');
      setLeaderboards([]);
    } catch {}
  });

  loadProgress();
  updateStats();
  renderPath();
  renderLbRows(allLeaderboards);
});