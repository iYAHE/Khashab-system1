<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    protected $fillable = [
        'name',
        'phone',
        'phone_alt',
        'email',
        'city',
        'area',
        'address',
        'source',
        'notes'
    ];

    /**
     * A customer can have many quotations.
     */
    public function quotations()
    {
        return $this->hasMany(Quotation::class);
    }

    /**
     * A customer can have many projects through quotations.
     */
    public function projects()
    {
        return $this->hasManyThrough(Project::class, Quotation::class);
    }
}
