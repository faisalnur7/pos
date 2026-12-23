<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class BankPurchase extends Model
{
    protected $table = 'bank_purchase';
    protected $fillable =[
        "year", 
        "january", "february", "march", "april", 
        "may", "june", "july", "august", 
        "september", "october", "november", "december",
        "total", "created_at", "updated_at"
    ];
}