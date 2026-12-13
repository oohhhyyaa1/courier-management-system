<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Package extends Model
{
    use HasFactory;

    protected $fillable = [
        'sender_name',
        'receiver_name',
        'origin_branch_id',
        'destination_branch_id',
        'status',
        'weight',
        'notes',
    ];

    protected $casts = [
        'weight' => 'decimal:2',
    ];

    protected static function booted(): void
    {
        static::creating(function (Package $package): void {
            if (blank($package->tracking_code)) {
                do {
                    $code = Str::upper(Str::random(12));
                } while (static::where('tracking_code', $code)->exists());

                $package->tracking_code = $code;
            }
        });
    }

    public function originBranch(): BelongsTo
    {
        return $this->belongsTo(Branch::class, 'origin_branch_id');
    }

    public function destinationBranch(): BelongsTo
    {
        return $this->belongsTo(Branch::class, 'destination_branch_id');
    }

    public function statusLogs(): HasMany
    {
        return $this->hasMany(PackageStatusLog::class)->latest();
    }
}
