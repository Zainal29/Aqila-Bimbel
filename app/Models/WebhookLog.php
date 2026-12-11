<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;

#[Table('webhook_logs')]
#[Fillable([
    'provider',
    'event_id',
    'event_type',
    'payload',
    'process_status',
    'received_at',
])]
class WebhookLog extends Model
{
    protected $casts = [
        'payload' => 'array',
        'received_at' => 'datetime',
    ];
}
