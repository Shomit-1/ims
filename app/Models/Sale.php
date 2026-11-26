<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sale extends Model
{
    protected $fillable = [
        'client_id',
        'work_order_number',
        'work_order_date',
        'total_amount',
        'tax_amount',
        'total_payable_amount',
        'payment_status',
        'payment_method',
        'notes'
    ];
    public function client()
    {
        return $this->belongsTo(Client::class, 'client_id');
    }
}
