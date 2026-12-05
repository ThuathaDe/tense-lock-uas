<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="csrf-token" content="{{ csrf_token() }}" />
  <title>Tense Lock — Monochrome Duolingo Edition (Kelompok 5)</title>
  <script src="https://cdn.tailwindcss.com/3.4.17"></script>
  <script src="https://cdn.jsdelivr.net/npm/canvas-confetti@1.9.3/dist/confetti.browser.min.js"></script>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@600;700;800;900&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="{{ asset('css/tense-lock.css') }}" />
</head>
<body data-theme="mono" class="min-h-screen pb-20 md:pb-0">
  <div class="flex min-h-screen max-w-6xl mx-auto">
    @include('partials.sidebar')

    <div class="flex-1 flex flex-col min-w-0">
      @include('partials.topbar')
      @yield('content')
    </div>
  </div>

  @include('partials.mobile-nav')
  @include('partials.quiz-modal')

  <script id="rooms-data" type="application/json">@json($rooms)</script>
  <div id="app-config"
    data-store-url="{{ route('tense-lock.score.store') }}"
    data-reset-url="{{ route('tense-lock.score.reset') }}">
  </div>

  <script src="{{ asset('js/sound.js') }}"></script>
  <script src="{{ asset('js/quiz-engine.js') }}"></script>
  <script src="{{ asset('js/app.js') }}"></script>
</body>
</html>
