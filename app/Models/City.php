<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class City extends Model
{
    use HasFactory;

    protected $fillable = [
        'province_id',
        'name',
        'type',
        'slug',
        'phone_number',
        'whatsapp_number',
        'estimated_arrival',
        'has_physical_branch',
        'street_address',
        'district_locality',
        'postal_code',
        'branch_phone',
        'rating_value',
        'review_count',
        'latitude',
        'longitude',
        'meta_title',
        'meta_description',
        'is_active',
        'sort_order',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'has_physical_branch' => 'boolean',
        'rating_value' => 'float',
        'review_count' => 'integer',
    ];

    public function province()
    {
        return $this->belongsTo(Province::class);
    }

    public function districts()
    {
        return $this->hasMany(District::class)->orderBy('sort_order')->orderBy('name');
    }

    public function residentialClusters()
    {
        return $this->hasMany(ResidentialCluster::class);
    }

    public function getFullNameAttribute(): string
    {
        $type = trim((string) $this->type);
        $name = trim((string) $this->name);

        // Defensive normalization: prevent "Kabupaten Kabupaten ..." or "Kota Kota ..."
        if ($type !== '' && preg_match('/^' . preg_quote($type, '/') . '\s+/i', $name)) {
            return preg_replace('/^(Kabupaten|Kota)\s+(Kabupaten|Kota)\s+/i', '$1 ', $name) ?? $name;
        }

        $combined = trim("{$type} {$name}");
        return preg_replace('/^(Kabupaten|Kota)\s+(Kabupaten|Kota)\s+/i', '$1 ', $combined) ?? $combined;
    }
}
