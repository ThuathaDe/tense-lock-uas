<header class="surface-card sticky top-0 z-20 bg-white/95 backdrop-blur border-b-2 border-zinc-200 px-4 sm:px-6 py-3 flex items-center justify-between gap-2">
  <div class="flex items-center gap-2 md:hidden">
    <div class="w-8 h-8 rounded-xl bg-zinc-900 border-b-2 border-black flex items-center justify-center p-1 shrink-0">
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
    <span class="font-black text-lg">kumatense</span>
  </div>
  <div class="hidden md:block text-sm font-extrabold text-zinc-400 uppercase tracking-wider">
    Jalur Belajar • Future Tenses & To Be
  </div>

  <div class="flex items-center gap-2.5 sm:gap-4">
    <button id="btn-theme-top" type="button" title="Ganti Tema Warna"
      class="surface-muted px-2.5 py-1 rounded-xl border border-zinc-300 bg-zinc-100 text-xs font-extrabold cursor-pointer">
      🎨 <span id="theme-top-label" class="hidden sm:inline">Hitam Putih</span>
    </button>
    <button id="btn-sound-top" type="button" title="Suara"
      class="md:hidden surface-muted px-2.5 py-1 rounded-xl border border-zinc-300 bg-zinc-100 text-xs font-extrabold cursor-pointer">
      <span id="sound-top-icon">🔊</span>
    </button>
    <div class="flex items-center gap-1 font-extrabold text-xs sm:text-sm" title="Streak">
      <span>🔥</span>
      <span id="stat-streak">0</span>
    </div>
    <div class="flex items-center gap-1 font-extrabold text-xs sm:text-sm" title="Total XP">
      <span>💎</span>
      <span id="stat-xp">0 XP</span>
    </div>
    <div class="flex items-center gap-1 font-extrabold text-xs sm:text-sm" title="Nyawa">
      <span>❤️</span>
      <span id="stat-hearts">5</span>
    </div>
  </div>
</header>