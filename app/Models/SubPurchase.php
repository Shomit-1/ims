<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SubPurchase extends Model
{
    protected $fillable = [
        'purchase_id',
        'device_type_id',
        'device_model_id',
        'device_serial_number',
        'purchase_price',
        'sale_price'
    ];

    public function purchase()
    {
        return $this->belongsTo(Purchase::class, 'purchase_id');
    }

    public function deviceType()
    {
        return $this->belongsTo(DeviceType::class, 'device_type_id');
    }

    public function deviceModel()
    {
        return $this->belongsTo(DeviceModel::class, 'device_model_id');
    }
}
