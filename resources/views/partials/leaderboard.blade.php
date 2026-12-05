<section id="view-leaderboard" class="hidden p-4 sm:p-7 max-w-2xl w-full mx-auto space-y-5 animate-pop">
  <div class="flex items-center justify-between">
    <div>
      <h1 class="text-2xl font-black">🏆 Papan Skor</h1>
      <p class="text-muted text-sm font-semibold text-zinc-500">Data tersimpan langsung di database Laravel.</p>
    </div>
    <button id="btn-reset-lb" type="button" class="px-3.5 py-2 rounded-xl border-2 border-zinc-300 bg-zinc-100 text-zinc-800 text-xs font-extrabold hover:bg-zinc-200 cursor-pointer">
      Reset
    </button>
  </div>

  <div id="lb-confirm" class="hidden p-3.5 rounded-2xl border-2 border-zinc-900 bg-zinc-100 text-zinc-900 flex items-center justify-between gap-3">
    <span class="text-xs font-bold">Hapus semua data leaderboard dari database?</span>
    <div class="flex gap-2">
      <button id="btn-lb-yes" type="button" class="px-3 py-1 rounded-lg bg-zinc-900 text-white text-xs font-extrabold cursor-pointer">Ya</button>
      <button id="btn-lb-no" type="button" class="px-3 py-1 rounded-lg bg-white border border-zinc-300 text-zinc-700 text-xs font-extrabold cursor-pointer">Batal</button>
    </div>
  </div>

  <div id="lb-list" class="space-y-2.5">
    @forelse($leaderboards as $i => $row)
      <div class="surface-card flex items-center justify-between p-4 rounded-2xl border-2 border-zinc-200 bg-white">
        <div class="flex items-center gap-3">
          <span class="w-8 h-8 rounded-xl bg-zinc-900 text-white font-black flex items-center justify-center text-sm">{{ $i + 1 }}</span>
          <div>
            <div class="font-extrabold text-sm">{{ $row->player_name }}</div>
            <div class="text-muted text-xs font-bold text-zinc-400">Akurasi {{ $row->accuracy }}% • {{ gmdate('i:s', $row->duration_seconds) }}</div>
          </div>
        </div>
        <div class="font-black text-sm">{{ $row->score }} XP</div>
      </div>
    @empty
      <div class="surface-muted p-6 rounded-2xl border-2 border-zinc-200 bg-zinc-50 text-center text-sm font-bold text-zinc-400">
        Belum ada skor tersimpan. Selesaikan Unit di menu Belajar!
      </div>
    @endforelse
  </div>
</section>
