<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class SupportTicket extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    protected $casts = [
        'last_reply_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function replies(): HasMany
    {
        return $this->hasMany(SupportReply::class)->orderBy('created_at', 'asc')->orderBy('id', 'asc');
    }

    public static function generateTicketNumber(): string
    {
        $year = date('Y');
        do {
            $code = 'SUP-' . $year . '-' . strtoupper(Str::random(5));
        } while (static::where('ticket_number', $code)->exists());

        return $code;
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'open' => 'খোলা (Open)',
            'in_progress' => 'চলমান (In Progress)',
            'resolved' => 'সমাধানকৃত (Resolved)',
            'closed' => 'বন্ধ (Closed)',
            default => 'খোলা',
        };
    }

    public function getCategoryLabelAttribute(): string
    {
        return match ($this->category) {
            'payment' => 'পেমেন্ট ও ভর্তি',
            'class' => 'লাইভ ক্লাস ও রেকর্ডিং',
            'certificate' => 'সার্টিফিকেট',
            'technical' => 'টেকনিক্যাল সমস্যা',
            default => 'সাধারণ জিজ্ঞাসা',
        };
    }
}
