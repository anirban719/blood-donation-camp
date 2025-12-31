<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Carbon\Carbon;

class Donor extends Model
{
    use HasFactory;

    protected $fillable = [
        'first_name',
        'last_name',
        'email',
        'phone',
        'date_of_birth',
        'gender',
        'blood_group',
        'address',
        'city',
        'state',
        'postal_code',
        'weight',
        'is_active',
        'last_donation_date',
        'medical_history',
        'consent_given',
    ];

    protected $casts = [
        'date_of_birth' => 'date',
        'last_donation_date' => 'date',
        'is_active' => 'boolean',
        'consent_given' => 'boolean',
        'weight' => 'decimal:2',
    ];

    /**
     * Get all donations for this donor
     */
    public function donations(): HasMany
    {
        return $this->hasMany(Donation::class);
    }

    /**
     * Get full name
     */
    public function getFullNameAttribute(): string
    {
        return "{$this->first_name} {$this->last_name}";
    }

    /**
     * Get age
     */
    public function getAgeAttribute(): int
    {
        return Carbon::parse($this->date_of_birth)->age;
    }

    /**
     * Check if donor is eligible to donate
     */
    public function isEligibleToDonate(): bool
    {
        if (!$this->is_active || !$this->consent_given) {
            return false;
        }

        // Check age (18-65)
        if ($this->age < 18 || $this->age > 65) {
            return false;
        }

        // Check weight (minimum 45kg)
        if ($this->weight < 45) {
            return false;
        }

        // Check if donated recently (minimum 56 days gap for males, 84 days for females)
        if ($this->last_donation_date) {
            $minDays = $this->gender === 'female' ? 84 : 56;
            $daysSinceLastDonation = now()->diffInDays($this->last_donation_date);
            if ($daysSinceLastDonation < $minDays) {
                return false;
            }
        }

        return true;
    }

    /**
     * Get total donations count
     */
    public function getTotalDonationsCount(): int
    {
        return $this->donations()->where('status', 'completed')->count();
    }
}
