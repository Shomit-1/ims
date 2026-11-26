<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DeviceModel extends Model
{
    protected $fillable = ['model_name','device_type_id'];

    public function deviceType()
    {
        return $this->belongsTo(DeviceType::class);
    }
}
