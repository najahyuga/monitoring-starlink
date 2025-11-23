<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Device Starlink
 */
class Device extends Model
{
    use HasFactory;

    protected $table = 'device';

    protected $primaryKey = 'pk';

    protected $fillable = [
        'title',
        'serial_number_code',
        'serial_number',
        'sn_utr_211',
        'kit_number',
        'name',
        'warehouse_code'
    ];

    public $timestamps = false;

    // Relasi dengan ThirdPartyBill berdasarkan account_id
    public function thirdPartyBills()
    {
        return $this->hasOne(ThirdPartyBill::class, 'device_id', 'pk')->latest('pk');
        // return $this->hasMany(ThirdPartyBill::class, 'device_id', 'pk');
    }

    public function deviceInstallations()
    {
        return $this->hasOne(DeviceInstallation::class, 'device_id', 'pk');
        // return $this->hasMany(DeviceInstallation::class, 'device_id', 'pk');
    }

    /**
     * Get all of the comments for the Device
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function requestMediaInstallations()
    {
        return $this->hasMany(RequestMediaInstallation::class, 'device_id', 'pk');
    }
}
