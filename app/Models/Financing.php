<?php

namespace App\Models;

use App\Enums\FinancingStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Financing extends Model
{
    use HasFactory;

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'interest_rate' => 'decimal:2',
            'status' => FinancingStatus::class,
        ];
    }

    protected static function booted()
    {
        static::creating(function ($financing) {
            if (! $financing->nomor_pengajuan) {
                // FIN-YYYYMMDD-XXXXX
                $date = now()->format('Ymd');
                $random = strtoupper(Str::random(5));
                $financing->nomor_pengajuan = "FIN-{$date}-{$random}";
            }
        });
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function documents(): HasMany
    {
        return $this->hasMany(FinancingDocument::class);
    }

    public function histories(): HasMany
    {
        return $this->hasMany(FinancingHistory::class);
    }
}
