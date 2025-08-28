<?php

// app/Models/ServiceRequest.php
namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;

class ServiceRequest extends Model
{
    protected $table = 'service_requests';

    protected $fillable = [
        'public_id',
        'customer_name',
        'problem_type',
        'urgency',
        'status',
        'description',
        'service_worker_id',
        'address',
        'assigned_date',
        'started_time',
        'finished_time',
        'proofs', // <— JSON column
        'feedback',
        'remarks' 
    ];

    protected $casts = [
        'assigned_date' => 'date',
        'created_at'    => 'datetime',
        'updated_at'    => 'datetime',
        'proofs'        => 'array', // <— important
    ];

    // (keep your existing helpers/accessors)
    protected function serviceWorkerIdHex(): Attribute
    {
        return Attribute::get(function () {
            $bin = $this->attributes['service_worker_id'] ?? null;
            return is_null($bin) ? null : bin2hex($bin);
        });
    }

    // Service worker (users.id is BINARY(16))
    public function worker()
    {
        // foreign key on this model = service_worker_id
        // owner key on User model   = id
        return $this->belongsTo(\App\Models\User::class, 'service_worker_id', 'id');
    }


    public function getUrgencyColorAttribute(): string
    {
        return match ($this->urgency) {
            'high'   => 'bg-red-500',
            'medium' => 'bg-orange-400',
            default  => 'bg-green-500',
        };
    }

    public function getStartedTimeFormattedAttribute(): ?string
    {
        return $this->started_time ? substr($this->started_time, 0, 5) : null;
    }

    public function getFinishedTimeFormattedAttribute(): ?string
    {
        return $this->finished_time ? substr($this->finished_time, 0, 5) : null;
    }

    public function getAssignedDateFormattedAttribute(): ?string
    {
        return $this->assigned_date?->format('Y-m-d');
    }
}

