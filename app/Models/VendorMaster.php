<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VendorMaster extends Model
{
    protected $table = 'vendor_master';

    protected $fillable = [
        'vendor_code',
        'name',
        'group',
        'currency',
        'address',
        'liable_to_vat',
        'tax_number',
        'contact_person_name',
        'contact_person_title',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'liable_to_vat' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}
