<?php

namespace App\Models;

use App\Enums\BloodBagStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class BloodBag extends Model
{
    use HasFactory;

    protected $fillable = [
        'refrigerator_id',
        'bag_number',
        'blood_group',
        'donor_name',
        'collection_date',
        'expiry_date',
        'quantity_ml',
        'status',
    ];

    protected $appends = [
        'is_expired',
        'status_label',
    ];

    protected function casts(): array
    {
        return [
            'collection_date' => 'date',
            'expiry_date' => 'date',
            'quantity_ml' => 'integer',
            'status' => BloodBagStatus::class,
        ];
    }

    public function refrigerator(): BelongsTo
    {
        return $this->belongsTo(Refrigerator::class);
    }

    public function getIsExpiredAttribute(): bool
    {
        return $this->expiry_date !== null && $this->expiry_date->isPast();
    }

    public function getStatusLabelAttribute(): string
    {
        $status = $this->status;

        if ($status instanceof \BackedEnum) {
            $value = $status->value;
        } else {
            $value = is_object($status) ? (string) $status : (string) ($status ?? '');
        }

        return Str::title(str_replace('_', ' ', $value));
    }

    public function setBagNumberAttribute(string $value): void
    {
        $this->attributes['bag_number'] = strtoupper(trim($value));
    }

    public function setBloodGroupAttribute(string $value): void
    {
        $this->attributes['blood_group'] = strtoupper(trim($value));
    }
}
