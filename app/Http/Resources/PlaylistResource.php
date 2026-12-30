<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PlaylistResource extends JsonResource
{
    /**
     * 一覧・詳細・共有で使う返却形式。所有者と曲一覧は読み込み済みの場合に含める。
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'description' => $this->description,
            'visibility' => $this->visibility,
            'is_shared' => $this->isShared(),
            'owner' => $this->whenLoaded('user', fn () => [
                'id' => $this->user->id,
                'name' => $this->user->name,
            ]),
            'song_count' => $this->when(isset($this->playlist_songs_count), $this->playlist_songs_count),
            'songs' => PlaylistSongResource::collection($this->whenLoaded('playlistSongs')),
            'created_at' => $this->created_at?->format('Y-m-d'),
            'updated_at' => $this->updated_at?->toISOString(),
        ];
    }
}
