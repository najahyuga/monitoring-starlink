<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * StarlinkAccount
 * merupakan field account_id yang terpisah dari table devices_starlink
 */
class StarlinkAccount extends Model
{
    protected $table = 'tb_starlink_account';

    protected $primaryKey = 'account_id';

    protected $fillable = ['account_id'];
}
