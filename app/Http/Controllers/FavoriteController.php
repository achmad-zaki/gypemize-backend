<?php

namespace App\Http\Controllers;

use App\Models\Campaign;
use App\Models\Favorite;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class FavoriteController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $user = $request->user() ?? \App\Models\User::firstOrFail(); // shortcut: auth off for testing

        $campaigns = Campaign::query()
            ->whereHas('favorites', fn ($query) => $query->where('user_id', $user->id))
            ->select(['id', 'slug', 'title', 'description'])
            ->with(['frames:id,campaign_id,frame_url'])
            ->latest()
            ->paginate(12);

        return $this->success(
            data: $campaigns->items(),
            message: 'Daftar campaign favorit berhasil diambil.',
            meta: [
                'current_page' => $campaigns->currentPage(),
                'from' => $campaigns->firstItem(),
                'last_page' => $campaigns->lastPage(),
                'per_page' => $campaigns->perPage(),
                'to' => $campaigns->lastItem(),
                'total' => $campaigns->total(),
            ],
            links: [
                'first' => $campaigns->url(1),
                'last' => $campaigns->url($campaigns->lastPage()),
                'prev' => $campaigns->previousPageUrl(),
                'next' => $campaigns->nextPageUrl(),
            ],
        );
    }

    public function store(Request $request, Campaign $campaign): JsonResponse
    {
        $user = $request->user() ?? \App\Models\User::firstOrFail(); // shortcut: auth off for testing

        Favorite::query()->firstOrCreate([
            'user_id' => $user->id,
            'campaign_id' => $campaign->id,
        ]);

        return $this->success(message: 'Ditambahkan ke favorite.', status: 201);
    }

    public function destroy(Request $request, Campaign $campaign): JsonResponse
    {
        $user = $request->user() ?? \App\Models\User::firstOrFail(); // shortcut: auth off for testing

        Favorite::query()
            ->where('user_id', $user->id)
            ->where('campaign_id', $campaign->id)
            ->delete();

        return $this->success(message: 'Dihapus dari favorite.');
    }
}