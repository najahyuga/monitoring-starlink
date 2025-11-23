<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pksbhpuso extends Model
{
    use HasFactory;

    protected $table = 'pksbhpuso';

    protected $primaryKey = 'pk';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = [
        'monthly_cost',
        'bandwidth_cost',
        'billing_periode',
        'duedate',
        'pks_file',
        'description',
        'royalti_existing_cus',
        'royalti_new_cus',
        'royalti_bhpuso',
        'revenue',
        'payment_file',
        'pay_file',
        'invoice_submission',
        'invoice_number',
        'invoice_status',
        'created_at',
        'updated_at',
        'is_deleted',
        'customer_id',
        'invoice_type',
        'start_kontrak_starlink',
        'end_kontrak_starlink',
    ];

    // Relasi ke Customer
    public function customer()
    {
        return $this->belongsTo(Customer::class, 'customer_id', 'pk');
    }
}
