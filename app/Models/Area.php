<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Area extends Model
{
    use HasFactory;

    protected $fillable = [
        'official_name',
        'description',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Get all staff members for this area.
     */
    public function staff(): HasMany
    {
        return $this->hasMany(Staff::class);
    }

    /**
     * Get the number of staff members in this area
     */
    public function getStaffCountAttribute()
    {
        return $this->staff()->count();
    }

    /**
     * Get the area name (using official_name field instead of name)
     */
    public function getNameAttribute()
    {
        return $this->official_name;
    }

    /**
     * Get formatted description (truncated for display)
     */
    public function getShortDescriptionAttribute()
    {
        return \Str::limit($this->description, 100);
    }
}