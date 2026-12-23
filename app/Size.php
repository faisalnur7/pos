<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Size extends Model
{
    protected $fillable = [
      'size', 'sqft'
    ];

    public function product()
    {
        return $this->hasMany('App/Product');

    }
}
