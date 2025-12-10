<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $fillable = [
        'project_id',
        'category',          // <— New
        'amount',
        'type',
        'method',
        'notes',
        'total_cost',
        'estimated_budget',
        'payment_date'
    ];

    public function project()
    {
        return $this->belongsTo(Project::class);
    }
}
