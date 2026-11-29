<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class Certificate extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    protected $casts = [
        'issue_date' => 'date',
        'attendance_percentage' => 'integer',
    ];

    /**
     * Relationship with Enrollment
     */
    public function enrollment(): BelongsTo
    {
        return $this->belongsTo(Enrollment::class);
    }

    /**
     * Relationship with User (Student)
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relationship with Course
     */
    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    /**
     * Relationship with Batch
     */
    public function batch(): BelongsTo
    {
        return $this->belongsTo(Batch::class);
    }

    /**
     * Issuer / Admin who issued this certificate
     */
    public function issuer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Generate unique certificate number: ABA-{YEAR}-{RANDOM_HEX/DIGIT}
     */
    public static function generateCertificateNumber(?int $batchId = null): string
    {
        $year = date('Y');
        $batchPrefix = $batchId ? 'B' . $batchId . '-' : '';

        do {
            $random = strtoupper(Str::random(6));
            $number = "ABA-{$year}-{$batchPrefix}{$random}";
        } while (static::where('certificate_number', $number)->exists());

        return $number;
    }

    /**
     * Public verification URL
     */
    public function getVerificationUrlAttribute(): string
    {
        return route('certificates.verify', ['certificate_number' => $this->certificate_number]);
    }

    /**
     * QR Code URL for verification
     */
    public function getQrCodeUrlAttribute(): string
    {
        return 'https://api.qrserver.com/v1/create-qr-code/?size=180x180&data=' . urlencode($this->verification_url);
    }

    /**
     * Format Bengali issue date
     */
    public function getFormattedIssueDateBnAttribute(): string
    {
        if (!$this->issue_date) {
            return '';
        }

        $enNumbers = ['0','1','2','3','4','5','6','7','8','9'];
        $bnNumbers = ['০','১','২','৩','৪','৫','৬','৭','৮','৯'];

        $months = [
            'January' => 'জানুয়ারি',
            'February' => 'ফেব্রুয়ারি',
            'March' => 'মার্চ',
            'April' => 'এপ্রিল',
            'May' => 'মে',
            'June' => 'জুন',
            'July' => 'জুলাই',
            'August' => 'আগস্ট',
            'September' => 'সেপ্টেম্বর',
            'October' => 'অক্টোবর',
            'November' => 'নভেম্বর',
            'December' => 'ডিসেম্বর',
        ];

        $day = str_replace($enNumbers, $bnNumbers, $this->issue_date->format('d'));
        $month = $months[$this->issue_date->format('F')] ?? $this->issue_date->format('F');
        $year = str_replace($enNumbers, $bnNumbers, $this->issue_date->format('Y'));

        return "{$day} {$month}, {$year}";
    }

    /**
     * Status check helpers
     */
    public function isIssued(): bool
    {
        return $this->status === 'issued';
    }

    public function isRevoked(): bool
    {
        return $this->status === 'revoked';
    }
}
