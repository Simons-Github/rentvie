<?php

namespace App\Models;

use Database\Factories\RoomImageFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class RoomImage extends Model
{
    /** @use HasFactory<RoomImageFactory> */
    use HasFactory;

    protected $fillable = [
        'room_id',
        'path',
        'disk',
        'external_url',
        'sort_order',
        'is_cover',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'sort_order' => 'integer',
            'is_cover' => 'boolean',
        ];
    }

    public function room(): BelongsTo
    {
        return $this->belongsTo(Room::class);
    }

    public function url(): string
    {
        if (filled($this->external_url)) {
            return $this->external_url;
        }

        if (filled($this->path)) {
            return Storage::disk($this->disk)->url($this->path);
        }

        return asset('images/room-placeholder.svg');
    }
}
