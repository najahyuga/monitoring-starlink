<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Request extends Model
{
    use HasFactory;

    protected $table = 'request';

    protected $primaryKey = 'pk';

    protected $fillable = [
        'customer_id',
        'document',
        'notes',
        'description',
        'status',
        'activation_date',
        'expired_date'  
    ];

    public function customer()
    {
        return $this->belongsTo(Customer::class, 'customer_id', 'pk');
    }

    public function requestMediaInstallations()
    {
        return $this->hasMany(RequestMediaInstallation::class, 'request_id', 'pk');
    }
}
