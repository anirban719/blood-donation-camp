<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Camp extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'location',
        'start_date',
        'end_date',
        'start_time',
        'end_time',
        'contact_person',
        'contact_email',
        'contact_phone',
        'target_donors',
        'status',
        'image_url',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'start_time' => 'datetime:H:i',
        'end_time' => 'datetime:H:i',
    ];

    /**
     * Get all donations for this camp
     */
    public function donations(): HasMany
    {
        return $this->hasMany(Donation::class);
    }

    /**
     * Get all donors who donated in this camp
     */
    public function donors()
    {
        return $this->belongsToMany(Donor::class, 'donations');
    }

    /**
     * Get the number of completed donations
     */
    public function getCompletedDonationsCount(): int
    {
        return $this->donations()->where('status', 'completed')->count();
    }

    /**
     * Get the total blood units collected
     */
    public function getTotalUnitsCollected(): int
    {
        return $this->donations()->where('status', 'completed')->sum('units_donated');
    }
}
