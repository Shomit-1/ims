<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DeviceType extends Model
{
    protected $fillable = ['name','abbreviation'];
    public function deviceModels()
    {
        return $this->hasMany(DeviceModel::class);
    }
}
