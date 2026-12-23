<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class BankSizeWiseStockValue extends Model
{
    protected $table = 'bank_size_wise_stock_value';
    protected $fillable =[
        "size", 
        "qty", 
        "stock_value", 
        "created_at", "updated_at"
    ];
}
