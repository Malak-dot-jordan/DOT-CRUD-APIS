<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    use HasFactory;
    protected $fillable = [
        'proposed_by',
        'title',
        'type',
        'event_time',
        'status'
    ];
    protected $casts = [
        'event_time' => 'datetime',
    ];
    public function user()
    {
        return $this->belongsTo(User::class, 'proposed_by');
    }

}
