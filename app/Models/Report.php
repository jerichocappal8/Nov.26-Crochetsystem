<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Report extends Model
{
    protected $fillable = ['report_type','period_start','period_end','data','generated_by'];

    protected $casts = [
        'period_start' => 'date',
        'period_end'   => 'date',
        'data'         => 'array',
    ];

    public function admin()
    {
        return $this->belongsTo(Admin::class, 'generated_by');
    }
}
