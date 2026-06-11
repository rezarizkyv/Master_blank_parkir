<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Carbon\Carbon;

class Transaction extends Model
{
    protected $fillable = [
        'id_lokasi',
        'no_tiket',
        'no_polisi',
        'id_jenis',
        'masuk',
        'keluar',
        'permenit_pertama',
        'permenit_berikutnya',
        'max_perhari',
        'total_menit',
        'total_bayar',
    ];

    protected $casts = [
        'masuk' => 'datetime',
        'keluar' => 'datetime',
    ];

    public function location(): BelongsTo
    {
        return $this->belongsTo(Location::class, 'id_lokasi');
    }

    public function vehicleType(): BelongsTo
    {
        return $this->belongsTo(VehicleType::class, 'id_jenis');
    }

    /**
     * Calculate parking duration and total fee based on rules.
     */
    public function calculateFee(Carbon $keluarWaktu): array
    {
        $masuk = Carbon::parse($this->masuk);
        
        // Calculate difference in seconds
        $diffInSeconds = $masuk->diffInSeconds($keluarWaktu);
        
        // "Buat Perjamnya sama dengan menit. Jadi jika sudah parkir 1 menit sama dengan parkir 1 jam."
        // Meaning 1 minute in real-time is treated as 1 hour in system.
        // We calculate ceiling of seconds to minutes to get duration in minutes.
        $durationMinutes = (int) ceil($diffInSeconds / 60);
        if ($durationMinutes < 1) {
            $durationMinutes = 1;
        }

        $totalFee = 0;

        // Note: For demonstration purposes, assuming maximum per hari applies after 24 hours (1440 minutes)
        if ($durationMinutes <= 1440) {
            // Jika parkir selama 0 s.d. 24 jam (1440 menit) maka perhitungannya:
            // Total Bayar = permenit_pertama + permenit_berikutnya * (jumlah menit parkir - 1)
            $fee = $this->permenit_pertama + ($this->permenit_berikutnya * ($durationMinutes - 1));
            
            // Jika Total Biaya melebihi max_perhari maka Total Bayar sama dengan nilai max_perhari
            $totalFee = min($fee, $this->max_perhari);
        } else {
            // Jika lama parkir melebihi 24 jam maka Total Bayar dihitung jumlah hari * 60% dari max_perharinya.
            $days = (int) floor($durationMinutes / 1440);
            $dailyRate = $this->max_perhari * 0.60;
            $totalFee = $days * $dailyRate;
        }

        return [
            'total_menit' => $durationMinutes,
            'total_bayar' => (int) $totalFee,
        ];
    }
}
