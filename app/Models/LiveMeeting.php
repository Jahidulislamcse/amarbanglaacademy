<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class LiveMeeting extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    protected $casts = [
        'starts_at' => 'datetime',
        'ends_at' => 'datetime',
        'is_live_now' => 'boolean',
        'has_recording' => 'boolean',
        'is_public_recording' => 'boolean',
    ];

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    public function batch(): BelongsTo
    {
        return $this->belongsTo(Batch::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function materials(): HasMany
    {
        return $this->hasMany(CourseMaterial::class)->orderBy('id', 'asc');
    }

    public function isLive(): bool
    {
        return (bool) $this->is_live_now;
    }

    /**
     * Whether this meeting has an available recording
     */
    public function hasRecording(): bool
    {
        return (bool) $this->has_recording && !empty($this->recording_url);
    }

    /**
     * Extract YouTube 11-character Video ID from recording URL
     */
    public function getYoutubeIdAttribute(): ?string
    {
        return self::extractYoutubeId($this->recording_url);
    }

    /**
     * Static helper to extract YouTube ID from any YouTube URL format
     */
    public static function extractYoutubeId(?string $url): ?string
    {
        if (empty($url)) {
            return null;
        }

        $url = trim($url);

        // Raw 11-char ID
        if (preg_match('/^[a-zA-Z0-9_-]{11}$/', $url)) {
            return $url;
        }

        // Standard YouTube URL formats (watch, share, embed, shorts, live)
        if (preg_match('/(?:youtu\.be\/|youtube\.com\/(?:embed\/|v\/|watch\?v=|watch\?.+&v=|live\/|shorts\/))([a-zA-Z0-9_-]{11})/i', $url, $matches)) {
            return $matches[1];
        }

        return null;
    }

    /**
     * Whether the recording is a direct video file (MP4, WebM, etc.)
     */
    public function isDirectVideo(): bool
    {
        if (empty($this->recording_url)) {
            return false;
        }

        $lower = strtolower($this->recording_url);
        return str_ends_with($lower, '.mp4') ||
               str_ends_with($lower, '.webm') ||
               str_ends_with($lower, '.m4v') ||
               str_contains($lower, '/storage/') ||
               str_contains($lower, '.mp4?');
    }

    /**
     * Scope meetings that have published recordings
     */
    public function scopeWithRecordings($query)
    {
        return $query->where('has_recording', true)
                     ->whereNotNull('recording_url')
                     ->where('recording_url', '!=', '');
    }

    /**
     * Scope meetings marked as public demo recordings on the front landing page
     */
    public function scopePublicRecordings($query)
    {
        return $query->withRecordings()->where('is_public_recording', true);
    }

    /**
     * Resolve embed type and URL for YouTube, Google Drive, Facebook, or direct MP4
     */
    public function getEmbedInfoAttribute(): array
    {
        $url = trim((string) $this->recording_url);

        if ($ytId = $this->youtube_id) {
            return [
                'type' => 'youtube',
                'embed_url' => "https://www.youtube-nocookie.com/embed/{$ytId}?rel=0&controls=0&modestbranding=1&iv_load_policy=3&fs=0&disablekb=1&playsinline=1&enablejsapi=1",
            ];
        }

        if (preg_match('/drive\.google\.com\/(?:file\/d\/|open\?id=)([a-zA-Z0-9_-]+)/i', $url, $matches)) {
            return [
                'type' => 'iframe',
                'embed_url' => "https://drive.google.com/file/d/{$matches[1]}/preview",
            ];
        }

        if (preg_match('/(?:facebook\.com|fb\.watch)/i', $url)) {
            return [
                'type' => 'iframe',
                'embed_url' => 'https://www.facebook.com/plugins/video.php?href=' . urlencode($url) . '&show_text=false',
            ];
        }

        if ($this->isDirectVideo()) {
            return [
                'type' => 'video',
                'embed_url' => $url,
            ];
        }

        return [
            'type' => 'link',
            'embed_url' => $url,
        ];
    }

    /**
     * Helper to get formatted schedule text
     */
    public function getFormattedScheduleAttribute(): string
    {
        if (!empty($this->schedule_text)) {
            return $this->schedule_text;
        }

        if ($this->starts_at) {
            return $this->starts_at->format('d M, Y • h:i A');
        }

        return 'সময়সূচি শীঘ্রই জানানো হবে';
    }
}
