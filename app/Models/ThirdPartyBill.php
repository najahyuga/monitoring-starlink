<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * ThirdPartyBill Starlink
 */
class ThirdPartyBill extends Model
{
    use HasFactory;

    protected $table = 'thirdparty_bills';

    protected $primaryKey = 'pk';

    protected $fillable = [
        'account_id',
        'account_code',
        'account_email',
        'account_bill',
        'activation_date',
        'expired_date',
        'cost',
        'service',
        'device_id'
    ];

    public $timestamps = false;

    // Relasi dengan device berdasarkan id
    public function device()
    {
        return $this->belongsTo(Device::class, 'device_id', 'pk');
    }

    public function customer()
    {
        return $this->hasOneThrough(
            Customer::class,
            Request::class,
            'pk', // FK di tb/model Request yang merujuk ke Customer
            'pk', // FK di tb/model Customer
            'device_id', // FK di tb/model ThirdPartyBill yang merujuk ke Device
            'customer_id' // FK di tb/model Request yang merujuk ke Customer
        );
    }
}
