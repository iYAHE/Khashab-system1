<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Project extends Model
{
    use HasFactory;

    protected $fillable = [
        'customer_id',
        'name',
        'project_date',
        'status',
        'expected_delivery_date',
        'channel',
        'estimated_budget',
        'total_cost',
        'requirements'
    ];


    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }
    public function payments()
    {
        return $this->hasMany(Payment::class);
    }
    public function totalReceived()
    {
        return $this->payments()
            ->where('type', 'received')
            ->sum('amount');
    }

    public function totalOutstanding()
    {
        return $this->payments()
            ->where('type', 'outstanding')
            ->sum('amount');
    }

    public function outstandingBalance()
    {
        $received = $this->totalReceived();
        $outstanding = $this->totalOutstanding();

        return max($outstanding - $received, 0);
    }

    public function remainingBudget()
    {
        $received = $this->totalReceived();
        return max($this->estimated_budget - $received, 0);
    }
    public const STATUSES = [
        'design_approved'   => 'Design Approved',
        'measured'          => 'Measured',
        'production_started' => 'Production Started',
        'carpentry'         => 'Carpentry',
        'painting'          => 'Painting',
        'packaged'          => 'Packaged (Ready to Deliver)',
        'done'              => 'Done',
    ];
    public function scopeInProduction($query)
    {
        return $query->whereIn('status', [
            'design_approved',
            'measured',
            'production_started',
            'carpentry',
            'painting',
            'packaged',
        ]);
    }

    public function scopeCompleted($query)
    {
        return $query->where('status', 'done');
    }

    public function scopeAwaitingPayment($query)
    {
        return $query->where(function ($q) {
            $q->where('status', 'packaged')
                ->orWhere('status', 'done');
        })->whereRaw("(estimated_budget - (
        select COALESCE(sum(amount),0)
        from payments
        where payments.project_id = projects.id
        and payments.type = 'client_payment'
    )) > 0");
    }
}
