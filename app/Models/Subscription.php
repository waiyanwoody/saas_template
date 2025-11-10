<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Subscription extends Model
{
    //

    // Define inverse relationship
    public function users()
    {
        return $this->hasMany(\App\Models\User::class);
    }
}
