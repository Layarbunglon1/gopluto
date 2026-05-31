<?php

namespace App\Models\User;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class OwnerPayoutRequest extends Model
{
    protected $casts = [
        'processed_at' => 'datetime',
    ];

    protected $fillable = [
        'user_id',
        'amount',
        'status',
        'bank_name',
        'account_name',
        'account_number',
        'note',
        'admin_note',
        'processed_at',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(\App\Models\User::class, 'user_id');
    }

    public function orders(): HasMany
    {
        return $this->hasMany(ProductOrder::class, 'payout_request_id');
    }
}