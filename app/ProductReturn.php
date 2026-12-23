<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class ProductReturn extends Model
{
    protected $table = 'product_returns';
    protected $fillable =[
        "return_id", "product_id", "variant_id", "product_batch_id", "unit_cost", "qty", "sale_unit_id", "net_unit_price", "discount", "tax_rate", "tax", "total","box","pcs"
    ];

    public function saleReturn()
    {
        return $this->belongsTo(Returns::class,'return_id');
    }
}
