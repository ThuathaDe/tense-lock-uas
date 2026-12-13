<aside class="surface-card hidden md:flex flex-col w-64 shrink-0 border-r-2 border-zinc-200 p-5 sticky top-0 h-screen justify-between bg-white">
  <div>
    <div class="flex items-center gap-2.5 px-3 mb-8">
      <div class="w-10 h-10 rounded-2xl bg-zinc-900 border-b-4 border-black flex items-center justify-center shrink-0 p-1.5">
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
      <div>
        <div class="text-xl font-black tracking-tight leading-none">kumatense</div>
        <div class="text-muted text-[11px] font-bold text-zinc-400 mt-0.5">Laravel • Kelompok 5</div>
      </div>
    </div>

    <nav class="space-y-2">
      <button type="button" data-nav="learn"
        class="nav-item w-full flex items-center gap-3.5 px-4 py-3 rounded-2xl border-2 border-zinc-900 bg-zinc-900 text-white font-extrabold text-sm tracking-wide uppercase transition cursor-pointer">
        <span class="text-xl">💻</span>
        <span>Belajar</span>
      </button>
      <button type="button" data-nav="freeplay"
        class="nav-item w-full flex items-center gap-3.5 px-4 py-3 rounded-2xl border-2 border-transparent hover:bg-zinc-100 text-zinc-500 font-extrabold text-sm tracking-wide uppercase transition cursor-pointer">
        <span class="text-xl">🎮</span>
        <span>Main Bebas</span>
      </button>
      <button type="button" data-nav="guide"
        class="nav-item w-full flex items-center gap-3.5 px-4 py-3 rounded-2xl border-2 border-transparent hover:bg-zinc-100 text-zinc-500 font-extrabold text-sm tracking-wide uppercase transition cursor-pointer">
        <span class="text-xl">💾</span>
        <span>Materi Full</span>
      </button>
      <button type="button" data-nav="leaderboard"
        class="nav-item w-full flex items-center gap-3.5 px-4 py-3 rounded-2xl border-2 border-transparent hover:bg-zinc-100 text-zinc-500 font-extrabold text-sm tracking-wide uppercase transition cursor-pointer">
        <span class="text-xl">🥇</span>
        <span>Leaderboard</span>
      </button>
      <a href="https://canva.link/kulqo5str9vu78y" target="_blank" rel="noopener noreferrer"
        class="w-full flex items-center justify-between px-4 py-3 rounded-2xl border-2 border-transparent hover:bg-zinc-100 text-zinc-500 font-extrabold text-sm tracking-wide uppercase transition">
        <span class="flex items-center gap-3.5">
          <span class="text-xl">🎨</span>
          <span>Slide Canva</span>
        </span>
        <span class="text-xs">↗</span>
      </a>
    </nav>
  </div>

  <div class="surface-muted p-4 rounded-2xl border-2 border-zinc-200 bg-zinc-50 space-y-2.5">
    <label for="player-name" class="block text-xs font-extrabold uppercase text-zinc-400">Pemain / Kelompok</label>
    <input id="player-name" type="text" maxlength="50" value="Kelompok 5"
      class="surface-card w-full px-3 py-2 rounded-xl border-2 border-zinc-200 bg-white text-sm font-bold focus:outline-none focus:border-zinc-900" />

    <label for="theme-select" class="block text-xs font-extrabold uppercase text-zinc-400 pt-1">Tema Warna</label>
    <select id="theme-select" class="surface-card w-full px-3 py-2 rounded-xl border-2 border-zinc-200 bg-white text-xs font-extrabold cursor-pointer">
      <option value="mono">Hitam Putih (Monochrome)</option>
      <option value="dark">Dark Noir</option>
      <option value="classic">Duolingo Klasik</option>
    </select>

    <button id="btn-sound" type="button"
      class="surface-card w-full py-2 rounded-xl border-2 border-zinc-200 bg-white hover:bg-zinc-100 text-xs font-extrabold flex items-center justify-center gap-1.5 cursor-pointer">
      <span id="sound-icon">🔊</span>
      <span id="sound-label">Suara: ON</span>
    </button>
  </div>
</aside>
