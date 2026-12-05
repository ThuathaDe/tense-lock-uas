@extends('layouts.app')

@section('content')
  <main id="view-learn" class="p-4 sm:p-7 max-w-2xl w-full mx-auto space-y-8">
    <div id="units-container" class="space-y-8"></div>
  </main>

  @include('partials.free-play')
  @include('partials.guidebook')
  @include('partials.leaderboard')
@endsection
