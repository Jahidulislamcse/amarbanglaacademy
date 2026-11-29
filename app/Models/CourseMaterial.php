<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CourseMaterial extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    protected $casts = [
        'file_size' => 'integer',
        'download_count' => 'integer',
    ];

    public function liveMeeting(): BelongsTo
    {
        return $this->belongsTo(LiveMeeting::class);
    }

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

    /**
     * Formatted human-readable file size (e.g. 1.5 MB, 450 KB)
     */
    public function getFormattedFileSizeAttribute(): string
    {
        $bytes = (int) $this->file_size;
        if ($bytes >= 1073741824) {
            return number_format($bytes / 1073741824, 2) . ' GB';
        }
        if ($bytes >= 1048576) {
            return number_format($bytes / 1048576, 1) . ' MB';
        }
        if ($bytes >= 1024) {
            return number_format($bytes / 1024, 0) . ' KB';
        }
        return $bytes . ' B';
    }

    /**
     * FontAwesome icon for file type
     */
    public function getFileIconAttribute(): string
    {
        return match (strtolower($this->file_type)) {
            'pdf' => 'fa-solid fa-file-pdf text-red-500',
            'doc', 'docx' => 'fa-solid fa-file-word text-blue-500',
            'ppt', 'pptx' => 'fa-solid fa-file-powerpoint text-amber-500',
            default => 'fa-solid fa-file-lines text-slate-500',
        };
    }

    /**
     * Badge CSS class for file type pill
     */
    public function getBadgeClassAttribute(): string
    {
        return match (strtolower($this->file_type)) {
            'pdf' => 'bg-red-50 text-red-700 border-red-200',
            'doc', 'docx' => 'bg-blue-50 text-blue-700 border-blue-200',
            'ppt', 'pptx' => 'bg-amber-50 text-amber-700 border-amber-200',
            default => 'bg-slate-100 text-slate-700 border-slate-200',
        };
    }

    /**
     * Whether the document is a PDF
     */
    public function getIsPdfAttribute(): bool
    {
        return strtolower($this->file_type) === 'pdf';
    }

    /**
     * Whether the document is a Word document
     */
    public function getIsWordAttribute(): bool
    {
        return in_array(strtolower($this->file_type), ['doc', 'docx']);
    }

    /**
     * Whether the document is a PowerPoint presentation
     */
    public function getIsPowerpointAttribute(): bool
    {
        return in_array(strtolower($this->file_type), ['ppt', 'pptx']);
    }
}
