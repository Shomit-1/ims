<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SubSale extends Model
{
    protected $fillable = [
        'sale_id',
        'device_type_id',
        'device_model_id',
        'device_serial_number',
        'sale_price',
        'created_at',
        'updated_at'
    ];

    public function sale()
    {
        return $this->belongsTo(Sale::class, 'sale_id');
    }

    public function subPurchase()
    {
        return $this->belongsTo(SubPurchase::class, 'sub_purchase_id');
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
