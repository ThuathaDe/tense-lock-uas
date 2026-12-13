<div id="quiz-overlay" class="surface-card hidden fixed inset-0 z-50 bg-white flex flex-col">
  <div class="max-w-3xl w-full mx-auto px-4 pt-5 pb-3 flex items-center gap-4">
    <button id="btn-quiz-close" type="button" class="text-zinc-400 hover:text-zinc-700 text-2xl font-black leading-none cursor-pointer">✕</button>
    <div class="flex-1 h-4 bg-zinc-200 rounded-full overflow-hidden">
      <div id="quiz-progress" class="h-full bg-zinc-900 rounded-full transition-all duration-300" style="width: 0%"></div>
    </div>
    <div class="flex items-center gap-1 font-black text-base">
      <span>❤️</span>
      <span id="quiz-hearts">5</span>
    </div>
  </div>

  <div class="flex-1 overflow-y-auto px-4 py-4">
    <div class="max-w-2xl mx-auto">
      <div class="flex items-center justify-between gap-2 mb-3">
        <span id="quiz-unit-label" class="text-xs font-black uppercase tracking-wider text-zinc-500">Unit 1</span>
        <button id="btn-quiz-hint" type="button" class="px-3 py-1 rounded-xl border-2 border-zinc-300 bg-zinc-100 text-zinc-800 text-xs font-extrabold cursor-pointer">
          💡 Rumus
        </button>
      </div>

      <div id="quiz-hint-box" class="hidden mb-4 p-3.5 rounded-2xl border-2 border-zinc-300 bg-zinc-100 text-zinc-900 text-xs sm:text-sm font-bold"></div>

      <div class="flex items-start gap-3.5 mb-6">
        <div class="w-14 h-14 sm:w-16 sm:h-16 rounded-2xl bg-zinc-900 border-2 border-black flex items-center justify-center p-2 shrink-0">
          <svg viewBox="0 0 64 64" class="w-full h-full" aria-hidden="true">
            <circle cx="16" cy="18" r="9" fill="#18181b" stroke="#ffffff" stroke-width="2.5"/>
            <circle cx="48" cy="18" r="9" fill="#18181b" stroke="#ffffff" stroke-width="2.5"/>
            <circle cx="32" cy="35" r="21" fill="#ffffff"/>
            <ellipse cx="23" cy="33" rx="5.5" ry="6.5" transform="rotate(-15 23 33)" fill="#18181b"/>
            <ellipse cx="41" cy="33" rx="5.5" ry="6.5" transform="rotate(15 41 33)" fill="#18181b"/>
            <circle cx="24" cy="31.5" r="2" fill="#ffffff"/>
            <circle cx="40" cy="31.5" r="2" fill="#ffffff"/>
            <ellipse cx="32" cy="40" rx="3.5" ry="2.5" fill="#18181b"/>
            <path d="M28 45 Q32 49 36 45" fill="none" stroke="#18181b" stroke-width="2.5" stroke-linecap="round"/>
          </svg>
        </div>
        <div class="surface-muted flex-1 p-4 rounded-2xl border-2 border-zinc-200 bg-zinc-50">
          <div id="quiz-context" class="text-muted text-xs font-bold text-zinc-400 mb-1"></div>
          <h2 id="quiz-question" class="text-lg sm:text-xl font-black leading-snug"></h2>
        </div>
      </div>

      <div id="quiz-options" class="grid grid-cols-1 gap-3"></div>
    </div>
  </div>

  <div id="quiz-footer" class="surface-card border-t-2 border-zinc-200 bg-white px-4 py-4 transition-colors">
    <div class="max-w-2xl mx-auto flex flex-col sm:flex-row sm:items-center justify-between gap-3">
      <div id="quiz-fb-text" class="hidden">
        <div id="quiz-fb-title" class="text-base font-black"></div>
        <div id="quiz-fb-desc" class="text-xs sm:text-sm font-semibold"></div>
      </div>
      <div class="sm:ml-auto w-full sm:w-auto">
        <button id="btn-quiz-action" type="button" disabled
          class="duo-btn-3d w-full sm:w-44 py-3.5 rounded-2xl bg-zinc-200 border-b-4 border-zinc-300 text-zinc-400 font-black text-sm uppercase tracking-wide cursor-not-allowed">
          Periksa
        </button>
      </div>
    </div>
  </div>
</div>

<div id="complete-overlay" class="surface-card hidden fixed inset-0 z-50 bg-white flex items-center justify-center p-4">
  <div class="max-w-md w-full text-center space-y-5 animate-pop">
    <div class="text-6xl">🎉</div>
    <h2 id="comp-title" class="text-3xl font-black">Unit Selesai!</h2>
    <p id="comp-desc" class="text-muted text-sm font-bold text-zinc-500"></p>
    <div class="grid grid-cols-2 gap-3">
      <div class="surface-muted p-4 rounded-2xl border-2 border-zinc-900 bg-zinc-900 text-white">
        <div class="text-xs font-black uppercase opacity-75">XP Didapat</div>
        <div id="comp-xp" class="text-2xl font-black mt-1">+150 XP</div>
      </div>
      <div class="surface-muted p-4 rounded-2xl border-2 border-zinc-300 bg-zinc-100 text-zinc-900">
        <div class="text-xs font-black uppercase text-zinc-500">Akurasi</div>
        <div id="comp-acc" class="text-2xl font-black mt-1">100%</div>
      </div>
    </div>
    <button id="btn-comp-done" type="button"
      class="duo-btn-3d w-full py-3.5 rounded-2xl bg-zinc-900 border-b-4 border-black text-white font-black text-sm uppercase tracking-wide cursor-pointer">
      Lanjutkan ke Jalur →
    </button>
  </div>
</div>
<div id="name-prompt-overlay" class="surface-card hidden fixed inset-0 z-50 bg-black/50 backdrop-blur-sm flex items-center justify-center p-4">
  <div class="surface-card w-full max-w-sm rounded-3xl border-2 border-zinc-900 bg-white p-6 space-y-4 shadow-2xl animate-pop">
    <div class="text-center">
      <div class="text-3xl mb-1">✏️</div>
      <h3 class="text-lg font-black">Siapa yang Bermain?</h3>
      <p class="text-muted text-xs font-bold text-zinc-500">Masukkan nama kamu sebelum soal dimulai.</p>
    </div>
    <input id="modal-player-name" type="text" maxlength="50" placeholder="Nama Pemain / Kelompok"
      class="surface-card w-full px-4 py-3 rounded-2xl border-2 border-zinc-300 bg-white text-sm font-extrabold focus:outline-none focus:border-zinc-900" />
    <div class="flex gap-2.5">
      <button id="btn-name-cancel" type="button"
        class="duo-btn-3d flex-1 py-3 rounded-2xl border-2 border-b-4 border-zinc-300 bg-white text-zinc-600 font-black text-xs uppercase cursor-pointer">
        Batal
      </button>
      <button id="btn-name-start" type="button"
        class="duo-btn-3d flex-1 py-3 rounded-2xl bg-zinc-900 border-b-4 border-black text-white font-black text-xs uppercase cursor-pointer">
        Mulai Main →
      </button>
    </div>
  </div>
</div>
