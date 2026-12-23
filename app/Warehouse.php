<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Warehouse extends Model
{
    protected $fillable =[

        "name", "alias_name", "phone", "email", "address", "is_active","logo"
    ];

    public function product()
    {
    	return $this->hasMany('App\Product');
    	
    }
}
