<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Grade extends Model
{
    protected $fillable = [
        'name'
    ];
    public function product()
    {
        return $this->hasMany('App/Product');

    }
}
