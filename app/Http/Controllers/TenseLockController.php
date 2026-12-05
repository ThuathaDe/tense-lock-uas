<?php

namespace App\Http\Controllers;

use App\Models\Leaderboard;
use App\Models\Material;
use App\Models\Room;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class TenseLockController
{
    public function index(): View
    {
        if (!Schema::hasTable('rooms')) {
            Artisan::call('migrate', ['--force' => true]);
            Artisan::call('db:seed', ['--force' => true]);
        }

        $rooms = Room::with('questions')->orderBy('room_number')->get();
        $materials = Material::orderBy('sort_order')->get()->groupBy('category_slug');
        $leaderboards = Leaderboard::orderByDesc('score')
            ->orderBy('duration_seconds')
            ->limit(100)
            ->get();

        return view('tense-lock', compact('rooms', 'materials', 'leaderboards'));
    }

    public function storeScore(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'player_name' => ['required', 'string', 'max:50'],
            'mode_slug' => ['required', 'string', 'max:30'],
            'mode_label' => ['required', 'string', 'max:80'],
            'score' => ['required', 'integer', 'min:0'],
            'accuracy' => ['required', 'integer', 'min:0', 'max:100'],
            'duration_seconds' => ['required', 'integer', 'min:0'],
            'won' => ['boolean'],
        ]);

        $entry = Leaderboard::create([
            'player_name' => $validated['player_name'],
            'mode_slug' => $validated['mode_slug'],
            'mode_label' => $validated['mode_label'],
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
                ->limit(100)
                ->get(),
        ], 201);
    }

    public function resetLeaderboard(Request $request): JsonResponse
    {
        $adminPin = env('ADMIN_PIN', 'kelompok5admin');

        if ($request->input('admin_pin') !== $adminPin) {
            return response()->json([
                'message' => 'PIN Admin salah! Hanya admin yang bisa menghapus skor.',
            ], 403);
        }

        Leaderboard::truncate();

        return response()->json([
            'message' => 'Leaderboard berhasil direset oleh Admin.',
            'leaderboards' => [],
        ]);
    }
}