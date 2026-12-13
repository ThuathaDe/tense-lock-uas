<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="csrf-token" content="{{ csrf_token() }}" />
  <title>KumaTense — Kelompok 5</title>
  <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 64 64'%3E%3Crect width='64' height='64' rx='16' fill='%2318181b'/%3E%3Ccircle cx='16' cy='18' r='8' fill='%2318181b' stroke='%23fff' stroke-width='2.5'/%3E%3Ccircle cx='48' cy='18' r='8' fill='%2318181b' stroke='%23fff' stroke-width='2.5'/%3E%3Ccircle cx='32' cy='35' r='20' fill='%23fff'/%3E%3Cellipse cx='23' cy='33' rx='5' ry='6' fill='%2318181b'/%3E%3Cellipse cx='41' cy='33' rx='5' ry='6' fill='%2318181b'/%3E%3Ccircle cx='24' cy='31.5' r='2' fill='%23fff'/%3E%3Ccircle cx='40' cy='31.5' r='2' fill='%23fff'/%3E%3Cellipse cx='32' cy='40' rx='3.5' ry='2.5' fill='%2318181b'/%3E%3Cpath d='M28 45 Q32 49 36 45' fill='none' stroke='%2318181b' stroke-width='2.5' stroke-linecap='round'/%3E%3C/svg%3E" />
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

  <script src="{{ asset('js/sound.js') }}?v=2"></script>
  <script src="{{ asset('js/quiz-engine.js') }}?v=2"></script>
  <script src="{{ asset('js/app.js') }}?v=2"></script>
</body>
</html>
