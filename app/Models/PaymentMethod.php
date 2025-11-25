<?php
// app/Models/PaymentMethod.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class PaymentMethod extends Model
{
    protected $fillable = ['key','name','qr_path','active'];

    protected $casts = [
        'active' => 'boolean',
    ];

    public function qrUrl()
    {
        if (!$this->qr_path) return null;
        return preg_match('~^https?://~', $this->qr_path) ? $this->qr_path : Storage::url($this->qr_path);
    }
}
