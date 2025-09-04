<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Staff extends Model
{
    use HasFactory;

    protected $table = 'staff';

    protected $fillable = [
        'role_id',
        'name',
        'email',
        'area_id',
        'user_id',
        'status',
        'invitation_sent_at',
        'invitation_accepted_at',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Get the role that belongs to the staff member.
     */
    public function role(): BelongsTo
    {
        return $this->belongsTo(Role::class);
    }

    /**
     * Get the area that belongs to the staff member.
     */
    public function area(): BelongsTo
    {
        return $this->belongsTo(Area::class);
    }

    /**
     * Scope for searching staff members
     */
    public function scopeSearch($query, $search)
    {
        return $query->where(function ($q) use ($search) {
            $q->where('name', 'LIKE', "%{$search}%")
              ->orWhere('email', 'LIKE', "%{$search}%")
              ->orWhereHas('role', function ($roleQuery) use ($search) {
                  $roleQuery->where('role', 'LIKE', "%{$search}%");
              })
              ->orWhereHas('area', function ($areaQuery) use ($search) {
                  $areaQuery->where('official_name', 'LIKE', "%{$search}%");
              });
        });
    }

    /**
     * Get formatted created date
     */
    public function getFormattedCreatedAtAttribute()
    {
        return $this->created_at->format('M d, Y h:i A');
    }

    /**
     * Check if staff member has specific role
     */
    public function hasRole($roleName)
    {
        return $this->role && $this->role->role === $roleName;
    }
}