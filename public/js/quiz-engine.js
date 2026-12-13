window.QuizEngine = {
  shuffle(arr) {
    const copy = arr.slice();
    for (let i = copy.length - 1; i > 0; i--) {
      const j = Math.floor(Math.random() * (i + 1));
      [copy[i], copy[j]] = [copy[j], copy[i]];
    }
    return copy;
  },

  startRoom(roomNumber) {
    const { ROOMS, state } = window.TenseApp;
    window.SFX.init();
    const room = ROOMS.find(r => r.room_number === roomNumber);
    state.isFreePlay = false;
    state.activeRoom = room;
    state.activeQuestions = room.questions.slice();
    this.beginSession();
  },

  startFreePlay(mode, maxCount) {
    const { ROOMS, state } = window.TenseApp;
    window.SFX.init();
    let pool = [];

    if (mode === 'unit-1-2') {
      pool = ROOMS.filter(r => r.room_number <= 2).flatMap(r => r.questions);
    } else if (mode === 'unit-3') {
      pool = ROOMS.filter(r => r.room_number === 3).flatMap(r => r.questions);
    } else if (mode === 'unit-4-5') {
      pool = ROOMS.filter(r => r.room_number >= 4).flatMap(r => r.questions);
    } else if (mode === 'arrange') {
      pool = ROOMS.flatMap(r => r.questions).filter(q => q.question_type !== 'choice');
    } else {
      pool = ROOMS.flatMap(r => r.questions);
    }

    const shuffled = this.shuffle(pool).slice(0, Math.min(maxCount, pool.length));
    state.isFreePlay = true;
    state.activeRoom = { title: 'Mode Main Bebas', badge: '🎲 Latihan Acak', room_number: 0 };
    state.activeQuestions = shuffled;
    this.beginSession();
  },

  beginSession() {
    const { state } = window.TenseApp;
    state.qIndex = 0;
    state.hearts = 5;
    state.correctCount = 0;
    state.unitStartMs = Date.now();
    document.getElementById('quiz-overlay').classList.remove('hidden');
    this.renderQuestion();
  },

  renderQuestion() {
    const { state } = window.TenseApp;
    const r = state.activeRoom;
    const list = state.activeQuestions;
    const q = list[state.qIndex];

    state.selectedOpt = null;
    state.arrangedWords = [];
    state.checked = false;

    const typeBadge = q.question_type === 'arrange'
      ? '🧩 Susun Kalimat'
      : (q.question_type === 'error_fix' ? '🐞 Perbaiki Kesalahan' : '☑️ Pilihan Ganda');

    document.getElementById('quiz-unit-label').textContent = `${r.badge} • ${typeBadge} (${state.qIndex + 1}/${list.length})`;
    document.getElementById('quiz-hearts').textContent = state.hearts;
    document.getElementById('quiz-progress').style.width = `${(state.qIndex / list.length) * 100}%`;

    const hintBox = document.getElementById('quiz-hint-box');
    hintBox.classList.add('hidden');
    hintBox.textContent = q.hint;

    document.getElementById('quiz-context').textContent = q.context;
    const qEl = document.getElementById('quiz-question');
    const optsEl = document.getElementById('quiz-options');

    if (q.question_type === 'arrange') {
      qEl.textContent = 'Klik balok kata di bawah untuk menyusun kalimat yang benar:';
      const shuffledWords = this.shuffle(q.options.map((w, i) => ({ word: w, id: i })));

      optsEl.innerHTML = `
        <div id="arrange-answer-zone" class="surface-muted min-h-[60px] p-3.5 rounded-2xl border-2 border-dashed border-zinc-400 bg-zinc-50 flex flex-wrap gap-2 items-center mb-3">
          <span class="text-xs font-bold text-zinc-400">Ketuk kata di bawah untuk menyusun...</span>
        </div>
        <div id="arrange-bank" class="flex flex-wrap gap-2.5">
          ${shuffledWords.map(item => `
            <button type="button" data-word-id="${item.id}" data-word="${item.word}"
              class="word-tile duo-btn-3d surface-card px-4 py-2.5 rounded-xl border-2 border-b-4 border-zinc-300 bg-white hover:bg-zinc-50 font-extrabold text-sm cursor-pointer">
              ${item.word}
            </button>
          `).join('')}
        </div>
      `;

      optsEl.querySelectorAll('.word-tile').forEach(btn => {
        btn.addEventListener('click', () => this.toggleArrangeWord(btn));
      });
    } else {
      qEl.textContent = q.question_text;
      optsEl.innerHTML = q.options.map((opt, idx) => `
        <button type="button" data-qopt="${idx}"
          class="qopt-btn duo-btn-3d surface-card w-full text-left p-4 rounded-2xl border-2 border-b-4 border-zinc-300 bg-white hover:bg-zinc-50 flex items-center gap-3 font-extrabold text-sm sm:text-base cursor-pointer">
          <span class="w-7 h-7 rounded-lg border-2 border-zinc-300 flex items-center justify-center text-xs font-black text-zinc-500 shrink-0">${idx + 1}</span>
          <span>${opt}</span>
        </button>
      `).join('');

      optsEl.querySelectorAll('.qopt-btn').forEach(b => {
        b.addEventListener('click', () => this.selectOption(Number(b.dataset.qopt)));
      });
    }

    const footer = document.getElementById('quiz-footer');
    footer.className = 'surface-card border-t-2 border-zinc-200 bg-white px-4 py-4 transition-colors';
    document.getElementById('quiz-fb-text').classList.add('hidden');

    const actBtn = document.getElementById('btn-quiz-action');
    actBtn.disabled = true;
    actBtn.textContent = 'Periksa';
    actBtn.className = 'duo-btn-3d w-full sm:w-44 py-3.5 rounded-2xl bg-zinc-200 border-b-4 border-zinc-300 text-zinc-400 font-black text-sm uppercase tracking-wide cursor-not-allowed';
  },

  toggleArrangeWord(btn) {
    const { state } = window.TenseApp;
    if (state.checked) return;
    const id = Number(btn.dataset.wordId);
    const word = btn.dataset.word;
    const exists = state.arrangedWords.findIndex(w => w.id === id);

    if (exists >= 0) {
      state.arrangedWords.splice(exists, 1);
      btn.classList.remove('opacity-30');
    } else {
      state.arrangedWords.push({ id, word });
      btn.classList.add('opacity-30');
    }

    const zone = document.getElementById('arrange-answer-zone');
    if (!state.arrangedWords.length) {
      zone.innerHTML = '<span class="text-xs font-bold text-zinc-400">Ketuk kata di bawah untuk menyusun...</span>';
    } else {
      zone.innerHTML = state.arrangedWords.map(w => `
        <span class="px-3 py-1.5 rounded-xl bg-zinc-900 text-white text-sm font-extrabold">${w.word}</span>
      `).join('');
    }

    const actBtn = document.getElementById('btn-quiz-action');
    const ready = state.arrangedWords.length === state.activeQuestions[state.qIndex].options.length;
    actBtn.disabled = !ready;
    actBtn.className = ready
      ? 'duo-btn-3d w-full sm:w-44 py-3.5 rounded-2xl bg-zinc-900 border-b-4 border-black text-white font-black text-sm uppercase tracking-wide cursor-pointer'
      : 'duo-btn-3d w-full sm:w-44 py-3.5 rounded-2xl bg-zinc-200 border-b-4 border-zinc-300 text-zinc-400 font-black text-sm uppercase tracking-wide cursor-not-allowed';
  },

  selectOption(idx) {
    const { state } = window.TenseApp;
    if (state.checked) return;
    state.selectedOpt = idx;

    document.querySelectorAll('.qopt-btn').forEach((b, i) => {
      const sel = i === idx;
      b.classList.toggle('border-zinc-900', sel);
      b.classList.toggle('bg-zinc-900', sel);
      b.classList.toggle('text-white', sel);
      b.classList.toggle('border-zinc-300', !sel);
    });

    const actBtn = document.getElementById('btn-quiz-action');
    actBtn.disabled = false;
    actBtn.className = 'duo-btn-3d w-full sm:w-44 py-3.5 rounded-2xl bg-zinc-900 border-b-4 border-black text-white font-black text-sm uppercase tracking-wide cursor-pointer';
  },

  handleAction() {
    const { state, updateStats, renderPath } = window.TenseApp;
    const list = state.activeQuestions;
    const q = list[state.qIndex];

    if (!state.checked) {
      state.checked = true;
      let ok = false;
      let correctLabel = '';

      if (q.question_type === 'arrange') {
        const userSentence = state.arrangedWords.map(w => w.word).join(' ').trim();
        ok = userSentence.toLowerCase() === q.question_text.trim().toLowerCase();
        correctLabel = q.question_text;
      } else {
        ok = state.selectedOpt === q.correct_index;
        correctLabel = q.options[q.correct_index];
      }

      const footer = document.getElementById('quiz-footer');
      const fbText = document.getElementById('quiz-fb-text');
      const fbTitle = document.getElementById('quiz-fb-title');
      const fbDesc = document.getElementById('quiz-fb-desc');
      const actBtn = document.getElementById('btn-quiz-action');

      fbText.classList.remove('hidden');
      if (ok) {
        window.SFX.ok();
        state.correctCount++;
        state.streak++;
        footer.className = 'border-t-2 border-zinc-900 bg-zinc-900 text-white px-4 py-4 transition-colors';
        fbTitle.className = 'text-base font-black text-white';
        fbTitle.textContent = '✓ Jawaban Tepat!';
        fbDesc.className = 'text-xs sm:text-sm font-bold text-zinc-300';
        actBtn.className = 'duo-btn-3d w-full sm:w-44 py-3.5 rounded-2xl bg-white border-b-4 border-zinc-300 text-zinc-950 font-black text-sm uppercase tracking-wide cursor-pointer';
        actBtn.textContent = 'Lanjutkan';
      } else {
        window.SFX.err();
        state.streak = 0;
        state.hearts = Math.max(0, state.hearts - 1);
        document.getElementById('quiz-hearts').textContent = state.hearts;
        footer.className = 'border-t-2 border-zinc-400 bg-zinc-100 px-4 py-4 transition-colors';
        fbTitle.className = 'text-base font-black text-zinc-900';
        fbTitle.textContent = `✕ Kurang tepat! Jawaban: ${correctLabel}`;
        fbDesc.className = 'text-xs sm:text-sm font-bold text-zinc-700';
        actBtn.className = 'duo-btn-3d w-full sm:w-44 py-3.5 rounded-2xl bg-zinc-900 border-b-4 border-black text-white font-black text-sm uppercase tracking-wide cursor-pointer';
        actBtn.textContent = 'Mengerti';
      }
      fbDesc.textContent = q.explanation;
      updateStats();
      if (window.TenseApp.saveProgress) window.TenseApp.saveProgress();
    } else {
      if (state.hearts === 0) {
        document.getElementById('quiz-overlay').classList.add('hidden');
        renderPath();
        return;
      }
      if (state.qIndex < list.length - 1) {
        state.qIndex++;
        this.renderQuestion();
      } else {
        this.finishUnit();
      }
    }
  },

  async finishUnit() {
    const { state, config, updateStats, setLeaderboards } = window.TenseApp;
    const r = state.activeRoom;
    const totalQ = state.activeQuestions.length;
    document.getElementById('quiz-overlay').classList.add('hidden');

    const acc = Math.round((state.correctCount / totalQ) * 100);
    const gained = (state.correctCount * 25) + state.hearts * 10;
    const durationSec = Math.max(1, Math.round((Date.now() - state.unitStartMs) / 1000));

    state.xp += gained;
    if (!state.isFreePlay) {
      if (!state.completedUnits.includes(r.room_number)) state.completedUnits.push(r.room_number);
      if (state.unlockedUnit === r.room_number && r.room_number < window.TenseApp.ROOMS.length) state.unlockedUnit++;
    }

    const name = document.getElementById('player-name')?.value.trim() || 'Kelompok 5';
    updateStats();
    if (window.TenseApp.saveProgress) window.TenseApp.saveProgress();
    window.SFX.win();
    if (typeof confetti === 'function') confetti({ particleCount: 80, spread: 70, origin: { y: 0.6 } });

    document.getElementById('comp-title').textContent = `${r.title} Selesai!`;
    document.getElementById('comp-desc').textContent = state.isFreePlay
      ? `Mantap ${name}, sesi latihan bebas selesai!`
      : `Hebat ${name}, jalur berikutnya telah terbuka!`;
    document.getElementById('comp-xp').textContent = `+${gained} XP`;
    document.getElementById('comp-acc').textContent = `${acc}%`;
    document.getElementById('complete-overlay').classList.remove('hidden');

    const modeSlug = state.isFreePlay ? 'freeplay' : `unit-${r.room_number}`;
    const modeLabel = state.isFreePlay ? 'Main Bebas' : `Unit ${r.room_number}: ${r.title}`;

    try {
      const res = await fetch(config.storeScoreUrl, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': config.csrfToken },
        body: JSON.stringify({
          player_name: name,
          mode_slug: modeSlug,
          mode_label: modeLabel,
          score: gained,
          accuracy: acc,
          duration_seconds: durationSec,
          won: true
        })
      });
      if (res.ok) {
        const json = await res.json();
        setLeaderboards(json.leaderboards);
      }
    } catch {}
  }
};