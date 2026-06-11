<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Location extends Model
{
    protected $fillable = [
        'location_name',
        'max_motorcycle',
        'max_car',
        'max_other',
    ];

    /**
     * Get all transactions for this location.
     */
    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class, 'id_lokasi');
    }

    /**
     * Get remaining capacity for a specific vehicle type.
     */
    public function getRemainingCapacity(string $vehicleTypeJenis): int
    {
        $capacityField = match (strtolower($vehicleTypeJenis)) {
            'motorcycle' => 'max_motorcycle',
            'car' => 'max_car',
            default => 'max_other',
        };

        $totalCapacity = $this->{$capacityField};

        $parkedCount = $this->transactions()
            ->whereNull('keluar')
            ->whereHas('vehicleType', function ($query) use ($vehicleTypeJenis) {
                $query->where('jenis', $vehicleTypeJenis);
            })
            ->count();

        return $totalCapacity - $parkedCount;
    }
}
