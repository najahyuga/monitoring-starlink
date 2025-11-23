<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * DeviceInstallation Starlink
 */
class DeviceInstallation extends Model
{
    use HasFactory;

    protected $table = 'device_installation';

    protected $primaryKey = 'pk';

    protected $fillable = [
        'request_media_installation_id',
        'device_id',
        'status',
        // 'customer'
    ];

    public $timestamps = false;

    // Relasi dengan Device berdasarkan field id
    public function device()
    {
        return $this->belongsTo(Device::class, 'device_id', 'pk');
    }

    public function requestMediaInstallation()
    {
        return $this->belongsTo(RequestMediaInstallation::class, 'request_media_installation_id', 'pk')->latest();
    }

    // Mengakses request melalui relasi di request_media_installation
    public function request()
    {
        return $this->hasOneThrough(
            Request::class,
            RequestMediaInstallation::class,
            'request_media_installation_id', // foreign key di request_media_installation
            'pk',                            // foreign key di request
            'id',                            // local key di device_installation
            'request_id'                     // foreign key di request
        );
    }
}
