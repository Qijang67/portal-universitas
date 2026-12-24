<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;

/**
 * Agenda kajian dan jadwal kegiatan keagamaan (Project 6).
 *
 * Hanya data berstatus `published` yang boleh dikonsumsi halaman publik.
 */
class ReligiousEvent extends Model
{
    use HasFactory;

    public const STATUS_DRAFT = 'draft';
    public const STATUS_PUBLISHED = 'published';

    public const STATUSES = [self::STATUS_DRAFT, self::STATUS_PUBLISHED];

    protected $table = 'religious_events';

    protected $fillable = [
        'title',
        'slug',
        'category',
        'description',
        'speaker',
        'event_date',
        'start_time',
        'end_time',
        'location',
        'status',
    ];

    protected $attributes = [
        'status' => self::STATUS_DRAFT,
    ];

    protected function casts(): array
    {
        return [
            'event_date' => 'date',
            'start_time' => 'string',
            'end_time' => 'string',
        ];
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_PUBLISHED);
    }

    /**
     * Daftar agenda terbit untuk publik: mendatang (ASC) lalu riwayat (DESC).
     * Pengurutan dilakukan di Collection agar konsisten di MySQL/MariaDB maupun PostgreSQL.
     */
    public static function publicListing(): Collection
    {
        $today = Carbon::today();
        $events = static::published()->orderBy('event_date')->orderBy('start_time')->get();

        $upcoming = $events
            ->filter(fn (self $event): bool => ! $event->event_date->lessThan($today))
            ->values();

        $past = $events
            ->filter(fn (self $event): bool => $event->event_date->lessThan($today))
            ->sortByDesc('event_date')
            ->values();

        return $upcoming->concat($past);
    }

    /** Kategori unik yang hanya berasal dari agenda terbit. */
    public static function publicCategories(): Collection
    {
        return static::published()->distinct()->orderBy('category')->pluck('category');
    }

    /** Status tampilan berdasarkan tanggal: `upcoming` atau `done`. */
    public function getDisplayStatusAttribute(): string
    {
        return $this->event_date && $this->event_date->lessThan(Carbon::today()) ? 'done' : 'upcoming';
    }

    public function getFormattedDateAttribute(): string
    {
        return $this->event_date?->locale('id')->translatedFormat('l, j F Y') ?? '';
    }

    public function getFormattedTimeRangeAttribute(): string
    {
        $start = str_replace(':', '.', (string) $this->start_time);

        if (! empty($this->end_time)) {
            return $start.' – '.str_replace(':', '.', (string) $this->end_time).' WITA';
        }

        return $start.' WITA';
    }
}
