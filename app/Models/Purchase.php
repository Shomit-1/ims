<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Purchase extends Model
{
    protected $fillable = [
        'vendor_id',
        'gst_invoice_number',
        'gst_invoice_date',
        'payment_method',
        'notes',
        'total_amount',
        'tax_amount',
        'total_payable_amount',
        'payment_status'
    ];

    public function vendor()
    {
        return $this->belongsTo(Vendor::class);
    }
    public function subPurchases()
    {
        return $this->hasMany(SubPurchase::class);
    }
}
