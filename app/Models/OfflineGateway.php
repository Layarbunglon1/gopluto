<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OfflineGateway extends Model
{
    protected $fillable = ['id', 'name', 'short_description', 'instructions', 'bank_name', 'account_number', 'account_name', 'qris_image', 'serial_number', 'status', 'is_receipt', 'receipt'];
}
