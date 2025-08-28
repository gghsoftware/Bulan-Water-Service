<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    // Table name is 'users' by default.

    // PK is binary(16); not auto-incrementing
    protected $primaryKey = 'id';
    public $incrementing = false;
    protected $keyType = 'string'; // binary handled as PHP string

    protected $fillable = [
        'public_id', 'role', 'status', 'email', 'password_hash',
        'last_name', 'first_name', 'middle_name', 'suffix', 'full_name',
        'phone', 'address', 'avatar_attachment_id',
    ];

    protected $hidden = ['password_hash', 'id']; // hide binary id when serializing

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // Use password_hash as the password column
    public function getAuthPassword()
    {
        return $this->password_hash;
    }

    // Store & retrieve auth identity via public_id (not binary id)
    public function getAuthIdentifierName()
    {
        return 'public_id';
    }

    public function getAuthIdentifier()
    {
        return $this->public_id;
    }

    // Route model binding by public_id
    public function getRouteKeyName(): string
    {
        return 'public_id';
    }

    // Force uppercase public_id consistently
    public function setPublicIdAttribute($value): void
    {
        $this->attributes['public_id'] = $value !== null ? strtoupper($value) : null;
    }

    // Helpers
    public function isAdmin(): bool { return $this->role === 'admin'; }
    public function isServiceWorker(): bool { return $this->role === 'service_worker'; }

    // Scopes
    public function scopeActive($q) { return $q->where('status', 'active'); }
    public function scopeRole($q, string $role) { return $q->where('role', $role); }
}
