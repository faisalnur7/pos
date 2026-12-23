<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Challan extends Model
{
    protected $fillable = ['sale_id','product_id','qty','box','pc','pcs','price','sale_challan_id'];


    public function user()
    {
        return $this->belongsTo('App\User');
    }
}
