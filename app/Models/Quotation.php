<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Quotation extends Model
{
    protected $fillable = [
        'customer_id',
        'number',
        'date',
        'terms',
        'subtotal',
        'discount_amount',
        'tax_percent',
        'tax_amount',
        'total',
        'status',
    ];

    protected $dates = ['date'];

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function items()
    {
        return $this->hasMany(QuotationItem::class);
    }

    // Auto calculate final total dynamically
    public function getCalculatedTotalAttribute()
    {
        return $this->items->sum('total_price');
    }
}
