<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Book extends Model
{
    public const FORMATS = [
        'hard' => 'Hard Copy',
        'pdf' => 'PDF Edition',
        'cd' => 'Audio Edition',
    ];

    /** Plural headings used to group the catalogue by format. */
    public const FORMAT_SECTIONS = [
        'hard' => 'Hard copies',
        'pdf' => 'PDF books',
        'cd' => 'Audio editions',
    ];

    protected $fillable = [
        'category_id', 'title', 'author', 'price', 'format',
        'year', 'stock', 'description', 'cover_color', 'cover_image_path',
        'pdf_path', 'pdf_name', 'pdf_size',
        'audio_path', 'audio_name', 'audio_mime', 'audio_size',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'year' => 'integer',
        'stock' => 'integer',
        'pdf_size' => 'integer',
        'audio_size' => 'integer',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    /** Public URL of the uploaded cover, or null when none was uploaded. */
    public function getCoverUrlAttribute(): ?string
    {
        return $this->cover_image_path ? asset('storage/'.$this->cover_image_path) : null;
    }

    public function getFormatLabelAttribute(): string
    {
        return self::FORMATS[$this->format] ?? ucfirst($this->format);
    }

    /** Only hard copies are shipped; PDFs and audio editions are delivered digitally. */
    public function isPhysical(): bool
    {
        return $this->format === 'hard';
    }

    /** PDFs and audio editions are bought online and unlock in My Library. */
    public function isDigital(): bool
    {
        return in_array($this->format, ['pdf', 'cd'], true);
    }

    public function isCd(): bool
    {
        return $this->format === 'cd';
    }

    public function hasAudio(): bool
    {
        return $this->audio_path && Storage::exists($this->audio_path);
    }

    public function hasPdf(): bool
    {
        return $this->pdf_path && Storage::exists($this->pdf_path);
    }

    public function scopeOfFormat($query, ?string $format)
    {
        return in_array($format, array_keys(self::FORMATS), true) ? $query->where('format', $format) : $query;
    }

    /** "2.4 MB" style size for the admin tables. */
    public static function humanSize(?int $bytes): string
    {
        if (! $bytes) {
            return '—';
        }
        $units = ['B', 'KB', 'MB', 'GB'];
        $i = min((int) floor(log($bytes, 1024)), count($units) - 1);

        return round($bytes / (1024 ** $i), $i ? 1 : 0).' '.$units[$i];
    }

    /** Remove every stored file belonging to this title. */
    public function deleteStoredFiles(): void
    {
        if ($this->cover_image_path) {
            Storage::disk('public')->delete($this->cover_image_path);
        }
        if ($this->pdf_path) {
            Storage::delete($this->pdf_path);
        }
        if ($this->audio_path) {
            Storage::delete($this->audio_path);
        }
    }
}
