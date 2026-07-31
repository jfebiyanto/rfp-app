<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PurchaseRequestItem extends Model
{
    protected $fillable = [
        'purchase_request_id',
        'item_master_id',
        'vendor_id',
        'part_number',
        'part_name',
        'quantity',
        'info_price',
        'preferred_vendor',
        'sub_total',
    ];

    protected function casts(): array
    {
        return [
            'quantity' => 'integer',
            'info_price' => 'decimal:2',
            'sub_total' => 'decimal:2',
        ];
    }

    public function purchaseRequest(): BelongsTo
    {
        return $this->belongsTo(PurchaseRequest::class);
    }

    public function itemMaster(): BelongsTo
    {
        return $this->belongsTo(ItemMaster::class);
    }

    public function vendor(): BelongsTo
    {
        return $this->belongsTo(VendorMaster::class, 'vendor_id');
    }
}
