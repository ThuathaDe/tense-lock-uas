<section id="view-freeplay" class="hidden p-4 sm:p-7 max-w-3xl w-full mx-auto space-y-6 animate-pop">
  <div>
    <h1 class="text-2xl font-black">🎲 Mode Main Bebas</h1>
    <p class="text-muted text-sm font-semibold text-zinc-500">Pilih topik atau tipe soal mana saja secara langsung tanpa harus membuka level satu per satu.</p>
  </div>

  <!-- Pengaturan Jumlah Soal -->
  <div class="surface-card p-4 rounded-2xl border-2 border-zinc-200 bg-white flex flex-wrap items-center justify-between gap-3">
    <div class="text-xs font-extrabold uppercase text-zinc-500">Jumlah Soal Acak</div>
    <div class="flex gap-2">
      <button type="button" data-fp-count="5" class="fp-count-btn px-3.5 py-1.5 rounded-xl border-2 border-zinc-900 bg-zinc-900 text-white text-xs font-extrabold cursor-pointer">5 Soal</button>
      <button type="button" data-fp-count="10" class="fp-count-btn px-3.5 py-1.5 rounded-xl border-2 border-zinc-200 bg-white text-zinc-600 text-xs font-extrabold cursor-pointer">10 Soal</button>
      <button type="button" data-fp-count="99" class="fp-count-btn px-3.5 py-1.5 rounded-xl border-2 border-zinc-200 bg-white text-zinc-600 text-xs font-extrabold cursor-pointer">Semua (40 Soal)</button>
    </div>
  </div>

  <!-- Pilihan Mode / Topik -->
  <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
    <button type="button" data-fp-mode="all"
      class="fp-start-btn duo-btn-3d text-left p-5 rounded-2xl border-2 border-b-4 border-black bg-zinc-900 text-white space-y-1.5 cursor-pointer sm:col-span-2">
      <div class="text-lg font-black">⚡ Campuran Semua Materi (Acak)</div>
      <p class="text-xs font-semibold text-zinc-300">Gabungan soal Pilihan Ganda, Perbaiki Kesalahan, dan Susun Kalimat dari seluruh PPT.</p>
    </button>

    <button type="button" data-fp-mode="unit-1-2"
      class="fp-start-btn duo-btn-3d surface-card text-left p-5 rounded-2xl border-2 border-b-4 border-zinc-300 bg-white hover:bg-zinc-50 space-y-1.5 cursor-pointer">
      <div class="text-base font-black">📘 Present &amp; Past To Be</div>
      <p class="text-muted text-xs font-semibold text-zinc-500">Latihan khusus Am, Is, Are, Was, dan Were.</p>
    </button>

    <button type="button" data-fp-mode="unit-3"
      class="fp-start-btn duo-btn-3d surface-card text-left p-5 rounded-2xl border-2 border-b-4 border-zinc-300 bg-white hover:bg-zinc-50 space-y-1.5 cursor-pointer">
      <div class="text-base font-black">🔬 Being, Been &amp; Be</div>
      <p class="text-muted text-xs font-semibold text-zinc-500">Pasif Continuous, Temporary Nature, Perfect, &amp; Modal.</p>
    </button>

    <button type="button" data-fp-mode="unit-4-5"
      class="fp-start-btn duo-btn-3d surface-card text-left p-5 rounded-2xl border-2 border-b-4 border-zinc-300 bg-white hover:bg-zinc-50 space-y-1.5 cursor-pointer">
      <div class="text-base font-black">🚀 Be Going To vs. Will</div>
      <p class="text-muted text-xs font-semibold text-zinc-500">Rencana matang, 5 fungsi Will, &amp; analisis gambar Slide 12–13.</p>
    </button>

    <button type="button" data-fp-mode="arrange"
      class="fp-start-btn duo-btn-3d surface-card text-left p-5 rounded-2xl border-2 border-b-4 border-zinc-300 bg-white hover:bg-zinc-50 space-y-1.5 cursor-pointer">
      <div class="text-base font-black">🧩 Khusus Susun &amp; Perbaiki Kalimat</div>
      <p class="text-muted text-xs font-semibold text-zinc-500">Fokus tantangan Susun Kata &amp; Cari Kesalahan Grammar.</p>
    </button>
  </div>
</section>
