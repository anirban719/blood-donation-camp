<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Donation extends Model
{
    use HasFactory;

    protected $fillable = [
        'donor_id',
        'camp_id',
        'donation_date',
        'blood_group',
        'units_donated',
        'status',
        'notes',
        'collection_staff',
    ];

    protected $casts = [
        'donation_date' => 'datetime',
    ];

    /**
     * Get the donor for this donation
     */
    public function donor(): BelongsTo
    {
        return $this->belongsTo(Donor::class);
    }

    /**
     * Get the camp for this donation
     */
    public function camp(): BelongsTo
    {
        return $this->belongsTo(Camp::class);
    }
}
