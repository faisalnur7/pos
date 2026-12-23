<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Profit extends Model
{
    protected $fillable = ['sale_id','paid_amount','warehouse_id','profit','date','payment_ref'];

    public function sale()
    {
        return $this->belongsTo(Sale::class,'sale_id');
    }
}
