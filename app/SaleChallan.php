<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class SaleChallan extends Model
{
    protected $fillable = ['sale_id','created_by'];
    public function user()
    {
        return $this->belongsTo('App\User');
    }
}
