<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RequestMediaInstallation extends Model
{
    use HasFactory;

    protected $table = 'request_media_installation';

    protected $primaryKey = 'pk';

    protected $fillable = [
        'request_id',
        'media_installation_id',
        'status',
        'device_id'
    ];

    public function request()
    {
        return $this->belongsTo(Request::class, 'request_id', 'pk')->latest();
    }

    // Relasi dengan MediaInstallation
    public function mediaInstallation()
    {
        return $this->belongsTo(MediaInstallation::class, 'media_installation_id', 'pk');
    }

    public function deviceInstallations()
    {
        return $this->hasMany(DeviceInstallation::class, 'request_media_installation_id', 'pk');
    }

    /**
     * Get the user that owns the RequestMediaInstallation
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function device()
    {
        return $this->belongsTo(Device::class, 'device_id', 'pk');
    }
}
