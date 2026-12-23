<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class PaymentWithCashCheque extends Model
{
    protected $fillable =[

        "payment_id","cash_amount" ,"cheque_amount", "cheque_no", "bank_name", "branch_name"
    ];
}
