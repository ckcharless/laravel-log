<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HttpAudit extends Model
{
    protected $connection = 'logdb';
    public $timestamps = false;

    protected $fillable = [
        'request_id',
        'method',
        'path',
        'query',
        'request',
        'status',
        'response',
        'duration_ms',
        'client_ip',
        'server_ip',
        'server_name',
        'tenant_id',
        'created_at',
    ];

    protected $casts = [
        'query' => 'array',
        'request' => 'array',
        'response' => 'array',
    ];

}
