<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ItemMaster extends Model
{
    protected $table = 'item_master';

    protected $fillable = [
        'item_code',
        'name',
        'foreign_name',
        'item_group',
        'inventory_item',
        'unit_of_measure',
        'part_number',
        'preferred_vendor_id',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'inventory_item' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    public function preferredVendor(): BelongsTo
    {
        return $this->belongsTo(VendorMaster::class, 'preferred_vendor_id');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}
