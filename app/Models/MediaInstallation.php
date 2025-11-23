<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MediaInstallation extends Model
{
    use HasFactory;

    protected $table = 'media_installation';

    protected $primaryKey = 'pk';

    protected $fillable = [
        'name',
        'description',
        'notes',
        'status',
    ];

    public function mediaInstallation()
    {
        return $this->belongsTo(MediaInstallation::class, 'media_installation_id', 'pk');
    }
}
