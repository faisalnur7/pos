<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class BankSales extends Model
{
    protected $table = 'bank_sales';
    protected $fillable =[
        "year", 
        "january", "february", "march", "april", 
        "may", "june", "july", "august", 
        "september", "october", "november", "december",
        "total", "created_at", "updated_at"
    ];
}