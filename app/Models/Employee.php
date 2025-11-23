<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    use HasFactory;

    protected $table = 'employee';

    protected $primaryKey = 'pk';

    protected $fillable = [
        'firstname',
        'lastname',
        'address',
        'nik',
        'no_ktp',
        'dob',
        'handphone',
        'phone',
        'email',
        'photo',
        'description',
        'status',
        'created_at',
        'updated_at',
        'emergency_person',
        'emergency_contact',
        'join_date',
        'marital',
        'emergency_relation',
        'user_id',
        'religion',
        'gender',
        'total_children',
        'nickname',
        'no_npwp',
        'no_kk',
        'no_sim',
        'email_personal',
        'address_residential',
        'source_data',
        'email_leader',
        'generate_list_view',
    ];

    public $timestamps = true; // Jika tidak membutuhkan otomatis timestamp

    /**
     * Relasi One-to-One dengan User
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }
}
