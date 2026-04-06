<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FinancingHistory extends Model
{
    use HasFactory;

    protected $guarded = [];

    public function financing(): BelongsTo
    {
        return $this->belongsTo(Financing::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
