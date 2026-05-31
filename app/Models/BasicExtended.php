<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BasicExtended extends Model
{
    protected $table = 'basic_extendeds';

    public $timestamps = false;

    protected $fillable = [
        'testimonial_img',
        'planetwa_enabled',
        'planetwa_base_url',
        'planetwa_user_email',
        'planetwa_user_password',
        'planetwa_api_key',
        'planetwa_sender_number',
        'planetwa_app_name',
        'planetwa_expiry_minutes',
        'planetwa_test_number',
        'planetwa_notify_order',
        'planetwa_notify_register',
        'planetwa_notify_password_reset',
    ];

    public function language(): BelongsTo
    {
        return $this->belongsTo(Language::class);
    }
}
