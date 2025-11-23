<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    use HasFactory;

    protected $table = 'customer';

    protected $primaryKey = 'pk';

    protected $fillable = [
        'fullname',
        'address',
    ];

    // Relasi ke Request
    public function requests()
    {
        return $this->hasMany(Request::class, 'customer_id', 'pk');
    }

    /**
     * Relasi Customer ke Pksbhpuso
     * Satu customer bisa memiliki banyak kontrak Pksbhpuso.
     */
    public function pksbhpuso()
    {
        return $this->hasOne(Pksbhpuso::class, 'customer_id', 'pk')->latest();
    }
}
