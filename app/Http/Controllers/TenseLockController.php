<?php

public function index(): View
{
    if (!\Illuminate\Support\Facades\Schema::hasTable('rooms')) {
        \Illuminate\Support\Facades\Artisan::call('migrate', ['--force' => true]);
        \Illuminate\Support\Facades\Artisan::call('db:seed', ['--force' => true]);
    }

    $rooms = Room::with('questions')->orderBy('room_number')->get();
    // ... sisa kode biarkan tetap sama

namespace App\Http\Controllers;

abstract class Controller
{
    //
}
use App\Models\Leaderboard;
use App\Models\Material;
use App\Models\Room;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TenseLockController extends Controller
{
    public function index(): View
    {
        $rooms = Room::with('questions')->orderBy('room_number')->get();
        $materials = Material::orderBy('sort_order')->get()->groupBy('category_slug');
        $leaderboards = Leaderboard::orderByDesc('score')
            ->orderBy('duration_seconds')
            ->limit(15)
            ->get();

        return view('tense-lock', compact('rooms', 'materials', 'leaderboards'));
    }

    public function storeScore(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'player_name' => ['required', 'string', 'max:50'],
            'score' => ['required', 'integer', 'min:0'],
            'accuracy' => ['required', 'integer', 'min:0', 'max:100'],
            'duration_seconds' => ['required', 'integer', 'min:0'],
            'won' => ['boolean'],
        ]);

        $entry = Leaderboard::create([
            'player_name' => $validated['player_name'],
            'score' => $validated['score'],
            'accuracy' => $validated['accuracy'],
            'duration_seconds' => $validated['duration_seconds'],
            'won' => $validated['won'] ?? true,
        ]);

        return response()->json([
            'message' => 'Skor berhasil disimpan!',
            'data' => $entry,
            'leaderboards' => Leaderboard::orderByDesc('score')
                ->orderBy('duration_seconds')
                ->limit(15)
                ->get(),
        ], 201);
    }

    public function resetLeaderboard(): JsonResponse
    {
        Leaderboard::truncate();

        return response()->json([
            'message' => 'Leaderboard berhasil direset.',
            'leaderboards' => [],
        ]);
    }
}
