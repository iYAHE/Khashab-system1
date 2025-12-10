<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QuotationItem extends Model
{
    protected $fillable = [
        'quotation_id',
        'item_name',
        'description',
        'width_cm',
        'height_cm',
        'depth_cm',
        'qty',
        'unit_price',
        'total_price',
        'color',
        'material',
    ];

    public function quotation()
    {
        return $this->belongsTo(Quotation::class);
    }

    // Auto calculate total price when saved
    protected static function booted()
    {
        static::saving(function ($item) {
            $qty = floatval($item->qty ?: 0);
            $price = floatval($item->unit_price ?: 0);

            $item->qty = $qty;
            $item->unit_price = $price;
            $item->total_price = $qty * $price;
        });
    }
}
