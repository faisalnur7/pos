<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Due extends Model
{
    protected $fillable = [
        'customer_id', 'supplier_id','balance'
    ];

    public function product()
    {
        return $this->hasMany('App/Due');

    }
 public function customer()
 {
     return $this->belongsTo(Customer::class,'customer_id','id');
 }
    public function supplier()
    {
        return $this->belongsTo(Supplier::class,'supplier_id','id');
    }

}
