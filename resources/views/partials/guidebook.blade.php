<section id="view-guide" class="hidden p-4 sm:p-7 max-w-3xl w-full mx-auto space-y-6 animate-pop">
  <div class="flex flex-wrap items-center justify-between gap-3">
    <div>
      <h1 class="text-2xl font-black">Buku Panduan Materi Full</h1>
      <p class="text-muted text-sm font-semibold text-zinc-500">Seluruh materi Slide 1–26 PPT Kelompok 5</p>
    </div>
    <button id="btn-guide-back" type="button"
      class="duo-btn-3d px-4 py-2.5 rounded-2xl bg-zinc-900 border-b-4 border-black text-white font-extrabold text-xs uppercase tracking-wide cursor-pointer">
      Mainkan Jalur →
    </button>
  </div>

  <div class="space-y-5">
    @foreach($materials as $slug => $group)
      <div class="space-y-3">
        <h2 class="text-base font-black uppercase tracking-wide">{{ $group->first()->category_title }}</h2>
        @foreach($group as $item)
          <div class="surface-card p-5 rounded-2xl border-2 border-zinc-200 bg-white space-y-2.5">
            <div class="flex items-center justify-between gap-2">
              <h3 class="text-base sm:text-lg font-black">{{ $item->title }}</h3>
              <span class="surface-muted px-2.5 py-0.5 rounded-lg bg-zinc-100 text-zinc-600 text-xs font-extrabold">{{ $item->slide_ref }}</span>
            </div>
            @if($item->formula)
              <div class="surface-muted px-3 py-2 rounded-xl bg-zinc-100 border border-zinc-300 font-mono text-xs font-extrabold">
                Rumus: {{ $item->formula }}
              </div>
            @endif
            @if(!empty($item->content['points']))
              <ul class="list-disc pl-5 text-xs sm:text-sm font-semibold space-y-1">
                @foreach($item->content['points'] as $pt)<li>{{ $pt }}</li>@endforeach
              </ul>
            @endif
            @if(!empty($item->content['examples']))
              <ul class="text-xs sm:text-sm font-semibold space-y-1">
                @foreach($item->content['examples'] as $ex)<li>{{ $ex }}</li>@endforeach
              </ul>
            @endif
            @if(!empty($item->content['extra']))
              <p class="text-muted text-xs font-bold text-zinc-500">{{ $item->content['extra'] }}</p>
            @endif
            @if(!empty($item->content['functions']))
              <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5 pt-1">
                @foreach($item->content['functions'] as $fn)
                  <div class="surface-muted p-3 rounded-xl border-2 border-zinc-200 bg-zinc-50 text-xs">
                    <div class="font-black">{{ $fn['name'] }}</div>
                    <div class="text-muted font-semibold text-zinc-500 mb-1">{{ $fn['desc'] }}</div>
                    <div class="font-bold">{{ $fn['ex'] }}</div>
                  </div>
                @endforeach
              </div>
            @endif
            @if(!empty($item->content['cases']))
              <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5 pt-1">
                @foreach($item->content['cases'] as $cs)
                  <div class="surface-muted p-3 rounded-xl border-2 border-zinc-200 bg-zinc-50 text-xs">
                    <div class="font-black">{{ $cs['title'] }}</div>
                    <div class="font-bold mb-1">{{ $cs['type'] }}</div>
                    <div class="font-semibold">{{ $cs['ex'] }}</div>
                  </div>
                @endforeach
              </div>
            @endif
            @if(!empty($item->content['rows']))
              <div class="overflow-x-auto pt-1">
                <table class="w-full text-left text-xs">
                  <thead class="border-b-2 border-zinc-300">
                    <tr><th class="py-2 pr-3">Bentuk</th><th class="py-2 pr-3">Waktu</th><th class="py-2 pr-3">Dipakai Untuk</th><th class="py-2">Contoh</th></tr>
                  </thead>
                  <tbody class="divide-y divide-zinc-200 font-semibold">
                    @foreach($item->content['rows'] as $row)
                      <tr><td class="py-2 pr-3 font-black">{{ $row['form'] }}</td><td class="py-2 pr-3">{{ $row['tense'] }}</td><td class="py-2 pr-3">{{ $row['usage'] }}</td><td class="py-2">{{ $row['ex'] }}</td></tr>
                    @endforeach
                  </tbody>
                </table>
              </div>
            @endif
          </div>
        @endforeach
      </div>
    @endforeach
  </div>
</section>
