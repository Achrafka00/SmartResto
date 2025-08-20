<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class AgentTimeTracking extends Model
{
    use HasFactory;

    protected $fillable = [
        'agent_id',
        'check_in',
        'check_out'
    ];

    protected $casts = [
        'check_in' => 'datetime',
        'check_out' => 'datetime'
    ];

    public function agent()
    {
        return $this->belongsTo(User::class, 'agent_id');
    }
}