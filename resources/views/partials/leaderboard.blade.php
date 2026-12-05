<section id="view-leaderboard" class="hidden p-4 sm:p-7 max-w-2xl w-full mx-auto space-y-5 animate-pop">
  <div class="flex items-center justify-between">
    <div>
      <h1 class="text-2xl font-black">🏆 Papan Skor</h1>
      <p class="text-muted text-sm font-semibold text-zinc-500">Peringkat per Unit & Mode Main Bebas.</p>
    </div>
    <button id="btn-reset-lb" type="button" class="px-3.5 py-2 rounded-xl border-2 border-zinc-300 bg-zinc-100 text-zinc-800 text-xs font-extrabold hover:bg-zinc-200 cursor-pointer">
      Reset
    </button>
  </div>

  <!-- Tab Filter Scoreboard per Level & Free Play -->
  <div id="lb-tabs" class="flex flex-wrap gap-2">
    <button type="button" data-lb-filter="all" class="lb-tab-btn px-3 py-1.5 rounded-xl border-2 border-zinc-900 bg-zinc-900 text-white text-xs font-extrabold cursor-pointer">Semua</button>
    <button type="button" data-lb-filter="unit-1" class="lb-tab-btn px-3 py-1.5 rounded-xl border-2 border-zinc-200 bg-white text-zinc-600 text-xs font-extrabold cursor-pointer">Unit 1</button>
    <button type="button" data-lb-filter="unit-2" class="lb-tab-btn px-3 py-1.5 rounded-xl border-2 border-zinc-200 bg-white text-zinc-600 text-xs font-extrabold cursor-pointer">Unit 2</button>
    <button type="button" data-lb-filter="unit-3" class="lb-tab-btn px-3 py-1.5 rounded-xl border-2 border-zinc-200 bg-white text-zinc-600 text-xs font-extrabold cursor-pointer">Unit 3</button>
    <button type="button" data-lb-filter="unit-4" class="lb-tab-btn px-3 py-1.5 rounded-xl border-2 border-zinc-200 bg-white text-zinc-600 text-xs font-extrabold cursor-pointer">Unit 4</button>
    <button type="button" data-lb-filter="unit-5" class="lb-tab-btn px-3 py-1.5 rounded-xl border-2 border-zinc-200 bg-white text-zinc-600 text-xs font-extrabold cursor-pointer">Unit 5</button>
    <button type="button" data-lb-filter="freeplay" class="lb-tab-btn px-3 py-1.5 rounded-xl border-2 border-zinc-200 bg-white text-zinc-600 text-xs font-extrabold cursor-pointer">🎲 Main Bebas</button>
  </div>

  <div id="lb-confirm" class="hidden p-4 rounded-2xl border-2 border-zinc-900 bg-zinc-100 text-zinc-900 space-y-2.5">
    <div class="text-xs font-extrabold">Masukkan PIN Admin untuk menghapus semua skor:</div>
    <div class="flex flex-wrap items-center gap-2">
      <input id="admin-pin-input" type="password" placeholder="PIN Admin..."
        class="flex-1 min-w-[160px] px-3 py-1.5 rounded-xl border-2 border-zinc-300 bg-white text-xs font-bold focus:outline-none focus:border-zinc-900" />
      <button id="btn-lb-yes" type="button" class="px-3.5 py-1.5 rounded-xl bg-zinc-900 text-white text-xs font-extrabold cursor-pointer">Hapus</button>
      <button id="btn-lb-no" type="button" class="px-3.5 py-1.5 rounded-xl bg-white border border-zinc-300 text-zinc-700 text-xs font-extrabold cursor-pointer">Batal</button>
    </div>
    <p id="lb-error-msg" class="hidden text-xs font-extrabold text-rose-600"></p>
  </div>

  <div id="lb-list" class="space-y-2.5"></div>
  <script id="lb-initial-data" type="application/json">@json($leaderboards)</script>
</section>