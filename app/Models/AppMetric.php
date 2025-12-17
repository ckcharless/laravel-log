<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AppMetric extends Model
{
    protected $connection = 'logdb';
    protected $table = 'app_metrics';
    public $timestamps = false;

    protected $fillable = [
        'metric',
        'value',
        'labels',
        'created_at',
    ];

    protected $casts = [
        'labels' => 'array',
    ];
}
