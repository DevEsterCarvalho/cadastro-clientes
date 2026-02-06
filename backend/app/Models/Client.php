<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Client extends Model
{
    protected $fillable = [
        'name',
        'email',
    ];
   public function demands()
    {
        return $this->hasMany(Demand::class);
    }
}


